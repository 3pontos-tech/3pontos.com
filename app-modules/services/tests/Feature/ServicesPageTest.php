<?php

declare(strict_types=1);

use Filament\Facades\Filament;
use TresPontosTech\Services\Catalog;

const MAIN_HOST = 'http://3pontos.test';

it('serves the services page on the main domain', function (): void {
    $this->get(MAIN_HOST.'/servicos')
        ->assertOk()
        ->assertSee('<title>Serviços | 3 Pontos</title>', false)
        ->assertSee('Do edital ao código: soluções para sua empresa crescer');
});

it('does not serve the services page on the consultoria domain', function (): void {
    $this->get('http://consultoria.3pontos.test/servicos')->assertNotFound();
});

it('is indexable and has a canonical url', function (): void {
    $this->get(MAIN_HOST.'/servicos')
        ->assertSee('<meta name="robots" content="index, follow"', false)
        ->assertSee('<link rel="canonical" href="'.MAIN_HOST.'/servicos"', false);
});

it('ships a plain html version for crawlers and no-js visitors', function (): void {
    $response = $this->get(MAIN_HOST.'/servicos');

    foreach (Catalog::areas() as $area) {
        $response->assertSee($area['name']);
    }

    foreach (Catalog::services() as $service) {
        $response->assertSee($service['title']);
        $response->assertSee(MAIN_HOST.'/servicos/'.$service['slug'], false);
    }
});

it('serves one page per service', function (array $service): void {
    $this->get(MAIN_HOST.'/servicos/'.$service['slug'])
        ->assertOk()
        ->assertSee('<title>'.e($service['title']).' | 3 Pontos</title>', false)
        ->assertSee('<link rel="canonical" href="'.MAIN_HOST.'/servicos/'.$service['slug'].'"', false)
        ->assertSee($service['goal']);
})->with(fn (): array => array_map(fn (array $service): array => [$service], Catalog::services()));

it('returns 404 for a service that does not exist', function (): void {
    $this->get(MAIN_HOST.'/servicos/nao-existe')->assertNotFound();
});

it('has unique slugs and every service belongs to a known area', function (): void {
    $slugs = array_column(Catalog::services(), 'slug');
    $areas = array_column(Catalog::areas(), 'id');

    expect($slugs)->toHaveCount(16)
        ->and(array_unique($slugs))->toHaveCount(16)
        ->and(array_unique(array_column(Catalog::services(), 'cat')))->each->toBeIn($areas);
});

it('applies the copy review', function (): void {
    $services = collect(Catalog::services());
    $areas = collect(Catalog::areas());

    expect($areas->firstWhere('id', 'cat-gestao')['sum'])->toBe('Unificador de demandas, intranet e indicadores.')
        ->and($areas->firstWhere('id', 'cat-digital')['sum'])->toBe('Do código ao app no ar.')
        ->and($areas->firstWhere('id', 'cat-digital')['intro'])->toBe('Da ideia, ou protótipo, ao app publicado nas lojas.')
        ->and($services->firstWhere('num', 'RH06')['title'])->toBe('Central de Carreira')
        ->and($services->firstWhere('num', 'P01')['short'])->toBe('Seu MVP modular, construído junto com você.')
        ->and($services->firstWhere('num', 'P01')['desc'])->not->toContain('Done With You')
        ->and($services->firstWhere('num', 'M01')['desc'])->toContain('desde o posicionamento à campanha no ar');
});

it('uses the company data from the project', function (): void {
    $this->get(MAIN_HOST.'/servicos')
        ->assertSee('Rua Gomes de Carvalho, 1629')
        ->assertSee('mailto:contato@3pontos.com?subject=', false)
        ->assertDontSee('contato@3pontos.com.br')
        ->assertDontSee('Cardoso de Melo');
});

it('keeps the diagnostic and proposal steps without a deadline', function (): void {
    $steps = Catalog::steps();

    expect($steps[0]['dur'])->toBe('30 min')
        ->and($steps[1]['dur'])->toBe('')
        ->and($steps[2]['dur'])->toBe('');
});

it('does not use em dashes in the visible copy', function (): void {
    $copy = json_encode([Catalog::areas(), Catalog::services(), Catalog::steps(), Catalog::faq()], JSON_UNESCAPED_UNICODE);

    expect($copy)->not->toContain('—');
});

it('ships every static file the page references', function (): void {
    $html = (string) $this->get(MAIN_HOST.'/servicos')->getContent();

    preg_match_all('#/services-page/((?:css|js|fonts)/[^"\')\s]+)#', $html, $matches);

    expect($matches[1])->not->toBeEmpty();

    foreach (array_unique($matches[1]) as $file) {
        expect(public_path('services-page/'.$file))->toBeFile();
    }

    expect(public_path('services-page/fonts/LD_Proxy_Mono-Regular.ttf'))->toBeFile();
});

it('embeds the catalog and the routes for the script', function (): void {
    $html = (string) $this->get(MAIN_HOST.'/servicos/ponte')->getContent();

    preg_match('#<script type="application/json" id="services-page-data">(.*?)</script>#s', $html, $matches);
    $data = json_decode($matches[1] ?? '', true, flags: JSON_THROW_ON_ERROR);

    expect($data['services'])->toBe(Catalog::services())
        ->and($data['areas'])->toBe(Catalog::areas())
        ->and($data['routes'])->toBe([
            'basePath' => '/servicos',
            'indexTitle' => 'Serviços | 3 Pontos',
            'titleSuffix' => ' | 3 Pontos',
        ]);
});

it('links the main home navbar to the services page', function (): void {
    $items = collect(Filament::getPanel('guest')->getNavigationItems());

    expect($items->first(fn ($item): bool => $item->getLabel() === 'Serviços')?->getUrl())->toBe('/servicos');
});
