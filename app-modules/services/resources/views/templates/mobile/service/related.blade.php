<section style="padding: 64px 0 32px; display: flex; flex-direction: column; gap: 16px">
<h2 class="px rv h3">@{{ relatedTitle }}</h2>
<div class="rv" style="--d: 100ms; display: flex; gap: 10px; overflow-x: auto; scroll-snap-type: x mandatory; padding: 0 24px; scroll-padding: 0 24px; scrollbar-width: none">
<sc-for list="@{{ relatedServices }}" as="related">
<button class="pr" onClick="@{{ related.open }}" style="position: relative; flex: 0 0 168px; height: 168px; scroll-snap-align: start; border-radius: 18px; overflow: hidden; border: 1px solid rgba(253,253,253,0.1); background: rgba(253,253,253,0.05); padding: 0; text-align: left; color: #fdfdfd; font-family: inherit; cursor: pointer">
<div aria-hidden="true" style="position: absolute; left: -30%; right: -30%; bottom: -50%; height: 90%; background: radial-gradient(50% 50% at 50% 55%, @{{ related.color }} 0%, transparent 72%); filter: blur(14px); opacity: 0.85"></div>
<span style="position: absolute; left: 16px; right: 16px; top: 16px; font-family: var(--f-d); font-size: 19px; font-weight: 500; line-height: 1.12">@{{ related.title }}</span>
<span style="position: absolute; left: 16px; right: 16px; bottom: 14px; font-family: var(--f-m); font-size: 10px; color: rgba(253,253,253,0.75)">@{{ related.label }}</span>
</button>
</sc-for>
</div>
</section>
