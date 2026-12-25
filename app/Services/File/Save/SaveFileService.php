<?php

declare(strict_types=1);

namespace App\Services\File\Save;

use _PHPStan_93d6a19ab\Nette\NotImplementedException;
use App\Repositories\FileRepository;

final readonly class SaveFileService
{
    public function __construct(
        private FileRepository $fileRepository,
    ) {}

    public function execute(SaveFileRequestDto $dto): string
    {
        throw new NotImplementedException('Not implemented');
    }
}
