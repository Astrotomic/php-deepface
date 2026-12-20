import json
import sys

from deepface import DeepFace

DeepFace.stream(**json.load(sys.stdin))
