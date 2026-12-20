import sys
import json
import math
from deepface import DeepFace

try:
    arguments = json.load(sys.stdin)
    result = DeepFace.find(**arguments, return_type="dict")

    matches = []
    for group in result:
        for row in group:
            matches.append({
                "identity": str(row["identity"]),
                "source_x": int(row["source_x"]),
                "source_y": int(row["source_y"]),
                "source_w": int(row["source_w"]),
                "source_h": int(row["source_h"]),
                "distance": float(row["distance"]),
                "target_x": int(row["target_x"]),
                "target_y": int(row["target_y"]),
                "target_w": int(row["target_w"]),
                "target_h": int(row["target_h"]),
                "threshold": float(row["threshold"]) if math.isfinite(float(row["threshold"])) else None,
                "confidence": float(row["confidence"]),
                "hash": str(row["hash"]),
            })

    print(json.dumps(matches, allow_nan=False))
except ValueError as e:
    print(json.dumps({"error": str(e)}), file=sys.stderr)
