<?php

use Astrotomic\DeepFace\Data\AnalyzeResult;
use Astrotomic\DeepFace\Data\ExtractFaceResult;
use Astrotomic\DeepFace\Data\FindResult;
use Astrotomic\DeepFace\Data\RepresentResult;
use Astrotomic\DeepFace\Enums\ColorFace;
use Astrotomic\DeepFace\Enums\Emotion;
use Astrotomic\DeepFace\Enums\Gender;
use Astrotomic\DeepFace\Enums\Normalization;
use Astrotomic\DeepFace\Enums\Race;
use PHPUnit\Framework\Assert;
use Symfony\Component\Process\Process;

it('version', function (): void {
    $version = $this->deepface()->version();

    $expected = new Process(['python3', '-c', 'from importlib.metadata import version; print(version("deepface"))']);
    $expected->mustRun();

    Assert::assertSame(trim($expected->getOutput()), $version);
    Assert::assertTrue(version_compare($version, '0.0.105', '>='));

    $matrixVersion = getenv('DEEPFACE_VERSION');

    if ($matrixVersion !== false && $matrixVersion !== 'latest') {
        Assert::assertSame($matrixVersion, $version);
    }
});

describe('verify', function (): void {
    it('verify: img1', function (): void {
        $img1 = $this->image('img1.jpg');
        $img2 = $this->image('img2.jpg');
        $result = $this->deepface()->verify($img1, $img2);

        Assert::assertTrue($result->verified);
        Assert::assertIsFloat($result->confidence);
        Assert::assertSame($result->confidence, $result->jsonSerialize()['confidence']);
        Assert::assertSame($result->threshold, $result->jsonSerialize()['threshold']);
        Assert::assertSame($img1, $result->img1_path);
        Assert::assertSame(339, $result->img1_facial_area->x);
        Assert::assertSame(218, $result->img1_facial_area->y);
        Assert::assertSame(768, $result->img1_facial_area->w);
        Assert::assertSame(768, $result->img1_facial_area->h);
        Assert::assertSame($img2, $result->img2_path);
        Assert::assertSame(524, $result->img2_facial_area->x);
        Assert::assertSame(201, $result->img2_facial_area->y);
        Assert::assertSame(491, $result->img2_facial_area->w);
        Assert::assertSame(491, $result->img2_facial_area->h);
    });

    it('expands both facial areas by the requested percentage', function (): void {
        $img1 = $this->image('img1.jpg');
        $img2 = $this->image('img2.jpg');
        $baseline = $this->deepface()->verify($img1, $img2, align: false, expand_percentage: 0);
        $expanded = $this->deepface()->verify($img1, $img2, align: false, expand_percentage: 20);

        foreach ([
            [$img1, $baseline->img1_facial_area, $expanded->img1_facial_area],
            [$img2, $baseline->img2_facial_area, $expanded->img2_facial_area],
        ] as [$image, $before, $after]) {
            [$imageWidth, $imageHeight] = getimagesize($image);
            $extraWidth = (int) ($before->w * 20 / 100);
            $extraHeight = (int) ($before->h * 20 / 100);
            $expectedX = max(0, $before->x - intdiv($extraWidth, 2));
            $expectedY = max(0, $before->y - intdiv($extraHeight, 2));

            Assert::assertGreaterThan($before->w, $after->w);
            Assert::assertGreaterThan($before->h, $after->h);
            Assert::assertSame($expectedX, $after->x);
            Assert::assertSame($expectedY, $after->y);
            Assert::assertSame(min($imageWidth - $expectedX, $before->w + $extraWidth), $after->w);
            Assert::assertSame(min($imageHeight - $expectedY, $before->h + $extraHeight), $after->h);
        }
    });

    it('respects fractional verification thresholds', function (): void {
        $img1 = $this->image('img1.jpg');
        $img2 = $this->image('img2.jpg');
        $baseline = $this->deepface()->verify($img1, $img2, threshold: null);

        Assert::assertGreaterThan(0.0, $baseline->distance);
        Assert::assertLessThan(1.0, $baseline->distance);
        Assert::assertSame($baseline->distance <= $baseline->threshold, $baseline->verified);

        $lowerThreshold = $baseline->distance / 2;
        $upperThreshold = ($baseline->distance + 1.0) / 2;
        $rejected = $this->deepface()->verify($img1, $img2, threshold: $lowerThreshold);
        $accepted = $this->deepface()->verify($img1, $img2, threshold: $upperThreshold);

        Assert::assertEqualsWithDelta($lowerThreshold, $rejected->threshold, 1e-12);
        Assert::assertEqualsWithDelta($upperThreshold, $accepted->threshold, 1e-12);
        Assert::assertSame($rejected->threshold, $rejected->jsonSerialize()['threshold']);
        Assert::assertSame($accepted->threshold, $accepted->jsonSerialize()['threshold']);
        Assert::assertGreaterThan($rejected->threshold, $rejected->distance);
        Assert::assertLessThan($accepted->threshold, $accepted->distance);
        Assert::assertFalse($rejected->verified);
        Assert::assertTrue($accepted->verified);
    });
});

