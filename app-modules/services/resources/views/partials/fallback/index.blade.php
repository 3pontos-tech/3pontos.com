<h1>Do edital ao código: soluções para sua empresa crescer</h1>
<p>{{ $description }}</p>
@foreach ($areas as $area)
    <section>
        <h2>{{ $area->name }}</h2>
        <p>{{ $area->intro }}</p>
        <ul>
            @foreach ($services as $areaService)
                @continue($areaService->areaId !== $area->id)
                <li>
                    <a href="{{ route('services.show', $areaService->slug) }}">{{ $areaService->title }}</a>
                    <p>{{ $areaService->summary }}</p>
                </li>
            @endforeach
        </ul>
    </section>
@endforeach

<h2>Como funciona</h2>
<ol>
    @foreach ($steps as $step)
        <li>
            <strong>{{ $step->title }}:</strong>
            {{ $step->description }}
        </li>
    @endforeach
</ol>
