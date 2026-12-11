<section class="px" style="margin-top: 64px; padding-top: 64px; padding-bottom: 56px; background: rgba(253,253,253,0.035); display: flex; flex-direction: column; gap: 12px">
<div class="shd rv" style="margin-bottom: 16px">
<span class="kick kl">O que está incluso</span>
<h2 class="h2 h2s">@{{ service.goal }}</h2>
</div>
<sc-for list="@{{ included }}" as="item">
<div class="rv" style="--d: @{{ item.delay }}; display: grid; grid-template-columns: 32px minmax(0, 1fr); gap: 12px; padding: 18px 0; border-top: 1px solid var(--ln)">
<span style="font-family: var(--f-m); font-size: 11px; color: var(--mut); padding-top: 3px">@{{ item.number }}</span>
<span style="display: flex; flex-direction: column; gap: 4px"><span style="font-size: 15px; font-weight: 700">@{{ item.title }}</span><span style="font-size: 14px; line-height: 1.55; color: var(--mut)">@{{ item.description }}</span></span>
</div>
</sc-for>
</section>
