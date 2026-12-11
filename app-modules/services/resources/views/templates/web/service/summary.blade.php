<div class="wrap fu" style="padding-top: 40px; display: flex; align-items: center; gap: 20px; flex-wrap: wrap">
<button onClick="@{{ backToArea }}" class="bs" style="padding: 10px 18px; font-size: 14px"><svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>Voltar</button>
<nav aria-label="Você está em" style="font-size: 14px; color: var(--mut)">Serviços / <button onClick="@{{ backToArea }}" style="background: none; border: 0; padding: 0; color: var(--mut); font: inherit; text-decoration: underline; text-underline-offset: 3px; cursor: pointer">@{{ serviceArea.shortName }}</button> / <span style="color: #fdfdfd">@{{ service.title }}</span></nav>
</div>

<section class="wrap sp" style="padding-top: 56px; padding-bottom: 120px; display: grid; gap: 72px; align-items: start">
<div style="display: flex; flex-direction: column; gap: 28px">
<span class="kick fu" style="--d: 80ms">@{{ serviceArea.shortName }}</span>
<h1 class="fu" style="--d: 160ms; margin: 0; font-family: var(--f-d); font-weight: 500; font-size: var(--t-h1); line-height: 1.03; letter-spacing: -0.015em">@{{ service.title }}</h1>
<p class="lead fu" style="--d: 260ms">@{{ service.description }}</p>
<div class="fu" style="--d: 360ms; display: flex; gap: 12px; flex-wrap: wrap; margin-top: 8px">
<a href="#contato" class="bp">Falar com especialista <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
</div>
</div>
<dl class="fu" style="--d: 300ms; margin: 0; border-radius: 28px; border: 1px solid var(--ln); background: rgba(253,253,253,0.04); overflow: hidden">
<div style="padding: 32px; display: flex; flex-direction: column; gap: 8px; border-bottom: 1px solid var(--ln)"><dt class="kick">Modelo de contratação</dt><dd class="h3" style="margin: 0">@{{ service.engagementModel }}</dd><dd style="margin: 0; font-size: 14px; color: var(--mut)">Investimento definido conforme o escopo</dd></div>
<div style="padding: 28px 32px; display: flex; flex-direction: column; gap: 6px; border-bottom: 1px solid var(--ln)"><dt class="kick">Para quem</dt><dd style="margin: 0; font-size: 17px; font-weight: 600">@{{ service.audience }}</dd></div>
<div style="padding: 28px 32px; display: flex; flex-direction: column; gap: 6px"><dt class="kick">Você recebe</dt><dd style="margin: 0; font-size: 17px; font-weight: 600">@{{ service.deliverable }}</dd></div>
</dl>
</section>
