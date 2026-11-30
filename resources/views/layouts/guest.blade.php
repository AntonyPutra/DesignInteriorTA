<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Pratama Design Studio') }} | Portal Admin</title>

        <!-- Favicon -->
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/favicon-32x32.png') }}?v=4">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/favicon-16x16.png') }}?v=4">
        <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('assets/images/favicon-512x512.png') }}?v=4">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/apple-touch-icon.png') }}?v=4">
        <link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=4">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            :root {
                --login-bg: #1c1a15;
                --login-surface: #25221C;
                --login-surface-deep: #1e1b16;
                --login-accent: #b55b48;
                --login-accent-hover: #c96853;
                --login-coral: #d98d88;
                --login-text: #f8f5f0;
                --login-muted: #aba193;
                --login-line: rgba(255, 255, 255, 0.18);
            }

            * { box-sizing: border-box; }

            body.login-body {
                margin: 0;
                min-height: 100vh;
                font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
                color: var(--login-text);
                background-color: var(--login-bg);
                background-image:
                    radial-gradient(ellipse at 20% 20%, rgba(181, 91, 72, 0.14) 0%, transparent 55%),
                    radial-gradient(ellipse at 80% 80%, rgba(86, 78, 66, 0.22) 0%, transparent 55%),
                    linear-gradient(160deg, #1a1813 0%, #25221C 50%, #171511 100%);
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                padding: 32px 16px;
                -webkit-font-smoothing: antialiased;
            }

            .login-wrapper {
                width: 100%;
                max-width: 400px;
                display: flex;
                flex-direction: column;
                align-items: center;
            }

            .login-card {
                position: relative;
                width: 100%;
                background: linear-gradient(180deg, #2c2821 0%, #25221C 62%, #1f1c17 100%);
                border: 1px solid rgba(255, 255, 255, 0.08);
                border-radius: 16px;
                box-shadow:
                    0 28px 60px rgba(0, 0, 0, 0.55),
                    0 8px 24px rgba(0, 0, 0, 0.35),
                    inset 0 1px 0 rgba(255, 255, 255, 0.06);
                overflow: hidden;
                padding: 42px 36px 135px;
            }

            .login-card-content {
                position: relative;
                z-index: 2;
            }

            .login-brand {
                display: flex;
                flex-direction: column;
                align-items: center;
                text-align: center;
                margin-bottom: 32px;
                text-decoration: none;
            }

            .login-logo-img {
                height: 46px;
                width: auto;
                object-fit: contain;
                margin-bottom: 14px;
                filter: drop-shadow(0 4px 10px rgba(0, 0, 0, 0.35));
            }

            .login-title {
                margin: 0;
                font-size: 1.25rem;
                font-weight: 700;
                letter-spacing: 0.14em;
                text-transform: uppercase;
                color: var(--login-text);
            }

            .login-subtitle {
                margin: 5px 0 0;
                font-size: 0.8rem;
                color: var(--login-muted);
                font-weight: 400;
            }

            .login-field {
                margin-bottom: 22px;
            }

            .login-input-wrap {
                position: relative;
                display: flex;
                align-items: center;
                border-bottom: 1px solid var(--login-line);
                transition: border-color 0.25s ease;
            }

            .login-input-wrap:focus-within {
                border-bottom-color: var(--login-accent);
            }

            .login-input-icon {
                width: 24px;
                color: var(--login-coral);
                font-size: 0.88rem;
                display: flex;
                align-items: center;
                justify-content: flex-start;
                flex-shrink: 0;
                transition: color 0.25s ease;
            }

            .login-input-wrap:focus-within .login-input-icon {
                color: var(--login-accent-hover);
            }

            .login-input {
                width: 100%;
                background: transparent !important;
                border: none !important;
                outline: none !important;
                box-shadow: none !important;
                color: var(--login-text) !important;
                font-size: 0.92rem;
                padding: 10px 6px 10px 4px;
                font-family: inherit;
            }

            .login-input::placeholder {
                color: rgba(171, 161, 147, 0.65);
            }

            /* Override browser autofill background on dark card */
            .login-input:-webkit-autofill,
            .login-input:-webkit-autofill:hover,
            .login-input:-webkit-autofill:focus {
                -webkit-text-fill-color: var(--login-text) !important;
                -webkit-box-shadow: 0 0 0 1000px #27231d inset !important;
                transition: background-color 5000s ease-in-out 0s;
            }

            .login-error {
                margin: 6px 0 0;
                font-size: 0.75rem;
                color: #f09589;
            }

            .login-meta-row {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin: 14px 0 26px;
                font-size: 0.78rem;
            }

            .login-remember {
                display: inline-flex;
                align-items: center;
                gap: 9px;
                color: var(--login-muted);
                cursor: pointer;
                user-select: none;
                transition: color 0.2s ease;
            }

            .login-remember:hover {
                color: var(--login-text);
            }

            .login-checkbox-input {
                position: absolute;
                opacity: 0;
                width: 0;
                height: 0;
                pointer-events: none;
            }

            .login-checkbox-box {
                width: 17px;
                height: 17px;
                border-radius: 5px;
                border: 1.5px solid rgba(255, 255, 255, 0.28);
                background: rgba(255, 255, 255, 0.03);
                display: inline-flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
                transition:
                    background-color 0.25s cubic-bezier(0.22, 1, 0.36, 1),
                    border-color 0.25s ease,
                    transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1),
                    box-shadow 0.25s ease;
            }

            .login-remember:hover .login-checkbox-box {
                border-color: var(--login-coral);
                transform: scale(1.06);
            }

            .login-checkbox-tick {
                width: 11px;
                height: 11px;
                fill: none;
                stroke: #ffffff;
                stroke-width: 2.5;
                stroke-linecap: round;
                stroke-linejoin: round;
                stroke-dasharray: 20;
                stroke-dashoffset: 20;
                transition: stroke-dashoffset 0.28s cubic-bezier(0.65, 0, 0.35, 1) 0.05s;
            }

            .login-checkbox-input:checked + .login-checkbox-box {
                background-color: var(--login-accent);
                border-color: var(--login-accent);
                box-shadow: 0 0 0 3px rgba(181, 91, 72, 0.22);
                animation: checkboxPop 0.32s cubic-bezier(0.34, 1.56, 0.64, 1);
            }

            .login-checkbox-input:checked + .login-checkbox-box .login-checkbox-tick {
                stroke-dashoffset: 0;
            }

            .login-checkbox-input:focus-visible + .login-checkbox-box {
                box-shadow: 0 0 0 3px rgba(217, 141, 136, 0.35);
            }

            @keyframes checkboxPop {
                0% { transform: scale(0.85); }
                55% { transform: scale(1.14); }
                100% { transform: scale(1); }
            }

            .login-forgot {
                color: var(--login-muted);
                text-decoration: none;
                transition: color 0.2s ease;
            }

            .login-forgot:hover {
                color: var(--login-coral);
            }

            .login-submit-btn {
                width: 100%;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                background: linear-gradient(135deg, #c2644f 0%, #b55b48 100%);
                color: #ffffff;
                border: none;
                border-radius: 9999px;
                padding: 12px 24px;
                font-size: 0.9rem;
                font-weight: 600;
                letter-spacing: 0.04em;
                cursor: pointer;
                box-shadow: 0 8px 20px rgba(181, 91, 72, 0.35);
                transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
            }

            .login-submit-btn:hover {
                background: linear-gradient(135deg, #cf6e58 0%, #9c4c3b 100%);
                transform: translateY(-1px);
                box-shadow: 0 10px 24px rgba(181, 91, 72, 0.48);
            }

            .login-submit-btn:active {
                transform: translateY(0);
            }

            .login-waves {
                position: absolute;
                left: 0;
                right: 0;
                bottom: 0;
                width: 100%;
                height: 155px;
                pointer-events: none;
                z-index: 1;
            }

            .login-back-link {
                margin-top: 22px;
                display: inline-flex;
                align-items: center;
                gap: 7px;
                font-size: 0.78rem;
                color: var(--login-muted);
                text-decoration: none;
                transition: color 0.2s ease;
            }

            .login-back-link:hover {
                color: var(--login-text);
            }
        </style>
    </head>
    <body class="login-body">
        <div class="login-wrapper">
            <div class="login-card">
                <div class="login-card-content">
                    {{ $slot }}
                </div>

                {{-- Layered Organic Waves at Card Bottom (Home Terracotta Palette) --}}
                <svg class="login-waves" viewBox="0 0 400 155" preserveAspectRatio="none" aria-hidden="true">
                    {{-- Back wave --}}
                    <path d="M0,78 C55,42 105,36 155,66 C210,98 255,44 315,32 C355,24 382,42 400,56 L400,155 L0,155 Z"
                          fill="rgba(181, 91, 72, 0.20)" />
                    {{-- Middle wave --}}
                    <path d="M0,98 C50,74 96,46 148,74 C204,104 252,72 308,58 C348,48 378,66 400,82 L400,155 L0,155 Z"
                          fill="rgba(181, 91, 72, 0.42)" />
                    {{-- Front wave --}}
                    <path d="M0,122 C44,104 88,76 142,96 C198,116 246,84 304,88 C346,92 378,108 400,118 L400,155 L0,155 Z"
                          fill="#b55b48" />
                </svg>
            </div>

            <a href="{{ route('home') }}" class="login-back-link">
                <i class="fas fa-arrow-left" style="font-size: 10px;"></i>
                <span>Kembali ke Beranda Website</span>
            </a>
        </div>
    </body>
</html>
