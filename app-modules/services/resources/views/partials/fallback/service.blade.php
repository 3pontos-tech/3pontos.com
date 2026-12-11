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
