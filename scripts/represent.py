import sys
import json
import numpy as np
from deepface import DeepFace

from common.images import png_data_uri


def display_face(face, normalization):
    if normalization == "base":
        return face * 255
    if normalization == "Facenet":
        # Standardization loses the original mean and standard deviation.
        face = np.nan_to_num(face, nan=0.0, posinf=0.0, neginf=0.0)
        span = float(face.max() - face.min())
        return (face - face.min()) * (255 / span) if span else np.zeros_like(face)
    if normalization == "Facenet2018":
        return (face + 1) * 127.5
    if normalization == "VGGFace":
        return face + np.array([93.5940, 104.7624, 129.1863])
    if normalization == "VGGFace2":
        return face + np.array([91.4953, 103.8827, 131.0912])
    if normalization == "ArcFace":
        return face * 128 + 127.5
    return face


try:
    arguments = json.load(sys.stdin)
    result = DeepFace.represent(**arguments)

    groups = result if isinstance(arguments["img_path"], list) else [result]
    for group in groups:
        for item in group:
            if "face" in item:
                item["face"] = png_data_uri(display_face(item["face"], arguments["normalization"]))

    print(json.dumps(result, default=str))
except ValueError as e:
    print(json.dumps({"error": str(e)}), file=sys.stderr)
