<?php

declare(strict_types=1);

namespace TresPontosTech\Services\Data;

/**
 * A service of the catalog, with its own page at /servicos/{slug}.
 */
final readonly class ServiceData
{
    /**
     * @param  list<IncludedItemData>  $included
     */
    public function __construct(
        public string $slug,
        /** The AreaData id the service belongs to. */
        public string $areaId,
        /** Code in the product matrix, such as M01 or RH06. */
        public string $code,
        public string $title,
        /** One line on the list and the cards; also the meta description of its page. */
        public string $summary,
        public string $description,
        /** How the service is contracted ("Modelo de contratação"). */
        public string $engagementModel,
        /** Who the service is for ("Para quem"). */
        public string $audience,
        /** What the client gets ("Você recebe"). */
        public string $deliverable,
        /** Headline above what is included. */
        public string $goal,
        /** Glow color on the cards, as a CSS color. */
        public string $color,
        public array $included,
    ) {}
}
