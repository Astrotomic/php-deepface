import sys;
import json;
import inspect;
from deepface import DeepFace;

try:
    parameters = inspect.signature(DeepFace.find).parameters
    options = (
        {"return_type": "dict" if {{batched}} else "pandas"}
        if "return_type" in parameters
        else {"batched": {{batched}}}
    )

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
        **options,
    );

    matches = []
    for group in result:
        rows = group.to_dict(orient="records") if hasattr(group, "to_dict") else group
        for row in rows:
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
                "threshold": float(row["threshold"]),
                "confidence": float(row["confidence"]) if row.get("confidence") is not None else None,
                "hash": str(row["hash"]),
            })

    print(json.dumps(matches))
except ValueError as e:
    print(json.dumps({"error": str(e)}), file=sys.stderr)
