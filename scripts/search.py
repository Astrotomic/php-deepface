import json
import sys
import math

from deepface import DeepFace

try:
    arguments = json.load(sys.stdin)
    result = DeepFace.search(**arguments, return_type="dict")
    for group in result:
        for row in group:
            if row.get("threshold") is not None and not math.isfinite(float(row["threshold"])):
                row["threshold"] = None
    print(json.dumps(result, default=str, allow_nan=False))
except ValueError as e:
    print(json.dumps({"error": str(e)}), file=sys.stderr)
