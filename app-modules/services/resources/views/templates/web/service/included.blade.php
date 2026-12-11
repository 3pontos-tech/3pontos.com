<section class="sec" style="background: rgba(253,253,253,0.035)">
<div class="wrap" style="display: flex; flex-direction: column; gap: clamp(40px, 4.5vw, 64px)">
<div class="shd rv" style="margin-bottom: 0">
<div style="max-width: 900px">
<span class="kick kl">O que está incluso</span>
<h2 class="h2 h2s">@{{ s.goal }}</h2>
</div>
</div>
<ul class="g4" style="list-style: none; margin: 0; padding: 0; display: grid; gap: 16px">
<sc-for list="@{{ incV }}" as="it">
<li class="rv lift" style="--d: @{{ it.d0 }}; border: 1px solid var(--ln); background: rgba(253,253,253,0.04); border-radius: 20px; padding: 28px; display: flex; flex-direction: column; gap: 14px">
<span style="font-family: var(--f-m); font-size: 12px; color: var(--mut)">@{{ it.n }}</span>
<span style="font-size: 18px; font-weight: 700">@{{ it.t }}</span>
<span style="font-size: 15px; line-height: 1.6; color: var(--mut)">@{{ it.d }}</span>
</li>
</sc-for>
</ul>
</div>
</section>
