import sys;
import json;
from deepface import DeepFace;

{{png_data_uri}}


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
    result = DeepFace.represent(
        img_path = "{{img_path}}",
        model_name = "{{model_name}}",
        enforce_detection = {{enforce_detection}},
        detector_backend = "{{detector_backend}}",
        align = {{align}},
        expand_percentage = {{expand_percentage}},
        normalization = "{{normalization}}",
        anti_spoofing = {{anti_spoofing}},
        max_faces = {{max_faces}},
        l2_normalize = {{l2_normalize}},
        minmax_normalize = {{minmax_normalize}},
        return_face = {{return_face}},
    );

    for item in result:
        if "face" in item:
            item["face"] = png_data_uri(display_face(item["face"], "{{normalization}}"))

    print(json.dumps(result, default=str))
except ValueError as e:
    print(json.dumps({"error": str(e)}), file=sys.stderr)

