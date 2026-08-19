import cv2
import numpy as np
import sys
import os

# ----------------------------
# Command Line Arguments
# ----------------------------

input_image = sys.argv[1]
output_folder = sys.argv[2]
color_model = sys.argv[3].lower()

# ----------------------------
# Read Image
# ----------------------------

image = cv2.imread(input_image)

if image is None:
    print("Error: Unable to read image.")
    sys.exit(1)

# ----------------------------
# File Name
# ----------------------------

filename = os.path.splitext(os.path.basename(input_image))[0]

# ----------------------------
# HSV
# ----------------------------

if color_model == "hsv":

    hsv = cv2.cvtColor(image, cv2.COLOR_BGR2HSV)

    h, s, v = cv2.split(hsv)

    cv2.imwrite(os.path.join(output_folder, filename + "_h.png"), h)
    cv2.imwrite(os.path.join(output_folder, filename + "_s.png"), s)
    cv2.imwrite(os.path.join(output_folder, filename + "_v.png"), v)

    print("HSV conversion successful.")


elif color_model == "rgb":

    rgb = cv2.cvtColor(image, cv2.COLOR_BGR2RGB)

    r, g, b = cv2.split(rgb)

    cv2.imwrite(os.path.join(output_folder, filename + "_r.png"), r)
    cv2.imwrite(os.path.join(output_folder, filename + "_g.png"), g)
    cv2.imwrite(os.path.join(output_folder, filename + "_b.png"), b)

    print("RGB conversion successful.")

elif color_model == "bgr":

    b, g, r = cv2.split(image)

    cv2.imwrite(os.path.join(output_folder, filename + "_b.png"), b)
    cv2.imwrite(os.path.join(output_folder, filename + "_g.png"), g)
    cv2.imwrite(os.path.join(output_folder, filename + "_r.png"), r)

    print("BGR conversion successful.")

elif color_model == "lab":

    lab = cv2.cvtColor(image, cv2.COLOR_BGR2LAB)

    l, a, b = cv2.split(lab)

    cv2.imwrite(os.path.join(output_folder, filename + "_l.png"), l)
    cv2.imwrite(os.path.join(output_folder, filename + "_a.png"), a)
    cv2.imwrite(os.path.join(output_folder, filename + "_b.png"), b)

    print("LAB conversion successful.")

elif color_model == "ycbcr":

    ycrcb = cv2.cvtColor(image, cv2.COLOR_BGR2YCrCb)

    y, cr, cb = cv2.split(ycrcb)

    cv2.imwrite(os.path.join(output_folder, filename + "_y.png"), y)
    cv2.imwrite(os.path.join(output_folder, filename + "_cr.png"), cr)
    cv2.imwrite(os.path.join(output_folder, filename + "_cb.png"), cb)

    print("YCbCr conversion successful.")

elif color_model == "cmy":

    b, g, r = cv2.split(image)

    c = 255 - r
    m = 255 - g
    y = 255 - b

    cv2.imwrite(os.path.join(output_folder, filename + "_c.png"), c)
    cv2.imwrite(os.path.join(output_folder, filename + "_m.png"), m)
    cv2.imwrite(os.path.join(output_folder, filename + "_y.png"), y)

    print("CMY conversion successful.")

elif color_model == "gray":

    gray = cv2.cvtColor(image, cv2.COLOR_BGR2GRAY)

    cv2.imwrite(os.path.join(output_folder, filename + "_gray.png"), gray)

    print("Grayscale conversion successful.")


elif color_model == "hsi":

    # Normalize image to range [0,1]
    img = image.astype(np.float32) / 255.0

    b, g, r = cv2.split(img)

    # -------------------------
    # Intensity
    # -------------------------
    I = (r + g + b) / 3.0

    # -------------------------
    # Saturation
    # -------------------------
    minimum = np.minimum(np.minimum(r, g), b)

    S = 1 - (3 * minimum / (r + g + b + 1e-6))

    # -------------------------
    # Hue
    # -------------------------
    numerator = 0.5 * ((r - g) + (r - b))

    denominator = np.sqrt((r - g) ** 2 + (r - b) * (g - b))

    theta = np.arccos(
        np.clip(
            numerator / (denominator + 1e-6),
            -1,
            1
        )
    )

    H = np.where(
        b <= g,
        theta,
        2 * np.pi - theta
    )

    H = H / (2 * np.pi)

    # -------------------------
    # Convert back to uint8
    # -------------------------
    H = (H * 255).astype(np.uint8)
    S = (S * 255).astype(np.uint8)
    I = (I * 255).astype(np.uint8)

    # -------------------------
    # Save Images
    # -------------------------
    cv2.imwrite(os.path.join(output_folder, filename + "_h.png"), H)
    cv2.imwrite(os.path.join(output_folder, filename + "_s.png"), S)
    cv2.imwrite(os.path.join(output_folder, filename + "_i.png"), I)

    print("HSI conversion successful.")
else:

    print("Color model not implemented.")