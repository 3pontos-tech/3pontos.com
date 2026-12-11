{{--
    Mobile layout (up to 980px). This markup is not rendered by Blade: it ships inside a <template> and
    runtime.js renders it in the browser. @{{ ... }} are client-side bindings, <sc-if> and <sc-for> its conditionals and loops.
--}}
<div style="position: relative; min-height: 100vh; background: #09090a; color: #fdfdfd; font-family: var(--f-b)">
<div id="scr" inert="@{{ screenInert }}" style="position: relative; min-height: 100vh; overflow-x: clip; background: linear-gradient(180deg, #09090a 0%, #1b1b1c 40%, #2c2c2d 75%, #353536 100%); color: #fdfdfd; font-family: var(--f-b)">

@include('services::templates.mobile.header')

<sc-if value="@{{ isHome }}">
<main>
@include('services::templates.mobile.home.hero')

@include('services::templates.mobile.home.how-it-works')

@include('services::templates.mobile.home.catalog')

@include('services::templates.mobile.home.contact')

@include('services::templates.mobile.faq', ['paddingTop' => '88px', 'paddingBottom' => '56px'])
@include('services::templates.mobile.home.footer')
</main>
</sc-if>

<sc-if value="@{{ isDetail }}">
<main>
@include('services::templates.mobile.service.summary')

@include('services::templates.mobile.service.included')

@include('services::templates.mobile.service.related')

@include('services::templates.mobile.faq', ['paddingTop' => '32px', 'paddingBottom' => '32px'])

@include('services::templates.mobile.service.contact-bar')
</main>
</sc-if>
</div>

{{-- Floating contact button, shown between the hero and the contact section --}}
<div class="fab"><button onClick="@{{ scrollToContact }}" class="bp">Falar com especialista <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button></div>

@include('services::templates.mobile.menu')
</div>
