<?php

use Astrotomic\DeepFace\DeepFace;
use PHPUnit\Framework\Assert;
use Symfony\Component\Process\Process;

it('forwards register arguments to Python', function (): void {
    $deepface = new class extends DeepFace
    {
        public Process $capturedProcess;

        protected function process(string $filepath): Process
        {
            Assert::assertSame('register.py', basename($filepath));

            return $this->capturedProcess = parent::process(__DIR__.'/../Fixtures/echo_arguments.py');
        }
    };

    $deepface->register(['a.jpg', 'b.jpg'], img_name: 'example', database_type: 'sqlite', connection_details: ['path' => 'test.db']);

    $data = json_decode($deepface->capturedProcess->getOutput(), true, 512, JSON_THROW_ON_ERROR);
    Assert::assertSame('sqlite', $data['database_type']);
    Assert::assertSame(['path' => 'test.db'], $data['connection_details']);
    Assert::assertSame(['a.jpg', 'b.jpg'], $data['img']);
});
