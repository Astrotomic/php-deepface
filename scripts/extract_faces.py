import sys
import json
from deepface import DeepFace

from common.images import png_data_uri

try:
    arguments = json.load(sys.stdin)
    result = DeepFace.extract_faces(**arguments)

    for item in result:
        item["face"] = png_data_uri(
            item["face"],
            normalized=arguments["normalize_face"],
            rgb=arguments["color_face"] == "rgb",
        )

    print(json.dumps(result, default=str))
except ValueError as e:
    print(json.dumps({"error": str(e)}), file=sys.stderr)
