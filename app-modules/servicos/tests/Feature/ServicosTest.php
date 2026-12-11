<?php

declare(strict_types=1);

use Filament\Facades\Filament;
use TresPontosTech\Servicos\Data\Catalogo;

const SERVICOS_HOST = 'http://3pontos.test';

it('serves the services page on the main domain', function (): void {
    $this->get(SERVICOS_HOST.'/servicos')
        ->assertOk()
        ->assertSee('<title>Serviços | 3 Pontos</title>', false)
        ->assertSee('Do edital ao código: soluções para sua empresa crescer');
});

it('does not serve the services page on the consultoria domain', function (): void {
    $this->get('http://consultoria.3pontos.test/servicos')->assertNotFound();
});

it('is indexable and has a canonical url', function (): void {
    $this->get(SERVICOS_HOST.'/servicos')
        ->assertSee('<meta name="robots" content="index, follow">', false)
        ->assertSee('<link rel="canonical" href="'.SERVICOS_HOST.'/servicos">', false);
});

it('ships a plain html version for crawlers and no-js visitors', function (): void {
    $response = $this->get(SERVICOS_HOST.'/servicos');

    foreach (Catalogo::areas() as $area) {
        $response->assertSee($area['name']);
    }

    foreach (Catalogo::servicos() as $servico) {
        $response->assertSee($servico['title']);
        $response->assertSee(SERVICOS_HOST.'/servicos/'.$servico['slug'], false);
    }
});

it('serves one page per service', function (array $servico): void {
    $this->get(SERVICOS_HOST.'/servicos/'.$servico['slug'])
        ->assertOk()
        ->assertSee('<title>'.e($servico['title']).' | 3 Pontos</title>', false)
        ->assertSee('<link rel="canonical" href="'.SERVICOS_HOST.'/servicos/'.$servico['slug'].'">', false)
        ->assertSee($servico['goal']);
})->with(fn (): array => array_map(fn (array $servico): array => [$servico], Catalogo::servicos()));

it('returns 404 for a service that does not exist', function (): void {
    $this->get(SERVICOS_HOST.'/servicos/nao-existe')->assertNotFound();
});

it('has unique slugs and every service belongs to a known area', function (): void {
    $slugs = array_column(Catalogo::servicos(), 'slug');
    $areas = array_column(Catalogo::areas(), 'id');

    expect($slugs)->toHaveCount(16)
        ->and(array_unique($slugs))->toHaveCount(16)
        ->and(array_unique(array_column(Catalogo::servicos(), 'cat')))->each->toBeIn($areas);
});

it('applies the copy review', function (): void {
    $servicos = collect(Catalogo::servicos());
    $areas = collect(Catalogo::areas());

    expect($areas->firstWhere('id', 'cat-gestao')['sum'])->toBe('Unificador de demandas, intranet e indicadores.')
        ->and($areas->firstWhere('id', 'cat-digital')['sum'])->toBe('Do código ao app no ar.')
        ->and($areas->firstWhere('id', 'cat-digital')['intro'])->toBe('Da ideia, ou protótipo, ao app publicado nas lojas.')
        ->and($servicos->firstWhere('num', 'RH06')['title'])->toBe('Central de Carreira')
        ->and($servicos->firstWhere('num', 'P01')['short'])->toBe('Seu MVP modular, construído junto com você.')
        ->and($servicos->firstWhere('num', 'P01')['desc'])->not->toContain('Done With You')
        ->and($servicos->firstWhere('num', 'M01')['desc'])->toContain('desde o posicionamento à campanha no ar');
});

it('uses the company data from the project', function (): void {
    $this->get(SERVICOS_HOST.'/servicos')
        ->assertSee('Rua Gomes de Carvalho, 1629')
        ->assertSee('mailto:contato@3pontos.com?subject=', false)
        ->assertDontSee('contato@3pontos.com.br')
        ->assertDontSee('Cardoso de Melo');
});

it('keeps the diagnostic and proposal steps without a deadline', function (): void {
    $etapas = Catalogo::etapas();

    expect($etapas[0]['dur'])->toBe('30 min')
        ->and($etapas[1]['dur'])->toBe('')
        ->and($etapas[2]['dur'])->toBe('');
});

it('does not use em dashes in the visible copy', function (): void {
    $texto = json_encode([Catalogo::areas(), Catalogo::servicos(), Catalogo::etapas(), Catalogo::faq()], JSON_UNESCAPED_UNICODE);

    expect($texto)->not->toContain('—');
});

it('ships every static file the page references', function (): void {
    $html = (string) $this->get(SERVICOS_HOST.'/servicos')->getContent();

    preg_match_all('#/lp-servicos/((?:css|js|fonts)/[^"\')\s]+)#', $html, $matches);

    expect($matches[1])->not->toBeEmpty();

    foreach (array_unique($matches[1]) as $file) {
        expect(public_path('lp-servicos/'.$file))->toBeFile();
    }

    expect(public_path('lp-servicos/fonts/LD_Proxy_Mono-Regular.ttf'))->toBeFile();
});

it('links the main home navbar to the services page', function (): void {
    $items = collect(Filament::getPanel('guest')->getNavigationItems());

    expect($items->first(fn ($item): bool => $item->getLabel() === 'Serviços')?->getUrl())->toBe('/servicos');
});
