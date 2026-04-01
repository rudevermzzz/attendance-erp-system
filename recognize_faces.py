import cv2
import face_recognition
import os

# Load dataset
path = "dataset"
images = []
names = []

for file in os.listdir(path):
    img = cv2.imread(f"{path}/{file}")
    images.append(img)
    names.append(file.split("_")[0])

# Encode faces
known_encodings = []

for img in images:
    img = cv2.cvtColor(img, cv2.COLOR_BGR2RGB)
    enc = face_recognition.face_encodings(img)
    if enc:
        known_encodings.append(enc[0])

print("Training complete")

# Start camera
cam = cv2.VideoCapture(0)

while True:
    ret, frame = cam.read()
    rgb = cv2.cvtColor(frame, cv2.COLOR_BGR2RGB)

    faces = face_recognition.face_locations(rgb)
    encodings = face_recognition.face_encodings(rgb, faces)

    for encode, face in zip(encodings, faces):
        matches = face_recognition.compare_faces(known_encodings, encode)
        name = "Unknown"

        if True in matches:
            index = matches.index(True)
            name = names[index]

        y1, x2, y2, x1 = face
        cv2.rectangle(frame, (x1,y1), (x2,y2), (0,255,0), 2)
        cv2.putText(frame, name, (x1, y1-10),
                    cv2.FONT_HERSHEY_SIMPLEX, 1, (0,255,0), 2)

    cv2.imshow("Recognition", frame)

    if cv2.waitKey(1) == 27:
        break

cam.release()
cv2.destroyAllWindows()
