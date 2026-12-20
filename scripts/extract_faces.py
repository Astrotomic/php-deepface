import sys;
import json;
import base64;
import cv2;
import numpy as np;
from deepface import DeepFace;

try:
    result = DeepFace.extract_faces(
        img_path = "{{img_path}}",
        detector_backend = "{{detector_backend}}",
        enforce_detection = {{enforce_detection}},
        align = {{align}},
        expand_percentage = {{expand_percentage}},
        grayscale = {{grayscale}},
        color_face = "{{color_face}}",
        normalize_face = {{normalize_face}},
        anti_spoofing = {{anti_spoofing}},
    );

    for item in result:
        face = item["face"]

        if {{normalize_face}}:
            face = np.rint(face * 255)

        face = np.clip(face, 0, 255).astype(np.uint8)

        if face.ndim == 3 and "{{color_face}}" == "rgb":
            face = cv2.cvtColor(face, cv2.COLOR_RGB2BGR)

        success, encoded = cv2.imencode(".png", face)
        if not success:
            raise ValueError("Failed to encode extracted face as PNG")

        item["face"] = "data:image/png;base64," + base64.b64encode(encoded).decode("ascii")

    print(json.dumps(result, default=str))
except ValueError as e:
    print(json.dumps({"error": str(e)}), file=sys.stderr)
