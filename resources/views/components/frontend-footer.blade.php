<footer class="beta-footer">
    <style>
        .beta-footer{
            --beta-sun:#F2A900;
            --beta-ink:#071321;
            --beta-white:#FFFFFF;
            padding:55px 0 25px;
            background:var(--beta-ink);
            color:var(--beta-white);
            font-family:"DM Sans",sans-serif;
        }
        html[dir="rtl"] .beta-footer{font-family:"Cairo",sans-serif}
        .beta-footer *{box-sizing:border-box}
        .beta-footer__container{width:min(1380px,calc(100% - 64px));margin-inline:auto}
        .beta-footer__top{display:flex;justify-content:space-between;gap:50px;padding-bottom:45px;border-bottom:1px solid rgba(255,255,255,.14)}
        .beta-footer__brand{display:flex;align-items:center;color:var(--beta-white);text-decoration:none}
        .beta-footer__logo{display:block;width:104px;height:auto;max-width:100%}
        .beta-footer__desc{max-width:330px;margin-top:18px;color:#788694;font-size:clamp(16px,1.2vw,19px);line-height:1.7}
        html[dir="rtl"] .beta-footer__desc{line-height:1.8;letter-spacing:0}
        .beta-footer__columns{display:flex;gap:80px;flex-wrap:wrap}
        .beta-footer__col h4{font-size:9px;letter-spacing:.18em;text-transform:uppercase;color:var(--beta-white);margin-bottom:17px}
        .beta-footer__col a{display:block;color:#7e8b97;font-size:11px;margin:10px 0;transition:color .2s}
        .beta-footer__col a:hover{color:var(--beta-sun)}
        .beta-footer__bottom{display:flex;justify-content:space-between;padding-top:20px;color:#566574;font-size:8px;letter-spacing:.15em}
        html[dir="rtl"] .beta-footer__bottom{flex-direction:row}
        @media(max-width:768px){
            .beta-footer__container{width:min(1380px,calc(100% - 32px))}
            .beta-footer__columns{flex-direction:column;gap:40px}
            .beta-footer__top{flex-direction:column;gap:30px}
        }
        @media(max-width:480px){
            .beta-footer__bottom{flex-direction:column;gap:12px;text-align:center}
            html[dir="rtl"] .beta-footer__bottom{text-align:right}
        }
    </style>

    <div class="beta-footer__container">
        <div class="beta-footer__top">
            <div>
                <a class="beta-footer__brand" href="{{ route('home') }}" aria-label="BETA Industrial"><img class="beta-footer__logo" src="{{ asset('images/beta-logo.svg') }}" alt="BETA" width="104" height="35"></a>
                <p class="beta-footer__desc">
                    {{ __('home.footer_desc') }}
                </p>
            </div>

            <div class="beta-footer__columns">
                <div class="beta-footer__col">
                    <h4>{{ __('home.footer_explore') }}</h4>
                    <a href="{{ route('services') }}">{{ __('app.footer.services') }}</a>
                    <a href="{{ route('home') }}#process">{{ __('home.footer_capabilities') }}</a>
                    <a href="{{ route('projects') }}">{{ __('app.nav.projects') }}</a>
                </div>
                <div class="beta-footer__col">
                    <h4>{{ __('app.footer.company') }}</h4>
                    <a href="{{ route('about') }}">{{ __('app.nav.about') }}</a>
                    <a href="{{ route('careers') }}">{{ __('app.nav.careers') }}</a>
                    <a href="{{ route('announcements.index') }}">{{ __('app.nav.announcements') }}</a>
                </div>
                <div class="beta-footer__col">
                    <h4>{{ __('app.nav.contact') }}</h4>
                    <a href="{{ route('contact') }}">{{ __('app.nav.request_quote') }}</a>
                    <a href="mailto:info@beta-industries.com">{{ __('home.footer_email') }}</a>
                </div>
            </div>
        </div>

        <div class="beta-footer__bottom">
            <span>&copy; {{ date('Y') }} BETA — {{ __('app.footer.rights') }}</span>
            <span>{{ __('app.footer.tagline') }}</span>
        </div>
    </div>
</footer>
