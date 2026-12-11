{{-- How it works: a timeline that fills as the page scrolls, with no pinning --}}
<section id="como" class="px" style="position: relative; padding-top: 88px; padding-bottom: 8px">
<div class="shd rv">
<span class="kick kl">Como funciona</span>
<x-services::split-heading text="Da primeira conversa ao resultado" />
</div>
<div class="tlw" id="tlw">
<span class="rail" aria-hidden="true"><i></i></span>
<ol style="list-style: none; margin: 0; padding: 0">
<sc-for list="@{{ steps }}" as="step">
<li class="st rv" style="--d: @{{ step.delay }}">
<span class="bd" aria-hidden="true">@{{ step.number }}</span>
<div class="sc">
<div style="display: flex; flex-direction: column; gap: 6px">
<sc-if value="@{{ step.duration }}"><span style="font-family: var(--f-m); font-size: 11px; color: var(--mut)">@{{ step.duration }}</span></sc-if>
<h3 class="h3"><span style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0)">Etapa @{{ step.number }}: </span>@{{ step.title }}</h3>
</div>
<p style="margin: 0; font-size: 14px; line-height: 1.6; color: var(--mut)">@{{ step.description }}</p>
<ul style="list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 8px">
<sc-for list="@{{ step.items }}" as="item">
<li style="display: flex; gap: 10px; align-items: flex-start; font-size: 14px; line-height: 1.45"><svg aria-hidden="true" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#fdfdfd" stroke-width="2" style="flex: 0 0 15px; margin-top: 2px"><path d="M5 12l4 4 10-10"/></svg>@{{ item }}</li>
</sc-for>
</ul>
<span style="font-size: 13px; color: var(--mut); border-top: 1px solid var(--ln); padding-top: 12px">Você recebe: <strong style="color: #fdfdfd">@{{ step.outcome }}</strong></span>
</div>
</li>
</sc-for>
</ol>
</div>
</section>
