<?php

use Astrotomic\DeepFace\Data\FacialArea;
use PHPUnit\Framework\Assert;

it('serializes facial landmarks', function (): void {
    $area = new FacialArea(
        x: 10,
        y: 20,
        w: 100,
        h: 120,
        left_eye: [30, 50],
        right_eye: [80, 50],
        nose: [55, 75],
        mouth_left: [40, 100],
        mouth_right: [70, 100],
    );

    $expected = [
        'x' => 10,
        'y' => 20,
        'w' => 100,
        'h' => 120,
        'left_eye' => [30, 50],
        'right_eye' => [80, 50],
        'nose' => [55, 75],
        'mouth_left' => [40, 100],
        'mouth_right' => [70, 100],
    ];

    Assert::assertSame($expected, $area->jsonSerialize());
    Assert::assertSame($expected, json_decode(json_encode($area, JSON_THROW_ON_ERROR), true, flags: JSON_THROW_ON_ERROR));
});

it('preserves absent and scalar landmarks', function (): void {
    $area = new FacialArea(x: 0, y: 0, w: 100, h: 100, left_eye: 0);

    Assert::assertSame([
        'x' => 0,
        'y' => 0,
        'w' => 100,
        'h' => 100,
        'left_eye' => 0,
        'right_eye' => null,
        'nose' => null,
        'mouth_left' => null,
        'mouth_right' => null,
    ], $area->jsonSerialize());
});
