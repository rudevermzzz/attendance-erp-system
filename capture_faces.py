import cv2

cam = cv2.VideoCapture(0)

name = input("Enter your name: ")
count = 0

while True:
    ret, frame = cam.read()
    cv2.imshow("Capture", frame)

    key = cv2.waitKey(1)

    if key == ord('s'):  # press 's' to save
        file_name = f"dataset/{name}_{count}.jpg"
        cv2.imwrite(file_name, frame)
        print(f"Saved {file_name}")
        count += 1

    elif key == 27:  # ESC to exit
        break

cam.release()
cv2.destroyAllWindows()
