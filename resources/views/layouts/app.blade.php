<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description"
        content="@yield('meta_description', 'Pratama Design Studio — Interior & Exterior Design & Build Company. Kami menghadirkan solusi desain yang estetis, fungsional, dan sesuai kebutuhan Anda.')">
    <title>{!! strip_tags(html_entity_decode(View::yieldContent('title', 'Pratama Design Studio'))) !!} | PT Pratama Berkah Utama</title>

    <!-- Favicon (Square 1:1 format for Safari & all modern browsers) -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/favicon-32x32.png') }}?v=4">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/favicon-16x16.png') }}?v=4">
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('assets/images/favicon-512x512.png') }}?v=4">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/apple-touch-icon.png') }}?v=4">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=4">

    <!-- Google Fonts: Cormorant Garamond (display) + Plus Jakarta Sans & Inter (body) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Vite: Tailwind CSS + Alpine.js -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Pratama Custom Stylesheet with Cache-Busting -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ file_exists(public_path('css/style.css')) ? filemtime(public_path('css/style.css')) : time() }}" />

    <!-- Theme Switcher Early Script -->
    <script>
        (function() {
            window.setTheme = function(theme, animate) {
                var isDark = theme === 'dark';
                document.documentElement.setAttribute('data-theme', theme);
                if (isDark) {
                    document.documentElement.classList.add('dark-theme');
                    if (document.body) document.body.classList.add('dark-theme');
                } else {
                    document.documentElement.classList.remove('dark-theme');
                    if (document.body) document.body.classList.remove('dark-theme');
                }
                try { 
                    localStorage.setItem('pratama-theme', theme); 
                    localStorage.setItem('pratama_theme', theme); 
                } catch (e) {}
            };
            window.toggleTheme = function() {
                var current = document.documentElement.getAttribute('data-theme') || 'light';
                window.setTheme(current === 'dark' ? 'light' : 'dark', true);
            };
            try {
                var stored = localStorage.getItem('pratama-theme') || localStorage.getItem('pratama_theme');
                var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                var initial = stored ? stored : (prefersDark ? 'dark' : 'light');
                if (initial === 'dark') {
                    document.documentElement.setAttribute('data-theme', 'dark');
                    document.documentElement.classList.add('dark-theme');
                } else {
                    document.documentElement.setAttribute('data-theme', 'light');
                    document.documentElement.classList.remove('dark-theme');
                }
            } catch (e) {}
        })();
    </script>

    <!-- Multilingual Translations Controller -->
    <script src="{{ asset('js/translations.js') }}?v={{ file_exists(public_path('js/translations.js')) ? filemtime(public_path('js/translations.js')) : time() }}"></script>

    @yield('head')
</head>