describe('analyze', function (): void {
    it('analyzes: img1', function (): void {
        $img = $this->image('img1.jpg');
        $results = $this->deepface()->analyze($img);

        Assert::assertCount(1, $results);
        Assert::assertContainsOnlyInstancesOf(AnalyzeResult::class, $results);

        $result = $results[0];

        Assert::assertSame($img, $result->img_path);
        Assert::assertSame(339, $result->facial_area->x);
        Assert::assertSame(218, $result->facial_area->y);
        Assert::assertSame(768, $result->facial_area->w);
        Assert::assertSame(768, $result->facial_area->h);
        Assert::assertSame(Emotion::HAPPY, $result->dominant_emotion);
        Assert::assertSame(Gender::WOMAN, $result->dominant_gender);
        Assert::assertSame(Race::LATINO_HISPANIC, $result->dominant_race);
        Assert::assertIsFloat($result->face_confidence);
        Assert::assertGreaterThanOrEqual(0.0, $result->face_confidence);
        Assert::assertLessThanOrEqual(1.0, $result->face_confidence);
        Assert::assertSame($result->face_confidence, $result->jsonSerialize()['face_confidence']);
    });
});

describe('extractFaces', function (): void {
    it('extractFaces: img1', function (): void {
        $img = $this->image('img1.jpg');
        $results = $this->deepface()->extractFaces($img);

        Assert::assertCount(1, $results);
        Assert::assertContainsOnlyInstancesOf(ExtractFaceResult::class, $results);

        $result = $results[0];

        Assert::assertSame($img, $result->img_path);
        Assert::assertNull($result->is_real);
        Assert::assertNull($result->antispoof_score);
        Assert::assertNull($result->jsonSerialize()['is_real']);
        Assert::assertNull($result->jsonSerialize()['antispoof_score']);
        Assert::assertSame(339, $result->facial_area->x);
        Assert::assertSame(218, $result->facial_area->y);
        Assert::assertSame(768, $result->facial_area->w);
        Assert::assertSame(768, $result->facial_area->h);
    });

    it('accepts image paths containing quotes and Unicode', function (): void {
        $directory = sys_get_temp_dir().DIRECTORY_SEPARATOR.'deepface-'.bin2hex(random_bytes(8));
        mkdir($directory);
        $image = $directory.DIRECTORY_SEPARATOR."face 'quoted' ä.jpg";

        try {
            copy($this->image('img1.jpg'), $image);
            $result = $this->deepface()->extractFaces($image)[0];

            Assert::assertSame(realpath($image), $result->img_path);
            Assert::assertStringStartsWith('data:image/png;base64,', $result->face);
        } finally {
            if (is_file($image)) {
                unlink($image);
            }

            rmdir($directory);
        }
    });

    it('accepts double quotes and literal backslashes in Unix image paths', function (): void {
        if (DIRECTORY_SEPARATOR !== '/') {
            $this->markTestSkipped('These filename characters are not supported on Windows.');
        }

        $directory = sys_get_temp_dir().DIRECTORY_SEPARATOR.'deepface-'.bin2hex(random_bytes(8));
        mkdir($directory);
        $image = $directory.DIRECTORY_SEPARATOR.'face "quoted" \\ literal.jpg';

        try {
            copy($this->image('img1.jpg'), $image);
            $result = $this->deepface()->extractFaces($image)[0];

            Assert::assertSame(realpath($image), $result->img_path);
            Assert::assertStringStartsWith('data:image/png;base64,', $result->face);
        } finally {
            if (is_file($image)) {
                unlink($image);
            }

            rmdir($directory);
        }
    });

    it('returns anti-spoofing results when enabled', function (): void {
        $results = $this->deepface()->extractFaces($this->image('img1.jpg'), anti_spoofing: true);

        Assert::assertCount(1, $results);
        $result = $results[0];

        Assert::assertIsBool($result->is_real);
        Assert::assertIsFloat($result->antispoof_score);
        Assert::assertGreaterThanOrEqual(0.0, $result->antispoof_score);
        Assert::assertLessThanOrEqual(1.0, $result->antispoof_score);
        Assert::assertSame($result->is_real, $result->jsonSerialize()['is_real']);
        Assert::assertSame($result->antispoof_score, $result->jsonSerialize()['antispoof_score']);
    });

    it('returns a lossless PNG data URI', function (ColorFace $color, bool $normalize, bool $grayscale): void {
        $img = $this->image('img1.jpg');
        $result = $this->deepface()->extractFaces(
            $img,
            align: false,
            grayscale: $grayscale,
            color_face: $color,
            normalize_face: $normalize,
        )[0];

        $prefix = 'data:image/png;base64,';
        Assert::assertStringStartsWith($prefix, $result->face);
        $binary = base64_decode(substr($result->face, strlen($prefix)), strict: true);
        Assert::assertIsString($binary);
        Assert::assertStringStartsWith("\x89PNG\r\n\x1a\n", $binary);
        Assert::assertSame($result->face, $result->jsonSerialize()['face']);

        $info = getimagesizefromstring($binary);
        Assert::assertIsArray($info);
        Assert::assertSame(IMAGETYPE_PNG, $info[2]);
        Assert::assertGreaterThan(0, $info[0]);
        Assert::assertGreaterThan(0, $info[1]);
        Assert::assertSame(8, ord($binary[24]));
        Assert::assertSame($grayscale || $color === ColorFace::GRAY ? 0 : 2, ord($binary[25]));
    })->with([
        'normalized RGB' => [ColorFace::RGB, true, false],
        'unnormalized BGR' => [ColorFace::BGR, false, false],
        'normalized gray' => [ColorFace::GRAY, true, false],
        'legacy grayscale' => [ColorFace::RGB, false, true],
    ]);
});

