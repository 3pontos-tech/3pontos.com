{{-- Full-screen menu --}}
<div id="menu" class="menu" data-open="@{{ menuOpen }}" inert="@{{ menuInert }}" role="dialog" aria-modal="true" aria-label="Menu" onKeyDown="@{{ closeMenuOnEscape }}">
<div style="height: 61px; flex: none; box-sizing: border-box; padding: 8px 12px 8px 24px; display: flex; align-items: center; justify-content: space-between">
<span style="font-family: var(--f-d); font-size: 22px; font-weight: 500">3pontos</span>
<button class="ib mx" onClick="@{{ closeMenu }}" aria-label="Fechar menu"><svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
</div>
<div style="flex: 1; display: flex; flex-direction: column; gap: 32px; padding: 16px 24px 28px">
<nav aria-label="Principal" style="display: flex; flex-direction: column">
<sc-for list="@{{ menuLinks }}" as="link">
<a href="#" class="ml mi" onClick="@{{ link.open }}" aria-current="@{{ link.current }}" style="--k: @{{ link.index }}">@{{ link.label }}</a>
</sc-for>
</nav>
<div class="mi" style="--k: 5; display: flex; flex-direction: column; gap: 12px">
<span class="kick">Ir direto para a área</span>
<div style="display: flex; flex-wrap: wrap; gap: 8px">
<sc-for list="@{{ menuAreas }}" as="area">
<button class="mc pr" onClick="@{{ area.open }}">@{{ area.shortName }}</button>
</sc-for>
</div>
</div>
<button onClick="@{{ goToContact }}" class="bp mi" style="--k: 6; margin-top: auto">Fale conosco <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
</div>
</div>
