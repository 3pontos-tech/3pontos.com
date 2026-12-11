{{-- Services by area: the chips stick below the navbar and filter the list to one area --}}
<section id="servicos" style="position: relative; padding: 88px 0 48px">
<div class="fbg" aria-hidden="true"></div>
<div class="px shd rv" style="position: relative; margin-bottom: 18px">
<span class="kick kl">Serviços por área</span>
<x-services::split-heading text="Escolha por onde começar" />
</div>
<nav id="chips" class="chips" aria-label="Filtrar serviços por área">
<div class="sn" style="display: flex; gap: 8px; overflow-x: auto; padding: 10px 56px 10px 24px; scroll-padding: 0 56px 0 24px; scrollbar-width: none; -webkit-mask-image: linear-gradient(90deg, #000 calc(100% - 56px), transparent); mask-image: linear-gradient(90deg, #000 calc(100% - 56px), transparent)">
<sc-for list="@{{ chips }}" as="chip">
<button class="chip" onClick="@{{ chip.select }}" aria-pressed="@{{ chip.pressed }}" style="border: 1px solid @{{ chip.borderColor }}; background: @{{ chip.background }}; color: @{{ chip.textColor }}">@{{ chip.label }}</button>
</sc-for>
</div>
<div aria-hidden="true" style="margin: 0 24px; height: 2px; border-radius: 1px; background: rgba(253,253,253,0.1); overflow: hidden"><div style="height: 100%; background: #fdfdfd; transform-origin: 0 50%; transform: scaleX(var(--cp2, 0))"></div></div>
</nav>
<div id="svl" class="px rv" style="position: relative" aria-live="polite">
<sc-for list="@{{ shownAreas }}" as="area">
<section id="@{{ area.id }}" aria-labelledby="@{{ area.headingId }}" style="padding-top: 28px">
<div class="ah" style="display: flex; flex-direction: column; gap: 8px; margin-bottom: 14px">
<span style="font-family: var(--f-m); font-size: 11px; color: var(--mut)">Área @{{ area.number }} · @{{ area.countLabel }}</span>
<h3 id="@{{ area.headingId }}" class="h3">@{{ area.name }}</h3>
<p style="margin: 0; font-size: 14px; line-height: 1.6; color: var(--mut)">@{{ area.intro }}</p>
</div>
<ul style="list-style: none; margin: 0; padding: 0">
<sc-for list="@{{ area.rows }}" as="row">
<li style="--k: @{{ row.index }}">
<button class="row pr" data-sid="@{{ row.serviceIndex }}" onClick="@{{ row.open }}">
<span aria-hidden="true" style="position: relative; width: 48px; height: 48px; border-radius: 14px; overflow: hidden; background: rgba(9,9,10,0.45)"><span style="position: absolute; inset: 0; background: radial-gradient(80% 80% at 50% 100%, @{{ row.color }} 0%, transparent 75%)"></span><span class="gl" style="position: absolute; inset: 0; border-radius: 14px"></span><span style="position: absolute; inset: 0; display: grid; place-items: center; font-family: var(--f-m); font-size: 11px; color: rgba(253,253,253,0.9)">@{{ row.position }}</span></span>
<span style="display: flex; flex-direction: column; gap: 4px"><span class="h4">@{{ row.title }}</span><span style="font-size: 14px; line-height: 1.45; color: var(--mut)">@{{ row.summary }}</span></span>
<svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#a9a9aa" stroke-width="2"><path d="M7 17L17 7M9 7h8v8"/></svg>
</button>
</li>
</sc-for>
</ul>
<sc-if value="@{{ area.hasNext }}">
<button class="nxa" onClick="@{{ area.openNext }}"><span style="display: flex; flex-direction: column; gap: 4px; text-align: left"><span class="kick">Próxima área</span><span style="font-size: 16px; font-weight: 700">@{{ area.nextLabel }}</span></span><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
</sc-if>
</section>
</sc-for>
</div>
</section>
