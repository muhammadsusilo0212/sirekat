import cv2
import sys
import os

# parameter
input_path = sys.argv[1]
output_path = sys.argv[2]

print("INPUT:", input_path)
print("OUTPUT:", output_path)

# cek file input ada
if not os.path.exists(input_path):
    print("INPUT FILE NOT FOUND")
    exit()

# baca gambar
img = cv2.imread(input_path)

# cek gambar berhasil dibaca
if img is None:
    print("FAILED READ IMAGE")
    exit()

# grayscale
gray = cv2.cvtColor(
    img,
    cv2.COLOR_BGR2GRAY
)

# denoise ringan
denoise = cv2.fastNlMeansDenoising(
    gray,
    None,
    10,
    7,
    21
)

# blur ringan
blur = cv2.GaussianBlur(
    denoise,
    (3,3),
    0
)

# adaptive threshold lebih lembut
thresh = cv2.adaptiveThreshold(
    blur,
    255,
    cv2.ADAPTIVE_THRESH_GAUSSIAN_C,
    cv2.THRESH_BINARY,
    21,
    8
)

# save hasil
success = cv2.imwrite(
    output_path,
    thresh
)

print("SAVE:", success)

if success:
    print("SUCCESS")
else:
    print("FAILED SAVE")