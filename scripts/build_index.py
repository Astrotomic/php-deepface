import json
import sys

from deepface import DeepFace

try:
    arguments = json.load(sys.stdin)
    DeepFace.build_index(**arguments)
    print(json.dumps(True, default=str, allow_nan=False))
except ValueError as e:
    print(json.dumps({"error": str(e)}), file=sys.stderr)
