<?php

declare(strict_types=1);

namespace TresPontosTech\Services\Data;

final readonly class FaqEntryData
{
    public function __construct(
        public string $question,
        public string $answer,
    ) {}
}
