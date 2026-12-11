<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        @include('services::partials.head')
    </head>
    <body>
        <x-services::navbar />

        {{-- js/main.js mounts the page here, over the plain HTML version. --}}
        <div id="root">
            @include('services::partials.fallback')
        </div>

        <template id="web-template">@include('services::templates.web')</template>
        <template id="mobile-template">@include('services::templates.mobile')</template>

        <script type="application/json" id="services-page-data">
            @json($scriptData)
        </script>
    </body>
</html>
