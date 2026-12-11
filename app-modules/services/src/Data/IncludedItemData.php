<?php

declare(strict_types=1);

namespace TresPontosTech\Services\Data;

/**
 * Something a service includes.
 */
final readonly class IncludedItemData
{
    public function __construct(
        public string $title,
        public string $description,
    ) {}
}
