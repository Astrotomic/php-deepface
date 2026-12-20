<?php

use Astrotomic\DeepFace\Data\AnalyzeResult;
use PHPUnit\Framework\Assert;

it('preserves image groups for batch analyze', function (): void {
    $paths = [$this->image('img1.jpg'), $this->image('img2.jpg')];
    $groups = $this->deepface()->analyze($paths);

    Assert::assertCount(2, $groups);

    foreach ($groups as $index => $group) {
        Assert::assertNotEmpty($group);
        Assert::assertContainsOnlyInstancesOf(AnalyzeResult::class, $group);

        foreach ($group as $result) {
            Assert::assertSame($paths[$index], $result->img_path);
        }
    }

    Assert::assertSame([], $this->deepface()->analyze([]));
});
