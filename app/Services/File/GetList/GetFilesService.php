<?php

namespace App\Services\File\GetList;

use _PHPStan_93d6a19ab\Nette\NotImplementedException;
use App\Repositories\FileRepository;
use App\Services\File\Shared\Dto\FileResponseDto;

final readonly class GetFilesService
{
    public function __construct(
        private FileRepository $fileRepository,
    ) {}

    /**
     * @param string[] $ids
     * @return FileResponseDto[]
     */
    public function execute(array $ids): array
    {
        throw new NotImplementedException("Not implemented");

        $files = $this->fileRepository->getList($ids);
        $result = [];

        foreach ($files as $file) {
//            $result[] = new FileResponseDto();
        }

        return $result;
    }
}
