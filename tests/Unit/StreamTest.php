<?php

use Astrotomic\DeepFace\DeepFace;
use PHPUnit\Framework\Assert;
use Symfony\Component\Process\Process;

it('passes streaming options to the Python process', function (): void {
    $deepface = new class extends DeepFace
    {
        public Process $streamProcess;

        protected function process(string $filepath): Process
        {
            Assert::assertSame('stream.py', basename($filepath));

            return $this->streamProcess = parent::process(__DIR__.'/../Fixtures/echo_arguments.py');
        }
    };

    $deepface->stream(source: 'video.mp4', output_path: 'output.mp4', enable_face_analysis: false);

    $data = json_decode($deepface->streamProcess->getOutput(), true, 512, JSON_THROW_ON_ERROR);
    Assert::assertSame('video.mp4', $data['source']);
    Assert::assertSame('output.mp4', $data['output_path']);
    Assert::assertFalse($data['enable_face_analysis']);
    Assert::assertNull($deepface->streamProcess->getIdleTimeout());
});
