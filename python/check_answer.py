import sys
import json
import os
import re
from pathlib import Path

# ==========================================
# LIMIT CPU AND TOKENIZER THREADS
# ==========================================

# Numerical libraries: set BEFORE importing them.
os.environ["OPENBLAS_NUM_THREADS"] = "1"
os.environ["OMP_NUM_THREADS"] = "1"
os.environ["MKL_NUM_THREADS"] = "1"
os.environ["NUMEXPR_NUM_THREADS"] = "1"
os.environ["VECLIB_MAXIMUM_THREADS"] = "1"

# Hugging Face tokenizer: prevent Rayon thread exhaustion.
os.environ["RAYON_NUM_THREADS"] = "1"
os.environ["TOKENIZERS_PARALLELISM"] = "false"

# Offline operation: use the existing local model.
os.environ["HF_HUB_OFFLINE"] = "1"
os.environ["TRANSFORMERS_OFFLINE"] = "1"

# Import numerical and NLP libraries only after setting environment.
import numpy as np
import torch
from sentence_transformers import SentenceTransformer

# Limit PyTorch threads.
torch.set_num_threads(1)
torch.set_num_interop_threads(1)

# ==========================================
# PROJECT AND MODEL PATHS
# ==========================================

BASE_DIR = Path(__file__).resolve().parent
MODEL_PATH = BASE_DIR / "models" / "all-MiniLM-L6-v2"

model = None

# Similarity calibration.
# Similarity below MIN_SIMILARITY receives no credit.
# Similarity at or above FULL_CREDIT_SIMILARITY receives full credit.
MIN_SIMILARITY = 0.45
FULL_CREDIT_SIMILARITY = 0.82


def load_model():
    global model

    if model is None:
        if not MODEL_PATH.exists():
            raise FileNotFoundError(
                f"Local NLP model not found: {MODEL_PATH}"
            )

        model = SentenceTransformer(
            str(MODEL_PATH),
            local_files_only=True
        )

    return model


def split_into_points(text):
    """
    Divide an answer into meaningful sentences or bullet points.
    """

    text = str(text or "").strip()

    if not text:
        return []

    # Normalize line endings.
    text = text.replace("\r\n", "\n").replace("\r", "\n")

    # Remove common bullet and numbering markers.
    text = re.sub(
        r"(?m)^\s*(?:[-*•]|\d+[.)])\s+",
        "",
        text
    )

    # Split paragraphs and bullet lines.
    lines = []

    for line in text.split("\n"):
        line = line.strip()

        if not line:
            continue

        # Split sentences and semicolon-separated points.
        parts = re.split(
            r"(?<=[.!?;])\s+",
            line
        )

        for part in parts:
            part = part.strip(" \t.;")

            if len(part) >= 3:
                lines.append(part)

    return lines


def similarity_to_score(similarity):
    """
    Convert semantic similarity into a conservative score.
    """

    similarity = max(0.0, min(1.0, float(similarity)))

    if similarity <= MIN_SIMILARITY:
        return 0.0

    if similarity >= FULL_CREDIT_SIMILARITY:
        return 100.0

    score = (
        (similarity - MIN_SIMILARITY)
        / (FULL_CREDIT_SIMILARITY - MIN_SIMILARITY)
    ) * 100

    return round(max(0.0, min(100.0, score)), 2)


def calculate_match(teacher_answer, student_answer):
    """
    Evaluate student answers using point-wise semantic coverage.

    Each student sentence can match only one teacher point.
    Missing teacher points receive zero credit.
    """

    teacher_points = split_into_points(teacher_answer)
    student_points = split_into_points(student_answer)

    if not teacher_points or not student_points:
        return 0.0

    current_model = load_model()

    # Encode all points together.
    all_points = teacher_points + student_points

    embeddings = current_model.encode(
        all_points,
        convert_to_numpy=True,
        normalize_embeddings=True,
        show_progress_bar=False
    )

    teacher_count = len(teacher_points)

    teacher_embeddings = embeddings[:teacher_count]
    student_embeddings = embeddings[teacher_count:]

    # Each cell represents the semantic similarity between
    # one teacher point and one student sentence.
    similarity_matrix = np.matmul(
        teacher_embeddings,
        student_embeddings.T
    )

    # Generate all possible matches.
    candidates = []

    for teacher_index in range(len(teacher_points)):
        for student_index in range(len(student_points)):

            similarity = float(
                similarity_matrix[teacher_index][student_index]
            )

            candidates.append((
                similarity,
                teacher_index,
                student_index
            ))

    # Process strongest matches first.
    candidates.sort(
        key=lambda item: item[0],
        reverse=True
    )

    matched_teacher = set()
    matched_student = set()

    point_scores = [0.0] * teacher_count

    # One student sentence can receive credit for only one
    # separate teacher point.
    for similarity, teacher_index, student_index in candidates:

        if teacher_index in matched_teacher:
            continue

        if student_index in matched_student:
            continue

        matched_teacher.add(teacher_index)
        matched_student.add(student_index)

        point_scores[teacher_index] = similarity_to_score(
            similarity
        )

    # Every teacher point has equal weight.
    # Unmatched points automatically receive zero.
    final_score = sum(point_scores) / teacher_count

    return round(
        max(0.0, min(100.0, final_score)),
        2
    )


def main():
    try:
        raw_input = sys.stdin.read()
        data = json.loads(raw_input)

        if "answers" not in data:
            raise ValueError(
                "Invalid JSON input: answers list is required."
            )

        answers = data["answers"]

        if not isinstance(answers, list):
            raise ValueError("Answers must be a list.")

        total = len(answers)
        results = []

        # Load the model once for the complete grading operation.
        if total > 0:
            load_model()

        for index, item in enumerate(answers, start=1):

            match_percent = calculate_match(
                item.get("teacher_answer"),
                item.get("student_answer")
            )

            results.append({
                "answer_id": item.get("answer_id"),
                "question_id": item.get("question_id"),
                "match_percent": match_percent
            })

            # Send progress separately from the final JSON result.
            print(
                f"PROGRESS:{index}:{total}",
                file=sys.stderr,
                flush=True
            )

        print(
            json.dumps({
                "results": results
            }, ensure_ascii=False)
        )

    except Exception as error:
        print(str(error), file=sys.stderr, flush=True)
        sys.exit(1)


if __name__ == "__main__":
    main()
