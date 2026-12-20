<?php

use Astrotomic\DeepFace\Data\RepresentResult;
use PHPUnit\Framework\Assert;

it('preserves image groups for batch represent', function (): void {
    $paths = [$this->image('img1.jpg'), $this->image('img2.jpg')];
    $groups = $this->deepface()->represent($paths, return_face: true);

    Assert::assertCount(2, $groups);

    foreach ($groups as $index => $group) {
        Assert::assertNotEmpty($group);
        Assert::assertContainsOnlyInstancesOf(RepresentResult::class, $group);

        foreach ($group as $result) {
            Assert::assertSame($paths[$index], $result->img_path);
            Assert::assertStringStartsWith('data:image/png;base64,', $result->face);
        }
    }

    Assert::assertSame([], $this->deepface()->represent([]));
});
