<section style="padding: 0 0 144px">
<div class="wrap" style="display: flex; flex-direction: column; gap: 32px">
<div class="rv" style="display: flex; justify-content: space-between; align-items: flex-end; gap: 24px">
<h2 class="h3">@{{ relatedTitle }}</h2>
<button onClick="@{{ backToArea }}" class="bs" style="padding: 10px 18px; font-size: 14px">Ver a área</button>
</div>
<div class="rv" style="--d: 120ms; display: flex; gap: 16px; overflow-x: auto; padding: 12px 0 8px">
<sc-for list="@{{ relatedServices }}" as="related">
<button class="gc" onClick="@{{ related.open }}" style="position: relative; flex: 0 0 230px; height: 230px; border-radius: 20px; overflow: hidden; border: 1px solid rgba(253,253,253,0.1); background: rgba(253,253,253,0.05); padding: 0; cursor: pointer; text-align: left; color: #fdfdfd; font-family: inherit">
<div class="gw" aria-hidden="true" style="position: absolute; left: -30%; right: -30%; bottom: -45%; height: 90%; background: radial-gradient(50% 50% at 50% 55%, @{{ related.color }} 0%, transparent 72%); filter: blur(16px); opacity: 0.8"></div>
<div style="position: relative; height: 100%; box-sizing: border-box; padding: 20px; display: flex; flex-direction: column; justify-content: space-between">
<span style="font-family: var(--f-m); font-size: 11px; color: rgba(253,253,253,0.75)">@{{ related.label }}</span>
<span class="h4" style="font-size: 22px">@{{ related.title }}</span>
</div>
</button>
</sc-for>
</div>
</div>
</section>
