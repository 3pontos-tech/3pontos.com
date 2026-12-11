{{--
    Desktop layout (wider than 980px). This markup is not rendered by Blade: it ships inside a <template> and
    runtime.js renders it in the browser. @{{ ... }} are client-side bindings, <sc-if> and <sc-for> its conditionals and loops.
--}}
<div style="min-height: 100vh; background: linear-gradient(180deg, #09090a 0%, #1b1b1c 40%, #2c2c2d 75%, #353536 100%); color: #fdfdfd; font-family: var(--f-b)">
<div class="prog" aria-hidden="true"></div>

@include('services::templates.web.header')

<sc-if value="@{{ isHome }}">
<main>
@include('services::templates.web.home.hero')

@include('services::templates.web.home.how-it-works')

@include('services::templates.web.home.catalog')
</main>
</sc-if>

<sc-if value="@{{ isDetail }}">
<main>
@include('services::templates.web.service.summary')

@include('services::templates.web.service.included')

@include('services::templates.web.service.why-us')

@include('services::templates.web.service.related')
</main>
</sc-if>

@include('services::templates.web.contact')

<button class="tt" onClick="@{{ scrollToTop }}" aria-label="Voltar ao topo"><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 19V5M6 11l6-6 6 6"/></svg></button>
</div>
