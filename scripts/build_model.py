import json
import sys

from deepface import DeepFace

DeepFace.build_model(**json.load(sys.stdin))
print(json.dumps(True))
