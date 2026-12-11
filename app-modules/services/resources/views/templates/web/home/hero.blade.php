{{-- Hero: title, calls to action and the marquee of area cards --}}
<section id="hero" style="position: relative; overflow: hidden; margin-top: calc(-1 * var(--navbar-height)); padding: 200px 0 96px">
<div aria-hidden="true" style="position: absolute; inset: 0; background-image: linear-gradient(rgba(253,253,253,0.06) 1px, transparent 1px), linear-gradient(90deg, rgba(253,253,253,0.06) 1px, transparent 1px); background-size: 72px 72px; -webkit-mask-image: radial-gradient(70% 65% at 50% 25%, #000 0%, transparent 100%); mask-image: radial-gradient(70% 65% at 50% 25%, #000 0%, transparent 100%)"></div>
<div class="blob" aria-hidden="true" style="width: 760px; height: 760px; left: 50%; top: -340px; margin-left: -380px; background: radial-gradient(closest-side, rgba(253,253,253,0.11), transparent)"></div>
<div class="spot" aria-hidden="true"></div>
<div class="hpx"><div class="wrap" style="position: relative; max-width: 1000px; text-align: center; display: flex; flex-direction: column; align-items: center; gap: 32px">
<div class="hfd" style="display: flex; flex-direction: column; align-items: center; gap: 32px">
<span class="kick fu" style="--d: 0ms; display: inline-flex; align-items: center; gap: 10px; border: 1px solid rgba(253,253,253,0.14); border-radius: 999px; padding: 8px 16px"><span aria-hidden="true" style="width: 6px; height: 6px; border-radius: 50%; background: #fdfdfd; box-shadow: 0 0 12px #fdfdfd"></span>Serviços 3 Pontos</span>
<h1 class="h1" aria-label="Do edital ao código: soluções para sua empresa crescer" style="margin: 0; font-family: var(--f-d); font-weight: 500; font-size: var(--t-display); line-height: 1.02; letter-spacing: -0.02em"><span aria-hidden="true"><span class="w" style="--i: 0">Do</span> <span class="w" style="--i: 1">edital</span> <span class="w" style="--i: 2">ao</span> <span class="w" style="--i: 3">código:</span> <span class="w" style="--i: 4; color: #9d9d9e">soluções</span> <span class="w" style="--i: 5; color: #9d9d9e">para</span> <span class="w" style="--i: 6; color: #9d9d9e">sua</span> <span class="w" style="--i: 7; color: #9d9d9e">empresa</span> <span class="w" style="--i: 8; color: #9d9d9e">crescer</span></span></h1>
<p class="lead fu" style="--d: 650ms; max-width: 620px">IA, Marketing, licitações, gestão, RH e apps em um só ecossistema. Escolha uma área e veja o que está incluso em cada serviço.</p>
</div>
<div class="fu" style="--d: 800ms; display: flex; gap: 12px; flex-wrap: wrap; justify-content: center">
<a href="#servicos" class="bp">Ver serviços por área <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M6 13l6 6 6-6"/></svg></a>
<a href="#contato" class="bs">Falar com especialista</a>
</div>
</div></div>

<div class="mqw fu mpx" style="--d: 1050ms; position: relative; margin-top: 96px; overflow: hidden; -webkit-mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent); mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent)">
<div class="mq @{{ marqueeClass }}" style="display: flex; gap: 28px; width: max-content; padding: 20px 0 28px">
<sc-for list="@{{ marquee }}" as="card">
<button class="gc" onClick="@{{ card.open }}" aria-hidden="@{{ card.ariaHidden }}" tabIndex="@{{ card.tabIndex }}" aria-label="@{{ card.ariaLabel }}" style="position: relative; flex: 0 0 280px; height: 380px; border-radius: 24px; overflow: hidden; border: 1px solid rgba(253,253,253,0.1); background: rgba(253,253,253,0.05); padding: 0; cursor: pointer; text-align: left; color: #fdfdfd; font-family: inherit">
<div class="gw" aria-hidden="true" style="position: absolute; left: -30%; right: -30%; bottom: -40%; height: 85%; background: radial-gradient(50% 50% at 55% 60%, @{{ card.color }} 0%, transparent 72%); filter: blur(20px); opacity: 0.8"></div>
<div aria-hidden="true" style="position: absolute; inset: 0; background: linear-gradient(180deg, rgba(253,253,253,0.08) 0%, rgba(253,253,253,0) 40%)"></div>
<div style="position: relative; height: 100%; box-sizing: border-box; padding: 26px; display: flex; flex-direction: column; justify-content: space-between">
<span style="font-family: var(--f-m); font-size: 12px; color: rgba(253,253,253,0.75)">@{{ card.number }} — @{{ card.label }}</span>
<div style="display: flex; flex-direction: column; gap: 12px">
<span class="h4" style="font-size: clamp(24px, 2vw, 28px); line-height: 1.08">@{{ card.title }}</span>
<span style="font-size: 14px; line-height: 1.55; color: rgba(253,253,253,0.78)">@{{ card.summary }}</span>
</div>
<span class="cta" style="align-self: flex-start; display: inline-flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 600; background: rgba(9,9,10,0.55); border: 1px solid rgba(253,253,253,0.2); border-radius: 999px; padding: 9px 15px">@{{ card.cta }} <svg aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
</div>
</button>
</sc-for>
</div>
</div>
</section>
