{{-- Contact call to action, FAQ and footer --}}
<section id="contato" style="padding: 48px 0 0">
<div class="wrap">
<div class="rz" style="position: relative; padding: clamp(40px, 6vw, 80px) 0; display: flex; justify-content: space-between; align-items: center; gap: 40px; flex-wrap: wrap">
<div style="position: relative; display: flex; flex-direction: column; gap: 16px; max-width: 600px">
<span class="kick kl">Vamos conversar</span>
<x-services::split-heading text="Não sabe qual serviço escolher?" />
<p class="lead bl">Conte o seu desafio e um especialista indica o melhor caminho em uma conversa de 30 minutos.</p>
</div>
<a href="mailto:contato@3pontos.com?subject=Quero%20agendar%20uma%20conversa" class="bp" style="position: relative; padding: 18px 30px; font-size: 16px">Agendar conversa <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
</div>
</div>
<div class="sec wrap sp" style="display: grid; gap: 72px; align-items: start">
<div class="rv" style="display: flex; flex-direction: column; gap: 18px">
<span class="kick kl">Dúvidas</span>
<x-services::split-heading text="Perguntas frequentes" />
<p class="lead bl">Não encontrou o que procurava? <a href="#contato" style="color: #fdfdfd">Fale com a gente</a>.</p>
</div>
<div style="display: flex; flex-direction: column">
<sc-for list="@{{ faq }}" as="entry">
<details class="fq rv" style="--d: @{{ entry.delay }}; border-bottom: 1px solid var(--ln)"><summary style="display: flex; justify-content: space-between; align-items: center; gap: 16px; min-height: 44px; padding: 24px 0; cursor: pointer; font-size: 17px; font-weight: 600">@{{ entry.question }}<svg class="ic" aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex: 0 0 20px"><path d="M12 5v14M5 12h14"/></svg></summary><p style="margin: 0 0 24px; font-size: 15px; line-height: 1.7; color: var(--mut); max-width: 560px">@{{ entry.answer }}</p></details>
</sc-for>
</div>
</div>
<footer style="border-top: 1px solid var(--ln)">
<div class="wrap" style="padding-top: 36px; padding-bottom: 36px; display: flex; justify-content: space-between; gap: 16px; flex-wrap: wrap; font-size: 14px; color: var(--mut)">
<span style="font-family: var(--f-d); font-size: 20px; color: #fdfdfd">3pts</span>
<span>Rua Gomes de Carvalho, 1629 · Vila Olímpia · São Paulo</span>
</div>
</footer>
</section>
