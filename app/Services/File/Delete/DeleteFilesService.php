<?php

namespace App\Services\File\Delete;

use App\Repositories\FileRepository;

final readonly class DeleteFilesService
{
    public function __construct(
        private FileRepository $fileRepository,
    ) {}

    /**
     *  The non-existent file id will be skipped
     */
    public function execute(array $ids): void
    {
        $this->fileRepository->delete($ids);
    }
}
