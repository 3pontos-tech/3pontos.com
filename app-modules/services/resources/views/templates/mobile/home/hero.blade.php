{{-- Hero: title, call to action and the carousel of area cards --}}
<section style="position: relative; overflow: hidden; margin-top: calc(-1 * var(--navbar-height)); padding: 112px 0 8px">
<div aria-hidden="true" style="position: absolute; inset: 0; background-image: linear-gradient(rgba(253,253,253,0.06) 1px, transparent 1px), linear-gradient(90deg, rgba(253,253,253,0.06) 1px, transparent 1px); background-size: 48px 48px; -webkit-mask-image: radial-gradient(90% 60% at 50% 20%, #000 0%, transparent 100%); mask-image: radial-gradient(90% 60% at 50% 20%, #000 0%, transparent 100%)"></div>
<div class="blob" aria-hidden="true" style="width: 420px; height: 420px; left: -40px; top: -200px; background: radial-gradient(closest-side, rgba(253,253,253,0.12), transparent)"></div>
<div class="px hpx" style="position: relative; display: flex; flex-direction: column; gap: 22px">
<div class="hfd" style="display: flex; flex-direction: column; gap: 22px">
<span class="kick fu" style="--d: 0ms; align-self: flex-start; display: inline-flex; align-items: center; gap: 8px; border: 1px solid rgba(253,253,253,0.14); border-radius: 999px; padding: 7px 13px"><span aria-hidden="true" style="width: 5px; height: 5px; border-radius: 50%; background: #fdfdfd; box-shadow: 0 0 10px #fdfdfd"></span>Serviços 3 Pontos</span>
<h1 aria-label="Do edital ao código: soluções para sua empresa crescer" style="margin: 0; font-family: var(--f-d); font-weight: 500; font-size: 40px; line-height: 1.04; letter-spacing: -0.015em"><span aria-hidden="true"><span class="w" style="--i: 0">Do</span> <span class="w" style="--i: 1">edital</span> <span class="w" style="--i: 2">ao</span> <span class="w" style="--i: 3">código:</span> <span class="w" style="--i: 4; color: #9d9d9e">soluções</span> <span class="w" style="--i: 5; color: #9d9d9e">para</span> <span class="w" style="--i: 6; color: #9d9d9e">sua</span> <span class="w" style="--i: 7; color: #9d9d9e">empresa</span> <span class="w" style="--i: 8; color: #9d9d9e">crescer</span></span></h1>
<p class="lead fu" style="--d: 650ms">IA, Marketing, licitações, gestão, RH e apps em um só ecossistema.</p>
</div>
<div class="fu" style="--d: 780ms; display: flex; flex-direction: column; gap: 10px">
<button id="hcta" onClick="@{{ scrollToServices }}" class="bp">Ver serviços por área <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M6 13l6 6 6-6"/></svg></button>
</div>
</div>

<div id="car" class="fu" onScroll="@{{ carouselScrolled }}" aria-label="Áreas de serviço" style="--d: 1000ms; display: flex; gap: 12px; overflow-x: auto; scroll-snap-type: x mandatory; padding: 36px 24px 12px; scroll-padding: 0 24px; scrollbar-width: none">
<sc-for list="@{{ areaCards }}" as="card">
<button class="pr" onClick="@{{ card.open }}" aria-label="@{{ card.ariaLabel }}" style="position: relative; flex: 0 0 272px; height: 300px; scroll-snap-align: start; border-radius: 24px; overflow: hidden; border: 1px solid rgba(253,253,253,0.1); background: rgba(253,253,253,0.05); padding: 0; text-align: left; color: #fdfdfd; font-family: inherit; cursor: pointer">
<div class="cc" aria-hidden="true" style="position: absolute; left: -30%; right: -30%; bottom: -40%; height: 85%; background: radial-gradient(50% 50% at 55% 60%, @{{ card.color }} 0%, transparent 72%); filter: blur(20px); opacity: @{{ card.glowOpacity }}; transform: scale(@{{ card.glowScale }})"></div>
<div aria-hidden="true" style="position: absolute; inset: 0; background: linear-gradient(180deg, rgba(253,253,253,0.08) 0%, rgba(253,253,253,0) 40%)"></div>
<div style="position: relative; height: 100%; box-sizing: border-box; padding: 22px; display: flex; flex-direction: column; justify-content: space-between">
<span style="font-family: var(--f-m); font-size: 11px; color: rgba(253,253,253,0.75)">@{{ card.number }} — @{{ card.label }}</span>
<div style="display: flex; flex-direction: column; gap: 10px">
<span class="h3" style="line-height: 1.06">@{{ card.title }}</span>
<span style="font-size: 14px; line-height: 1.5; color: rgba(253,253,253,0.78)">@{{ card.summary }}</span>
</div>
<span style="align-self: flex-start; display: inline-flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 600; background: rgba(9,9,10,0.55); border: 1px solid rgba(253,253,253,0.2); border-radius: 999px; padding: 9px 15px">@{{ card.cta }} <svg aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
</div>
</button>
</sc-for>
</div>
<div class="px fu" style="--d: 1100ms; display: flex; align-items: center; justify-content: space-between">
<div role="group" aria-label="Escolher área no carrossel" style="display: flex; margin-left: -3px">
<sc-for list="@{{ carouselDots }}" as="dot">
<button class="dot" onClick="@{{ dot.select }}" aria-label="@{{ dot.ariaLabel }}" aria-current="@{{ dot.current }}"><span style="width: @{{ dot.width }}; background: @{{ dot.background }}"></span></button>
</sc-for>
</div>
<span style="font-size: 12px; color: var(--mut)">@{{ carouselCounter }}</span>
</div>
</section>
