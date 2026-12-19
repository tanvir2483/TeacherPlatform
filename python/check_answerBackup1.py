import sys
import json
import os
from pathlib import Path

# Force offline operation: use only the model stored in this project.
os.environ["HF_HUB_OFFLINE"] = "1"
os.environ["TRANSFORMERS_OFFLINE"] = "1"

from sentence_transformers import SentenceTransformer
from sklearn.metrics.pairwise import cosine_similarity

BASE_DIR = Path(__file__).resolve().parent
MODEL_PATH = BASE_DIR / "models" / "all-MiniLM-L6-v2"

model = None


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


def calculate_match(teacher_answer, student_answer):
    teacher_answer = str(teacher_answer or "").strip()
    student_answer = str(student_answer or "").strip()

    if not teacher_answer or not student_answer:
        return 0.0

    current_model = load_model()

    embeddings = current_model.encode(
        [teacher_answer, student_answer],
        convert_to_numpy=True,
        normalize_embeddings=True
    )

    similarity = cosine_similarity(
        [embeddings[0]],
        [embeddings[1]]
    )[0][0]

    match_percent = max(
        0.0,
        min(100.0, float(similarity) * 100)
    )

    return round(match_percent, 2)


def main():
    try:
        raw_input = sys.stdin.read()
        data = json.loads(raw_input)

        if "answers" not in data:
            raise ValueError("Invalid JSON input: answers list is required.")

        answers = data["answers"]

        if not isinstance(answers, list):
            raise ValueError("Answers must be a list.")

        total = len(answers)
        results = []

        # Load the model once for this complete grading operation.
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

            # Progress is sent separately from the final JSON result.
            print(
                f"PROGRESS:{index}:{total}",
                file=sys.stderr,
                flush=True
            )

        print(json.dumps({
            "results": results
        }, ensure_ascii=False))

    except Exception as error:
        print(str(error), file=sys.stderr, flush=True)
        sys.exit(1)


if __name__ == "__main__":
    main()
