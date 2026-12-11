<section class="px" style="padding-top: 32px; padding-bottom: 8px; display: flex; flex-direction: column; gap: 18px">
<span class="kick fu" style="--d: 40ms">@{{ serviceArea.shortName }}</span>
<h1 class="fu" style="--d: 120ms; margin: 0; font-family: var(--f-d); font-weight: 500; font-size: 40px; line-height: 1.04; letter-spacing: -0.012em">@{{ service.title }}</h1>
<p class="lead fu" style="--d: 220ms; font-size: 15px">@{{ service.description }}</p>
<dl class="fu" style="--d: 320ms; margin: 10px 0 0; border-radius: 22px; border: 1px solid var(--ln); background: rgba(253,253,253,0.04); overflow: hidden">
<div style="padding: 20px 22px; display: flex; flex-direction: column; gap: 6px; border-bottom: 1px solid var(--ln)"><dt class="kick">Modelo de contratação</dt><dd class="h3" style="margin: 0">@{{ service.engagementModel }}</dd></div>
<div style="padding: 18px 22px; display: flex; flex-direction: column; gap: 4px; border-bottom: 1px solid var(--ln)"><dt class="kick">Para quem</dt><dd style="margin: 0; font-size: 15px; font-weight: 600">@{{ service.audience }}</dd></div>
<div style="padding: 18px 22px; display: flex; flex-direction: column; gap: 4px"><dt class="kick">Você recebe</dt><dd style="margin: 0; font-size: 15px; font-weight: 600">@{{ service.deliverable }}</dd></div>
</dl>
</section>
