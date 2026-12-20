<?php

use Astrotomic\DeepFace\Enums\Detector;
use PHPUnit\Framework\Assert;

it('builds a face detector using its task', function (): void {
    Assert::assertTrue($this->deepface()->buildModel(Detector::OPENCV));
    Assert::assertTrue($this->deepface()->buildModel('opencv', task: 'face_detector'));
});
