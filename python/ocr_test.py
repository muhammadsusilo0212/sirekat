from paddleocr import PaddleOCR
from pprint import pprint

ocr = PaddleOCR(
    use_textline_orientation=True,
    lang="en"
)

image_path = "../public/test.jpg"

result = ocr.predict(image_path)

print("\n================ HASIL OCR ================\n")

for page in result:
    print("KEYS:")
    print(page.keys())

    print("\nDATA:")
    pprint(page)

print("\n=============== SELESAI ===============")