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
