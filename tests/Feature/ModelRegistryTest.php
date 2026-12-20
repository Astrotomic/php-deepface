<?php

use Astrotomic\DeepFace\Enums\Detector;
use Astrotomic\DeepFace\Enums\FaceRecognitionModel;
use PHPUnit\Framework\Assert;
use Symfony\Component\Process\Process;

it('exposes the upstream model and detector identifiers', function (): void {
    $process = new Process([
        'python3',
        '-c',
        'import json; from deepface.modules.modeling import AVAILABLE_MODELS; print(json.dumps({key: list(AVAILABLE_MODELS[key]) for key in ("facial_recognition", "face_detector")}))',
    ]);
    $process->setTimeout(120);
    $process->mustRun();

    $lines = explode("\n", trim($process->getOutput()));
    $models = json_decode(end($lines), true, 512, JSON_THROW_ON_ERROR);

    Assert::assertEqualsCanonicalizing(
        $models['facial_recognition'],
        array_column(FaceRecognitionModel::cases(), 'value'),
    );

    Assert::assertEqualsCanonicalizing(
        [...$models['face_detector'], 'skip', 'yolov8'],
        array_column(Detector::cases(), 'value'),
    );
});
