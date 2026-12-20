import sys;
import json;
import math;
from deepface import DeepFace;

try:
    result = DeepFace.find(
        img_path = "{{img_path}}",
        db_path = "{{db_path}}",
        model_name = "{{model_name}}",
        distance_metric = "{{distance_metric}}",
        enforce_detection = {{enforce_detection}},
        detector_backend = "{{detector_backend}}",
        align = {{align}},
        expand_percentage = {{expand_percentage}},
        threshold = {{threshold}},
        normalization = "{{normalization}}",
        silent = {{silent}},
        refresh_database = {{refresh_database}},
        anti_spoofing = {{anti_spoofing}},
        similarity_search = {{similarity_search}},
        k = {{k}},
        datastore_format = "{{datastore_format}}",
        return_type = "dict",
    );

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
