import cv2
import mysql.connector
from datetime import datetime

# Connect to MySQL database
# Same credentials as your db.php
db = mysql.connector.connect(
    host="localhost",
    user="root",
    password="Sujal@9379",  # put your MySQL password here if you have one
    database="attendance_db"
)
cursor = db.cursor()

# Load face detector
face_cascade = cv2.CascadeClassifier(
    cv2.data.haarcascades + "haarcascade_frontalface_default.xml"
)

cam = cv2.VideoCapture(0)

# Track who already got marked this session (avoid duplicates)
already_marked = set()

# Change this to whoever is sitting in front of camera
# In viva you can change this name live to demo different students
STUDENT_NAME = "rudra"

print(f"Camera started. Will mark attendance for: {STUDENT_NAME}")
print("Press ESC to quit.")

while True:
    ret, frame = cam.read()
    gray = cv2.cvtColor(frame, cv2.COLOR_BGR2GRAY)

    faces = face_cascade.detectMultiScale(
        gray,
        scaleFactor=1.3,
        minNeighbors=5
    )

    for (x, y, w, h) in faces:
        # Draw green box around face
        cv2.rectangle(frame, (x, y), (x+w, y+h), (0, 255, 0), 2)

        # Show name above the box
        cv2.putText(frame, STUDENT_NAME.upper(), (x, y-10),
                    cv2.FONT_HERSHEY_SIMPLEX, 0.9, (0, 255, 0), 2)

        # Mark attendance only once per session
        if STUDENT_NAME not in already_marked:
            now = datetime.now().strftime("%Y-%m-%d %H:%M:%S")

            # Insert into MySQL
            sql = "INSERT INTO attendance (name, status, date) VALUES (%s, %s, %s)"
            cursor.execute(sql, (STUDENT_NAME, "Present", now))
            db.commit()

            already_marked.add(STUDENT_NAME)
            print(f"✅ Attendance marked for {STUDENT_NAME} at {now}")

    # Show attendance status on screen
    if STUDENT_NAME in already_marked:
        cv2.putText(frame, "ATTENDANCE MARKED ✓", (10, 30),
                    cv2.FONT_HERSHEY_SIMPLEX, 0.8, (0, 255, 0), 2)
    else:
        cv2.putText(frame, "Scanning...", (10, 30),
                    cv2.FONT_HERSHEY_SIMPLEX, 0.8, (0, 200, 255), 2)

    cv2.imshow("Face Attendance System", frame)

    if cv2.waitKey(1) == 27:  # ESC to quit
        break

cam.release()
cv2.destroyAllWindows()
cursor.close()
db.close()
print("Session ended.")
