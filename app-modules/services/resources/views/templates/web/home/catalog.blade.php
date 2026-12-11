{{-- Services by area: the title scrolls with the page, the tabs and the panel pin right below the navbar --}}
<section id="servicos" class="sec" style="position: relative; padding-bottom: 72px">
<div class="fbg" aria-hidden="true"></div>
<div class="wrap" style="position: relative">
<div class="shd rv">
<div>
<span class="kick kl">Serviços por área</span>
<x-services::split-heading text="Escolha por onde começar" />
</div>
<p class="lead bl aside">@{{ areaCount }} áreas, @{{ serviceCountLabel }}. Escolha uma área e passe o mouse nos serviços para ver a prévia.</p>
</div>
</div>
<div class="pinbox" style="position: relative; height: calc(var(--ph2, 760px) + 480vh)">
<div class="snaps" aria-hidden="true"></div>
<div class="pin-in" style="position: sticky; top: var(--pt2, 96px)">
<div class="wrap" style="position: relative; min-height: var(--pm2, 0px); display: flex; flex-direction: column; gap: clamp(20px, calc((100vh - 500px) / 10), 40px)">
<div role="tablist" aria-label="Áreas de serviço" class="g6 rv" style="--d: 120ms; display: grid; gap: 20px">
<sc-for list="@{{ areaTabs }}" as="area">
<button class="tb tbp" role="tab" aria-selected="@{{ area.selected }}" onClick="@{{ area.select }}" onKeyDown="@{{ area.arrowKeys }}" tabIndex="@{{ area.tabIndex }}" style="--f: @{{ area.fill }}; opacity: @{{ area.opacity }}">
<span style="font-family: var(--f-m); font-size: 12px; color: var(--mut)">@{{ area.number }} · @{{ area.countLabel }}</span>
<span style="font-size: 16px; font-weight: 700; line-height: 1.3">@{{ area.shortName }}</span>
</button>
</sc-for>
</div>
<div role="tabpanel" aria-label="@{{ currentArea.name }}" class="sp2" style=" display: grid; gap: 72px; align-items: start">
<div style="display: flex; flex-direction: column; gap: clamp(16px, calc((100vh - 580px) / 11), 28px)">
<p class="lead pnl bl" style="font-size: 17px; max-width: 560px">@{{ currentArea.intro }}</p>
<ul class="stg" style="list-style: none; margin: 0; padding: 0">
<sc-for list="@{{ rows }}" as="row">
<li class="pnl" style="--k: @{{ row.index }}">
<button class="row" onClick="@{{ row.open }}" onMouseEnter="@{{ row.preview }}" onFocus="@{{ row.preview }}" style="width: 100%; display: grid; grid-template-columns: 52px minmax(0, 1fr) 44px; align-items: center; gap: 20px; padding: clamp(12px, calc((100vh - 560px) / 14), 24px) 0; background: none; border: 0; border-top: 1px solid var(--ln); color: @{{ row.textColor }}; font-family: inherit; text-align: left; cursor: pointer">
<span aria-hidden="true" style="position: relative; width: 52px; height: 52px; border-radius: 16px; overflow: hidden; display: grid; place-items: center"><span style="position: absolute; width: 36px; height: 36px; left: 2px; bottom: 0; border-radius: 50%; background: @{{ row.color }}; opacity: @{{ row.glowOpacity }}; filter: blur(8px); transition: opacity .4s"></span><span class="gl" style="position: absolute; inset: 0; border-radius: 16px"></span><span style="position: relative; font-family: var(--f-m); font-size: 12px; font-weight: 500">@{{ row.position }}</span></span>
<span class="rt" style="display: flex; flex-direction: column; gap: 6px"><span class="h4">@{{ row.title }}</span><span style="font-size: 15px; line-height: 1.5; color: var(--mut)">@{{ row.summary }}</span></span>
<span class="ra" aria-hidden="true" style="width: 44px; height: 44px; border-radius: 50%; border: 1px solid @{{ row.arrowBorder }}; background: @{{ row.arrowBackground }}; color: @{{ row.arrowColor }}; display: grid; place-items: center"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M9 7h8v8"/></svg></span>
</button>
</li>
</sc-for>
</ul>
</div>
<div class="pv stk pvz" style="position: relative; height: 440px; border-radius: 28px; overflow: hidden; clip-path: inset(0 round 28px); border: 1px solid var(--ln); background: rgba(9,9,10,0.5)">
<div aria-hidden="true" style="position: absolute; inset: 0; background: radial-gradient(75% 60% at 50% 105%, @{{ preview.color }} 0%, transparent 75%); transition: background .6s"></div>
<div aria-hidden="true" class="blob" style="width: 360px; height: 360px; right: -120px; top: -140px; background: radial-gradient(closest-side, rgba(253,253,253,0.08), transparent)"></div>
<div class="pvc" style="position: relative; height: 100%; box-sizing: border-box; padding: 40px; display: flex; flex-direction: column; justify-content: space-between; gap: 20px">
<span style="font-family: var(--f-m); font-size: 12px; color: rgba(253,253,253,0.7)">@{{ preview.position }} de @{{ preview.total }} · @{{ currentArea.shortName }}</span>
<div style="display: flex; flex-direction: column; gap: 16px">
<span class="h3">@{{ preview.title }}</span>
<span style="font-size: 16px; line-height: 1.6; color: rgba(253,253,253,0.78)">@{{ preview.summary }}</span>
<div style="display: flex; flex-wrap: wrap; gap: 8px; margin-top: 4px">
<sc-for list="@{{ preview.tags }}" as="tag">
<span class="gl" style="font-size: 13px; padding: 7px 13px; border-radius: 999px">@{{ tag.title }}</span>
</sc-for>
</div>
</div>
<button onClick="@{{ preview.open }}" class="bp" style="align-self: flex-start">Ver serviço completo <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
