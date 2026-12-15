import sys
import json
import math
import os
from pathlib import Path

# --------------------------------------------------
# Offline Configuration
# --------------------------------------------------

# Force Hugging Face and Transformers to work offline.
os.environ["HF_HUB_OFFLINE"] = "1"
os.environ["TRANSFORMERS_OFFLINE"] = "1"

from sentence_transformers import SentenceTransformer
from sklearn.metrics.pairwise import cosine_similarity


# --------------------------------------------------
# Configuration
# --------------------------------------------------

# Locate the current Python directory.
BASE_DIR = Path(__file__).resolve().parent

# Local NLP model directory inside the Laravel project.
MODEL_PATH = BASE_DIR / "models" / "all-MiniLM-L6-v2"

model = None


# --------------------------------------------------
# Load Local Model
# --------------------------------------------------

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


# --------------------------------------------------
# Calculate Similarity
# --------------------------------------------------

def calculate_match(teacher_answer, student_answer):

    teacher_answer = str(teacher_answer or "").strip()

    student_answer = str(student_answer or "").strip()


    # Empty answer receives zero.

    if not student_answer:

        return 0.0


    # Empty teacher answer also receives zero.

    if not teacher_answer:

        return 0.0


    current_model = load_model()


    # Convert both answers into embeddings.

    embeddings = current_model.encode(
        [teacher_answer, student_answer],
        convert_to_numpy=True,
        normalize_embeddings=True
    )


    # Calculate cosine similarity.

    similarity = cosine_similarity(
        [embeddings[0]],
        [embeddings[1]]
    )[0][0]


    # Convert similarity to percentage.

    # Negative similarity is treated as zero.

    match_percent = max(
        0.0,
        min(100.0, float(similarity) * 100)
    )


    return round(match_percent, 2)


# --------------------------------------------------
# Main JSON Input Handler
# --------------------------------------------------

def main():

    try:

        # Read JSON from standard input.

        raw_input = sys.stdin.read()

        data = json.loads(raw_input)


        # Support individual answer checking.

        if "teacher_answer" in data:

            match_percent = calculate_match(
                data.get("teacher_answer"),
                data.get("student_answer")
            )

            result = {
                "match_percent": match_percent
            }


        # Support multiple answers in one process.

        elif "answers" in data:

            answers = data["answers"]

            if not isinstance(answers, list):

                raise ValueError("Answers must be a list.")


            results = []

            for item in answers:

                match_percent = calculate_match(
                    item.get("teacher_answer"),
                    item.get("student_answer")
                )

                results.append({

                    "question_id": item.get("question_id"),

                    "match_percent": match_percent

                })


            result = {
                "results": results
            }


        else:

            raise ValueError("Invalid JSON input.")


        # Output JSON only.

        print(json.dumps(result, ensure_ascii=False))


    except Exception as error:

        # Errors go to stderr, not stdout.

        print(
            str(error),
            file=sys.stderr
        )

        sys.exit(1)


if __name__ == "__main__":

    main()
