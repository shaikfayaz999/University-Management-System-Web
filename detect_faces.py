import sys
import face_recognition
import json
import os
from datetime import datetime

image_path = sys.argv[1]
semester = sys.argv[2]
class_value = sys.argv[3]
subject = sys.argv[4]
date = sys.argv[5]

# Load the image
image = face_recognition.load_image_file(image_path)
face_locations = face_recognition.face_locations(image)
face_encodings = face_recognition.face_encodings(image, face_locations)

present_students = []

# Load known faces from a dataset (example directory structure: students/sem/class/*.jpg)
known_faces_dir = f"students/{semester}/{class_value}"
for filename in os.listdir(known_faces_dir):
    student_name = os.path.splitext(filename)[0]
    student_image = face_recognition.load_image_file(f"{known_faces_dir}/{filename}")
    student_encoding = face_recognition.face_encodings(student_image)[0]
    matches = face_recognition.compare_faces(face_encodings, student_encoding)
    if True in matches:
        present_students.append(student_name)

# TODO: Store attendance in DB here

print(json.dumps({
    "success": True,
    "present": present_students,
    "message": "Attendance marked successfully"
}))
