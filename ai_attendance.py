import cv2
import os
import numpy as np
import requests

dataset_path = "dataset"

known_faces = {}

# Load dataset
for file in os.listdir(dataset_path):
    path = os.path.join(dataset_path, file)
    img = cv2.imread(path, 0)

    name = file.split("_")[0]

    img = cv2.resize(img, (200, 200))

    # histogram
    hist = cv2.calcHist([img], [0], None, [256], [0, 256])
    cv2.normalize(hist, hist)

    if name not in known_faces:
        known_faces[name] = []

    known_faces[name].append(hist)

face_cascade = cv2.CascadeClassifier(
    cv2.data.haarcascades + "haarcascade_frontalface_default.xml"
)

cam = cv2.VideoCapture(0)

marked = set()

while True:
    ret, frame = cam.read()
    gray = cv2.cvtColor(frame, cv2.COLOR_BGR2GRAY)

    faces = face_cascade.detectMultiScale(gray, 1.3, 5)

    for (x, y, w, h) in faces:
        face = gray[y:y+h, x:x+w]
        face = cv2.resize(face, (200, 200))

        face_hist = cv2.calcHist([face], [0], None, [256], [0, 256])
        cv2.normalize(face_hist, face_hist)

        best_match = "Unknown"
        best_score = 999

        for person, hists in known_faces.items():
            for hist in hists:
                score = cv2.compareHist(face_hist, hist, cv2.HISTCMP_BHATTACHARYYA)

                if score < best_score:
                    best_score = score
                    best_match = person

        if best_score < 0.5:
            name = best_match

            if name not in marked:
                try:
                    url = "http://localhost:8000/mark_attendance.php?name=" + name
                    requests.get(url)
                    print(f"Marked {name}")
                    marked.add(name)
                except:
                    print("Server not running")
        else:
            name = "Unknown"

        cv2.rectangle(frame, (x,y), (x+w, y+h), (0,255,0), 2)
        cv2.putText(frame, name, (x, y-10),
                    cv2.FONT_HERSHEY_SIMPLEX, 1, (0,255,0), 2)

    cv2.imshow("AI Attendance", frame)

    if cv2.waitKey(1) == 27:
        break

cam.release()
cv2.destroyAllWindows()
