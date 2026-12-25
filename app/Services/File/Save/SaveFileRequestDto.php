<?php

declare(strict_types=1);

namespace App\Services\File\Save;

readonly class SaveFileRequestDto
{
    public function __construct(
        public ?string $id,
        public string $name,
        public string $type,
        public string $tmpName,
        public int $size,
        public ?int $width,
        public ?int $height,
        public string $alt,
        public ?string $title,
    ) {}
}
