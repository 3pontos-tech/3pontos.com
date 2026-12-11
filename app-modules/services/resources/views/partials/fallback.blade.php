{{-- Plain HTML version, for crawlers and visitors without JavaScript. The script replaces it with the animated page. --}}
<div class="ssr">
    @if ($service)
        @include('services::partials.fallback.service')
    @else
        @include('services::partials.fallback.index')
    @endif

    <h2>Perguntas frequentes</h2>
    @foreach ($faq as $entry)
        <h3>{{ $entry->question }}</h3>
        <p>{{ $entry->answer }}</p>
    @endforeach

    <p><a href="mailto:contato@3pontos.com?subject=Quero%20agendar%20uma%20conversa">Agendar conversa</a></p>
    <p>3 Pontos Aceleradora Ltda · Rua Gomes de Carvalho, 1629 · Vila Olímpia · São Paulo</p>
</div>
