<?php

namespace Astrotomic\DeepFace\Data;

use JsonSerializable;

class FacialArea implements JsonSerializable
{
    /**
     * @param  int|array{int, int}|null  $left_eye
     * @param  int|array{int, int}|null  $right_eye
     * @param  int|array{int, int}|null  $nose
     * @param  int|array{int, int}|null  $mouth_left
     * @param  int|array{int, int}|null  $mouth_right
     */
    public function __construct(
        public readonly int $x,
        public readonly int $y,
        public readonly int $w,
        public readonly int $h,
        public readonly int|array|null $left_eye = null,
        public readonly int|array|null $right_eye = null,
        public readonly int|array|null $nose = null,
        public readonly int|array|null $mouth_left = null,
        public readonly int|array|null $mouth_right = null,
    ) {}

    public function jsonSerialize(): array
    {
        return [
            'x' => $this->x,
            'y' => $this->y,
            'w' => $this->w,
            'h' => $this->h,
            'left_eye' => $this->left_eye,
            'right_eye' => $this->right_eye,
            'nose' => $this->nose,
            'mouth_left' => $this->mouth_left,
            'mouth_right' => $this->mouth_right,
        ];
    }
}
