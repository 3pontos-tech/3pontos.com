<?php

declare(strict_types=1);

namespace TresPontosTech\Services\Data;

/**
 * A step of how an engagement works, from the first conversation to the delivery.
 */
final readonly class StepData
{
    /**
     * @param  list<string>  $items
     */
    public function __construct(
        /** Order of the step, as shown on the page: 01, 02... */
        public string $number,
        public string $title,
        /** How long the step takes; null when it depends on the scope. */
        public ?string $duration,
        public string $description,
        /** What the client gets at the end of the step ("Você recebe"). */
        public string $outcome,
        /** What happens in the step. */
        public array $items,
    ) {}
}
