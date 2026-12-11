<?php

declare(strict_types=1);

namespace TresPontosTech\Servicos\Http\Controllers;

use Illuminate\Contracts\View\View;
use TresPontosTech\Servicos\Data\Catalogo;

class ServicosController
{
    private const string DESCRICAO = 'IA, Marketing, licitações, gestão, RH e apps em um só ecossistema. Escolha uma área e veja o que está incluso em cada serviço.';

    public function index(): View
    {
        return $this->pagina(
            titulo: 'Serviços | 3 Pontos',
            descricao: self::DESCRICAO,
            url: route('servicos.index'),
            servico: null,
        );
    }

    public function show(string $slug): View
    {
        $servico = collect(Catalogo::servicos())->firstWhere('slug', $slug);

        abort_if($servico === null, 404);

        return $this->pagina(
            titulo: $servico['title'].' | 3 Pontos',
            descricao: $servico['short'],
            url: route('servicos.show', $slug),
            servico: $servico,
        );
    }

    /**
     * @param  array<string, mixed>|null  $servico
     */
    private function pagina(string $titulo, string $descricao, string $url, ?array $servico): View
    {
        return view('servicos::pagina', [
            'titulo' => $titulo,
            'tituloHome' => 'Serviços | 3 Pontos',
            'descricao' => $descricao,
            'url' => $url,
            'base' => route('servicos.index'),
            'servico' => $servico,
            'areas' => Catalogo::areas(),
            'servicos' => Catalogo::servicos(),
            'etapas' => Catalogo::etapas(),
            'faq' => Catalogo::faq(),
        ]);
    }
}
