@verbatim
    <div style="position: relative; min-height: 100vh; background: #09090a; color: #fdfdfd; font-family: var(--f-b)">
    <div id="scr" inert="{{scrInert}}" style="position: relative; min-height: 100vh; overflow-x: clip; background: linear-gradient(180deg, #09090a 0%, #1b1b1c 40%, #2c2c2d 75%, #353536 100%); color: #fdfdfd; font-family: var(--f-b)">

    <header class="hd">
    <span class="prog" aria-hidden="true"></span>
    <sc-if value="{{isHome}}" hint-placeholder-val="{{ true }}">
    <button onClick="{{goTop}}" aria-label="3pontos, voltar ao início da página" style="background: none; border: 0; padding: 0; min-height: 44px; color: #fdfdfd; font-family: var(--f-d); font-size: 22px; font-weight: 500; cursor: pointer">3pontos</button>
    </sc-if>
    <sc-if value="{{isDetail}}" hint-placeholder-val="{{ false }}">
    <button onClick="{{goHome}}" aria-label="Voltar para {{sc.tab}}" style="display: inline-flex; align-items: center; gap: 8px; min-height: 44px; margin-left: -8px; padding: 0 8px; background: none; border: 0; color: #fdfdfd; font-family: inherit; font-size: 15px; font-weight: 600; cursor: pointer"><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>{{sc.tab}}</button>
    </sc-if>
    <button class="ib mb" onClick="{{openMenu}}" aria-label="Abrir menu" aria-expanded="{{menuOpen}}" aria-controls="menu"><svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 8h16M4 16h10"/></svg></button>
    </header>

    <sc-if value="{{isHome}}" hint-placeholder-val="{{ true }}">
    <main>
    <!-- HERO -->
    <section style="position: relative; overflow: hidden; margin-top: -61px; padding: 112px 0 8px">
    <div aria-hidden="true" style="position: absolute; inset: 0; background-image: linear-gradient(rgba(253,253,253,0.06) 1px, transparent 1px), linear-gradient(90deg, rgba(253,253,253,0.06) 1px, transparent 1px); background-size: 48px 48px; -webkit-mask-image: radial-gradient(90% 60% at 50% 20%, #000 0%, transparent 100%); mask-image: radial-gradient(90% 60% at 50% 20%, #000 0%, transparent 100%)"></div>
    <div class="blob" aria-hidden="true" style="width: 420px; height: 420px; left: -40px; top: -200px; background: radial-gradient(closest-side, rgba(253,253,253,0.12), transparent)"></div>
    <div class="px hpx" style="position: relative; display: flex; flex-direction: column; gap: 22px">
    <div class="hfd" style="display: flex; flex-direction: column; gap: 22px">
    <span class="kick fu" style="--d: 0ms; align-self: flex-start; display: inline-flex; align-items: center; gap: 8px; border: 1px solid rgba(253,253,253,0.14); border-radius: 999px; padding: 7px 13px"><span aria-hidden="true" style="width: 5px; height: 5px; border-radius: 50%; background: #fdfdfd; box-shadow: 0 0 10px #fdfdfd"></span>Serviços 3 Pontos</span>
    <h1 aria-label="Do edital ao código: soluções para sua empresa crescer" style="margin: 0; font-family: var(--f-d); font-weight: 500; font-size: 40px; line-height: 1.04; letter-spacing: -0.015em"><span aria-hidden="true"><span class="w" style="--i: 0">Do</span> <span class="w" style="--i: 1">edital</span> <span class="w" style="--i: 2">ao</span> <span class="w" style="--i: 3">código:</span> <span class="w" style="--i: 4; color: #9d9d9e">soluções</span> <span class="w" style="--i: 5; color: #9d9d9e">para</span> <span class="w" style="--i: 6; color: #9d9d9e">sua</span> <span class="w" style="--i: 7; color: #9d9d9e">empresa</span> <span class="w" style="--i: 8; color: #9d9d9e">crescer</span></span></h1>
    <p class="lead fu" style="--d: 650ms">IA, Marketing, licitações, gestão, RH e apps em um só ecossistema.</p>
    </div>
    <div class="fu" style="--d: 780ms; display: flex; flex-direction: column; gap: 10px">
    <button id="hcta" onClick="{{goServices}}" class="bp">Ver serviços por área <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M6 13l6 6 6-6"/></svg></button>
    </div>
    </div>

    <div id="car" class="fu" onScroll="{{onScroll}}" aria-label="Áreas de serviço" style="--d: 1000ms; display: flex; gap: 12px; overflow-x: auto; scroll-snap-type: x mandatory; padding: 36px 24px 12px; scroll-padding: 0 24px; scrollbar-width: none">
    <sc-for list="{{cards}}" as="c" hint-placeholder-count="6">
    <button class="pr" onClick="{{c.open}}" aria-label="{{c.aria}}" style="position: relative; flex: 0 0 272px; height: 300px; scroll-snap-align: start; border-radius: 24px; overflow: hidden; border: 1px solid rgba(253,253,253,0.1); background: rgba(253,253,253,0.05); padding: 0; text-align: left; color: #fdfdfd; font-family: inherit; cursor: pointer">
    <div class="cc" aria-hidden="true" style="position: absolute; left: -30%; right: -30%; bottom: -40%; height: 85%; background: radial-gradient(50% 50% at 55% 60%, {{c.color}} 0%, transparent 72%); filter: blur(20px); opacity: {{c.glow}}; transform: scale({{c.sc}})"></div>
    <div aria-hidden="true" style="position: absolute; inset: 0; background: linear-gradient(180deg, rgba(253,253,253,0.08) 0%, rgba(253,253,253,0) 40%)"></div>
    <div style="position: relative; height: 100%; box-sizing: border-box; padding: 22px; display: flex; flex-direction: column; justify-content: space-between">
    <span style="font-family: var(--f-m); font-size: 11px; color: rgba(253,253,253,0.75)">{{c.num}} — {{c.label}}</span>
    <div style="display: flex; flex-direction: column; gap: 10px">
    <span class="h3" style="line-height: 1.06">{{c.title}}</span>
    <span style="font-size: 14px; line-height: 1.5; color: rgba(253,253,253,0.78)">{{c.short}}</span>
    </div>
    <span style="align-self: flex-start; display: inline-flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 600; background: rgba(9,9,10,0.55); border: 1px solid rgba(253,253,253,0.2); border-radius: 999px; padding: 9px 15px">{{c.cta}} <svg aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
    </div>
    </button>
    </sc-for>
    </div>
    <div class="px fu" style="--d: 1100ms; display: flex; align-items: center; justify-content: space-between">
    <div role="group" aria-label="Escolher área no carrossel" style="display: flex; margin-left: -3px">
    <sc-for list="{{dots}}" as="d" hint-placeholder-count="6">
    <button class="dot" onClick="{{d.go}}" aria-label="{{d.aria}}" aria-current="{{d.cur}}"><span style="width: {{d.w}}; background: {{d.bg}}"></span></button>
    </sc-for>
    </div>
    <span style="font-size: 12px; color: var(--mut)">{{counter}}</span>
    </div>
    </section>

    <!-- COMO FUNCIONA: linha do tempo, sem rolagem presa -->
    <section id="como" class="px" style="position: relative; padding-top: 88px; padding-bottom: 8px">
    <div class="shd rv">
    <span class="kick kl">Como funciona</span>
    <h2 class="h2 sx"><span aria-hidden="true"><span class="wd"><span style="--i: 0">Da</span></span> <span class="wd"><span style="--i: 1">primeira</span></span> <span class="wd"><span style="--i: 2">conversa</span></span> <span class="wd"><span style="--i: 3">ao</span></span> <span class="wd"><span style="--i: 4">resultado</span></span></span><span style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0)">Da primeira conversa ao resultado</span></h2>
    </div>
    <div class="tlw" id="tlw">
    <span class="rail" aria-hidden="true"><i></i></span>
    <ol style="list-style: none; margin: 0; padding: 0">
    <sc-for list="{{steps}}" as="st" hint-placeholder-count="4">
    <li class="st rv" style="--d: {{st.d0}}">
    <span class="bd" aria-hidden="true">{{st.n}}</span>
    <div class="sc">
    <div style="display: flex; flex-direction: column; gap: 6px">
    <sc-if value="{{st.dur}}"><span style="font-family: var(--f-m); font-size: 11px; color: var(--mut)">{{st.dur}}</span></sc-if>
    <h3 class="h3"><span style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0)">Etapa {{st.n}}: </span>{{st.t}}</h3>
    </div>
    <p style="margin: 0; font-size: 14px; line-height: 1.6; color: var(--mut)">{{st.d}}</p>
    <ul style="list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 8px">
    <sc-for list="{{st.items}}" as="it" hint-placeholder-count="3">
    <li style="display: flex; gap: 10px; align-items: flex-start; font-size: 14px; line-height: 1.45"><svg aria-hidden="true" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#fdfdfd" stroke-width="2" style="flex: 0 0 15px; margin-top: 2px"><path d="M5 12l4 4 10-10"/></svg>{{it.x}}</li>
    </sc-for>
    </ul>
    <span style="font-size: 13px; color: var(--mut); border-top: 1px solid var(--ln); padding-top: 12px">Você recebe: <strong style="color: #fdfdfd">{{st.out}}</strong></span>
    </div>
    </li>
    </sc-for>
    </ol>
    </div>
    </section>


    <!-- SERVIÇOS POR ÁREA: todas as áreas em sequência, com índice fixo no topo -->
    <section id="servicos" style="position: relative; padding: 88px 0 48px">
    <div class="fbg" aria-hidden="true"></div>
    <div class="px shd rv" style="position: relative; margin-bottom: 18px">
    <span class="kick kl">Serviços por área</span>
    <h2 class="h2 sx"><span aria-hidden="true"><span class="wd"><span style="--i: 0">Escolha</span></span> <span class="wd"><span style="--i: 1">por</span></span> <span class="wd"><span style="--i: 2">onde</span></span> <span class="wd"><span style="--i: 3">começar</span></span></span><span style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0)">Escolha por onde começar</span></h2>
    </div>
    <nav id="chips" class="chips" aria-label="Filtrar serviços por área">
    <div class="sn" style="display: flex; gap: 8px; overflow-x: auto; padding: 10px 56px 10px 24px; scroll-padding: 0 56px 0 24px; scrollbar-width: none; -webkit-mask-image: linear-gradient(90deg, #000 calc(100% - 56px), transparent); mask-image: linear-gradient(90deg, #000 calc(100% - 56px), transparent)">
    <sc-for list="{{chips}}" as="k" hint-placeholder-count="6">
    <button class="chip" onClick="{{k.go}}" aria-pressed="{{k.cur}}" style="border: 1px solid {{k.bd}}; background: {{k.bg}}; color: {{k.fg}}">{{k.tab}}</button>
    </sc-for>
    </div>
    <div aria-hidden="true" style="margin: 0 24px; height: 2px; border-radius: 1px; background: rgba(253,253,253,0.1); overflow: hidden"><div style="height: 100%; background: #fdfdfd; transform-origin: 0 50%; transform: scaleX(var(--cp2, 0))"></div></div>
    </nav>
    <div id="svl" class="px rv" style="position: relative" aria-live="polite">
    <sc-for list="{{groups}}" as="g" hint-placeholder-count="1">
    <section id="{{g.id}}" aria-labelledby="{{g.hid}}" style="padding-top: 28px">
    <div class="ah" style="display: flex; flex-direction: column; gap: 8px; margin-bottom: 14px">
    <span style="font-family: var(--f-m); font-size: 11px; color: var(--mut)">Área {{g.n}} · {{g.count}}</span>
    <h3 id="{{g.hid}}" class="h3">{{g.name}}</h3>
    <p style="margin: 0; font-size: 14px; line-height: 1.6; color: var(--mut)">{{g.intro}}</p>
    </div>
    <ul style="list-style: none; margin: 0; padding: 0">
    <sc-for list="{{g.rows}}" as="c" hint-placeholder-count="3">
    <li style="--k: {{c.k}}">
    <button class="row pr" data-sid="{{c.sid}}" onClick="{{c.open}}">
    <span aria-hidden="true" style="position: relative; width: 48px; height: 48px; border-radius: 14px; overflow: hidden; background: rgba(9,9,10,0.45)"><span style="position: absolute; inset: 0; background: radial-gradient(80% 80% at 50% 100%, {{c.color}} 0%, transparent 75%)"></span><span class="gl" style="position: absolute; inset: 0; border-radius: 14px"></span><span style="position: absolute; inset: 0; display: grid; place-items: center; font-family: var(--f-m); font-size: 11px; color: rgba(253,253,253,0.9)">{{c.pos}}</span></span>
    <span style="display: flex; flex-direction: column; gap: 4px"><span class="h4">{{c.title}}</span><span style="font-size: 14px; line-height: 1.45; color: var(--mut)">{{c.short}}</span></span>
    <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#a9a9aa" stroke-width="2"><path d="M7 17L17 7M9 7h8v8"/></svg>
    </button>
    </li>
    </sc-for>
    </ul>
    <sc-if value="{{g.hasNext}}">
    <button class="nxa" onClick="{{g.next}}"><span style="display: flex; flex-direction: column; gap: 4px; text-align: left"><span class="kick">Próxima área</span><span style="font-size: 16px; font-weight: 700">{{g.nextName}}</span></span><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
    </sc-if>
    </section>
    </sc-for>
    </div>
    </section>

    <!-- CONTATO -->
    <section id="contato" class="px" style="padding-top: 40px">
    <div class="rz" style="position: relative; padding: 36px 0; display: flex; flex-direction: column; gap: 16px">
    <span class="kick kl" style="position: relative">Vamos conversar</span>
    <h2 class="h2 sx" style="position: relative"><span aria-hidden="true"><span class="wd"><span style="--i: 0">Não</span></span> <span class="wd"><span style="--i: 1">sabe</span></span> <span class="wd"><span style="--i: 2">qual</span></span> <span class="wd"><span style="--i: 3">serviço</span></span> <span class="wd"><span style="--i: 4">escolher?</span></span></span><span style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0)">Não sabe qual serviço escolher?</span></h2>
    <p class="lead bl" style="position: relative; font-size: 15px">Um especialista indica o melhor caminho em 30 minutos.</p>
    <a href="mailto:contato@3pontos.com?subject=Quero%20agendar%20uma%20conversa" class="bp" style="position: relative; margin-top: 6px">Agendar conversa <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
    </div>
    </section>

    <!-- FAQ -->
    <section class="px" style="padding-top: 88px; padding-bottom: 56px; display: flex; flex-direction: column; gap: 10px">
    <div class="shd rv" style="margin-bottom: 18px">
    <span class="kick kl">Dúvidas</span>
    <h2 class="h2 sx"><span aria-hidden="true"><span class="wd"><span style="--i: 0">Perguntas</span></span> <span class="wd"><span style="--i: 1">frequentes</span></span></span><span style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0)">Perguntas frequentes</span></h2>
    </div>
    <sc-for list="{{faq}}" as="f" hint-placeholder-count="5">
    <details class="fq rv" style="--d: {{f.d0}}; border-bottom: 1px solid var(--ln)"><summary style="display: flex; justify-content: space-between; align-items: center; gap: 12px; min-height: 44px; padding: 16px 0; cursor: pointer; font-size: 15px; font-weight: 600">{{f.q}}<svg class="ic" aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex: 0 0 18px"><path d="M12 5v14M5 12h14"/></svg></summary><p style="margin: 0 0 18px; font-size: 14px; line-height: 1.65; color: var(--mut)">{{f.a}}</p></details>
    </sc-for>
    </section>
    <footer class="px" style="border-top: 1px solid var(--ln); padding-top: 28px; padding-bottom: 36px; display: flex; flex-direction: column; gap: 8px; font-size: 13px; color: var(--mut)">
    <span style="font-family: var(--f-d); font-size: 18px; color: #fdfdfd">3pts</span>
    <span>Rua Gomes de Carvalho, 1629 · Vila Olímpia · São Paulo</span>
    </footer>
    </main>
    </sc-if>

    <sc-if value="{{isDetail}}" hint-placeholder-val="{{ false }}">
    <main>
    <section class="px" style="padding-top: 32px; padding-bottom: 8px; display: flex; flex-direction: column; gap: 18px">
    <span class="kick fu" style="--d: 40ms">{{sc.tab}}</span>
    <h1 class="fu" style="--d: 120ms; margin: 0; font-family: var(--f-d); font-weight: 500; font-size: 40px; line-height: 1.04; letter-spacing: -0.012em">{{s.title}}</h1>
    <p class="lead fu" style="--d: 220ms; font-size: 15px">{{s.desc}}</p>
    <dl class="fu" style="--d: 320ms; margin: 10px 0 0; border-radius: 22px; border: 1px solid var(--ln); background: rgba(253,253,253,0.04); overflow: hidden">
    <div style="padding: 20px 22px; display: flex; flex-direction: column; gap: 6px; border-bottom: 1px solid var(--ln)"><dt class="kick">Modelo de contratação</dt><dd class="h3" style="margin: 0">{{s.model}}</dd></div>
    <div style="padding: 18px 22px; display: flex; flex-direction: column; gap: 4px; border-bottom: 1px solid var(--ln)"><dt class="kick">Para quem</dt><dd style="margin: 0; font-size: 15px; font-weight: 600">{{s.who}}</dd></div>
    <div style="padding: 18px 22px; display: flex; flex-direction: column; gap: 4px"><dt class="kick">Você recebe</dt><dd style="margin: 0; font-size: 15px; font-weight: 600">{{s.deliver}}</dd></div>
    </dl>
    </section>

    <section class="px" style="margin-top: 64px; padding-top: 64px; padding-bottom: 56px; background: rgba(253,253,253,0.035); display: flex; flex-direction: column; gap: 12px">
    <div class="shd rv" style="margin-bottom: 16px">
    <span class="kick kl">O que está incluso</span>
    <h2 class="h2 h2s">{{s.goal}}</h2>
    </div>
    <sc-for list="{{incV}}" as="it" hint-placeholder-count="4">
    <div class="rv" style="--d: {{it.d0}}; display: grid; grid-template-columns: 32px minmax(0, 1fr); gap: 12px; padding: 18px 0; border-top: 1px solid var(--ln)">
    <span style="font-family: var(--f-m); font-size: 11px; color: var(--mut); padding-top: 3px">{{it.n}}</span>
    <span style="display: flex; flex-direction: column; gap: 4px"><span style="font-size: 15px; font-weight: 700">{{it.t}}</span><span style="font-size: 14px; line-height: 1.55; color: var(--mut)">{{it.d}}</span></span>
    </div>
    </sc-for>
    </section>

    <section style="padding: 64px 0 32px; display: flex; flex-direction: column; gap: 16px">
    <h2 class="px rv h3">{{othersTitle}}</h2>
    <div class="rv" style="--d: 100ms; display: flex; gap: 10px; overflow-x: auto; scroll-snap-type: x mandatory; padding: 0 24px; scroll-padding: 0 24px; scrollbar-width: none">
    <sc-for list="{{others}}" as="o" hint-placeholder-count="5">
    <button class="pr" onClick="{{o.open}}" style="position: relative; flex: 0 0 168px; height: 168px; scroll-snap-align: start; border-radius: 18px; overflow: hidden; border: 1px solid rgba(253,253,253,0.1); background: rgba(253,253,253,0.05); padding: 0; text-align: left; color: #fdfdfd; font-family: inherit; cursor: pointer">
    <div aria-hidden="true" style="position: absolute; left: -30%; right: -30%; bottom: -50%; height: 90%; background: radial-gradient(50% 50% at 50% 55%, {{o.color}} 0%, transparent 72%); filter: blur(14px); opacity: 0.85"></div>
    <span style="position: absolute; left: 16px; right: 16px; top: 16px; font-family: var(--f-d); font-size: 19px; font-weight: 500; line-height: 1.12">{{o.title}}</span>
    <span style="position: absolute; left: 16px; right: 16px; bottom: 14px; font-family: var(--f-m); font-size: 10px; color: rgba(253,253,253,0.75)">{{o.label}}</span>
    </button>
    </sc-for>
    </div>
    </section>

    <section class="px" style="padding-top: 32px; padding-bottom: 32px; display: flex; flex-direction: column; gap: 10px">
    <div class="shd rv" style="margin-bottom: 18px">
    <span class="kick kl">Dúvidas</span>
    <h2 class="h2 sx"><span aria-hidden="true"><span class="wd"><span style="--i: 0">Perguntas</span></span> <span class="wd"><span style="--i: 1">frequentes</span></span></span><span style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0)">Perguntas frequentes</span></h2>
    </div>
    <sc-for list="{{faq}}" as="f" hint-placeholder-count="5">
    <details class="fq rv" style="--d: {{f.d0}}; border-bottom: 1px solid var(--ln)"><summary style="display: flex; justify-content: space-between; align-items: center; gap: 12px; min-height: 44px; padding: 16px 0; cursor: pointer; font-size: 15px; font-weight: 600">{{f.q}}<svg class="ic" aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex: 0 0 18px"><path d="M12 5v14M5 12h14"/></svg></summary><p style="margin: 0 0 18px; font-size: 14px; line-height: 1.65; color: var(--mut)">{{f.a}}</p></details>
    </sc-for>
    </section>

    <div style="position: sticky; bottom: 0; z-index: 10; padding: 16px 24px 22px; background: linear-gradient(180deg, rgba(53,53,54,0) 0%, #353536 35%); display: flex; gap: 10px">
    <button onClick="{{goContactMenu}}" class="bp" style="flex-grow: 1; justify-content: center">Falar com especialista</button>
    </div>
    </main>
    </sc-if>
    </div>

    <!-- Contato flutuante (só na página de serviços) -->
    <div class="fab"><button onClick="{{goContact}}" class="bp">Falar com especialista <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button></div>

    <!-- Menu -->
    <div id="menu" class="menu" data-open="{{menuOpen}}" inert="{{menuInert}}" role="dialog" aria-modal="true" aria-label="Menu" onKeyDown="{{menuKey}}">
    <div style="height: 61px; flex: none; box-sizing: border-box; padding: 8px 12px 8px 24px; display: flex; align-items: center; justify-content: space-between">
    <span style="font-family: var(--f-d); font-size: 22px; font-weight: 500">3pontos</span>
    <button class="ib mx" onClick="{{closeMenu}}" aria-label="Fechar menu"><svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
    </div>
    <div style="flex: 1; display: flex; flex-direction: column; gap: 32px; padding: 16px 24px 28px">
    <nav aria-label="Principal" style="display: flex; flex-direction: column">
    <sc-for list="{{links}}" as="l" hint-placeholder-count="5">
    <a href="#" class="ml mi" onClick="{{l.go}}" aria-current="{{l.cur}}" style="--k: {{l.k}}">{{l.t}}</a>
    </sc-for>
    </nav>
    <div class="mi" style="--k: 5; display: flex; flex-direction: column; gap: 12px">
    <span class="kick">Ir direto para a área</span>
    <div style="display: flex; flex-wrap: wrap; gap: 8px">
    <sc-for list="{{mAreas}}" as="a" hint-placeholder-count="6">
    <button class="mc pr" onClick="{{a.go}}">{{a.tab}}</button>
    </sc-for>
    </div>
    </div>
    <button onClick="{{goContactMenu}}" class="bp mi" style="--k: 6; margin-top: auto">Fale conosco <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
    </div>
    </div>
    </div>
@endverbatim
