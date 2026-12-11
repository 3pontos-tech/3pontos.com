<nav aria-label="Você está em"><a href="{{ $indexUrl }}">Serviços</a></nav>
<h1>{{ $service->title }}</h1>
<p>{{ $service->description }}</p>
<dl>
    <dt>Modelo de contratação</dt>
    <dd>{{ $service->engagementModel }}</dd>
    <dt>Para quem</dt>
    <dd>{{ $service->audience }}</dd>
    <dt>Você recebe</dt>
    <dd>{{ $service->deliverable }}</dd>
</dl>
<h2>{{ $service->goal }}</h2>
<ul>
    @foreach ($service->included as $item)
        <li>
            <strong>{{ $item->title }}:</strong>
            {{ $item->description }}
        </li>
    @endforeach
</ul>
