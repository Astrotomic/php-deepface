<?php

use PHPUnit\Framework\Assert;

it('verifies precomputed embeddings and mixed inputs', function (): void {
    $image = $this->image('img1.jpg');
    $embedding = $this->deepface()->represent($image)[0]->embedding;
    $result = $this->deepface()->verify($embedding, $embedding);

    Assert::assertTrue($result->verified);
    Assert::assertEqualsWithDelta(0.0, $result->distance, 1e-6);
    Assert::assertNull($result->img1_path);
    Assert::assertNull($result->img1_facial_area);
    Assert::assertNull($result->jsonSerialize()['img2_facial_area']);

    $mixed = $this->deepface()->verify($image, $embedding);
    Assert::assertTrue($mixed->verified);
    Assert::assertSame($image, $mixed->img1_path);
    Assert::assertNotNull($mixed->img1_facial_area);
    Assert::assertNull($mixed->img2_path);
});