<body class="antialiased selection:bg-[#b55b48] selection:text-white">

    {{-- Flash Alert: Success --}}
    @if(session('success'))
        <div id="flash-success" class="fixed top-24 right-4 z-[60] max-w-sm w-full transition-all duration-300">
            <div class="flex items-start gap-3 bg-white border border-green-200 rounded-xl shadow-lg p-4">
                <div class="flex-shrink-0 w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-check text-green-600 text-sm"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-[#24211d]">Berhasil!</p>
                    <p class="text-xs text-[#564e42] mt-0.5">{{ session('success') }}</p>
                    @if(session('whatsapp_link'))
                        <a href="{{ session('whatsapp_link') }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 mt-2 px-3 py-1.5 rounded-lg text-xs font-semibold text-white transition-opacity hover:opacity-90"
                           style="background-color: #25D366;">
                            <i class="fab fa-whatsapp"></i>
                            <span>Kirim ke WhatsApp Admin &rarr;</span>
                        </a>
                    @endif
                </div>
                <button onclick="document.getElementById('flash-success').remove()"
                    class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xs"></i>
                </button>
            </div>
        </div>
        @if(session('whatsapp_link') && !session('whatsapp_sent_auto'))
            <script>
                window.addEventListener('DOMContentLoaded', function () {
                    window.open(@json(session('whatsapp_link')), '_blank', 'noopener,noreferrer');
                });
            </script>
        @endif
    @endif

    {{-- Flash Alert: Error --}}
    @if(session('error'))
        <div id="flash-error" class="fixed top-24 right-4 z-[60] max-w-sm w-full transition-all duration-300">
            <div class="flex items-start gap-3 bg-white border border-red-200 rounded-xl shadow-lg p-4">
                <div class="flex-shrink-0 w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-exclamation text-red-600 text-sm"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-[#24211d]">Terjadi Kesalahan</p>
                    <p class="text-xs text-[#564e42] mt-0.5">{{ session('error') }}</p>
                </div>
                <button onclick="document.getElementById('flash-error').remove()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xs"></i>
                </button>
            </div>
        </div>
    @endif

    {{-- Navbar Component --}}
    @unless(View::hasSection('hide_navbar'))
        <x-navbar />
    @endunless

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer Component --}}
    @unless(View::hasSection('hide_footer'))
        <x-footer />
    @endunless

    {{-- Dian AI Chatbot Widget --}}
    <x-chatbot-widget />

    <script>
        setTimeout(function() {
            var el = document.getElementById('flash-success');
            if (el) el.parentNode.removeChild(el);
            var el2 = document.getElementById('flash-error');
            if (el2) el2.parentNode.removeChild(el2);
        }, 5000);

        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('main-navbar');
            if (!nav) return;
            if (window.scrollY > 20) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });

        // Fade-up animation on scroll
        const fadeEls = document.querySelectorAll('.fade-up');
        if ('IntersectionObserver' in window && fadeEls.length) {
            const obs = new IntersectionObserver((entries) => {
                entries.forEach((entry, i) => {
                    if (entry.isIntersecting) {
                        setTimeout(() => entry.target.classList.add('visible'), i * 60);
                        obs.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.07, rootMargin: '0px 0px -40px 0px' });
            fadeEls.forEach(el => obs.observe(el));
        } else {
            fadeEls.forEach(el => el.classList.add('visible'));
        }
    </script>

    <!-- =====================================================
         LANG TOGGLE — Inline script runs AFTER full DOM load
         Directly binds to every .lang-toggle-btn on the page.
         Uses window.PRATAMA_TRANSLATIONS if available, else
         just flips the data-lang attribute.
         ===================================================== -->
    <script>
    (function() {
        function applyTranslations(lang) {
            var dict = null;
            if (window.PRATAMA_TRANSLATIONS && window.PRATAMA_TRANSLATIONS[lang]) {
                dict = window.PRATAMA_TRANSLATIONS[lang];
            }

            // Set lang on html + body
            document.documentElement.setAttribute('data-lang', lang);
            document.documentElement.setAttribute('lang', lang);
            if (document.body) document.body.setAttribute('data-lang', lang);

            // Save preference
            try { localStorage.setItem('pratama_lang', lang); } catch(e) {}

            if (dict) {
                // Update text
                var textEls = document.querySelectorAll('[data-i18n]');
                for (var i = 0; i < textEls.length; i++) {
                    var key = textEls[i].getAttribute('data-i18n');
                    if (dict[key] !== undefined) textEls[i].innerHTML = dict[key];
                }
                // Update placeholders
                var phEls = document.querySelectorAll('[data-i18n-placeholder]');
                for (var j = 0; j < phEls.length; j++) {
                    var phKey = phEls[j].getAttribute('data-i18n-placeholder');
                    if (dict[phKey] !== undefined) phEls[j].setAttribute('placeholder', dict[phKey]);
                }
            }

            // Update inline bilingual attributes (data-lang-id / data-lang-en)
            var bilingualEls = document.querySelectorAll('[data-lang-id][data-lang-en]');
            for (var bi = 0; bi < bilingualEls.length; bi++) {
                var bEl = bilingualEls[bi];
                var bText = bEl.getAttribute('data-lang-' + lang);
                if (bText !== null && bText !== '') {
                    if (bEl.hasAttribute('data-lang-html')) {
                        bEl.innerHTML = bText;
                    } else {
                        bEl.textContent = bText;
                    }
                }
            }

            // Update button visual state
            var btns = document.querySelectorAll('.lang-toggle-btn');
            for (var b = 0; b < btns.length; b++) {
                if (lang === 'en') {
                    btns[b].classList.add('is-en');
                } else {
                    btns[b].classList.remove('is-en');
                }
                btns[b].setAttribute('aria-checked', lang === 'en' ? 'true' : 'false');
            }
            if (window.autoTranslateDynamic) {
                window.autoTranslateDynamic(lang);
            }
        }

        function doToggle() {
            var cur = document.documentElement.getAttribute('data-lang') || 'id';
            var next = (cur === 'en') ? 'id' : 'en';
            applyTranslations(next);
        }

        // Expose globally
        window.toggleLanguage = doToggle;
        window.setLanguage = applyTranslations;

        // Directly bind click to every .lang-toggle-btn in DOM
        function bindLangBtns() {
            var btns = document.querySelectorAll('.lang-toggle-btn');
            for (var i = 0; i < btns.length; i++) {
                btns[i].removeAttribute('onclick');
                (function(btn) {
                    btn.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        doToggle();
                    });
                })(btns[i]);
            }
        }

        function initLang() {
            var stored = 'id';
            try { var s = localStorage.getItem('pratama_lang'); if (s === 'id' || s === 'en') stored = s; } catch(e) {}
            applyTranslations(stored);
            bindLangBtns();
        }

        // DOMContentLoaded fires after deferred scripts loaded — perfect timing
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initLang);
        } else {
            initLang();
        }
    })();
    </script>

    <!-- Deferred Application Logic with Cache-Busting -->
    <script defer src="{{ asset('js/app.js') }}?v={{ file_exists(public_path('js/app.js')) ? filemtime(public_path('js/app.js')) : time() }}"></script>

    @yield('scripts')
</body>

</html>