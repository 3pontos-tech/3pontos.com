<?php

declare(strict_types=1);

namespace TresPontosTech\Services\Data;

/**
 * An area of the catalog, such as marketing or HR, that groups services.
 */
final readonly class AreaData
{
    public function __construct(
        public string $id,
        /** Order in the catalog, as shown on the page: 01, 02... */
        public string $number,
        public string $name,
        /** Short name used on tabs, chips and cards. */
        public string $shortName,
        /** One line on the hero cards. */
        public string $summary,
        /** Paragraph above the list of services. */
        public string $intro,
        /** Glow color on the cards, as a CSS color. */
        public string $color,
    ) {}
}
