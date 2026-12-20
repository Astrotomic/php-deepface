import base64
import cv2
import numpy as np


def png_data_uri(face, normalized=False, rgb=False):
    if normalized:
        face = face * 255

    face = np.clip(np.rint(face), 0, 255).astype(np.uint8)

    if face.ndim == 3 and rgb:
        face = cv2.cvtColor(face, cv2.COLOR_RGB2BGR)

    success, encoded = cv2.imencode(".png", face)
    if not success:
        raise ValueError("Failed to encode face as PNG")

    return "data:image/png;base64," + base64.b64encode(encoded).decode("ascii")
