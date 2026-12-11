<?php

declare(strict_types=1);

namespace TresPontosTech\Services\Http\Controllers;

use Illuminate\Contracts\View\View;
use TresPontosTech\Services\Catalog;

class ServiceController
{
    private const string TITLE_SUFFIX = ' | 3 Pontos';

    private const string INDEX_TITLE = 'Serviços'.self::TITLE_SUFFIX;

    private const string INDEX_DESCRIPTION = 'IA, Marketing, licitações, gestão, RH e apps em um só ecossistema. Escolha uma área e veja o que está incluso em cada serviço.';

    public function index(): View
    {
        return $this->page(
            title: self::INDEX_TITLE,
            description: self::INDEX_DESCRIPTION,
            canonicalUrl: route('services.index'),
        );
    }

    public function show(string $slug): View
    {
        $service = Catalog::findService($slug) ?? abort(404);

        return $this->page(
            title: $service['title'].self::TITLE_SUFFIX,
            description: $service['short'],
            canonicalUrl: route('services.show', $slug),
            service: $service,
        );
    }

    /**
     * Both routes render the same page: the script opens the requested view (list or service) and
     * switches between them without reloading. $service only drives the SEO tags and the plain HTML;
     * the script gets the catalog from $scriptData.
     *
     * @param  array<string, mixed>|null  $service
     */
    private function page(string $title, string $description, string $canonicalUrl, ?array $service = null): View
    {
        $catalog = [
            'areas' => Catalog::areas(),
            'services' => Catalog::services(),
            'steps' => Catalog::steps(),
            'faq' => Catalog::faq(),
        ];

        return view('services::page', [
            ...$catalog,
            'title' => $title,
            'description' => $description,
            'canonicalUrl' => $canonicalUrl,
            'indexUrl' => route('services.index'),
            'service' => $service,
            'scriptData' => [
                ...$catalog,
                'routes' => [
                    'basePath' => route('services.index', absolute: false),
                    'indexTitle' => self::INDEX_TITLE,
                    'titleSuffix' => self::TITLE_SUFFIX,
                ],
            ],
        ]);
    }
}
