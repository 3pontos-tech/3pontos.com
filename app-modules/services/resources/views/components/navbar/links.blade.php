<ul>
    @foreach ($links as $link)
        <li>
            <a
                href="{{ $link->url }}"
                class="site-navbar__link"
                @if ($link->active) aria-current="page" @endif
                @if ($link->opensInNewTab) target="_blank" rel="noopener noreferrer" @endif
            >
                <span>{{ $link->label }}</span>
            </a>
        </li>
    @endforeach
</ul>
