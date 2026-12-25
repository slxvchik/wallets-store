<?php

declare(strict_types=1);

namespace App\Services\File\Shared\Dto;

use App\Models\File;

readonly class FileResponseDto
{
    public function __construct(
        public string $id,
        public string $name,
        public string $path,
        public int $size,
        public ?int $width,
        public ?int $height,
        public string $alt,
        public ?string $title,
        public string $type,
    ) {}

    public static function fromModel(File $file): self
    {
        return new self(
            id: $file->id,
            name: $file->name,
            path: $file->path,
            size: $file->size,
            width: $file->width,
            height: $file->height,
            alt: $file->alt,
            title: $file->title,
            type: $file->type,
        );
    }
}
