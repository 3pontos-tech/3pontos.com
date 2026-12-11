<section class="px" style="padding-top: {{ $paddingTop }}; padding-bottom: {{ $paddingBottom }}; display: flex; flex-direction: column; gap: 10px">
<div class="shd rv" style="margin-bottom: 18px">
<span class="kick kl">Dúvidas</span>
<x-services::split-heading text="Perguntas frequentes" />
</div>
<sc-for list="@{{ faq }}" as="entry">
<details class="fq rv" style="--d: @{{ entry.delay }}; border-bottom: 1px solid var(--ln)"><summary style="display: flex; justify-content: space-between; align-items: center; gap: 12px; min-height: 44px; padding: 16px 0; cursor: pointer; font-size: 15px; font-weight: 600">@{{ entry.question }}<svg class="ic" aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex: 0 0 18px"><path d="M12 5v14M5 12h14"/></svg></summary><p style="margin: 0 0 18px; font-size: 14px; line-height: 1.65; color: var(--mut)">@{{ entry.answer }}</p></details>
</sc-for>
</section>
