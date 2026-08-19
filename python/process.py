import numpy as np
import cv2
import sys
import time
import matplotlib.pyplot as plt
import os

#histogram
def save_histogram(image, output_path, title):
    plt.figure(figsize=(6, 4))

    if len(image.shape) == 2:
        plt.hist(image.ravel(), bins=256, range=(0, 256), color="black")
    else:
        colors = ("b", "g", "r")

        for i, color in enumerate(colors):
            hist = cv2.calcHist([image], [i], None, [256], [0, 256])
            plt.plot(hist, color=color)

        plt.xlim([0, 256])

    plt.title(title)
    plt.xlabel("Pixel Intensity")
    plt.ylabel("Frequency")

    plt.tight_layout()
    plt.savefig(output_path)
    plt.close()

input_image = sys.argv[1]
output_image = sys.argv[2]
operation = sys.argv[3]

base_name = os.path.splitext(os.path.basename(output_image))[0]

original_histogram = f"output/{base_name}_original_hist.png"
processed_histogram = f"output/{base_name}_processed_hist.png"

#angle
angle = float(sys.argv[4]) if len(sys.argv) > 4 else 90

#resize
width = int(sys.argv[5]) if len(sys.argv) > 5 else 300
height = int(sys.argv[6]) if len(sys.argv) > 6 else 300

#gaussian blur
kernel = int(sys.argv[7]) if len(sys.argv) > 7 else 15

#brightness
brightness = int(sys.argv[8]) if len(sys.argv) > 8 else 0

#binary
threshold = int(sys.argv[9]) if len(sys.argv) > 9 else 127

img = cv2.imread(input_image)
if img is None:
    print("Error: Unable to load image.")
    exit()
original = img.copy()
start_time = time.perf_counter()


# -------- Image Operations --------

if operation == "gray":
    result = cv2.cvtColor(img, cv2.COLOR_BGR2GRAY)

elif operation == "bgr":
    result = cv2.cvtColor(img, cv2.COLOR_BGR2RGB)

elif operation == "resize":
    result = cv2.resize(img, (width, height))

elif operation == "rotate":

    h, w = img.shape[:2]

    center = (w // 2, h // 2)

    matrix = cv2.getRotationMatrix2D(center, angle, 1.0)

    result = cv2.warpAffine(img, matrix, (w, h))

elif operation == "gaussian":
    if kernel % 2 == 0:
        kernel += 1
    result = cv2.GaussianBlur(img, (kernel, kernel), 0)

elif operation == "flip_h":
    result = cv2.flip(img, 1)

elif operation == "flip_v":
    result = cv2.flip(img, 0)

elif operation == "binary":
    gray = cv2.cvtColor(img, cv2.COLOR_BGR2GRAY)
    _, result = cv2.threshold(
    gray,
    threshold,
    255,
    cv2.THRESH_BINARY
)
elif operation == "negative":
    result = cv2.bitwise_not(img)

elif operation == "median":
    result = cv2.medianBlur(img, 5)

elif operation == "sharpen":
    kernel = np.array([
        [0, -1, 0],
        [-1, 5, -1],
        [0, -1, 0]
    ], dtype=np.float32)

    result = cv2.filter2D(img, -1, kernel)

elif operation == "brightness":

    result = cv2.convertScaleAbs(
        img,
        alpha=1,
        beta=brightness
    )

else:
    result = img
# -------- Save --------

saved = cv2.imwrite(output_image, result)
save_histogram(original, original_histogram, "Original Histogram")
save_histogram(result, processed_histogram, "Processed Histogram")
end_time = time.perf_counter()
processing_time = end_time - start_time

print(f"TIME:{processing_time:.4f}")