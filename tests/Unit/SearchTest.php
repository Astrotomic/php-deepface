<?php

use Astrotomic\DeepFace\DeepFace;
use PHPUnit\Framework\Assert;
use Symfony\Component\Process\Process;

it('forwards search arguments to Python', function (): void {
    $deepface = new class extends DeepFace
    {
        public Process $capturedProcess;

        protected function process(string $filepath): Process
        {
            Assert::assertSame('search.py', basename($filepath));

            return $this->capturedProcess = parent::process(__DIR__.'/../Fixtures/echo_arguments.py');
        }
    };

    $deepface->search('image.jpg', k: 3, database_type: 'sqlite', connection_details: ['path' => 'test.db']);

    $data = json_decode($deepface->capturedProcess->getOutput(), true, 512, JSON_THROW_ON_ERROR);
    Assert::assertSame('sqlite', $data['database_type']);
    Assert::assertSame(['path' => 'test.db'], $data['connection_details']);
    Assert::assertSame(3, $data['k']);
});
