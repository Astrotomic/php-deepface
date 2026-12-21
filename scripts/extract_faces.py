import sys
import json
from deepface import DeepFace

from common.images import png_data_uri

try:
    arguments = json.load(sys.stdin)
    result = DeepFace.extract_faces(**arguments)

    groups = result if isinstance(arguments["img_path"], list) else [result]
    for group in groups:
        for item in group:
            item["face"] = png_data_uri(
                item["face"],
                normalized=arguments["normalize_face"],
                rgb=arguments["color_face"] == "rgb",
            )

    print(json.dumps(result, default=str))
except ValueError as e:
    print(json.dumps({"error": str(e)}), file=sys.stderr)
