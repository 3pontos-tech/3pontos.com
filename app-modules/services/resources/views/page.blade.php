<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        @include('services::partials.head')
    </head>
    <body>
        {{-- The script mounts the page here (runtime.js). --}}
        <div id="root">
            @include('services::partials.fallback')
        </div>

        <template id="tpl-w">@include('services::templates.web')</template>
        <template id="tpl-m">@include('services::templates.mobile')</template>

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
