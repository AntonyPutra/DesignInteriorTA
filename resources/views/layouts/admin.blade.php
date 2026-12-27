<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{!! strip_tags(html_entity_decode(View::yieldContent('title', 'Admin Dashboard'))) !!} | Pratama Design Studio</title>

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

    <!-- Early Theme & Language Init -->
    <script>
        (function() {
            window.setTheme = function(theme) {
                var isDark = theme === 'dark';
                document.documentElement.setAttribute('data-theme', theme);
                document.documentElement.classList.toggle('dark-theme', isDark);
                if (document.body) document.body.classList.toggle('dark-theme', isDark);
                try {
                    localStorage.setItem('pratama-theme', theme);
                    localStorage.setItem('pratama_theme', theme);
                } catch (e) {}
                document.querySelectorAll('.theme-toggle-btn').forEach(function(btn) {
                    btn.classList.toggle('is-dark', isDark);
                });
            };
            window.toggleTheme = function() {
                var current = document.documentElement.getAttribute('data-theme') || 'light';
                window.setTheme(current === 'dark' ? 'light' : 'dark');
            };
            try {
                var stored = localStorage.getItem('pratama-theme') || localStorage.getItem('pratama_theme');
                var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                var initial = stored ? stored : (prefersDark ? 'dark' : 'light');
                window.setTheme(initial);
            } catch (e) {}
        })();
    </script>

    <style>
        /* Home-Matched Color Tokens for Admin */
        :root {
            --admin-paper: #EEECE7;
            --admin-paper-2: #e4e1da;
            --admin-card: #f7f5f1;
            --admin-card-hover: #ffffff;
            --admin-topbar: rgba(238, 236, 231, 0.94);
            --admin-sidebar: #25221C;
            --admin-sidebar-deep: #1c1a15;
            --admin-sidebar-border: rgba(255, 255, 255, 0.08);
            --admin-ink: #564E42;
            --admin-heading: #302c24;
            --admin-muted: #766d61;
            --admin-line: rgba(86, 78, 66, 0.16);
            --admin-accent: #b55b48;
            --admin-accent-hover: #9c4c3b;
            --admin-coral: #d98d88;
            --admin-toggle-bg: #dfdbd3;
            --admin-toggle-border: rgba(86, 78, 66, 0.18);
            --admin-thumb-bg: #ffffff;
            --admin-thumb-icon: #b55b48;
            --admin-shadow: 0 4px 20px rgba(86, 78, 66, 0.06);
        }

        [data-theme="dark"],
        html.dark-theme,
        body.dark-theme {
            --admin-paper: #1e1b16;
            --admin-paper-2: #2a261f;
            --admin-card: #25221C;
            --admin-card-hover: #2d2922;
            --admin-topbar: rgba(37, 34, 28, 0.94);
            --admin-sidebar: #181611;
            --admin-sidebar-deep: #12100d;
            --admin-sidebar-border: rgba(255, 255, 255, 0.08);
            --admin-ink: #ece7df;
            --admin-heading: #f8f5f0;
            --admin-muted: #aba193;
            --admin-line: rgba(255, 255, 255, 0.12);
            --admin-accent: #c4644f;
            --admin-accent-hover: #db755e;
            --admin-coral: #e59e98;
            --admin-toggle-bg: #353028;
            --admin-toggle-border: rgba(255, 255, 255, 0.16);
            --admin-thumb-bg: #1a1814;
            --admin-thumb-icon: #e59e98;
            --admin-shadow: 0 6px 24px rgba(0, 0, 0, 0.35);
        }

        body.admin-body {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            background-color: var(--admin-paper);
            color: var(--admin-ink);
            transition: background-color 0.25s ease, color 0.25s ease;
        }
        .font-display { font-family: 'Cormorant Garamond', Georgia, serif; }
        [x-cloak] { display: none !important; }

        /* Sidebar */
        .admin-sidebar {
            background-color: var(--admin-sidebar);
            color: #e8e4dc;
            border-right: 1px solid var(--admin-sidebar-border);
        }
        .admin-sidebar-header {
            background-color: var(--admin-sidebar-deep);
            border-bottom: 1px solid var(--admin-sidebar-border);
        }
        .admin-sidebar-footer {
            background-color: var(--admin-sidebar-deep);
            border-top: 1px solid var(--admin-sidebar-border);
            padding: 18px 16px;
        }
        .admin-user-row {
            margin-bottom: 16px;
        }
        .admin-nav-link {
            color: #c7bfb2;
            transition: all 0.2s ease;
        }
        .admin-nav-link:hover {
            background-color: rgba(255, 255, 255, 0.06);
            color: #ffffff;
        }
        .admin-nav-link.is-active {
            background-color: var(--admin-accent);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 6px 16px rgba(181, 91, 72, 0.3);
        }
        .admin-nav-link .nav-icon {
            color: #988e80;
            transition: color 0.2s ease;
        }
        .admin-nav-link:hover .nav-icon,
        .admin-nav-link.is-active .nav-icon {
            color: #ffffff;
        }
        .admin-logout-btn {
            color: var(--admin-coral);
            background-color: rgba(181, 91, 72, 0.14);
            border: 1px solid rgba(181, 91, 72, 0.28);
            transition: all 0.2s ease;
        }
        .admin-logout-btn:hover {
            background-color: var(--admin-accent);
            color: #ffffff;
        }

        /* Main & Topbar */
        .admin-main-wrap {
            background-color: var(--admin-paper);
        }
        .admin-topbar {
            background-color: var(--admin-topbar);
            border-bottom: 1px solid var(--admin-line);
            backdrop-filter: blur(12px);
        }
        .admin-topbar-actions {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .admin-page-title {
            color: var(--admin-heading);
        }

        /* Language & Theme Toggles (Matching Home Page) */
        .lang-toggle-btn {
            position: relative;
            display: inline-flex;
            align-items: center;
            width: 66px;
            height: 36px;
            padding: 3px;
            border-radius: 10px;
            background-color: var(--admin-toggle-bg);
            border: 1px solid var(--admin-toggle-border);
            cursor: pointer;
            transition: background-color 0.25s ease, border-color 0.25s ease;
        }
        .lang-slider {
            position: absolute;
            top: 3px;
            left: 3px;
            width: 28px;
            height: 28px;
            border-radius: 7px;
            background-color: var(--admin-accent);
            transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
            box-shadow: 0 2px 6px rgba(181, 91, 72, 0.35);
        }
        .lang-toggle-btn.is-en .lang-slider {
            transform: translateX(30px);
        }
        .lang-label {
            position: relative;
            z-index: 1;
            flex: 1;
            text-align: center;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.04em;
            color: var(--admin-ink);
            transition: color 0.2s ease;
        }
        .lang-toggle-btn:not(.is-en) .lang-label-id,
        .lang-toggle-btn.is-en .lang-label-en {
            color: #ffffff;
        }

        .theme-toggle-btn {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background-color: var(--admin-toggle-bg);
            border: 1px solid var(--admin-toggle-border);
            color: var(--admin-thumb-icon);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .theme-toggle-btn:hover {
            border-color: var(--admin-accent);
            transform: translateY(-1px);
        }
        .theme-toggle-btn .sun-icon { display: none; }
        .theme-toggle-btn.is-dark .moon-icon { display: none; }
        .theme-toggle-btn.is-dark .sun-icon { display: block; }

        .admin-view-site-btn {
            color: var(--admin-accent);
            background-color: rgba(181, 91, 72, 0.1);
            border: 1px solid rgba(181, 91, 72, 0.28);
            transition: all 0.2s ease;
        }
        .admin-view-site-btn:hover {
            background-color: var(--admin-accent);
            color: #ffffff;
            border-color: var(--admin-accent);
        }

        /* Dashboard & Generic Admin Cards Adaptation */
        .admin-hero-card {
            background:
                radial-gradient(circle at 92% 18%, rgba(181, 91, 72, 0.36) 0%, transparent 46%),
                radial-gradient(circle at 74% 95%, rgba(217, 141, 136, 0.15) 0%, transparent 42%),
                linear-gradient(135deg, #211e18 0%, #2f2920 55%, #443227 100%);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 22px;
            color: #ece7df;
            box-shadow: 0 20px 44px rgba(33, 30, 24, 0.24);
        }
        .admin-card {
            background-color: var(--admin-card);
            border: 1px solid var(--admin-line);
            border-radius: 18px;
            box-shadow: var(--admin-shadow);
            color: var(--admin-ink);
            transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
        }
        .admin-table-card {
            border-radius: 20px;
            overflow: hidden;
        }

        /* Unified Modern Minimalist Panels, Tables, Badges, Actions & Forms */
        .admin-panel {
            background-color: var(--admin-card);
            border: 1px solid var(--admin-line);
            border-radius: 20px;
            box-shadow: var(--admin-shadow);
            overflow: hidden;
            color: var(--admin-ink);
        }
        .admin-panel-header {
            padding: 20px 28px;
            border-bottom: 1px solid var(--admin-line);
            background-color: var(--admin-paper-2);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .admin-panel-title {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--admin-heading);
            line-height: 1.2;
            margin: 0;
        }
        .admin-panel-subtitle {
            font-size: 0.78rem;
            color: var(--admin-muted);
            margin: 3px 0 0;
        }
        .admin-panel-footer {
            padding: 16px 28px;
            border-top: 1px solid var(--admin-line);
            background-color: var(--admin-paper-2);
        }
        .admin-btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 12px;
            background: linear-gradient(135deg, #c2644f 0%, #b55b48 100%);
            color: #ffffff;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            border: none;
            cursor: pointer;
            text-decoration: none;
            box-shadow: 0 6px 16px rgba(181, 91, 72, 0.28);
            transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
        }
        .admin-btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(181, 91, 72, 0.38);
            filter: brightness(1.04);
            color: #ffffff;
        }
        .admin-btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 12px;
            background-color: var(--admin-card);
            color: var(--admin-heading);
            border: 1px solid var(--admin-line);
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .admin-btn-secondary:hover {
            border-color: var(--admin-accent);
            color: var(--admin-accent);
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }
        .admin-table thead th {
            background-color: var(--admin-paper);
            color: var(--admin-muted);
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.09em;
            padding: 14px 24px;
            border-bottom: 1px solid var(--admin-line);
            white-space: nowrap;
        }
        .admin-table tbody td {
            padding: 16px 24px;
            border-bottom: 1px solid var(--admin-line);
            vertical-align: middle;
            color: var(--admin-ink);
        }
        .admin-table tbody tr:last-child td {
            border-bottom: none;
        }
        .admin-table tbody tr {
            transition: background-color 0.16s ease;
        }
        .admin-table tbody tr:hover {
            background-color: rgba(181, 91, 72, 0.045);
        }
        .admin-table tbody tr.is-highlight {
            background-color: rgba(181, 91, 72, 0.055);
        }

        .admin-cell-title {
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--admin-heading);
            line-height: 1.35;
        }
        .admin-cell-sub {
            font-size: 0.75rem;
            color: var(--admin-muted);
            margin-top: 2px;
        }
        .admin-slug {
            display: inline-block;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.72rem;
            color: var(--admin-muted);
            background-color: var(--admin-paper-2);
            border: 1px solid var(--admin-line);
            padding: 2px 8px;
            border-radius: 6px;
        }

        .admin-icon-box {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background-color: rgba(181, 91, 72, 0.11);
            border: 1px solid rgba(181, 91, 72, 0.22);
            color: var(--admin-accent);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }
        .admin-avatar-box {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background-color: var(--admin-paper-2);
            border: 1px solid var(--admin-line);
            color: var(--admin-heading);
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-weight: 700;
            font-size: 1rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .admin-thumb {
            width: 72px;
            height: 50px;
            border-radius: 10px;
            overflow: hidden;
            background-color: var(--admin-paper-2);
            border: 1px solid var(--admin-line);
            margin: 0 auto;
        }

        .admin-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 11px;
            border-radius: 9999px;
            font-size: 0.72rem;
            font-weight: 600;
            line-height: 1.2;
            white-space: nowrap;
        }
        .admin-badge-accent { background: rgba(181, 91, 72, 0.13); color: var(--admin-accent); border: 1px solid rgba(181, 91, 72, 0.28); }
        .admin-badge-success { background: rgba(61, 130, 64, 0.13); color: #3d8240; border: 1px solid rgba(61, 130, 64, 0.28); }
        .admin-badge-warning { background: rgba(194, 132, 56, 0.14); color: #b87828; border: 1px solid rgba(194, 132, 56, 0.30); }
        .admin-badge-purple { background: rgba(124, 92, 160, 0.14); color: #8c6ab5; border: 1px solid rgba(124, 92, 160, 0.28); }
        .admin-badge-neutral { background: var(--admin-paper-2); color: var(--admin-muted); border: 1px solid var(--admin-line); }

        .admin-actions-cell {
            display: inline-flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
        }
        .admin-action-btn {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.78rem;
            border: 1px solid transparent;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.18s ease;
        }
        .admin-action-edit { background: rgba(181, 91, 72, 0.12); color: var(--admin-accent); border-color: rgba(181, 91, 72, 0.22); }
        .admin-action-edit:hover { background: var(--admin-accent); color: #ffffff; border-color: var(--admin-accent); }
        .admin-action-gallery { background: var(--admin-paper-2); color: var(--admin-heading); border-color: var(--admin-line); }
        .admin-action-gallery:hover { background: var(--admin-heading); color: var(--admin-paper); }
        .admin-action-delete { background: rgba(185, 56, 41, 0.11); color: #b93829; border-color: rgba(185, 56, 41, 0.22); }
        .admin-action-delete:hover { background: #b93829; color: #ffffff; border-color: #b93829; }
        .admin-action-disabled { background: var(--admin-paper-2); color: var(--admin-muted); border-color: var(--admin-line); opacity: 0.5; cursor: not-allowed; }

        /* Forms (Company Profile & Subpages) */
        .admin-form-section-title {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--admin-heading);
            border-bottom: 1px solid var(--admin-line);
            padding-bottom: 10px;
            margin-bottom: 18px;
        }
        .admin-label {
            display: block;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--admin-muted);
            margin-bottom: 7px;
        }
        .admin-input,
        .admin-textarea {
            width: 100%;
            background-color: var(--admin-paper);
            color: var(--admin-heading);
            border: 1px solid var(--admin-line);
            border-radius: 12px;
            padding: 10px 14px;
            font-size: 0.88rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }
        .admin-input-with-icon {
            padding-left: 38px;
        }
        .admin-input:focus,
        .admin-textarea:focus {
            outline: none;
            border-color: var(--admin-accent);
            box-shadow: 0 0 0 3px rgba(181, 91, 72, 0.16);
            background-color: var(--admin-card-hover);
        }
        .admin-empty-state {
            padding: 52px 24px;
            text-align: center;
            color: var(--admin-muted);
        }
        .admin-back-header {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        /* Custom Animated Dropdown */
        .admin-select-wrap {
            position: relative;
            width: 100%;
        }
        .admin-select-native {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            pointer-events: none;
        }
        .admin-select-trigger {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 14px;
            border-radius: 12px;
            font-size: 13px;
            line-height: 1.4;
            text-align: left;
            cursor: pointer;
            background-color: var(--admin-paper-2);
            border: 1px solid var(--admin-line);
            color: var(--admin-heading);
            transition: border-color 0.18s ease, box-shadow 0.18s ease, background-color 0.18s ease;
        }
        .admin-select-trigger:hover {
            border-color: var(--admin-accent);
        }
        .admin-select-wrap.is-open .admin-select-trigger,
        .admin-select-trigger:focus-visible {
            outline: none;
            border-color: var(--admin-accent);
            box-shadow: 0 0 0 3px rgba(181, 91, 72, 0.16);
            background-color: var(--admin-card-hover);
        }
        .admin-select-trigger.is-placeholder .admin-select-label {
            color: var(--admin-muted);
        }
        .admin-select-chevron {
            font-size: 11px;
            color: var(--admin-muted);
            transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1), color 0.18s ease;
            flex-shrink: 0;
        }
        .admin-select-wrap.is-open .admin-select-chevron {
            transform: rotate(180deg);
            color: var(--admin-accent);
        }
        .admin-select-menu {
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            right: 0;
            z-index: 60;
            border-radius: 14px;
            padding: 6px;
            max-height: 250px;
            overflow-y: auto;
            background-color: var(--admin-card);
            border: 1px solid var(--admin-line);
            box-shadow: 0 16px 38px rgba(20, 16, 12, 0.14);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-6px) scale(0.98);
            transform-origin: top center;
            pointer-events: none;
            transition: opacity 0.18s ease, transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.18s ease;
        }
        .admin-select-wrap.is-open .admin-select-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1);
            pointer-events: auto;
        }
        .admin-select-option {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 10px;
            font-size: 13px;
            text-align: left;
            color: var(--admin-text);
            background: transparent;
            border: none;
            cursor: pointer;
            transition: background-color 0.14s ease, color 0.14s ease;
        }
        .admin-select-option:hover {
            background-color: var(--admin-paper-2);
            color: var(--admin-heading);
        }
        .admin-select-option.is-selected {
            background-color: rgba(181, 91, 72, 0.13);
            color: var(--admin-accent);
            font-weight: 600;
        }
        .admin-select-option.is-disabled {
            color: var(--admin-muted);
            opacity: 0.65;
        }
        .admin-stat-card:hover {
            background-color: var(--admin-card-hover);
            border-color: var(--admin-accent);
            transform: translateY(-2px);
        }
        .admin-table-head {
            background-color: var(--admin-paper-2);
            color: var(--admin-muted);
            border-bottom: 1px solid var(--admin-line);
        }
        .admin-table-row {
            border-bottom: 1px solid var(--admin-line);
            transition: background-color 0.15s ease;
        }
        .admin-table-row:hover {
            background-color: var(--admin-paper-2);
        }

        /* Custom Confirm Dialog (Photo-2 Pill Design with Home Palette) */
        .admin-confirm-overlay {
            position: fixed;
            inset: 0;
            z-index: 90;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            background: rgba(28, 26, 21, 0.48);
            backdrop-filter: blur(4px);
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.2s ease, visibility 0.2s ease;
        }
        .admin-confirm-overlay.is-open {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }
        .admin-confirm-ring {
            padding: 5px;
            border-radius: 22px;
            background: rgba(181, 91, 72, 0.14);
            border: 1px solid rgba(181, 91, 72, 0.30);
            box-shadow: 0 22px 55px rgba(37, 34, 28, 0.28);
            transform: translateY(10px) scale(0.96);
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1);
            max-width: 100%;
        }
        body.dark-theme .admin-confirm-ring,
        html.dark-theme .admin-confirm-ring {
            background: rgba(181, 91, 72, 0.16);
            border-color: rgba(181, 91, 72, 0.38);
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.6);
        }
        .admin-confirm-overlay.is-open .admin-confirm-ring {
            transform: translateY(0) scale(1);
        }
        .admin-confirm-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            min-width: min(88vw, 480px);
            max-width: 560px;
            padding: 14px 18px;
            border-radius: 17px;
            background-color: var(--admin-card);
            border: 1px solid rgba(181, 91, 72, 0.25);
        }
        .admin-confirm-left {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
            flex: 1;
        }
        .admin-confirm-icon {
            width: 36px;
            height: 36px;
            border-radius: 11px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: rgba(181, 91, 72, 0.14);
            color: var(--admin-accent);
            font-size: 0.95rem;
        }
        .admin-confirm-title {
            font-size: 0.92rem;
            font-weight: 700;
            color: var(--admin-heading);
            line-height: 1.3;
        }
        .admin-confirm-desc {
            font-size: 0.78rem;
            color: var(--admin-muted);
            margin-top: 2px;
            line-height: 1.4;
        }
        .admin-confirm-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }
        .admin-confirm-cancel {
            padding: 9px 14px;
            border-radius: 12px;
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--admin-heading);
            background-color: var(--admin-paper-2);
            border: 1px solid var(--admin-line);
            cursor: pointer;
            transition: background-color 0.15s ease;
        }
        .admin-confirm-cancel:hover {
            background-color: var(--admin-line);
        }
        .admin-confirm-ok {
            padding: 9px 18px;
            border-radius: 12px;
            font-size: 0.78rem;
            font-weight: 700;
            color: #ffffff;
            background-color: var(--admin-accent);
            border: none;
            cursor: pointer;
            box-shadow: 0 6px 16px rgba(181, 91, 72, 0.34);
            transition: background-color 0.15s ease, transform 0.15s ease;
        }
        .admin-confirm-ok:hover {
            background-color: var(--admin-accent-hover);
            transform: translateY(-1px);
        }
        @media (max-width: 540px) {
            .admin-confirm-card {
                flex-direction: column;
                align-items: stretch;
                gap: 14px;
            }
            .admin-confirm-actions {
                justify-content: flex-end;
            }
        }

        /* Animated Modern Checkbox Pill (Admin) */
        .admin-check-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 12px;
            border-radius: 10px;
            border: 1px solid var(--admin-line);
            background-color: var(--admin-paper-2);
            color: var(--admin-heading);
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            user-select: none;
            transition: border-color 0.2s ease, background-color 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
        }
        .admin-check-pill:hover {
            border-color: rgba(181, 91, 72, 0.45);
        }
        .admin-check-pill:has(input:checked) {
            border-color: rgba(181, 91, 72, 0.42);
            background-color: rgba(181, 91, 72, 0.10);
            color: var(--admin-accent);
        }
        .admin-check-pill input[type="checkbox"] {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
            pointer-events: none;
        }
        .admin-check-box {
            width: 18px;
            height: 18px;
            border-radius: 6px;
            border: 1.5px solid var(--admin-line);
            background-color: var(--admin-card);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: background-color 0.2s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.2s ease, transform 0.2s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .admin-check-box svg {
            width: 11px;
            height: 11px;
            color: #ffffff;
            opacity: 0;
            transform: scale(0.45) rotate(-10deg);
            transition: opacity 0.16s ease, transform 0.22s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .admin-check-pill input:checked + .admin-check-box {
            background-color: var(--admin-accent);
            border-color: var(--admin-accent);
            transform: scale(1.06);
            box-shadow: 0 3px 10px rgba(181, 91, 72, 0.28);
        }
        .admin-check-pill input:checked + .admin-check-box svg {
            opacity: 1;
            transform: scale(1) rotate(0deg);
        }

        /* Explicit 12-Col Grid for Admin Estimator Rows */
        .est-admin-grid {
            display: grid;
            grid-template-columns: repeat(12, minmax(0, 1fr));
            gap: 12px;
            align-items: end;
        }
        .est-span-1 { grid-column: span 1 / span 1; }
        .est-span-2 { grid-column: span 2 / span 2; }
        .est-span-3 { grid-column: span 3 / span 3; }
        .est-span-4 { grid-column: span 4 / span 4; }
        .est-span-12 { grid-column: 1 / -1; }
        @media (max-width: 1024px) {
            .est-admin-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .est-span-1, .est-span-2, .est-span-3, .est-span-4 {
                grid-column: span 1 / span 1;
            }
            .est-span-12 {
                grid-column: 1 / -1;
            }
        }
        @media (max-width: 640px) {
            .est-admin-grid {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        /* Adapt existing white cards/inputs in sub-views when Dark Mode is active */
        [data-theme="dark"] main .bg-white,
        html.dark-theme main .bg-white {
            background-color: var(--admin-card) !important;
            color: var(--admin-ink) !important;
            border-color: var(--admin-line) !important;
        }
        [data-theme="dark"] main .text-\[\#24211d\],
        html.dark-theme main .text-\[\#24211d\] {
            color: var(--admin-heading) !important;
        }
        [data-theme="dark"] main .text-\[\#564e42\],
        [data-theme="dark"] main .text-\[\#777166\],
        html.dark-theme main .text-\[\#564e42\],
        html.dark-theme main .text-\[\#777166\] {
            color: var(--admin-muted) !important;
        }
        [data-theme="dark"] main input:not([type="checkbox"]):not([type="radio"]),
        [data-theme="dark"] main textarea,
        [data-theme="dark"] main select,
        html.dark-theme main input:not([type="checkbox"]):not([type="radio"]),
        html.dark-theme main textarea,
        html.dark-theme main select {
            background-color: #1c1914 !important;
            color: #f8f5f0 !important;
            border-color: rgba(255, 255, 255, 0.16) !important;
        }

        /* Custom scrollbar for sidebar */
        .sidebar-scroll::-webkit-scrollbar { width: 4px; }
        .sidebar-scroll::-webkit-scrollbar-track { background: transparent; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: #3d372e; border-radius: 4px; }
    </style>
    @stack('styles')
</head>
<body class="admin-body antialiased" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex h-screen overflow-hidden">

        <!-- Sidebar Backdrop -->
        <div x-show="sidebarOpen" x-transition.opacity
             @click="sidebarOpen = false"
             class="fixed inset-0 z-20 bg-black/60 backdrop-blur-sm lg:hidden" x-cloak></div>

        <!-- Sidebar -->
        <aside :class="{'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen}"
               class="admin-sidebar fixed inset-y-0 left-0 z-30 w-64 transition-transform duration-300 lg:static lg:translate-x-0 flex flex-col h-full shadow-2xl">

            <!-- Sidebar Header -->
            <div class="admin-sidebar-header flex items-center justify-between h-20 px-6">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center p-2 shadow-md group-hover:scale-105 transition-transform"
                         style="background-color: #25221C; border: 1px solid rgba(255,255,255,0.1);">
                        <img src="{{ asset('assets/images/logo-mark.png') }}?v=3"
                             onerror="this.onerror=null; this.src='/assets/images/logo-mark.png?v=3';"
                             alt="Pratama Logo" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <span class="font-display text-xl font-bold text-white tracking-wide block leading-tight">Pratama</span>
                        <span class="text-[10px] tracking-[0.2em] uppercase font-sans block" style="color: #aba193;" data-i18n="admin.subtitle">Interior Admin</span>
                    </div>
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden p-1" style="color: #aba193;">
                    <i class="fas fa-times text-lg"></i>
                </button>
            </div>

            <!-- Sidebar Navigation -->
            <nav class="flex-1 overflow-y-auto sidebar-scroll py-6 px-3.5 space-y-1.5">
                <div class="px-3 pb-2 text-[10px] font-semibold uppercase tracking-[0.2em]" style="color: #8c8477;" data-i18n="admin.menu_title">
                    Menu Utama
                </div>

                @php
                    $navItems = [
                        ['Dashboard', 'admin.dashboard', 'fas fa-chart-pie', 'admin.nav_dashboard', 'dashboard'],
                        ['Layanan', 'admin.services.index', 'fas fa-layer-group', 'admin.nav_services', 'services'],
                        ['Portofolio', 'admin.portfolio.index', 'fas fa-images', 'admin.nav_portfolio', 'portfolio'],
                        ['Kategori Portofolio', 'admin.portfolio-categories.index', 'fas fa-folder-tree', 'admin.nav_categories', 'portfolio'],
                        ['Konsultasi', 'admin.consultations.index', 'fas fa-comment-dots', 'admin.nav_consultations', 'consultations'],
                        ['Testimoni', 'admin.testimonials.index', 'fas fa-star', 'admin.nav_testimonials', 'testimonials'],
                        ['Tarif & Estimator', 'admin.estimator-pricing.index', 'fas fa-calculator', 'admin.nav_estimator', 'estimator'],
                        ['Profil Perusahaan', 'admin.company-profile.edit', 'fas fa-building', 'admin.nav_company', 'company_profile'],
                        ['Manajemen Pengguna', 'admin.users.index', 'fas fa-users-cog', 'admin.nav_users', 'users'],
                    ];
                @endphp

                @foreach($navItems as [$label, $route, $icon, $i18nKey, $moduleKey])
                    @if(Auth::user()->canAccessModule($moduleKey))
                    <a href="{{ route($route) }}"
                       class="admin-nav-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs($route . '*') ? 'is-active' : '' }}">
                        <i class="{{ $icon }} nav-icon w-5 text-center text-sm"></i>
                        <span class="text-sm font-medium tracking-tight" data-i18n="{{ $i18nKey }}">{{ $label }}</span>
                    </a>
                    @endif
                @endforeach
            </nav>

            <!-- User Area -->
            <div class="admin-sidebar-footer">
                <div class="admin-user-row flex items-center gap-3 px-1">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center text-sm font-bold text-[#e8e4dc]"
                         style="background-color: #2f2a22; border: 1px solid rgba(255,255,255,0.1);">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-white truncate">{{ Auth::user()->name }}</p>
                        <p class="text-[11px] font-medium truncate" style="color: #d98d88;" data-i18n="admin.role.{{ Auth::user()->role ?: 'super_admin' }}">{{ Auth::user()->roleLabel() }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="admin-logout-btn w-full flex items-center justify-center gap-2 px-3 py-2 text-xs font-semibold uppercase tracking-wider rounded-xl cursor-pointer">
                        <i class="fas fa-sign-out-alt"></i>
                        <span data-i18n="admin.logout">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="admin-main-wrap flex-1 flex flex-col min-w-0 h-full overflow-hidden">

            <!-- Topbar -->
            <header class="admin-topbar h-20 flex items-center justify-between px-6 sm:px-8 z-10 shrink-0">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-lg" style="color: var(--admin-ink);">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <div>
                        <h1 id="adminPageTitle" class="admin-page-title font-display text-2xl sm:text-3xl font-bold leading-none">@yield('title')</h1>
                    </div>
                </div>

                <div class="admin-topbar-actions">
                    {{-- Language Switcher (ID / EN) --}}
                    <button class="lang-toggle-btn" id="langToggle" onclick="window.toggleAdminLanguage && window.toggleAdminLanguage()"
                            type="button" role="switch" aria-checked="false" aria-label="Ganti Bahasa (ID / EN)"
                            title="Ubah Bahasa (ID / EN)">
                        <span class="lang-slider" aria-hidden="true"></span>
                        <span class="lang-label lang-label-id">ID</span>
                        <span class="lang-label lang-label-en">EN</span>
                    </button>

                    {{-- Dark / Light Mode Switcher --}}
                    <button class="theme-toggle-btn" id="themeToggle" onclick="window.toggleTheme()" type="button"
                            aria-label="Ganti mode gelap / terang" title="Ganti Mode Gelap / Terang">
                        <svg class="theme-icon moon-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                        </svg>
                        <svg class="theme-icon sun-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="5"></circle>
                            <line x1="12" y1="1" x2="12" y2="3"></line>
                            <line x1="12" y1="21" x2="12" y2="23"></line>
                            <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                            <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                            <line x1="1" y1="12" x2="3" y2="12"></line>
                            <line x1="21" y1="12" x2="23" y2="12"></line>
                            <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                            <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                        </svg>
                    </button>

                    <a href="{{ route('home') }}" target="_blank"
                       class="admin-view-site-btn inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-semibold tracking-wide uppercase shadow-sm">
                        <span data-i18n="admin.view_website">Lihat Website</span>
                        <i class="fas fa-external-link-alt text-[10px]"></i>
                    </a>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
                <!-- Flash Messages -->
                @if (session('success'))
                    <div x-data="{ show: true }" x-show="show" x-transition class="mb-6 bg-[#eef4ee] border border-[#cbe3cc] text-[#245427] rounded-2xl p-4 flex items-start gap-3 shadow-sm">
                        <i class="fas fa-check-circle text-[#2e6930] mt-0.5 text-base"></i>
                        <div class="flex-1">
                            <p class="text-sm font-semibold">{{ session('success') }}</p>
                        </div>
                        <button @click="show = false" class="text-[#2e6930] hover:text-[#18391a]"><i class="fas fa-times"></i></button>
                    </div>
                @endif

                @if (session('error'))
                    <div x-data="{ show: true }" x-show="show" x-transition class="mb-6 bg-[#fbf0ee] border border-[#f3cec7] text-[#9c3623] rounded-2xl p-4 flex items-start gap-3 shadow-sm">
                        <i class="fas fa-exclamation-circle text-[#b55b48] mt-0.5 text-base"></i>
                        <div class="flex-1">
                            <p class="text-sm font-semibold">{{ session('error') }}</p>
                        </div>
                        <button @click="show = false" class="text-[#b55b48] hover:text-[#782819]"><i class="fas fa-times"></i></button>
                    </div>
                @endif

                @yield('content')
            </main>

        </div>
    </div>

    {{-- Admin Language Controller (ID / EN) --}}
    <script>
    (function() {
        var adminDict = {
            id: {
                'admin.subtitle': 'Interior Admin',
                'admin.menu_title': 'Menu Utama',
                'admin.nav_dashboard': 'Dashboard',
                'admin.nav_services': 'Layanan',
                'admin.nav_portfolio': 'Portofolio',
                'admin.nav_categories': 'Kategori Portofolio',
                'admin.nav_consultations': 'Konsultasi',
                'admin.nav_testimonials': 'Testimoni',
                'admin.nav_estimator': 'Cost Estimator',
                'admin.nav_company': 'Profil Perusahaan',
                'admin.nav_users': 'Manajemen Pengguna',
                'admin.logout': 'Logout',
                'admin.view_website': 'Lihat Website',
                'admin.welcome_badge': 'Studio Management',
                'admin.welcome_prefix': 'Selamat Datang,',
                'admin.welcome_desc': 'Kelola portofolio karya, konfigurasi layanan interior, respon konsultasi klien masuk, dan testimoni publik dalam satu kendali terpadu.',
                'admin.btn_new_project': 'Proyek Baru',
                'admin.btn_check_consult': 'Cek Konsultasi',
                'admin.stat_manage': 'Kelola',
                'admin.recent_title': 'Konsultasi Terbaru Masuk',
                'admin.recent_desc': 'Permintaan rancangan interior yang dikirimkan calon klien melalui website.',
                'admin.recent_all': 'Lihat Semua Konsultasi',
                'admin.col_date': 'Tanggal Masuk',
                'admin.col_client': 'Nama Klien',
                'admin.col_type': 'Tipe Proyek & Ruangan',
                'admin.col_status': 'Status',
                'admin.col_action': 'Aksi',
                'admin.empty_consult': 'Belum ada data konsultasi masuk saat ini.',
                'admin.role.super_admin': 'Admin Utama',
                'admin.role.admin_proyek': 'Admin Proyek',
                'admin.role.keuangan': 'Divisi Keuangan',
                'admin.role.marketing': 'Divisi Marketing',
                'admin.role_desc.super_admin': 'Akses penuh ke seluruh modul, pengaturan perusahaan, & manajemen pengguna.',
                'admin.role_desc.admin_proyek': 'Mengelola layanan interior, portofolio proyek, kategori, dan konsultasi masuk.',
                'admin.role_desc.keuangan': 'Mengelola tarif dasar estimator, grade material, add-on harga, dan memantau prospek.',
                'admin.role_desc.marketing': 'Mengelola portofolio karya, testimoni klien, dan follow-up prospek konsultasi.',
                'admin.users_count_unit': 'akun',
                'admin.users_subtitle': 'Kelola akun login karyawan dan pembagian hak akses divisi operasional.',
                'admin.users_reset_filter': 'Reset Filter',
                'admin.users_add': 'Tambah Pengguna',
                'admin.users_col_user': 'Pengguna',
                'admin.users_col_role': 'Divisi / Role',
                'admin.users_col_registered': 'Terdaftar',
                'admin.users_you': 'Anda',
                'admin.users_active': 'Aktif',
                'admin.users_inactive': 'Nonaktif',
                'admin.users_empty_title': 'Belum Ada Pengguna',
                'admin.users_empty_desc': 'Tambahkan akun karyawan sesuai divisi operasional.',
                'admin.users_create_title': 'Tambah Pengguna Baru',
                'admin.users_create_subtitle': 'Buat akun login karyawan dan tentukan hak akses divisinya.',
                'admin.users_form_title': 'Formulir Akun Karyawan',
                'admin.users_label_name': 'Nama Lengkap',
                'admin.users_ph_name': 'Contoh: Rina Wijaya',
                'admin.users_label_email': 'Alamat Email',
                'admin.users_label_role': 'Divisi / Hak Akses',
                'admin.users_label_active': 'Akun Aktif (Dapat Login)',
                'admin.users_ph_pass': 'Minimal 8 karakter',
                'admin.users_label_pass_confirm': 'Konfirmasi Password',
                'admin.users_ph_pass_confirm': 'Ulangi password',
                'admin.users_matrix_title': 'Ringkasan Hak Akses per Divisi',
                'admin.users_btn_save': 'Simpan Pengguna',
                'admin.users_edit_prefix': 'Edit Pengguna:',
                'admin.users_edit_subtitle': 'Perbarui informasi akun, divisi hak akses, status aktif, atau password.',
                'admin.users_edit_card': 'Detail Akun & Hak Akses',
                'admin.users_label_new_pass': 'Password Baru',
                'admin.users_keep_pass': '(kosongkan jika tidak diubah)',
                'admin.users_label_new_pass_confirm': 'Konfirmasi Password Baru',
                'admin.users_btn_update': 'Simpan Perubahan',
                'admin.confirm_title': 'Konfirmasi Penghapusan',
                'admin.confirm_cancel': 'Batal',
                'admin.confirm_ok': 'Hapus'
            },
            en: {
                'admin.subtitle': 'Interior Admin',
                'admin.menu_title': 'Main Menu',
                'admin.nav_dashboard': 'Dashboard',
                'admin.nav_services': 'Services',
                'admin.nav_portfolio': 'Portfolio',
                'admin.nav_categories': 'Portfolio Categories',
                'admin.nav_consultations': 'Consultations',
                'admin.nav_testimonials': 'Testimonials',
                'admin.nav_estimator': 'Cost Estimator',
                'admin.nav_company': 'Company Profile',
                'admin.nav_users': 'User Management',
                'admin.logout': 'Logout',
                'admin.view_website': 'View Website',
                'admin.welcome_badge': 'Studio Management',
                'admin.welcome_prefix': 'Welcome back,',
                'admin.welcome_desc': 'Manage your project portfolio, interior services, incoming client consultations, and public testimonials in one unified workspace.',
                'admin.btn_new_project': 'New Project',
                'admin.btn_check_consult': 'Check Consultations',
                'admin.stat_manage': 'Manage',
                'admin.recent_title': 'Recent Consultations',
                'admin.recent_desc': 'Interior design inquiries submitted by prospective clients through the website.',
                'admin.recent_all': 'View All Consultations',
                'admin.col_date': 'Date Received',
                'admin.col_client': 'Client Name',
                'admin.col_type': 'Project & Room Type',
                'admin.col_status': 'Status',
                'admin.col_action': 'Action',
                'admin.empty_consult': 'No incoming consultation requests yet.',
                'admin.role.super_admin': 'Super Admin',
                'admin.role.admin_proyek': 'Project Admin',
                'admin.role.keuangan': 'Finance Division',
                'admin.role.marketing': 'Marketing Division',
                'admin.role_desc.super_admin': 'Full access to all modules, company profile settings, & user management.',
                'admin.role_desc.admin_proyek': 'Manages interior services, project portfolio, categories, and incoming consultations.',
                'admin.role_desc.keuangan': 'Manages estimator base rates, material grades, price add-ons, and monitors leads.',
                'admin.role_desc.marketing': 'Manages portfolio works, client testimonials, and consultation lead follow-ups.',
                'admin.users_count_unit': 'accounts',
                'admin.users_subtitle': 'Manage employee login accounts and operational division access permissions.',
                'admin.users_reset_filter': 'Reset Filter',
                'admin.users_add': 'Add User',
                'admin.users_col_user': 'User',
                'admin.users_col_role': 'Division / Role',
                'admin.users_col_registered': 'Registered',
                'admin.users_you': 'You',
                'admin.users_active': 'Active',
                'admin.users_inactive': 'Inactive',
                'admin.users_empty_title': 'No Users Yet',
                'admin.users_empty_desc': 'Add employee accounts according to operational divisions.',
                'admin.users_create_title': 'Add New User',
                'admin.users_create_subtitle': 'Create an employee login account and assign their division permissions.',
                'admin.users_form_title': 'Employee Account Form',
                'admin.users_label_name': 'Full Name',
                'admin.users_ph_name': 'Example: Rina Wijaya',
                'admin.users_label_email': 'Email Address',
                'admin.users_label_role': 'Division / Role',
                'admin.users_label_active': 'Active Account (Can Log In)',
                'admin.users_ph_pass': 'Minimum 8 characters',
                'admin.users_label_pass_confirm': 'Confirm Password',
                'admin.users_ph_pass_confirm': 'Repeat password',
                'admin.users_matrix_title': 'Division Access Summary',
                'admin.users_btn_save': 'Save User',
                'admin.users_edit_prefix': 'Edit User:',
                'admin.users_edit_subtitle': 'Update account details, division role, active status, or password.',
                'admin.users_edit_card': 'Account & Permission Details',
                'admin.users_label_new_pass': 'New Password',
                'admin.users_keep_pass': '(leave blank to keep current)',
                'admin.users_label_new_pass_confirm': 'Confirm New Password',
                'admin.users_btn_update': 'Save Changes',
                'admin.confirm_title': 'Confirm Deletion',
                'admin.confirm_cancel': 'Cancel',
                'admin.confirm_ok': 'Delete'
            }
        };

        var adminTitleEnMap = {
            'Dashboard': 'Dashboard',
            'Kelola Layanan': 'Manage Services',
            'Tambah Layanan Baru': 'Add New Service',
            'Edit Layanan': 'Edit Service',
            'Kelola Portofolio': 'Manage Portfolio',
            'Tambah Proyek Portofolio': 'Add Portfolio Project',
            'Edit Proyek Portofolio': 'Edit Portfolio Project',
            'Galeri Foto Proyek': 'Project Photo Gallery',
            'Kategori Portofolio': 'Portfolio Categories',
            'Kelola Konsultasi': 'Manage Consultations',
            'Detail Konsultasi': 'Consultation Detail',
            'Kelola Testimoni': 'Manage Testimonials',
            'Tambah Testimoni': 'Add Testimonial',
            'Edit Testimoni': 'Edit Testimonial',
            'Manajemen Cost Estimator': 'Cost Estimator Management',
            'Profil Perusahaan': 'Company Profile',
            'Manajemen Pengguna': 'User Management',
            'Tambah Pengguna Baru': 'Add New User',
            'Edit Pengguna': 'Edit User'
        };

        function applyAdminLang(lang) {
            var dict = adminDict[lang] || adminDict.id;
            document.documentElement.setAttribute('data-lang', lang);
            document.documentElement.setAttribute('lang', lang);
            try { localStorage.setItem('pratama_lang', lang); } catch (e) {}

            document.querySelectorAll('[data-i18n]').forEach(function(el) {
                var key = el.getAttribute('data-i18n');
                if (dict[key] !== undefined) el.textContent = dict[key];
            });

            document.querySelectorAll('[data-i18n-placeholder]').forEach(function(el) {
                var key = el.getAttribute('data-i18n-placeholder');
                if (dict[key] !== undefined) el.setAttribute('placeholder', dict[key]);
            });

            var titleEl = document.getElementById('adminPageTitle');
            if (titleEl) {
                if (!titleEl.dataset.origTitle) {
                    titleEl.dataset.origTitle = titleEl.textContent.trim();
                }
                var origTitle = titleEl.dataset.origTitle;
                titleEl.textContent = (lang === 'en' && adminTitleEnMap[origTitle]) ? adminTitleEnMap[origTitle] : origTitle;
            }

            // Refresh enhanced select labels if already initialized
            document.querySelectorAll('.admin-select-wrap').forEach(function(wrap) {
                var sel = wrap.querySelector('select.admin-input');
                var labelSpan = wrap.querySelector('.admin-select-label');
                var opts = wrap.querySelectorAll('.admin-select-option');
                if (!sel || !labelSpan) return;
                opts.forEach(function(btn, idx) {
                    var opt = sel.options[idx];
                    var span = btn.querySelector('span');
                    if (opt && span) span.textContent = opt.textContent.trim();
                });
                var selectedOpt = sel.options[sel.selectedIndex];
                if (selectedOpt) labelSpan.textContent = selectedOpt.textContent.trim();
            });

            document.querySelectorAll('.lang-toggle-btn').forEach(function(btn) {
                btn.classList.toggle('is-en', lang === 'en');
                btn.setAttribute('aria-checked', lang === 'en' ? 'true' : 'false');
            });
        }

        window.toggleAdminLanguage = function() {
            var cur = document.documentElement.getAttribute('data-lang') || 'id';
            applyAdminLang(cur === 'en' ? 'id' : 'en');
        };

        document.addEventListener('DOMContentLoaded', function() {
            var stored = 'id';
            try {
                var s = localStorage.getItem('pratama_lang');
                if (s === 'id' || s === 'en') stored = s;
            } catch (e) {}
            applyAdminLang(stored);

            // Sync theme button state after DOM ready
            var curTheme = document.documentElement.getAttribute('data-theme') || 'light';
            window.setTheme(curTheme);

            // Enhance select.admin-input into animated custom dropdowns
            initAdminDropdowns();
        });

        function initAdminDropdowns() {
            var selects = document.querySelectorAll('select.admin-input');
            if (!selects.length) return;

            function closeAll(exceptWrap) {
                document.querySelectorAll('.admin-select-wrap.is-open').forEach(function(w) {
                    if (w !== exceptWrap) w.classList.remove('is-open');
                });
            }

            selects.forEach(function(select) {
                if (select.dataset.enhanced === '1') return;
                select.dataset.enhanced = '1';

                var wrap = document.createElement('div');
                wrap.className = 'admin-select-wrap';
                select.parentNode.insertBefore(wrap, select);
                wrap.appendChild(select);
                select.classList.add('admin-select-native');
                select.setAttribute('tabindex', '-1');

                var trigger = document.createElement('button');
                trigger.type = 'button';
                trigger.className = 'admin-select-trigger';
                trigger.setAttribute('aria-haspopup', 'listbox');
                trigger.setAttribute('aria-expanded', 'false');

                var labelSpan = document.createElement('span');
                labelSpan.className = 'admin-select-label truncate';
                var chevron = document.createElement('i');
                chevron.className = 'fas fa-chevron-down admin-select-chevron';
                trigger.appendChild(labelSpan);
                trigger.appendChild(chevron);
                wrap.appendChild(trigger);

                var menu = document.createElement('div');
                menu.className = 'admin-select-menu';
                menu.setAttribute('role', 'listbox');
                wrap.appendChild(menu);

                function syncFromSelect() {
                    var selectedOpt = select.options[select.selectedIndex];
                    labelSpan.textContent = selectedOpt ? selectedOpt.textContent.trim() : '';
                    trigger.classList.toggle('is-placeholder', !selectedOpt || selectedOpt.value === '');
                    menu.querySelectorAll('.admin-select-option').forEach(function(btn) {
                        var active = btn.dataset.value === select.value;
                        btn.classList.toggle('is-selected', active);
                        var check = btn.querySelector('.admin-select-check');
                        if (check) check.style.opacity = active ? '1' : '0';
                    });
                }

                Array.from(select.options).forEach(function(opt) {
                    var item = document.createElement('button');
                    item.type = 'button';
                    item.className = 'admin-select-option' + (opt.value === '' ? ' is-disabled' : '');
                    item.dataset.value = opt.value;
                    item.setAttribute('role', 'option');

                    var txt = document.createElement('span');
                    txt.textContent = opt.textContent.trim();
                    var check = document.createElement('i');
                    check.className = 'fas fa-check text-[11px] admin-select-check';
                    check.style.opacity = '0';

                    item.appendChild(txt);
                    item.appendChild(check);

                    item.addEventListener('click', function() {
                        select.value = opt.value;
                        select.dispatchEvent(new Event('change', { bubbles: true }));
                        syncFromSelect();
                        wrap.classList.remove('is-open');
                        trigger.setAttribute('aria-expanded', 'false');
                        trigger.focus();
                    });

                    menu.appendChild(item);
                });

                syncFromSelect();

                trigger.addEventListener('click', function(e) {
                    e.stopPropagation();
                    var willOpen = !wrap.classList.contains('is-open');
                    closeAll(wrap);
                    wrap.classList.toggle('is-open', willOpen);
                    trigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
                });
            });

            document.addEventListener('click', function() {
                closeAll(null);
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') closeAll(null);
            });
        }
    })();
    </script>

    {{-- Custom Delete Confirmation Banner Modal --}}
    <div id="adminConfirmOverlay" class="admin-confirm-overlay" role="dialog" aria-modal="true" aria-labelledby="adminConfirmTitle">
        <div class="admin-confirm-ring" onclick="event.stopPropagation()">
            <div class="admin-confirm-card">
                <div class="admin-confirm-left">
                    <div class="admin-confirm-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="min-w-0">
                        <div id="adminConfirmTitle" class="admin-confirm-title" data-i18n="admin.confirm_title">Konfirmasi Penghapusan</div>
                        <div id="adminConfirmDesc" class="admin-confirm-desc">Apakah Anda yakin ingin menghapus data ini?</div>
                    </div>
                </div>
                <div class="admin-confirm-actions">
                    <button type="button" id="adminConfirmCancel" class="admin-confirm-cancel" data-i18n="admin.confirm_cancel">Batal</button>
                    <button type="button" id="adminConfirmOk" class="admin-confirm-ok" data-i18n="admin.confirm_ok">Hapus</button>
                </div>
            </div>
        </div>
    </div>

    <script>
    (function() {
        var overlay = document.getElementById('adminConfirmOverlay');
        var descEl  = document.getElementById('adminConfirmDesc');
        var cancelBtn = document.getElementById('adminConfirmCancel');
        var okBtn     = document.getElementById('adminConfirmOk');
        var pendingForm = null;

        if (!overlay) return;

        function closeConfirm() {
            overlay.classList.remove('is-open');
            pendingForm = null;
        }

        document.addEventListener('submit', function(e) {
            var form = e.target;
            if (!form || !form.matches('form[data-confirm]')) return;
            if (form.dataset.confirmed === 'true') return;

            e.preventDefault();
            pendingForm = form;
            descEl.textContent = form.getAttribute('data-confirm') || 'Apakah Anda yakin ingin menghapus data ini?';
            overlay.classList.add('is-open');
            okBtn.focus();
        });

        okBtn.addEventListener('click', function() {
            if (!pendingForm) return;
            var formToSubmit = pendingForm;
            formToSubmit.dataset.confirmed = 'true';
            closeConfirm();
            formToSubmit.submit();
        });

        cancelBtn.addEventListener('click', closeConfirm);
        overlay.addEventListener('click', closeConfirm);
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && overlay.classList.contains('is-open')) {
                closeConfirm();
            }
        });
    })();
    </script>

    @stack('scripts')
</body>
</html>
