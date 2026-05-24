from paddleocr import PaddleOCR
import sys
import json
import os
import logging

# matikan log paddle
os.environ["FLAGS_logtostderr"] = "0"
os.environ["GLOG_minloglevel"] = "3"

logging.disable(logging.CRITICAL)

# path gambar
image_path = sys.argv[1]

# OCR
ocr = PaddleOCR(
    use_textline_orientation=True,
    lang='en'
)

# proses OCR
result = ocr.predict(image_path)

lines = []

# parsing hasil OCR
for page in result:

    rec_texts = page['rec_texts']
    rec_scores = page['rec_scores']

    for text, score in zip(rec_texts, rec_scores):

        lines.append({
            "text": text,
            "score": float(score)
        })

# output JSON bersih
print(
    json.dumps(
        lines,
        ensure_ascii=False
    )
)