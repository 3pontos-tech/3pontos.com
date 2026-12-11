<header class="hd">
<span class="prog" aria-hidden="true"></span>
<sc-if value="@{{ isHome }}">
<button onClick="@{{ scrollToTop }}" aria-label="3pontos, voltar ao início da página" style="background: none; border: 0; padding: 0; min-height: 44px; color: #fdfdfd; font-family: var(--f-d); font-size: 22px; font-weight: 500; cursor: pointer">3pontos</button>
</sc-if>
<sc-if value="@{{ isDetail }}">
<button onClick="@{{ backToArea }}" aria-label="Voltar para @{{ serviceArea.shortName }}" style="display: inline-flex; align-items: center; gap: 8px; min-height: 44px; margin-left: -8px; padding: 0 8px; background: none; border: 0; color: #fdfdfd; font-family: inherit; font-size: 15px; font-weight: 600; cursor: pointer"><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>@{{ serviceArea.shortName }}</button>
</sc-if>
<button class="ib mb" onClick="@{{ openMenu }}" aria-label="Abrir menu" aria-expanded="@{{ menuOpen }}" aria-controls="menu"><svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 8h16M4 16h10"/></svg></button>
</header>
