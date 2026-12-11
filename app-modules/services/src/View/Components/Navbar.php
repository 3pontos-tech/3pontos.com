<?php

declare(strict_types=1);

namespace TresPontosTech\Services\View\Components;

use Filament\Facades\Filament;
use Filament\Navigation\NavigationItem;
use Filament\Support\Assets\Font;
use Filament\Support\Facades\FilamentAsset;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use TresPontosTech\Services\Data\NavbarLinkData;

/**
 * The navbar of the home page (the top bar of the guest Filament panel), rebuilt for the services page,
 * which is not a Filament page: same links, look and behaviour, without loading the panel's theme.
 */
final class Navbar extends Component
{
    public const string GITHUB_URL = 'https://github.com/3pontos-tech';

    public function render(): View
    {
        return view('services::components.navbar', [
            'links' => $this->links(),
            'githubUrl' => self::GITHUB_URL,
            'fontUrl' => $this->fontUrl(),
        ]);
    }

    /**
     * Stylesheet of Inter, the panel's font, published by Filament with the other panel assets.
     */
    private function fontUrl(): ?string
    {
        $inter = collect(FilamentAsset::getFonts(['filament/filament']))
            ->first(fn (Font $font): bool => $font->getId() === 'inter');

        return $inter?->getStyle()->getHref();
    }

    /**
     * @return list<NavbarLinkData>
     */
    private function links(): array
    {
        return collect(Filament::getPanel('guest')->getNavigationItems())
            ->filter(fn (NavigationItem $item): bool => $item->isVisible() && filled($item->getUrl()))
            ->sortBy(fn (NavigationItem $item): int => $item->getSort())
            ->map(function (NavigationItem $item): NavbarLinkData {
                $url = (string) $item->getUrl();

                return new NavbarLinkData(
                    label: $item->getLabel(),
                    // the home page links to its own sections (#hero, #community...): from here they lead back to it
                    url: str_starts_with($url, '#') ? '/'.$url : $url,
                    active: $item->isActive() || $this->isCurrentPage($url),
                    opensInNewTab: $item->shouldOpenUrlInNewTab(),
                );
            })
            ->values()
            ->all();
    }

    /**
     * The panel only knows its own pages as active: here a link is current when it leads to this page or to a page
     * below it, as the services link on /servicos/{slug}.
     */
    private function isCurrentPage(string $url): bool
    {
        $currentPath = '/'.mb_ltrim(request()->path(), '/');

        if ($url === $currentPath) {
            return true;
        }

        return $url !== '/' && str_starts_with($url, '/') && str_starts_with($currentPath, mb_rtrim($url, '/').'/');
    }
}
