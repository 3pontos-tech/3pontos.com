@verbatim
    <div style="min-height: 100vh; background: linear-gradient(180deg, #09090a 0%, #1b1b1c 40%, #2c2c2d 75%, #353536 100%); color: #fdfdfd; font-family: var(--f-b)">
    <div class="prog" aria-hidden="true"></div>

    <header class="hd">
    <div class="wrap in" style="display: flex; align-items: center; justify-content: space-between; gap: 24px">
    <button onClick="{{goHome}}" style="background: none; border: 0; padding: 0; color: #fdfdfd; font-family: var(--f-d); font-size: 24px; font-weight: 500; cursor: pointer; min-height: 44px">3pontos</button>
    <nav class="nav" aria-label="Principal" style="display: flex; gap: 36px; font-size: 15px">
    <a href="/" class="nl">Início</a>
    <a href="/#foundations" class="nl">Sobre</a>
    <a href="#servicos" class="nl" aria-current="page">Serviços</a>
    <a href="/#community" class="nl">Comunidade</a>
    <a href="#contato" class="nl">Contato</a>
    </nav>
    <a href="#contato" class="bp" style="padding: 11px 20px; font-size: 14px">Fale conosco</a>
    </div>
    </header>

    <sc-if value="{{isHome}}" hint-placeholder-val="{{ true }}">
    <main>
    <!-- HERO -->
    <section id="hero" style="position: relative; overflow: hidden; margin-top: -89px; padding: 200px 0 96px">
    <div aria-hidden="true" style="position: absolute; inset: 0; background-image: linear-gradient(rgba(253,253,253,0.06) 1px, transparent 1px), linear-gradient(90deg, rgba(253,253,253,0.06) 1px, transparent 1px); background-size: 72px 72px; -webkit-mask-image: radial-gradient(70% 65% at 50% 25%, #000 0%, transparent 100%); mask-image: radial-gradient(70% 65% at 50% 25%, #000 0%, transparent 100%)"></div>
    <div class="blob" aria-hidden="true" style="width: 760px; height: 760px; left: 50%; top: -340px; margin-left: -380px; background: radial-gradient(closest-side, rgba(253,253,253,0.11), transparent)"></div>
    <div class="spot" aria-hidden="true"></div>
    <div class="hpx"><div class="wrap" style="position: relative; max-width: 1000px; text-align: center; display: flex; flex-direction: column; align-items: center; gap: 32px">
    <div class="hfd" style="display: flex; flex-direction: column; align-items: center; gap: 32px">
    <span class="kick fu" style="--d: 0ms; display: inline-flex; align-items: center; gap: 10px; border: 1px solid rgba(253,253,253,0.14); border-radius: 999px; padding: 8px 16px"><span aria-hidden="true" style="width: 6px; height: 6px; border-radius: 50%; background: #fdfdfd; box-shadow: 0 0 12px #fdfdfd"></span>Serviços 3 Pontos</span>
    <h1 class="h1" aria-label="Do edital ao código: soluções para sua empresa crescer" style="margin: 0; font-family: var(--f-d); font-weight: 500; font-size: var(--t-display); line-height: 1.02; letter-spacing: -0.02em"><span aria-hidden="true"><span class="w" style="--i: 0">Do</span> <span class="w" style="--i: 1">edital</span> <span class="w" style="--i: 2">ao</span> <span class="w" style="--i: 3">código:</span> <span class="w" style="--i: 4; color: #9d9d9e">soluções</span> <span class="w" style="--i: 5; color: #9d9d9e">para</span> <span class="w" style="--i: 6; color: #9d9d9e">sua</span> <span class="w" style="--i: 7; color: #9d9d9e">empresa</span> <span class="w" style="--i: 8; color: #9d9d9e">crescer</span></span></h1>
    <p class="lead fu" style="--d: 650ms; max-width: 620px">IA, Marketing, licitações, gestão, RH e apps em um só ecossistema. Escolha uma área e veja o que está incluso em cada serviço.</p>
    </div>
    <div class="fu" style="--d: 800ms; display: flex; gap: 12px; flex-wrap: wrap; justify-content: center">
    <a href="#servicos" class="bp">Ver serviços por área <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M6 13l6 6 6-6"/></svg></a>
    <a href="#contato" class="bs">Falar com especialista</a>
    </div>
    </div></div>

    <div class="mqw fu mpx" style="--d: 1050ms; position: relative; margin-top: 96px; overflow: hidden; -webkit-mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent); mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent)">
    <div class="mq {{pz}}" style="display: flex; gap: 28px; width: max-content; padding: 20px 0 28px">
    <sc-for list="{{loop}}" as="c" hint-placeholder-count="6">
    <button class="gc" onClick="{{c.open}}" aria-hidden="{{c.hid}}" tabIndex="{{c.tab}}" aria-label="{{c.aria}}" style="position: relative; flex: 0 0 280px; height: 380px; border-radius: 24px; overflow: hidden; border: 1px solid rgba(253,253,253,0.1); background: rgba(253,253,253,0.05); padding: 0; cursor: pointer; text-align: left; color: #fdfdfd; font-family: inherit">
    <div class="gw" aria-hidden="true" style="position: absolute; left: -30%; right: -30%; bottom: -40%; height: 85%; background: radial-gradient(50% 50% at 55% 60%, {{c.color}} 0%, transparent 72%); filter: blur(20px); opacity: 0.8"></div>
    <div aria-hidden="true" style="position: absolute; inset: 0; background: linear-gradient(180deg, rgba(253,253,253,0.08) 0%, rgba(253,253,253,0) 40%)"></div>
    <div style="position: relative; height: 100%; box-sizing: border-box; padding: 26px; display: flex; flex-direction: column; justify-content: space-between">
    <span style="font-family: var(--f-m); font-size: 12px; color: rgba(253,253,253,0.75)">{{c.num}} — {{c.label}}</span>
    <div style="display: flex; flex-direction: column; gap: 12px">
    <span class="h4" style="font-size: clamp(24px, 2vw, 28px); line-height: 1.08">{{c.title}}</span>
    <span style="font-size: 14px; line-height: 1.55; color: rgba(253,253,253,0.78)">{{c.short}}</span>
    </div>
    <span class="cta" style="align-self: flex-start; display: inline-flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 600; background: rgba(9,9,10,0.55); border: 1px solid rgba(253,253,253,0.2); border-radius: 999px; padding: 9px 15px">{{c.cta}} <svg aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
    </div>
    </button>
    </sc-for>
    </div>
    </div>
    </section>

    <!-- COMO FUNCIONA: abas das etapas + painel. Trava (e o scroll avança as etapas) quando cabe na tela;
         quando não cabe, fica no fluxo e as abas e setas funcionam no clique. Nunca encolhe. -->
    <section id="como" class="sec" style="position: relative">
    <div class="wrap">
    <div class="shd rv">
    <div>
    <span class="kick kl">Como funciona</span>
    <h2 class="h2 sx"><span aria-hidden="true"><span class="wd"><span style="--i: 0">Da</span></span> <span class="wd"><span style="--i: 1">primeira</span></span> <span class="wd"><span style="--i: 2">conversa</span></span> <span class="wd"><span style="--i: 3">ao</span></span> <span class="wd"><span style="--i: 4">resultado</span></span></span><span style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0)">Da primeira conversa ao resultado</span></h2>
    </div>
    <div class="bl aside scrollhint" style="display: flex; align-items: center; gap: 14px; font-size: 14px; color: var(--mut)"><span class="mouse" aria-hidden="true"></span><span>Role para avançar · <strong style="color: #fdfdfd; font-weight: 600">{{cur.n}}</strong> / 04</span></div>
    </div>
    </div>
    <div class="pinbox" style="position: relative; height: calc(var(--ph, 640px) + 300vh)">
    <div class="snaps" aria-hidden="true"></div>
    <div class="pin-in" style="position: sticky; top: var(--pt, 96px)">
    <div class="wrap" style="position: relative; min-height: var(--pm, 0px); display: flex; flex-direction: column; gap: 32px">
    <div role="tablist" aria-label="Etapas" class="g4 rv" style="--d: 120ms; display: grid; gap: 24px">
    <sc-for list="{{stepsV}}" as="st" hint-placeholder-count="4">
    <button class="tb tbp" role="tab" aria-selected="{{st.sel}}" onClick="{{st.pick}}" onKeyDown="{{st.key}}" tabIndex="{{st.ti}}" style="--f: {{st.f}}; opacity: {{st.op}}">
    <span style="font-family: var(--f-m); font-size: 12px; color: var(--mut)">{{st.meta}}</span>
    <span style="font-size: 18px; font-weight: 700">{{st.t}}</span>
    </button>
    </sc-for>
    </div>
    <div role="tabpanel" class="rz" style="--d: 200ms; position: relative; overflow: hidden; border-radius: 28px; border: 1px solid var(--ln); background: rgba(253,253,253,0.04)">
    <div aria-hidden="true" style="position: absolute; inset: 0; background: radial-gradient(45% 80% at 90% 0%, rgba(253,253,253,0.08) 0%, transparent 70%)"></div>
    <div aria-hidden="true" style="position: absolute; left: 0; bottom: 0; height: 2px; width: 100%; background: linear-gradient(90deg, rgba(253,253,253,0.2), #fdfdfd); transform-origin: 0 50%; transform: scaleX(var(--cp, 0))"></div>
    <div class="sp stp" style="position: relative; display: grid; gap: 56px; padding: 40px 48px; align-items: center">
    <div style="display: flex; flex-direction: column; gap: 18px">
    <span aria-hidden="true" style="font-family: var(--f-d); font-size: 92px; font-weight: 500; line-height: 0.85; color: transparent; -webkit-text-stroke: 1px rgba(253,253,253,0.32)">{{cur.n}}</span>
    <span class="h3">{{cur.t}}</span>
    <span class="lead" style="font-size: 16px; max-width: 420px">{{cur.d}}</span>
    </div>
    <div style="display: flex; flex-direction: column; gap: 18px">
    <ul style="list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 10px">
    <sc-for list="{{cur.items}}" as="it" hint-placeholder-count="3">
    <li class="gl stpi" style="display: flex; gap: 14px; align-items: center; padding: 17px 20px; border-radius: 14px; font-size: 15px; line-height: 1.5"><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fdfdfd" stroke-width="2" style="flex: 0 0 18px"><path d="M5 12l4 4 10-10"/></svg>{{it.x}}</li>
    </sc-for>
    </ul>
    <div style="display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; padding-top: 14px">
    <span style="font-size: 14px; color: var(--mut)">Você recebe: <strong style="color: #fdfdfd">{{cur.out}}</strong></span>
    <div style="display: flex; gap: 8px">
    <button onClick="{{prevStep}}" aria-label="Etapa anterior" class="bs" style="width: 46px; height: 46px; padding: 0; justify-content: center"><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M11 6l-6 6 6 6"/></svg></button>
    <button onClick="{{nextStep}}" aria-label="Próxima etapa" class="bp" style="width: 46px; height: 46px; padding: 0; justify-content: center"><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
    </div>
    </div>
    </div>
    </div>
    </div>
    </div>
    </div>
    </div>
    </section>

    <!-- SERVIÇOS POR ÁREA: o título corre com a página; abas e painel travam logo abaixo do cabeçalho -->
    <section id="servicos" class="sec" style="position: relative; padding-bottom: 72px">
    <div class="fbg" aria-hidden="true"></div>
    <div class="wrap" style="position: relative">
    <div class="shd rv">
    <div>
    <span class="kick kl">Serviços por área</span>
    <h2 class="h2 sx"><span aria-hidden="true"><span class="wd"><span style="--i: 0">Escolha</span></span> <span class="wd"><span style="--i: 1">por</span></span> <span class="wd"><span style="--i: 2">onde</span></span> <span class="wd"><span style="--i: 3">começar</span></span></span><span style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0)">Escolha por onde começar</span></h2>
    </div>
    <p class="lead bl aside">{{catCount}} áreas, {{totalLabel}}. Escolha uma área e passe o mouse nos serviços para ver a prévia.</p>
    </div>
    </div>
    <div class="pinbox" style="position: relative; height: calc(var(--ph2, 760px) + 480vh)">
    <div class="snaps" aria-hidden="true"></div>
    <div class="pin-in" style="position: sticky; top: var(--pt2, 96px)">
    <div class="wrap" style="position: relative; min-height: var(--pm2, 0px); display: flex; flex-direction: column; gap: clamp(20px, calc((100vh - 500px) / 10), 40px)">
    <div role="tablist" aria-label="Áreas de serviço" class="g6 rv" style="--d: 120ms; display: grid; gap: 20px">
    <sc-for list="{{tabs}}" as="k" hint-placeholder-count="6">
    <button class="tb tbp" role="tab" aria-selected="{{k.sel}}" onClick="{{k.pick}}" onKeyDown="{{k.key}}" tabIndex="{{k.ti}}" style="--f: {{k.f}}; opacity: {{k.op}}">
    <span style="font-family: var(--f-m); font-size: 12px; color: var(--mut)">{{k.n}} · {{k.countLabel}}</span>
    <span style="font-size: 16px; font-weight: 700; line-height: 1.3">{{k.tab}}</span>
    </button>
    </sc-for>
    </div>
    <div role="tabpanel" aria-label="{{ck.name}}" class="sp2" style=" display: grid; gap: 72px; align-items: start">
    <div style="display: flex; flex-direction: column; gap: clamp(16px, calc((100vh - 580px) / 11), 28px)">
    <p class="lead pnl bl" style="font-size: 17px; max-width: 560px">{{ck.intro}}</p>
    <ul class="stg" style="list-style: none; margin: 0; padding: 0">
    <sc-for list="{{rows}}" as="c" hint-placeholder-count="4">
    <li class="pnl" style="--k: {{c.k}}">
    <button class="row" onClick="{{c.open}}" onMouseEnter="{{c.hover}}" onFocus="{{c.hover}}" style="width: 100%; display: grid; grid-template-columns: 52px minmax(0, 1fr) 44px; align-items: center; gap: 20px; padding: clamp(12px, calc((100vh - 560px) / 14), 24px) 0; background: none; border: 0; border-top: 1px solid var(--ln); color: {{c.tc}}; font-family: inherit; text-align: left; cursor: pointer">
    <span aria-hidden="true" style="position: relative; width: 52px; height: 52px; border-radius: 16px; overflow: hidden; display: grid; place-items: center"><span style="position: absolute; width: 36px; height: 36px; left: 2px; bottom: 0; border-radius: 50%; background: {{c.color}}; opacity: {{c.go}}; filter: blur(8px); transition: opacity .4s"></span><span class="gl" style="position: absolute; inset: 0; border-radius: 16px"></span><span style="position: relative; font-family: var(--f-m); font-size: 12px; font-weight: 500">{{c.pos}}</span></span>
    <span class="rt" style="display: flex; flex-direction: column; gap: 6px"><span class="h4">{{c.title}}</span><span style="font-size: 15px; line-height: 1.5; color: var(--mut)">{{c.short}}</span></span>
    <span class="ra" aria-hidden="true" style="width: 44px; height: 44px; border-radius: 50%; border: 1px solid {{c.ab}}; background: {{c.abg}}; color: {{c.ac}}; display: grid; place-items: center"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M9 7h8v8"/></svg></span>
    </button>
    </li>
    </sc-for>
    </ul>
    </div>
    <div class="pv stk pvz" style="position: relative; height: 440px; border-radius: 28px; overflow: hidden; clip-path: inset(0 round 28px); border: 1px solid var(--ln); background: rgba(9,9,10,0.5)">
    <div aria-hidden="true" style="position: absolute; inset: 0; background: radial-gradient(75% 60% at 50% 105%, {{pv.color}} 0%, transparent 75%); transition: background .6s"></div>
    <div aria-hidden="true" class="blob" style="width: 360px; height: 360px; right: -120px; top: -140px; background: radial-gradient(closest-side, rgba(253,253,253,0.08), transparent)"></div>
    <div class="pvc" style="position: relative; height: 100%; box-sizing: border-box; padding: 40px; display: flex; flex-direction: column; justify-content: space-between; gap: 20px">
    <span style="font-family: var(--f-m); font-size: 12px; color: rgba(253,253,253,0.7)">{{pv.pos}} de {{pv.of}} · {{ck.tab}}</span>
    <div style="display: flex; flex-direction: column; gap: 16px">
    <span class="h3">{{pv.title}}</span>
    <span style="font-size: 16px; line-height: 1.6; color: rgba(253,253,253,0.78)">{{pv.short}}</span>
    <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-top: 4px">
    <sc-for list="{{pv.tags}}" as="tg" hint-placeholder-count="3">
    <span class="gl" style="font-size: 13px; padding: 7px 13px; border-radius: 999px">{{tg.t}}</span>
    </sc-for>
    </div>
    </div>
    <button onClick="{{pv.open}}" class="bp" style="align-self: flex-start">Ver serviço completo <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
    </div>
    </div>
    </div>
    </div>
    </div>
    </div>
    </section>
    </main>
    </sc-if>

    <sc-if value="{{isDetail}}" hint-placeholder-val="{{ false }}">
    <main>
    <div class="wrap fu" style="padding-top: 40px; display: flex; align-items: center; gap: 20px; flex-wrap: wrap">
    <button onClick="{{goCat}}" class="bs" style="padding: 10px 18px; font-size: 14px"><svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>Voltar</button>
    <nav aria-label="Você está em" style="font-size: 14px; color: var(--mut)">Serviços / <button onClick="{{goCat}}" style="background: none; border: 0; padding: 0; color: var(--mut); font: inherit; text-decoration: underline; text-underline-offset: 3px; cursor: pointer">{{sc.tab}}</button> / <span style="color: #fdfdfd">{{s.title}}</span></nav>
    </div>

    <section class="wrap sp" style="padding-top: 56px; padding-bottom: 120px; display: grid; gap: 72px; align-items: start">
    <div style="display: flex; flex-direction: column; gap: 28px">
    <span class="kick fu" style="--d: 80ms">{{sc.tab}}</span>
    <h1 class="fu" style="--d: 160ms; margin: 0; font-family: var(--f-d); font-weight: 500; font-size: var(--t-h1); line-height: 1.03; letter-spacing: -0.015em">{{s.title}}</h1>
    <p class="lead fu" style="--d: 260ms">{{s.desc}}</p>
    <div class="fu" style="--d: 360ms; display: flex; gap: 12px; flex-wrap: wrap; margin-top: 8px">
    <a href="#contato" class="bp">Falar com especialista <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
    </div>
    </div>
    <dl class="fu" style="--d: 300ms; margin: 0; border-radius: 28px; border: 1px solid var(--ln); background: rgba(253,253,253,0.04); overflow: hidden">
    <div style="padding: 32px; display: flex; flex-direction: column; gap: 8px; border-bottom: 1px solid var(--ln)"><dt class="kick">Modelo de contratação</dt><dd class="h3" style="margin: 0">{{s.model}}</dd><dd style="margin: 0; font-size: 14px; color: var(--mut)">Investimento definido conforme o escopo</dd></div>
    <div style="padding: 28px 32px; display: flex; flex-direction: column; gap: 6px; border-bottom: 1px solid var(--ln)"><dt class="kick">Para quem</dt><dd style="margin: 0; font-size: 17px; font-weight: 600">{{s.who}}</dd></div>
    <div style="padding: 28px 32px; display: flex; flex-direction: column; gap: 6px"><dt class="kick">Você recebe</dt><dd style="margin: 0; font-size: 17px; font-weight: 600">{{s.deliver}}</dd></div>
    </dl>
    </section>

    <section class="sec" style="background: rgba(253,253,253,0.035)">
    <div class="wrap" style="display: flex; flex-direction: column; gap: clamp(40px, 4.5vw, 64px)">
    <div class="shd rv" style="margin-bottom: 0">
    <div style="max-width: 900px">
    <span class="kick kl">O que está incluso</span>
    <h2 class="h2 h2s">{{s.goal}}</h2>
    </div>
    </div>
    <ul class="g4" style="list-style: none; margin: 0; padding: 0; display: grid; gap: 16px">
    <sc-for list="{{incV}}" as="it" hint-placeholder-count="4">
    <li class="rv lift" style="--d: {{it.d0}}; border: 1px solid var(--ln); background: rgba(253,253,253,0.04); border-radius: 20px; padding: 28px; display: flex; flex-direction: column; gap: 14px">
    <span style="font-family: var(--f-m); font-size: 12px; color: var(--mut)">{{it.n}}</span>
    <span style="font-size: 18px; font-weight: 700">{{it.t}}</span>
    <span style="font-size: 15px; line-height: 1.6; color: var(--mut)">{{it.d}}</span>
    </li>
    </sc-for>
    </ul>
    </div>
    </section>

    <section class="sec">
    <div class="wrap" style="display: flex; flex-direction: column; gap: 56px">
    <div class="shd rv" style="margin-bottom: 0">
    <div>
    <span class="kick kl">Por que a 3 Pontos</span>
    <h2 class="h2 sx"><span aria-hidden="true"><span class="wd"><span style="--i: 0">Por</span></span> <span class="wd"><span style="--i: 1">que</span></span> <span class="wd"><span style="--i: 2">contratar</span></span> <span class="wd"><span style="--i: 3">com</span></span> <span class="wd"><span style="--i: 4">a</span></span> <span class="wd"><span style="--i: 5">gente</span></span></span><span style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0)">Por que contratar com a gente</span></h2>
    </div>
    </div>
    <div class="g3" style="display: grid; gap: 48px">
    <div class="rv lnd" style="--d: 0ms; display: flex; flex-direction: column; gap: 14px; padding-top: 24px"><svg aria-hidden="true" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#fdfdfd" stroke-width="1.6"><circle cx="6" cy="12" r="2.5"/><circle cx="18" cy="6" r="2.5"/><circle cx="18" cy="18" r="2.5"/><path d="M8.3 11l7.4-4M8.3 13l7.4 4"/></svg><span style="font-size: 19px; font-weight: 700">Ecossistema completo</span><span style="font-size: 15px; line-height: 1.6; color: var(--mut)">Tecnologia, crédito, educação e negócios conectados desde 2022.</span></div>
    <div class="rv lnd" style="--d: 120ms; display: flex; flex-direction: column; gap: 14px; padding-top: 24px"><svg aria-hidden="true" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#fdfdfd" stroke-width="1.6"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg><span style="font-size: 19px; font-weight: 700">Transparente</span><span style="font-size: 15px; line-height: 1.6; color: var(--mut)">Escopo, prazos e relatórios claros em todas as etapas.</span></div>
    <div class="rv lnd" style="--d: 240ms; display: flex; flex-direction: column; gap: 14px; padding-top: 24px"><svg aria-hidden="true" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#fdfdfd" stroke-width="1.6"><path d="M3 17l6-6 4 4 8-8M15 7h6v6"/></svg><span style="font-size: 19px; font-weight: 700">Foco em resultado</span><span style="font-size: 15px; line-height: 1.6; color: var(--mut)">Cada entrega ligada a um indicador do seu negócio.</span></div>
    </div>
    </div>
    </section>

    <section style="padding: 0 0 144px">
    <div class="wrap" style="display: flex; flex-direction: column; gap: 32px">
    <div class="rv" style="display: flex; justify-content: space-between; align-items: flex-end; gap: 24px">
    <h2 class="h3">{{othersTitle}}</h2>
    <button onClick="{{goCat}}" class="bs" style="padding: 10px 18px; font-size: 14px">Ver a área</button>
    </div>
    <div class="rv" style="--d: 120ms; display: flex; gap: 16px; overflow-x: auto; padding: 12px 0 8px">
    <sc-for list="{{others}}" as="o" hint-placeholder-count="5">
    <button class="gc" onClick="{{o.open}}" style="position: relative; flex: 0 0 230px; height: 230px; border-radius: 20px; overflow: hidden; border: 1px solid rgba(253,253,253,0.1); background: rgba(253,253,253,0.05); padding: 0; cursor: pointer; text-align: left; color: #fdfdfd; font-family: inherit">
    <div class="gw" aria-hidden="true" style="position: absolute; left: -30%; right: -30%; bottom: -45%; height: 90%; background: radial-gradient(50% 50% at 50% 55%, {{o.color}} 0%, transparent 72%); filter: blur(16px); opacity: 0.8"></div>
    <div style="position: relative; height: 100%; box-sizing: border-box; padding: 20px; display: flex; flex-direction: column; justify-content: space-between">
    <span style="font-family: var(--f-m); font-size: 11px; color: rgba(253,253,253,0.75)">{{o.label}}</span>
    <span class="h4" style="font-size: 22px">{{o.title}}</span>
    </div>
    </button>
    </sc-for>
    </div>
    </div>
    </section>
    </main>
    </sc-if>

    <!-- CONTATO + FAQ -->
    <section id="contato" style="padding: 48px 0 0">
    <div class="wrap">
    <div class="rz" style="position: relative; padding: clamp(40px, 6vw, 80px) 0; display: flex; justify-content: space-between; align-items: center; gap: 40px; flex-wrap: wrap">
    <div style="position: relative; display: flex; flex-direction: column; gap: 16px; max-width: 600px">
    <span class="kick kl">Vamos conversar</span>
    <h2 class="h2 sx"><span aria-hidden="true"><span class="wd"><span style="--i: 0">Não</span></span> <span class="wd"><span style="--i: 1">sabe</span></span> <span class="wd"><span style="--i: 2">qual</span></span> <span class="wd"><span style="--i: 3">serviço</span></span> <span class="wd"><span style="--i: 4">escolher?</span></span></span><span style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0)">Não sabe qual serviço escolher?</span></h2>
    <p class="lead bl">Conte o seu desafio e um especialista indica o melhor caminho em uma conversa de 30 minutos.</p>
    </div>
    <a href="mailto:contato@3pontos.com?subject=Quero%20agendar%20uma%20conversa" class="bp" style="position: relative; padding: 18px 30px; font-size: 16px">Agendar conversa <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
    </div>
    </div>
    <div class="sec wrap sp" style="display: grid; gap: 72px; align-items: start">
    <div class="rv" style="display: flex; flex-direction: column; gap: 18px">
    <span class="kick kl">Dúvidas</span>
    <h2 class="h2 sx"><span aria-hidden="true"><span class="wd"><span style="--i: 0">Perguntas</span></span> <span class="wd"><span style="--i: 1">frequentes</span></span></span><span style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0)">Perguntas frequentes</span></h2>
    <p class="lead bl">Não encontrou o que procurava? <a href="#contato" style="color: #fdfdfd">Fale com a gente</a>.</p>
    </div>
    <div style="display: flex; flex-direction: column">
    <sc-for list="{{faq}}" as="f" hint-placeholder-count="5">
    <details class="fq rv" style="--d: {{f.d0}}; border-bottom: 1px solid var(--ln)"><summary style="display: flex; justify-content: space-between; align-items: center; gap: 16px; min-height: 44px; padding: 24px 0; cursor: pointer; font-size: 17px; font-weight: 600">{{f.q}}<svg class="ic" aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex: 0 0 20px"><path d="M12 5v14M5 12h14"/></svg></summary><p style="margin: 0 0 24px; font-size: 15px; line-height: 1.7; color: var(--mut); max-width: 560px">{{f.a}}</p></details>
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

    <button class="tt" onClick="{{toTop}}" aria-label="Voltar ao topo"><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 19V5M6 11l6-6 6 6"/></svg></button>
    </div>
@endverbatim
