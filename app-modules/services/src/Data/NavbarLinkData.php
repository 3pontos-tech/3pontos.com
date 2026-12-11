<?php

declare(strict_types=1);

namespace TresPontosTech\Services\Data;

/**
 * A link of the main site navbar.
 */
final readonly class NavbarLinkData
{
    public function __construct(
        public string $label,
        public string $url,
        public bool $active,
        public bool $opensInNewTab,
    ) {}
}