describe('find', function (): void {
    it('returns matches for every source face', function (): void {
        $directory = sys_get_temp_dir().DIRECTORY_SEPARATOR.'deepface-'.bin2hex(random_bytes(8));
        mkdir($directory);
        $gallery = $directory.DIRECTORY_SEPARATOR.'gallery';
        mkdir($gallery);
        $source = $directory.DIRECTORY_SEPARATOR.'source.jpg';
        $identity = $gallery.DIRECTORY_SEPARATOR.'identity.jpg';

        try {
            copy($this->image('img1.jpg'), $identity);
            $process = new Process(['python3', '-c', <<<'PYTHON'
import cv2
import numpy as np
import sys

image = cv2.imread(sys.argv[1])
image = cv2.resize(image, None, fx=0.5, fy=0.5)
assert cv2.imwrite(sys.argv[2], np.concatenate([image, image], axis=1))
PYTHON, $identity, $source]);
            $process->mustRun();

            $matches = $this->deepface()->find($source, $gallery, align: false, threshold: 1.0, k: 1, datastore_format: 'npz');

            Assert::assertCount(2, $matches);
            Assert::assertContainsOnlyInstancesOf(FindResult::class, $matches);
            Assert::assertNotSame($matches[0]->source_facial_area->x, $matches[1]->source_facial_area->x);

            foreach ($matches as $match) {
                Assert::assertSame($source, $match->source_img_path);
                Assert::assertSame($identity, $match->identity_img_path);
                Assert::assertLessThanOrEqual(1.0, $match->distance);
                Assert::assertNotNull($match->target_facial_area);
                Assert::assertGreaterThan(0, $match->target_facial_area->w);
                Assert::assertGreaterThan(0, $match->target_facial_area->h);
                Assert::assertSame(1.0, $match->threshold);
                Assert::assertNotNull($match->hash);
                Assert::assertNotSame('', $match->hash);

                Assert::assertIsFloat($match->confidence);

                $serialized = $match->jsonSerialize();
                Assert::assertSame($match->target_facial_area->jsonSerialize(), $serialized['target_facial_area']);
                Assert::assertSame($match->threshold, $serialized['threshold']);
                Assert::assertSame($match->confidence, $serialized['confidence']);
                Assert::assertSame($match->hash, $serialized['hash']);
            }

            Assert::assertSame([], $this->deepface()->find($source, $gallery, align: false, threshold: -1.0));
            Assert::assertCount(2, $this->deepface()->find($source, $gallery, align: false, threshold: -1.0, similarity_search: true, k: 1));
        } finally {
            foreach (glob($gallery.DIRECTORY_SEPARATOR.'*') as $file) {
                unlink($file);
            }

            rmdir($gallery);
            if (is_file($source)) {
                unlink($source);
            }

            rmdir($directory);
        }
    });
});

