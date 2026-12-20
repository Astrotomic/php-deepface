import json
import sys

from deepface import DeepFace

try:
    arguments = json.load(sys.stdin)
    result = DeepFace.identify(**arguments)
    print(json.dumps(result, default=str, allow_nan=False))
except ValueError as e:
    print(json.dumps({"error": str(e)}), file=sys.stderr)
