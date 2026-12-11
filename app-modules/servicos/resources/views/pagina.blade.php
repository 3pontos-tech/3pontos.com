<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>{{ $titulo }}</title>
        <meta name="description" content="{{ $descricao }}" />
        <meta name="robots" content="index, follow" />
        <meta name="theme-color" content="#09090a" />
        <link rel="canonical" href="{{ $url }}" />
        <meta property="og:type" content="website" />
        <meta property="og:locale" content="pt_BR" />
        <meta property="og:site_name" content="3 Pontos" />
        <meta property="og:title" content="{{ $titulo }}" />
        <meta property="og:description" content="{{ $descricao }}" />
        <meta property="og:url" content="{{ $url }}" />
        <meta property="og:image" content="{{ asset('images/seo.png') }}" />
        <meta name="twitter:card" content="summary_large_image" />
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link
            href="https://fonts.googleapis.com/css2?family=Tektur:wght@400;500;600&amp;family=Manrope:wght@400;500;600;700&amp;display=swap"
            rel="stylesheet"
        />
        <link rel="stylesheet" href="{{ asset('lp-servicos/css/web.css') }}" media="(min-width: 981px)" />
        <link rel="stylesheet" href="{{ asset('lp-servicos/css/mobile.css') }}" media="(max-width: 980px)" />
        <style>
            html {
                background: #09090a;
            }
            body {
                margin: 0;
                background: #09090a;
            }
            x-dc {
                display: block;
            }
        </style>
    </head>
    <body>
        {{-- Elemento onde o script monta a página. O Blade trata tags com prefixo x- como componentes, por isso a tag é impressa como texto. --}}
        {!! '<x' . '-dc id="root">' !!}
        {{-- Versão em HTML puro: serve a quem não roda JavaScript e aos buscadores. O script a substitui pela página animada. --}}
        <div class="ssr">
            @if ($servico)
                <nav aria-label="Você está em"><a href="{{ $base }}">Serviços</a></nav>
                <h1>{{ $servico['title'] }}</h1>
                <p>{{ $servico['desc'] }}</p>
                <dl>
                    <dt>Modelo de contratação</dt>
                    <dd>{{ $servico['model'] }}</dd>
                    <dt>Para quem</dt>
                    <dd>{{ $servico['who'] }}</dd>
                    <dt>Você recebe</dt>
                    <dd>{{ $servico['deliver'] }}</dd>
                </dl>
                <h2>{{ $servico['goal'] }}</h2>
                <ul>
                    @foreach ($servico['inc'] as $item)
                        <li>
                            <strong>{{ $item['t'] }}</strong>
                            : {{ $item['d'] }}
                        </li>
                    @endforeach
                </ul>
            @else
                <h1>Do edital ao código: soluções para sua empresa crescer</h1>
                <p>{{ $descricao }}</p>
                @foreach ($areas as $area)
                    <section>
                        <h2>{{ $area['name'] }}</h2>
                        <p>{{ $area['intro'] }}</p>
                        <ul>
                            @foreach ($servicos as $item)
                                @if ($item['cat'] === $area['id'])
                                    <li>
                                        <a href="{{ route('servicos.show', $item['slug']) }}">{{ $item['title'] }}</a>
                                        : {{ $item['short'] }}
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </section>
                @endforeach

                <h2>Como funciona</h2>
                <ol>
                    @foreach ($etapas as $etapa)
                        <li>
                            <strong>{{ $etapa['t'] }}</strong>
                            : {{ $etapa['d'] }}
                        </li>
                    @endforeach
                </ol>
            @endif
            <h2>Perguntas frequentes</h2>
            @foreach ($faq as $item)
                <h3>{{ $item['q'] }}</h3>
                <p>{{ $item['a'] }}</p>
            @endforeach

            <p><a href="mailto:contato@3pontos.com?subject=Quero%20agendar%20uma%20conversa">Agendar conversa</a></p>
            <p>3 Pontos Aceleradora Ltda · Rua Gomes de Carvalho, 1629 · Vila Olímpia · São Paulo</p>
        </div>
        {!! '</x' . '-dc>' !!}

        <template id="tpl-w">@include('servicos::partials.template-web')</template>
        <template id="tpl-m">@include('servicos::partials.template-mobile')</template>

        <script>
            window.CATS = {{ Illuminate\Support\Js::from($areas) }};
            window.SERVICES = {{ Illuminate\Support\Js::from($servicos) }};
            window.ETAPAS = {{ Illuminate\Support\Js::from($etapas) }};
            window.FAQ = {{ Illuminate\Support\Js::from($faq) }};
            window.SERVICOS_TITULO_HOME = {{ Illuminate\Support\Js::from($tituloHome) }};
            (function () {
                var consulta = matchMedia('(max-width: 980px)');
                var mobile = consulta.matches;
                document.getElementById(mobile ? 'tpl-m' : 'tpl-w').id = 'tpl';
                // o layout muda de verdade entre web e mobile: ao cruzar o ponto de quebra, recarrega
                consulta.addEventListener('change', function () {
                    location.reload();
                });
                var js = {
                    rota: {{ Illuminate\Support\Js::from(asset('lp-servicos/js/rota.js')) }},
                    runtime: {{ Illuminate\Support\Js::from(asset('lp-servicos/js/runtime.js')) }},
                    pagina: mobile
                        ? {{ Illuminate\Support\Js::from(asset('lp-servicos/js/mobile.js')) }}
                        : {{ Illuminate\Support\Js::from(asset('lp-servicos/js/web.js')) }},
                };
                document.write(
                    '<script src="' +
                        js.rota +
                        '"><\/script><script src="' +
                        js.runtime +
                        '"><\/script><script src="' +
                        js.pagina +
                        '"><\/script>',
                );
            })();
        </script>
    </body>
</html>
