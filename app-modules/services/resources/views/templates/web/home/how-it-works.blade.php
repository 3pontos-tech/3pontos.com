{{--
    How it works: step tabs and panel. Pinned while it fits the viewport, and scrolling advances the steps;
    otherwise it stays in the flow and the tabs and arrows work on click. It never shrinks.
--}}
<section id="como" class="sec" style="position: relative">
<div class="wrap">
<div class="shd rv">
<div>
<span class="kick kl">Como funciona</span>
<x-services::split-heading text="Da primeira conversa ao resultado" />
</div>
<div class="bl aside scrollhint" style="display: flex; align-items: center; gap: 14px; font-size: 14px; color: var(--mut)"><span class="mouse" aria-hidden="true"></span><span>Role para avançar · <strong style="color: #fdfdfd; font-weight: 600">@{{ currentStep.number }}</strong> / 04</span></div>
</div>
</div>
<div class="pinbox" style="position: relative; height: calc(var(--ph, 640px) + 300vh)">
<div class="snaps" aria-hidden="true"></div>
<div class="pin-in" style="position: sticky; top: var(--pt, 96px)">
<div class="wrap" style="position: relative; min-height: var(--pm, 0px); display: flex; flex-direction: column; gap: 32px">
<div role="tablist" aria-label="Etapas" class="g4 rv" style="--d: 120ms; display: grid; gap: 24px">
<sc-for list="@{{ stepTabs }}" as="step">
<button class="tb tbp" role="tab" aria-selected="@{{ step.selected }}" onClick="@{{ step.select }}" onKeyDown="@{{ step.arrowKeys }}" tabIndex="@{{ step.tabIndex }}" style="--f: @{{ step.fill }}; opacity: @{{ step.opacity }}">
<span style="font-family: var(--f-m); font-size: 12px; color: var(--mut)">@{{ step.meta }}</span>
<span style="font-size: 18px; font-weight: 700">@{{ step.title }}</span>
</button>
</sc-for>
</div>
<div role="tabpanel" class="rz" style="--d: 200ms; position: relative; overflow: hidden; border-radius: 28px; border: 1px solid var(--ln); background: rgba(253,253,253,0.04)">
<div aria-hidden="true" style="position: absolute; inset: 0; background: radial-gradient(45% 80% at 90% 0%, rgba(253,253,253,0.08) 0%, transparent 70%)"></div>
<div aria-hidden="true" style="position: absolute; left: 0; bottom: 0; height: 2px; width: 100%; background: linear-gradient(90deg, rgba(253,253,253,0.2), #fdfdfd); transform-origin: 0 50%; transform: scaleX(var(--cp, 0))"></div>
<div class="sp stp" style="position: relative; display: grid; gap: 56px; padding: 40px 48px; align-items: center">
<div style="display: flex; flex-direction: column; gap: 18px">
<span aria-hidden="true" style="font-family: var(--f-d); font-size: 92px; font-weight: 500; line-height: 0.85; color: transparent; -webkit-text-stroke: 1px rgba(253,253,253,0.32)">@{{ currentStep.number }}</span>
<span class="h3">@{{ currentStep.title }}</span>
<span class="lead" style="font-size: 16px; max-width: 420px">@{{ currentStep.description }}</span>
</div>
<div style="display: flex; flex-direction: column; gap: 18px">
<ul style="list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 10px">
<sc-for list="@{{ currentStep.items }}" as="item">
<li class="gl stpi" style="display: flex; gap: 14px; align-items: center; padding: 17px 20px; border-radius: 14px; font-size: 15px; line-height: 1.5"><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fdfdfd" stroke-width="2" style="flex: 0 0 18px"><path d="M5 12l4 4 10-10"/></svg>@{{ item }}</li>
</sc-for>
</ul>
<div style="display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; padding-top: 14px">
<span style="font-size: 14px; color: var(--mut)">Você recebe: <strong style="color: #fdfdfd">@{{ currentStep.outcome }}</strong></span>
<div style="display: flex; gap: 8px">
<button onClick="@{{ previousStep }}" aria-label="Etapa anterior" class="bs" style="width: 46px; height: 46px; padding: 0; justify-content: center"><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M11 6l-6 6 6 6"/></svg></button>
<button onClick="@{{ nextStep }}" aria-label="Próxima etapa" class="bp" style="width: 46px; height: 46px; padding: 0; justify-content: center"><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
