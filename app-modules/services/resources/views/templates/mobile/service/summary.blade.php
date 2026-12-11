<section class="px" style="padding-top: 16px; padding-bottom: 8px; display: flex; flex-direction: column; gap: 18px">
<button onClick="@{{ backToArea }}" aria-label="Voltar para @{{ serviceArea.shortName }}" style="align-self: flex-start; display: inline-flex; align-items: center; gap: 8px; min-height: 44px; margin-left: -8px; padding: 0 8px; background: none; border: 0; color: #fdfdfd; font-family: inherit; font-size: 15px; font-weight: 600; cursor: pointer"><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>@{{ serviceArea.shortName }}</button>
<span class="kick fu" style="--d: 40ms">@{{ serviceArea.shortName }}</span>
<h1 class="fu" style="--d: 120ms; margin: 0; font-family: var(--f-d); font-weight: 500; font-size: 40px; line-height: 1.04; letter-spacing: -0.012em">@{{ service.title }}</h1>
<p class="lead fu" style="--d: 220ms; font-size: 15px">@{{ service.description }}</p>
<dl class="fu" style="--d: 320ms; margin: 10px 0 0; border-radius: 22px; border: 1px solid var(--ln); background: rgba(253,253,253,0.04); overflow: hidden">
<div style="padding: 20px 22px; display: flex; flex-direction: column; gap: 6px; border-bottom: 1px solid var(--ln)"><dt class="kick">Modelo de contratação</dt><dd class="h3" style="margin: 0">@{{ service.engagementModel }}</dd></div>
<div style="padding: 18px 22px; display: flex; flex-direction: column; gap: 4px; border-bottom: 1px solid var(--ln)"><dt class="kick">Para quem</dt><dd style="margin: 0; font-size: 15px; font-weight: 600">@{{ service.audience }}</dd></div>
<div style="padding: 18px 22px; display: flex; flex-direction: column; gap: 4px"><dt class="kick">Você recebe</dt><dd style="margin: 0; font-size: 15px; font-weight: 600">@{{ service.deliverable }}</dd></div>
</dl>
</section>
