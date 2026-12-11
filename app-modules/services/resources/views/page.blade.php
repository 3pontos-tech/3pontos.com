<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>{{ $title }}</title>
        <meta name="description" content="{{ $description }}" />
        <meta name="robots" content="index, follow" />
        <meta name="theme-color" content="#09090a" />
        <link rel="canonical" href="{{ $canonicalUrl }}" />
        <meta property="og:type" content="website" />
        <meta property="og:locale" content="pt_BR" />
        <meta property="og:site_name" content="3 Pontos" />
        <meta property="og:title" content="{{ $title }}" />
        <meta property="og:description" content="{{ $description }}" />
        <meta property="og:url" content="{{ $canonicalUrl }}" />
        <meta property="og:image" content="{{ asset('images/seo.png') }}" />
        <meta name="twitter:card" content="summary_large_image" />
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link
            href="https://fonts.googleapis.com/css2?family=Tektur:wght@400;500;600&amp;family=Manrope:wght@400;500;600;700&amp;display=swap"
            rel="stylesheet"
        />
        <link rel="stylesheet" href="{{ asset('services-page/css/web.css') }}" media="(min-width: 981px)" />
        <link rel="stylesheet" href="{{ asset('services-page/css/mobile.css') }}" media="(max-width: 980px)" />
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
            @if ($service)
                <nav aria-label="Você está em"><a href="{{ $indexUrl }}">Serviços</a></nav>
                <h1>{{ $service['title'] }}</h1>
                <p>{{ $service['desc'] }}</p>
                <dl>
                    <dt>Modelo de contratação</dt>
                    <dd>{{ $service['model'] }}</dd>
                    <dt>Para quem</dt>
                    <dd>{{ $service['who'] }}</dd>
                    <dt>Você recebe</dt>
                    <dd>{{ $service['deliver'] }}</dd>
                </dl>
                <h2>{{ $service['goal'] }}</h2>
                <ul>
                    @foreach ($service['inc'] as $item)
                        <li>
                            <strong>{{ $item['t'] }}</strong>
                            : {{ $item['d'] }}
                        </li>
                    @endforeach
                </ul>
            @else
                <h1>Do edital ao código: soluções para sua empresa crescer</h1>
                <p>{{ $description }}</p>
                @foreach ($areas as $area)
                    <section>
                        <h2>{{ $area['name'] }}</h2>
                        <p>{{ $area['intro'] }}</p>
                        <ul>
                            @foreach ($services as $item)
                                @if ($item['cat'] === $area['id'])
                                    <li>
                                        <a href="{{ route('services.show', $item['slug']) }}">{{ $item['title'] }}</a>
                                        : {{ $item['short'] }}
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </section>
                @endforeach

                <h2>Como funciona</h2>
                <ol>
                    @foreach ($steps as $step)
                        <li>
                            <strong>{{ $step['t'] }}</strong>
                            : {{ $step['d'] }}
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

        <template id="tpl-w">@include('services::partials.template-web')</template>
        <template id="tpl-m">@include('services::partials.template-mobile')</template>

        <script>
            window.CATS = {{ Illuminate\Support\Js::from($areas) }};
            window.SERVICES = {{ Illuminate\Support\Js::from($services) }};
            window.ETAPAS = {{ Illuminate\Support\Js::from($steps) }};
            window.FAQ = {{ Illuminate\Support\Js::from($faq) }};
            window.SERVICOS_TITULO_HOME = {{ Illuminate\Support\Js::from($indexTitle) }};
            (function () {
                var consulta = matchMedia('(max-width: 980px)');
                var mobile = consulta.matches;
                document.getElementById(mobile ? 'tpl-m' : 'tpl-w').id = 'tpl';
                // o layout muda de verdade entre web e mobile: ao cruzar o ponto de quebra, recarrega
                consulta.addEventListener('change', function () {
                    location.reload();
                });
                var js = {
                    rota: {{ Illuminate\Support\Js::from(asset('services-page/js/rota.js')) }},
                    runtime: {{ Illuminate\Support\Js::from(asset('services-page/js/runtime.js')) }},
                    pagina: mobile
                        ? {{ Illuminate\Support\Js::from(asset('services-page/js/mobile.js')) }}
                        : {{ Illuminate\Support\Js::from(asset('services-page/js/web.js')) }},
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