describe('represent', function (): void {
    it('represent: img1', function (): void {
        $img = $this->image('img1.jpg');
        $results = $this->deepface()->represent($img);

        Assert::assertCount(1, $results);
        Assert::assertContainsOnlyInstancesOf(RepresentResult::class, $results);

        $result = $results[0];

        Assert::assertSame($img, $result->img_path);
        Assert::assertSame(339, $result->facial_area->x);
        Assert::assertSame(218, $result->facial_area->y);
        Assert::assertSame(768, $result->facial_area->w);
        Assert::assertSame(768, $result->facial_area->h);
        Assert::assertCount(4096, $result->embedding);
        Assert::assertIsFloat($result->face_confidence);
        Assert::assertNull($result->face);
        Assert::assertSame($result->face_confidence, $result->jsonSerialize()['face_confidence']);
        Assert::assertNull($result->jsonSerialize()['face']);
    });

    it('returns a model-sized PNG data URI', function (Normalization $normalization): void {
        $result = $this->deepface()->represent(
            $this->image('img1.jpg'),
            normalization: $normalization,
            return_face: true,
        )[0];

        $prefix = 'data:image/png;base64,';
        Assert::assertStringStartsWith($prefix, $result->face);
        $binary = base64_decode(substr($result->face, strlen($prefix)), strict: true);
        Assert::assertIsString($binary);
        $info = getimagesizefromstring($binary);
        Assert::assertIsArray($info);
        Assert::assertSame(224, $info[0]);
        Assert::assertSame(224, $info[1]);
        Assert::assertSame(IMAGETYPE_PNG, $info[2]);
        Assert::assertSame($result->face, $result->jsonSerialize()['face']);
    })->with(Normalization::cases());

    it('normalizes embeddings', function (): void {
        $img = $this->image('img1.jpg');
        $l2 = $this->deepface()->represent($img, l2_normalize: true)[0];
        $minmax = $this->deepface()->represent($img, minmax_normalize: true)[0];

        Assert::assertEqualsWithDelta(1.0, sqrt(array_sum(array_map(
            fn (float $value): float => $value ** 2,
            $l2->embedding,
        ))), 1e-6);
        Assert::assertGreaterThanOrEqual(0.0, min($minmax->embedding));
        Assert::assertLessThanOrEqual(1.0, max($minmax->embedding));
    });
});
