<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\File;

interface FileRepository
{
    /**
     * @param  string[]  $ids
     * @return File[]
     */
    public function getList(array $ids): array;

    /**
     * @return string $id
     */
    public function save(File $file): string;

    /**
     * @param  string[]  $id
     */
    public function delete(array $ids): void;
}
