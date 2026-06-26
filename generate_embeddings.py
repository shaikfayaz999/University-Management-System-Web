import sys
import os
import json
import face_recognition
import numpy as np

def main(rollnumber):
    try:
        # Path to the student's photos folder
        upload_dir = os.path.join("uploads", "students", rollnumber)
        if not os.path.isdir(upload_dir):
            print(f"[ERROR] Folder not found: {upload_dir}")
            sys.exit(1)

        embeddings = []

        # Loop over all uploaded photos
        for filename in os.listdir(upload_dir):
            if filename.lower().endswith((".jpg", ".jpeg", ".png")):
                image_path = os.path.join(upload_dir, filename)
                print(f"[INFO] Processing {image_path}")

                # Load image
                image = face_recognition.load_image_file(image_path)

                # Detect faces and compute embeddings
                face_locations = face_recognition.face_locations(image, model="hog")
                face_encodings = face_recognition.face_encodings(image, face_locations)

                if len(face_encodings) > 0:
                    embeddings.append(face_encodings[0].tolist())  # Convert numpy array to list
                else:
                    print(f"[WARNING] No face found in {filename}")

        if len(embeddings) == 0:
            print("[ERROR] No embeddings generated.")
            sys.exit(1)

        # Save embeddings to file
        embeddings_file = os.path.join(upload_dir, "embeddings.json")
        with open(embeddings_file, "w") as f:
            json.dump(embeddings, f)

        print("[SUCCESS] Embeddings generated successfully.")
        sys.exit(0)

    except Exception as e:
        print(f"[EXCEPTION] {str(e)}")
        sys.exit(1)

if __name__ == "__main__":
    if len(sys.argv) != 2:
        print("Usage: python3 generate_embeddings.py <rollnumber>")
        sys.exit(1)

    rollnumber = sys.argv[1]
    main(rollnumber)
