<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SKMS UBAYA - Pusat Pengetahuan Mahasiswa</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        :root {
            --ubaya-maroon: #8B0D18;
            --ubaya-maroon-dark: #6B0810;
            --ubaya-maroon-deep: #4A070D;
            --ubaya-gold: #E5A032;
            --ubaya-gold-soft: #FEF6E6;
            --ubaya-gold-text: #A8640C;
            --ubaya-rose-soft: #FDF2F3;
            --ubaya-rose-pill: #FBE7E9;
            --ubaya-rose-border: #F1CFD3;
            --ubaya-heading: #1F1415;
            --ubaya-text: #3E2F30;
            --ubaya-muted: #6B5B5D;
            --ubaya-bg: #FAF8F7;
            --ubaya-border: #ECE4E5;
        }

        * {
            box-sizing: border-box;
        }

        body.skms-student-body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-color: #FAF7F7;
            color: var(--ubaya-text);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        /* ── ICONIC CURVED OVAL HERO WRAPPER (RICH UBAYA CRIMSON MAROON) ── */
        .skms-oval-hero-wrap {
            position: relative;
            overflow: hidden;
            border-radius: 0 0 50% 50% / 0 0 64px 64px;
            box-shadow: 0 20px 46px -14px rgba(107, 8, 16, 0.42);
            padding: 0 0 58px;
            background: linear-gradient(135deg, #58060E 0%, #8B0D18 50%, #A91623 100%);
        }

        .skms-oval-hero-wrap:not(.searched-compact) {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: calc(100vh - 104px);
            margin-bottom: 34px;
            padding-bottom: 48px;
        }

        .skms-oval-hero-wrap:not(.searched-compact) .skms-oval-hero-body {
            width: 100%;
            margin: auto;
            padding-top: 24px;
            padding-bottom: 36px;
        }

        .skms-oval-hero-wrap.searched-compact {
            border-radius: 0;
            padding-bottom: 18px;
            box-shadow: 0 8px 24px -12px rgba(88, 6, 14, 0.32);
        }

        .skms-oval-hero-wrap.searched-compact .skms-oval-hero-body {
            padding-top: 12px;
            max-width: 1320px;
        }

        .skms-oval-hero-wrap.searched-compact .skms-floating-search-wrap {
            max-width: 100%;
        }

        .skms-oval-hero-wrap.searched-compact .skms-search-bar {
            padding: 5px 5px 5px 18px;
            border-radius: 14px;
            box-shadow: 0 10px 26px -10px rgba(48, 4, 8, 0.35);
        }

        .skms-oval-hero-wrap.searched-compact .skms-search-bar input {
            padding: 10px 14px;
            font-size: 14.5px;
        }

        .skms-oval-hero-wrap.searched-compact .skms-search-submit {
            padding: 10px 24px;
            border-radius: 10px;
            font-size: 13.5px;
        }

        .skms-oval-bg-photo {
            position: absolute;
            inset: 0;
            background-image: url('{{ asset("images/ubaya-campus.jpg") }}');
            background-size: cover;
            background-position: center 42%;
            opacity: 0.24;
            z-index: 1;
            pointer-events: none;
            will-change: transform;
            animation: skmsHeroKenBurns 24s ease-in-out infinite alternate;
        }

        .skms-oval-veil {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                135deg,
                rgba(72, 5, 11, 0.88) 0%,
                rgba(139, 13, 24, 0.78) 52%,
                rgba(168, 22, 35, 0.72) 100%
            );
            z-index: 2;
            pointer-events: none;
        }

        .skms-oval-veil::after {
            content: "";
            position: absolute;
            top: -120px;
            right: -80px;
            width: 480px;
            height: 480px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(245, 184, 75, 0.24) 0%, rgba(245, 184, 75, 0) 68%);
            animation: skmsGoldGlow 10s ease-in-out infinite alternate;
            pointer-events: none;
        }

        /* ── SMOOTH KIOSK KEYFRAMES & MICRO-INTERACTIONS ───────────────── */
        @keyframes skmsHeroKenBurns {
            0% { transform: scale(1.01) translate3d(0, 0, 0); }
            100% { transform: scale(1.08) translate3d(-1.2%, -0.8%, 0); }
        }

        @keyframes skmsGoldGlow {
            0% { opacity: 0.55; transform: scale(0.95) translate3d(0, 0, 0); }
            100% { opacity: 1; transform: scale(1.12) translate3d(-18px, 14px, 0); }
        }

        @keyframes skmsFadeUp {
            from {
                opacity: 0;
                transform: translate3d(0, 18px, 0);
            }
            to {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }

        @keyframes skmsDotPulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(245, 184, 75, 0.7); }
            60% { box-shadow: 0 0 0 6px rgba(245, 184, 75, 0); }
        }

        .skms-hero-kicker { animation: skmsFadeUp 0.45s cubic-bezier(0.22, 1, 0.36, 1) 0.04s both; }
        .skms-hero-kicker-dot { animation: skmsDotPulse 2.4s ease-out infinite; }
        .skms-hero-h1 { animation: skmsFadeUp 0.52s cubic-bezier(0.22, 1, 0.36, 1) 0.10s both; }
        .skms-hero-desc { animation: skmsFadeUp 0.52s cubic-bezier(0.22, 1, 0.36, 1) 0.16s both; }
        .skms-floating-search-wrap { animation: skmsFadeUp 0.55s cubic-bezier(0.22, 1, 0.36, 1) 0.22s both; }
        .skms-quick-hints { animation: skmsFadeUp 0.55s cubic-bezier(0.22, 1, 0.36, 1) 0.28s both; }

        .skms-topic-tile { animation: skmsFadeUp 0.5s cubic-bezier(0.22, 1, 0.36, 1) both; }
        .skms-topic-tile:nth-child(1) { animation-delay: 0.16s; }
        .skms-topic-tile:nth-child(2) { animation-delay: 0.22s; }
        .skms-topic-tile:nth-child(3) { animation-delay: 0.28s; }
        .skms-topic-tile:nth-child(4) { animation-delay: 0.34s; }

        .skms-featured-faq { animation: skmsFadeUp 0.52s cubic-bezier(0.22, 1, 0.36, 1) 0.20s both; }
        .skms-sub-faq-card { animation: skmsFadeUp 0.52s cubic-bezier(0.22, 1, 0.36, 1) both; }
        .skms-sub-faq-card:nth-child(1) { animation-delay: 0.28s; }
        .skms-sub-faq-card:nth-child(2) { animation-delay: 0.34s; }

        .skms-result-card { animation: skmsFadeUp 0.42s cubic-bezier(0.22, 1, 0.36, 1) both; }
        .skms-result-card:nth-child(2) { animation-delay: 0.06s; }
        .skms-result-card:nth-child(3) { animation-delay: 0.12s; }
        .skms-result-card:nth-child(4) { animation-delay: 0.18s; }

        .skms-topic-icon {
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .skms-topic-tile:hover .skms-topic-icon {
            transform: scale(1.08) rotate(-3deg);
        }

        /* Tactile Press Feedback for Touchscreen */
        .skms-topic-tile:active,
        .skms-featured-faq:active,
        .skms-sub-faq-card:active,
        .skms-btn-nrp:active,
        .skms-quick-chip:active,
        .skms-search-submit:active {
            transform: scale(0.98) !important;
        }

        .skms-search-submit {
            position: relative;
            overflow: hidden;
        }

        .skms-search-submit::after {
            content: "";
            position: absolute;
            top: 0;
            left: -120%;
            width: 60%;
            height: 100%;
            background: linear-gradient(100deg, transparent 0%, rgba(255, 255, 255, 0.28) 50%, transparent 100%);
            transition: left 0.55s ease;
            pointer-events: none;
        }

        .skms-search-submit:hover::after {
            left: 140%;
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        /* ── TRANSPARENT TOP NAVBAR INSIDE MAROON OVAL ─────────────────── */
        .skms-navbar-shell {
            position: relative;
            z-index: 20;
            max-width: 1320px;
            width: 100%;
            margin: 0 auto;
            padding: 18px 28px 0;
        }

        .skms-navbar-inner {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            gap: 16px;
            padding: 6px 0;
        }

        .skms-logo-link {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            justify-self: start;
        }

        .skms-logo-badge {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 18px -6px rgba(0, 0, 0, 0.28);
            flex-shrink: 0;
        }

        .skms-logo-text {
            display: flex;
            flex-direction: column;
        }

        .skms-logo-title {
            font-size: 18px;
            font-weight: 800;
            color: #FFFFFF;
            letter-spacing: -0.02em;
            line-height: 1.15;
        }

        .skms-logo-sub {
            font-size: 11.5px;
            font-weight: 500;
            color: rgba(255, 240, 242, 0.82);
            margin-top: 1px;
        }

        /* Frosted Glass Segmented Center Toggle */
        .skms-nav-segment {
            display: inline-flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.24);
            padding: 4px;
            border-radius: 14px;
            gap: 4px;
            justify-self: center;
            backdrop-filter: blur(10px);
        }

        .skms-seg-link {
            padding: 9px 22px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.88);
            text-decoration: none;
            transition: all 0.18s ease;
            white-space: nowrap;
        }

        .skms-seg-link:hover {
            color: #FFFFFF;
            background: rgba(255, 255, 255, 0.12);
        }

        .skms-seg-link.active {
            background: #FFFFFF;
            color: var(--ubaya-maroon);
            font-weight: 700;
            box-shadow: 0 4px 12px -2px rgba(0, 0, 0, 0.18);
        }

        .skms-nav-right {
            display: flex;
            align-items: center;
            gap: 12px;
            justify-self: end;
        }

        .skms-btn-nrp {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 10px 20px;
            background-color: #FFFFFF;
            color: var(--ubaya-maroon);
            border: 1.5px solid #FFFFFF;
            font-size: 13.5px;
            font-weight: 700;
            border-radius: 12px;
            text-decoration: none;
            box-shadow: 0 8px 18px -6px rgba(0, 0, 0, 0.25);
            transition: all 0.16s ease;
            white-space: nowrap;
        }

        .skms-btn-nrp:hover {
            background-color: #FDF2F3;
            color: var(--ubaya-maroon-dark);
            transform: translateY(-1px);
        }

        .skms-nrp-pill {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 7px 14px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(8px);
            border-radius: 12px;
            font-size: 13px;
            font-weight: 700;
            color: #FFFFFF;
        }

        .skms-nrp-logout {
            background: #FFFFFF;
            border: none;
            color: var(--ubaya-maroon);
            font-size: 12px;
            font-weight: 700;
            padding: 5px 10px;
            border-radius: 8px;
            cursor: pointer;
            font-family: inherit;
            transition: all 0.15s ease;
        }

        .skms-nrp-logout:hover {
            background: #FDF2F3;
        }

        /* ── CENTERED OVAL HERO CONTENT (CRISP WHITE + UBAYA GOLD) ─────── */
        .skms-oval-hero-body {
            position: relative;
            z-index: 10;
            max-width: 860px;
            margin: 0 auto;
            padding: 36px 24px 0;
            text-align: center;
        }

        .skms-oval-hero-wrap.searched-compact .skms-oval-hero-body {
            padding-top: 20px;
        }

        .skms-hero-kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 16px;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.28);
            backdrop-filter: blur(8px);
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #FFFFFF;
            margin-bottom: 16px;
        }

        .skms-hero-kicker-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #F5B84B;
            display: inline-block;
        }

        .skms-hero-h1 {
            font-size: 42px;
            font-weight: 800;
            color: #FFFFFF;
            letter-spacing: -0.03em;
            line-height: 1.15;
            margin: 0 0 12px;
            text-shadow: 0 2px 14px rgba(0, 0, 0, 0.18);
        }

        .skms-hero-h1 span {
            color: #F5B84B;
        }

        .skms-oval-hero-wrap.searched-compact .skms-hero-h1 {
            font-size: 28px;
            margin-bottom: 6px;
        }

        .skms-hero-desc {
            font-size: 15.5px;
            color: rgba(255, 244, 245, 0.9);
            line-height: 1.6;
            margin: 0 auto 28px;
            max-width: 580px;
        }

        .skms-oval-hero-wrap.searched-compact .skms-hero-desc {
            font-size: 14px;
            margin-bottom: 18px;
        }

        /* Centered Elevated White Search Bar */
        .skms-floating-search-wrap {
            max-width: 780px;
            margin: 0 auto;
        }

        .skms-search-bar {
            display: flex;
            align-items: center;
            background: #FFFFFF;
            border: 1.5px solid rgba(255, 255, 255, 0.6);
            border-radius: 18px;
            padding: 7px 7px 7px 22px;
            box-shadow: 0 22px 46px -12px rgba(48, 4, 8, 0.45);
            transition: box-shadow 0.2s ease, transform 0.2s ease;
        }

        .skms-search-bar:focus-within {
            box-shadow: 0 24px 50px -12px rgba(48, 4, 8, 0.55), 0 0 0 4px rgba(255, 255, 255, 0.28);
            transform: translateY(-1px);
        }

        .skms-search-bar svg {
            color: var(--ubaya-maroon);
            flex-shrink: 0;
        }

        .skms-search-bar input {
            flex: 1;
            border: none;
            outline: none;
            padding: 14px 16px;
            font-size: 15.5px;
            color: var(--ubaya-heading);
            background: transparent;
            font-family: inherit;
        }

        .skms-search-bar input::placeholder {
            color: #9A8A8C;
        }

        .skms-search-submit {
            padding: 14px 32px;
            background-color: var(--ubaya-maroon);
            color: #FFFFFF;
            border: none;
            border-radius: 13px;
            font-size: 14.5px;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
            transition: background-color 0.15s ease, transform 0.15s ease;
            white-space: nowrap;
        }

        .skms-search-submit:hover {
            background-color: var(--ubaya-maroon-dark);
            transform: translateY(-1px);
        }

        .skms-quick-hints {
            margin-top: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            flex-wrap: wrap;
            font-size: 12.5px;
            color: rgba(255, 240, 242, 0.86);
        }

        .skms-quick-chip {
            display: inline-flex;
            align-items: center;
            padding: 5px 14px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.28);
            border-radius: 999px;
            color: #FFFFFF;
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
            backdrop-filter: blur(6px);
            transition: all 0.15s ease;
        }

        .skms-quick-chip:hover {
            background: #FFFFFF;
            border-color: #FFFFFF;
            color: var(--ubaya-maroon);
            transform: translateY(-1px);
        }

        /* ── MODE 1 CONTENT BELOW OVAL (CLEAN WHITE CANVAS) ────────────── */
        .skms-kiosk-container {
            max-width: 1320px;
            width: 100%;
            margin: 0 auto;
            padding: 34px 28px 36px;
            flex: 1;
        }

        /* ── BENTO GRID BELOW SEARCH (JELAJAHI TOPIK + SERING DITANYAKAN) ─ */
        .skms-bento-grid {
            display: grid;
            grid-template-columns: 42% 1fr;
            gap: 28px;
            align-items: start;
        }

        .skms-bento-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
            min-height: 36px;
        }

        .skms-bento-title {
            font-size: 20px;
            font-weight: 800;
            color: var(--ubaya-heading);
            letter-spacing: -0.02em;
            margin: 0;
        }

        .skms-btn-see-all {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: var(--ubaya-rose-pill);
            color: var(--ubaya-maroon);
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .skms-btn-see-all:hover {
            background: var(--ubaya-maroon);
            color: #FFFFFF;
        }

        /* 2x2 Touchscreen Topic Tiles */
        .skms-topics-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }

        .skms-topic-tile {
            position: relative;
            display: flex;
            align-items: center;
            gap: 14px;
            background: #FFFFFF;
            border: 1px solid var(--ubaya-border);
            border-radius: 18px;
            padding: 20px 18px;
            min-height: 104px;
            text-decoration: none;
            box-shadow: 0 6px 18px -10px rgba(31, 20, 21, 0.08);
            transition: all 0.18s ease;
        }

        .skms-topic-tile:hover {
            border-color: var(--ubaya-maroon);
            box-shadow: 0 12px 24px -10px rgba(139, 13, 24, 0.16);
            transform: translateY(-2px);
        }

        .skms-topic-icon {
            width: 46px;
            height: 46px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .skms-topic-icon.rose {
            background: var(--ubaya-rose-soft);
            color: var(--ubaya-maroon);
        }

        .skms-topic-icon.gold {
            background: var(--ubaya-gold-soft);
            color: var(--ubaya-gold-text);
        }

        .skms-topic-name {
            font-size: 14.5px;
            font-weight: 800;
            color: var(--ubaya-heading);
            margin-bottom: 3px;
            line-height: 1.25;
            padding-right: 16px;
        }

        .skms-topic-sub {
            font-size: 12px;
            color: var(--ubaya-muted);
            line-height: 1.35;
        }

        .skms-topic-arrow {
            position: absolute;
            top: 14px;
            right: 14px;
            color: var(--ubaya-maroon);
            opacity: 0.7;
            transition: transform 0.15s ease, opacity 0.15s ease;
        }

        .skms-topic-tile:hover .skms-topic-arrow {
            opacity: 1;
            transform: translateX(2px);
        }

        /* Popular FAQs Hierarchy (Featured #1 + 2 Side-by-Side) */
        .skms-featured-faq {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            background: linear-gradient(105deg, #FFFFFF 0%, #FDF3F4 100%);
            border: 1px solid var(--ubaya-rose-border);
            border-left: 4px solid var(--ubaya-gold);
            border-radius: 18px;
            padding: 20px 22px;
            margin-bottom: 14px;
            text-decoration: none;
            box-shadow: 0 8px 22px -12px rgba(139, 13, 24, 0.14);
            transition: all 0.18s ease;
        }

        .skms-featured-faq:hover {
            border-color: var(--ubaya-maroon);
            border-left-color: var(--ubaya-gold);
            transform: translateY(-2px);
            box-shadow: 0 14px 28px -14px rgba(139, 13, 24, 0.18);
        }

        .skms-featured-badges {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }

        .skms-pill-gold {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 11px;
            background: var(--ubaya-gold-soft);
            color: var(--ubaya-gold-text);
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
        }

        .skms-pill-rose {
            display: inline-flex;
            align-items: center;
            padding: 4px 11px;
            background: var(--ubaya-rose-pill);
            color: var(--ubaya-maroon);
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
        }

        .skms-featured-title {
            font-size: 17px;
            font-weight: 800;
            color: var(--ubaya-heading);
            line-height: 1.35;
            margin: 0;
        }

        .skms-circle-arrow {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: var(--ubaya-maroon);
            color: #FFFFFF;
            border: 1px solid var(--ubaya-maroon);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: transform 0.18s ease, background-color 0.18s ease;
        }

        .skms-featured-faq:hover .skms-circle-arrow {
            background: var(--ubaya-maroon-dark);
            border-color: var(--ubaya-maroon-dark);
            color: #FFFFFF;
            transform: translateX(3px);
        }

        .skms-sub-faqs-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }

        .skms-sub-faq-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: #FFFFFF;
            border: 1px solid var(--ubaya-border);
            border-radius: 16px;
            padding: 18px 20px;
            min-height: 122px;
            text-decoration: none;
            box-shadow: 0 6px 18px -10px rgba(31, 20, 21, 0.08);
            transition: all 0.18s ease;
        }

        .skms-sub-faq-card:hover {
            border-color: var(--ubaya-maroon);
            transform: translateY(-2px);
            box-shadow: 0 12px 24px -10px rgba(139, 13, 24, 0.15);
        }

        .skms-sub-faq-title {
            font-size: 14.5px;
            font-weight: 700;
            color: var(--ubaya-heading);
            line-height: 1.4;
            margin: 10px 0 12px;
        }

        .skms-sub-faq-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12px;
            font-weight: 600;
            color: var(--ubaya-muted);
        }

        .skms-sub-faq-foot svg {
            color: var(--ubaya-maroon);
            transition: transform 0.15s ease;
        }

        .skms-sub-faq-card:hover .skms-sub-faq-foot svg {
            transform: translateX(3px);
        }

        /* ── MODE 2: PENCARIAN INFORMASI & FAQ (CRIMSON MAROON THEME) ──── */
        .skms-search-hero {
            background: linear-gradient(135deg, #FDF2F3 0%, #FAF3F0 100%);
            border-bottom: 1px solid var(--ubaya-rose-border);
            padding: 28px 24px 32px;
            margin-top: 14px;
        }

        .skms-search-hero-inner {
            max-width: 1280px;
            margin: 0 auto;
        }

        .skms-search-hero-title {
            font-size: 28px;
            font-weight: 800;
            color: var(--ubaya-heading);
            letter-spacing: -0.025em;
            margin: 0 0 6px;
        }

        .skms-search-hero-sub {
            font-size: 14px;
            color: var(--ubaya-muted);
            margin: 0 0 20px;
        }

        .skms-main-container {
            max-width: 1320px;
            width: 100%;
            margin: 0 auto;
            padding: 18px 28px 48px;
            flex: 1;
        }

        .skms-breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            color: var(--ubaya-muted);
            margin-bottom: 12px;
        }

        .skms-breadcrumb a {
            color: var(--ubaya-muted);
            text-decoration: none;
        }

        .skms-breadcrumb a:hover {
            color: var(--ubaya-maroon);
        }

        /* ── SEARCH INVALID WARNING ALERT ─────────────────────────────── */
        .skms-search-alert-card {
            background: #FFFBEB;
            border: 1px solid #FDE68A;
            border-radius: 14px;
            padding: 20px 22px;
            margin-bottom: 24px;
            display: flex;
            align-items: flex-start;
            gap: 16px;
            box-shadow: 0 4px 14px rgba(217, 119, 6, 0.08);
        }

        .skms-search-alert-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: #FEF3C7;
            color: #D97706;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .skms-search-alert-content { flex: 1; }
        .skms-search-alert-title { font-size: 15.5px; font-weight: 700; color: #92400E; margin-bottom: 4px; }
        .skms-search-alert-desc { font-size: 13.5px; color: #78350F; line-height: 1.55; margin-bottom: 12px; }
        .skms-search-alert-desc code { background: #FEF3C7; padding: 2px 7px; border-radius: 6px; font-weight: 700; color: #B45309; font-family: inherit; }
        .skms-search-alert-tips { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; font-size: 12.5px; color: #92400E; }
        .skms-search-alert-tips a { display: inline-flex; align-items: center; padding: 5px 12px; border-radius: 999px; background: #FFFFFF; border: 1px solid #FCD34D; color: #92400E; text-decoration: none; font-weight: 600; transition: all 0.15s ease; }
        .skms-search-alert-tips a:hover { background: #FEF3C7; border-color: #B45309; color: #78350F; }

        /* ── CLIENT-SIDE SEARCH TOAST ──────────────────────────────────── */
        .skms-search-toast {
            position: fixed;
            top: 24px;
            left: 50%;
            transform: translateX(-50%) translateY(-20px);
            background: #FFFFFF;
            border: 1px solid #FCD34D;
            border-left: 5px solid #D97706;
            border-radius: 12px;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
            z-index: 9999;
            max-width: 92%;
            width: 480px;
            opacity: 0;
            pointer-events: none;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .skms-search-toast.is-show {
            opacity: 1;
            pointer-events: auto;
            transform: translateX(-50%) translateY(0);
        }

        .skms-search-toast-icon { width: 36px; height: 36px; border-radius: 9px; background: #FEF3C7; color: #D97706; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .skms-search-toast-body { flex: 1; }
        .skms-search-toast-title { font-size: 14px; font-weight: 700; color: var(--ubaya-heading); margin-bottom: 2px; }
        .skms-search-toast-msg { font-size: 12.5px; color: var(--ubaya-muted); line-height: 1.45; }
        .skms-search-toast-close { background: none; border: none; color: #9A8A8C; font-size: 20px; cursor: pointer; padding: 0 4px; }
        .skms-input-invalid { animation: skmsShake 0.35s ease; }
        @keyframes skmsShake { 0%, 100% { transform: translateX(0); } 25% { transform: translateX(-5px); } 75% { transform: translateX(5px); } }

        .skms-results-head {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 16px;
            padding-bottom: 16px;
            margin-bottom: 22px;
            border-bottom: 1px solid var(--ubaya-border);
            flex-wrap: wrap;
        }

        .skms-results-head-left { display: flex; align-items: baseline; gap: 18px; flex-wrap: wrap; }
        .skms-results-h2 { font-size: 22px; font-weight: 800; color: var(--ubaya-heading); letter-spacing: -0.02em; margin: 0; }
        .skms-results-count { font-size: 13px; color: var(--ubaya-muted); }

        /* 3-Column Search Grid */
        .skms-three-col {
            display: grid;
            grid-template-columns: 275px 1fr 315px;
            gap: 24px;
            align-items: start;
        }

        /* ── COLUMN 1: SEARCHABLE COMBOBOX + CHIP TAG FILTER CARD ──────── */
        .skms-filter-card {
            background: #FFFFFF;
            border: 1px solid var(--ubaya-border);
            border-radius: 16px;
            padding: 20px;
            position: sticky;
            top: 98px;
        }

        .skms-filter-head { display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 4px; }
        .skms-filter-title { display: flex; align-items: center; gap: 8px; font-size: 15px; font-weight: 700; color: var(--ubaya-heading); margin: 0; }
        .skms-filter-badge-count { font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 999px; background: var(--ubaya-rose-pill); color: var(--ubaya-maroon); }
        .skms-filter-sub { font-size: 12px; color: var(--ubaya-muted); margin: 0 0 14px; }

        .skms-combobox-wrap { position: relative; margin-bottom: 12px; }
        .skms-cat-search-box { position: relative; }
        .skms-cat-search-box svg.search-ic { position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: #9A8A8C; pointer-events: none; }

        .skms-cat-search-input {
            width: 100%;
            padding: 10px 34px 10px 33px;
            background: var(--ubaya-bg);
            border: 1px solid var(--ubaya-border);
            border-radius: 10px;
            font-size: 12.5px;
            color: var(--ubaya-heading);
            font-family: inherit;
            outline: none;
            cursor: pointer;
            transition: border-color 0.15s ease, background 0.15s ease, box-shadow 0.15s ease;
        }

        .skms-cat-search-input:focus,
        .skms-combobox-wrap.is-open .skms-cat-search-input {
            background: #FFFFFF;
            border-color: var(--ubaya-maroon);
            box-shadow: 0 0 0 3px rgba(139, 13, 24, 0.1);
            cursor: text;
        }

        .skms-combobox-chevron { position: absolute; right: 10px; top: 50%; transform: translateY(-50%); color: var(--ubaya-muted); pointer-events: none; transition: transform 0.2s ease, color 0.2s ease; }
        .skms-combobox-wrap.is-open .skms-combobox-chevron { transform: translateY(-50%) rotate(180deg); color: var(--ubaya-maroon); }
        .skms-cat-search-clear { position: absolute; right: 28px; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--ubaya-muted); cursor: pointer; padding: 2px 5px; font-size: 14px; line-height: 1; display: none; }

        .skms-combobox-dropdown {
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            right: 0;
            background: #FFFFFF;
            border: 1px solid var(--ubaya-rose-border);
            border-radius: 12px;
            box-shadow: 0 14px 32px -8px rgba(31, 20, 21, 0.16);
            padding: 6px;
            z-index: 60;
            display: none;
        }

        .skms-combobox-wrap.is-open .skms-combobox-dropdown { display: block; }
        .skms-cat-list-scroll { max-height: 215px; overflow-y: auto; padding-right: 2px; display: flex; flex-direction: column; gap: 3px; }
        .skms-cat-list-scroll::-webkit-scrollbar { width: 5px; }
        .skms-cat-list-scroll::-webkit-scrollbar-track { background: #F6F1F1; border-radius: 99px; }
        .skms-cat-list-scroll::-webkit-scrollbar-thumb { background: #DFC7CA; border-radius: 99px; }
        .skms-cat-list-scroll::-webkit-scrollbar-thumb:hover { background: var(--ubaya-maroon); }

        .skms-cat-option { display: flex; align-items: center; justify-content: space-between; gap: 8px; padding: 8px 9px; border-radius: 8px; cursor: pointer; user-select: none; transition: background 0.15s ease; font-size: 12.5px; color: var(--ubaya-text); }
        .skms-cat-option:hover { background: var(--ubaya-bg); }
        .skms-cat-option.is-checked { background: var(--ubaya-rose-soft); color: var(--ubaya-maroon); font-weight: 600; }
        .skms-cat-option-left { display: flex; align-items: center; gap: 9px; min-width: 0; }
        .skms-cat-option input[type="checkbox"] { accent-color: var(--ubaya-maroon); width: 15px; height: 15px; margin: 0; cursor: pointer; flex-shrink: 0; }
        .skms-cat-name { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .skms-cat-count-pill { font-size: 11px; font-weight: 600; color: var(--ubaya-muted); background: var(--ubaya-bg); padding: 1px 7px; border-radius: 999px; flex-shrink: 0; }
        .skms-cat-option.is-checked .skms-cat-count-pill { background: var(--ubaya-rose-pill); color: var(--ubaya-maroon); }
        .skms-cat-empty { display: none; text-align: center; padding: 14px 8px; font-size: 12px; color: var(--ubaya-muted); }
        .skms-dropdown-footer { display: flex; align-items: center; justify-content: space-between; font-size: 11px; color: var(--ubaya-muted); margin-top: 6px; padding: 6px 8px 2px; border-top: 1px solid #F3ECEC; }
        .skms-dropdown-close-btn { background: none; border: none; padding: 0; font-size: 11.5px; font-weight: 700; color: var(--ubaya-maroon); cursor: pointer; font-family: inherit; }

        .skms-all-active-pill { display: flex; align-items: center; justify-content: space-between; padding: 8px 11px; background: var(--ubaya-rose-soft); border: 1px solid var(--ubaya-rose-border); border-radius: 9px; font-size: 12.5px; font-weight: 600; color: var(--ubaya-maroon); margin-bottom: 4px; }
        .skms-active-chips-wrap { margin-bottom: 4px; }
        .skms-active-chips-header { display: flex; align-items: center; justify-content: space-between; font-size: 11px; font-weight: 600; color: var(--ubaya-muted); margin-bottom: 7px; }
        .skms-clear-all-cats { background: none; border: none; padding: 0; font-size: 11px; font-weight: 600; color: var(--ubaya-maroon); cursor: pointer; font-family: inherit; }
        .skms-active-chips-list { display: flex; flex-wrap: wrap; gap: 6px; }
        .skms-active-chip { display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; background: var(--ubaya-rose-soft); border: 1px solid var(--ubaya-rose-border); border-radius: 7px; font-size: 12px; font-weight: 600; color: var(--ubaya-maroon); }
        .skms-active-chip button { background: none; border: none; padding: 0; color: var(--ubaya-maroon); cursor: pointer; font-size: 14px; line-height: 1; display: inline-flex; align-items: center; }

        .skms-btn-apply-filter {
            width: 100%;
            margin-top: 12px;
            padding: 11px 16px;
            background: var(--ubaya-maroon);
            color: #FFFFFF;
            border: none;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
            transition: background 0.15s ease;
        }

        .skms-btn-apply-filter:hover { background: var(--ubaya-maroon-dark); }

        /* ── COLUMN 2: SEARCH RESULT CARDS ─────────────────────────────── */
        .skms-results-col { display: flex; flex-direction: column; gap: 16px; }

        .skms-result-card {
            background: #FFFFFF;
            border: 1px solid var(--ubaya-border);
            border-radius: 16px;
            padding: 22px 24px 18px;
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }

        .skms-result-card:hover {
            border-color: var(--ubaya-rose-border);
            box-shadow: 0 10px 24px -10px rgba(139, 13, 24, 0.14);
        }

        .skms-result-top { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 14px; flex-wrap: wrap; }
        .skms-result-badges { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .skms-result-doc-ic { width: 32px; height: 32px; border-radius: 8px; background: var(--ubaya-rose-soft); color: var(--ubaya-maroon); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .skms-cat-pill { display: inline-flex; align-items: center; padding: 4px 11px; background: var(--ubaya-rose-pill); color: var(--ubaya-maroon); border-radius: 999px; font-size: 11.5px; font-weight: 600; }
        .skms-relevance-pill { display: inline-flex; align-items: center; padding: 4px 11px; background: var(--ubaya-gold-soft); color: var(--ubaya-gold-text); border-radius: 999px; font-size: 11.5px; font-weight: 700; }
        .skms-result-title { font-size: 19px; font-weight: 800; color: var(--ubaya-heading); margin: 0 0 8px; line-height: 1.35; letter-spacing: -0.015em; }
        .skms-result-title a { color: inherit; text-decoration: none; }
        .skms-result-title a:hover { color: var(--ubaya-maroon); }
        .skms-result-excerpt { font-size: 13.5px; color: var(--ubaya-muted); line-height: 1.6; margin: 0 0 16px; }
        .skms-result-meta { display: flex; align-items: center; gap: 16px; font-size: 12px; color: var(--ubaya-muted); margin-bottom: 14px; }
        .skms-result-meta span { display: inline-flex; align-items: center; gap: 5px; }
        .skms-result-footer { padding-top: 13px; border-top: 1px solid #F3ECEC; }
        .skms-result-link { display: flex; align-items: center; justify-content: space-between; text-decoration: none; font-size: 13.5px; font-weight: 700; color: var(--ubaya-maroon); }
        .skms-result-link:hover { color: var(--ubaya-maroon-dark); }

        /* ── COLUMN 3: TOP FAQ TERPOPULER ──────────────────────────────── */
        .skms-top-card { background: #FFFFFF; border: 1px solid var(--ubaya-border); border-radius: 16px; padding: 20px; position: sticky; top: 98px; }
        .skms-top-head { display: flex; align-items: center; gap: 12px; margin-bottom: 16px; }
        .skms-top-star { width: 36px; height: 36px; border-radius: 10px; background: var(--ubaya-gold-soft); color: var(--ubaya-gold-text); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .skms-top-title { font-size: 15px; font-weight: 700; color: var(--ubaya-heading); margin: 0 0 2px; }
        .skms-top-sub { font-size: 11.5px; color: var(--ubaya-muted); margin: 0; }
        .skms-top-list { display: flex; flex-direction: column; }
        .skms-top-item { display: flex; align-items: flex-start; gap: 12px; padding: 12px 0; border-top: 1px solid #F3ECEC; text-decoration: none; }
        .skms-top-item:first-child { border-top: none; padding-top: 4px; }
        .skms-top-item:last-child { padding-bottom: 2px; }
        .skms-top-rank { width: 24px; height: 24px; border-radius: 6px; background: var(--ubaya-bg); color: var(--ubaya-muted); font-size: 11.5px; font-weight: 700; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 1px; }
        .skms-top-item:first-child .skms-top-rank { background: var(--ubaya-gold-soft); color: var(--ubaya-gold-text); }
        .skms-top-item-q { font-size: 13px; font-weight: 700; color: var(--ubaya-heading); line-height: 1.4; margin-bottom: 4px; transition: color 0.15s ease; }
        .skms-top-item:hover .skms-top-item-q { color: var(--ubaya-maroon); }
        .skms-top-item-meta { font-size: 11px; color: var(--ubaya-muted); }

        /* ── FOOTER ────────────────────────────────────────────────────── */
        .skms-footer {
            background: #FFFFFF;
            border-top: 1px solid var(--ubaya-border);
            margin-top: auto;
        }

        .skms-footer-inner {
            max-width: 1320px;
            margin: 0 auto;
            padding: 16px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .skms-footer-brand { font-size: 13px; font-weight: 800; color: var(--ubaya-maroon); }
        .skms-footer-right { display: inline-flex; align-items: center; gap: 7px; font-size: 12px; font-weight: 500; color: var(--ubaya-muted); }

        @media (min-width: 1440px) {
            .skms-navbar-shell,
            .skms-kiosk-container,
            .skms-footer-inner,
            .skms-main-container {
                max-width: 1640px;
                padding-left: 40px;
                padding-right: 40px;
            }

            .skms-oval-hero-wrap {
                border-radius: 0 0 50% 50% / 0 0 72px 72px;
                padding-bottom: 66px;
            }

            .skms-oval-hero-wrap.searched-compact {
                border-radius: 0;
                padding-bottom: 20px;
            }

            .skms-oval-hero-wrap.searched-compact .skms-oval-hero-body {
                max-width: 1640px;
                padding: 12px 40px 0;
            }

            .skms-oval-hero-wrap.searched-compact .skms-search-bar {
                padding: 6px 6px 6px 20px;
                border-radius: 15px;
            }

            .skms-oval-hero-wrap.searched-compact .skms-search-bar input {
                padding: 11px 16px;
                font-size: 15.5px;
            }

            .skms-oval-hero-wrap.searched-compact .skms-search-submit {
                padding: 11px 28px;
                font-size: 14.5px;
                border-radius: 11px;
            }

            .skms-navbar-shell {
                padding-top: 22px;
            }

            .skms-logo-title {
                font-size: 20px;
            }

            .skms-logo-sub {
                font-size: 12.5px;
            }

            .skms-seg-link {
                padding: 11px 28px;
                font-size: 15px;
            }

            .skms-btn-nrp {
                padding: 11px 24px;
                font-size: 15px;
            }

            .skms-oval-hero-body {
                max-width: 1020px;
                padding-top: 48px;
            }

            .skms-hero-kicker {
                font-size: 12.5px;
                padding: 7px 18px;
                margin-bottom: 20px;
            }

            .skms-hero-h1 {
                font-size: clamp(48px, 3.2vw, 58px);
                margin-bottom: 14px;
            }

            .skms-hero-desc {
                font-size: 18px;
                max-width: 680px;
                margin-bottom: 34px;
            }

            .skms-floating-search-wrap {
                max-width: 960px;
            }

            .skms-search-bar {
                border-radius: 22px;
                padding: 9px 9px 9px 26px;
            }

            .skms-search-bar input {
                padding: 17px 18px;
                font-size: 18px;
            }

            .skms-search-submit {
                padding: 17px 40px;
                border-radius: 15px;
                font-size: 16.5px;
            }

            .skms-quick-hints {
                margin-top: 20px;
                gap: 10px;
                font-size: 13.5px;
            }

            .skms-quick-chip {
                padding: 6px 16px;
                font-size: 13.5px;
            }

            .skms-kiosk-container {
                padding-top: 42px;
                padding-bottom: 34px;
                display: flex;
                flex-direction: column;
                justify-content: center;
            }

            .skms-bento-grid {
                grid-template-columns: 44% 1fr;
                gap: 38px;
            }

            .skms-bento-head {
                margin-bottom: 18px;
            }

            .skms-bento-title {
                font-size: 24px;
            }

            .skms-btn-see-all {
                padding: 10px 20px;
                font-size: 14.5px;
                border-radius: 12px;
            }

            .skms-topics-grid {
                gap: 18px;
            }

            .skms-topic-tile {
                min-height: 142px;
                padding: 26px 24px;
                border-radius: 22px;
                gap: 18px;
            }

            .skms-topic-icon {
                width: 58px;
                height: 58px;
                border-radius: 16px;
            }

            .skms-topic-icon svg {
                width: 26px;
                height: 26px;
            }

            .skms-topic-name {
                font-size: 18px;
                margin-bottom: 5px;
            }

            .skms-topic-sub {
                font-size: 14px;
            }

            .skms-topic-arrow {
                top: 18px;
                right: 18px;
                width: 19px;
                height: 19px;
            }

            .skms-featured-faq {
                min-height: 128px;
                padding: 24px 28px;
                border-radius: 22px;
                margin-bottom: 18px;
            }

            .skms-pill-gold,
            .skms-pill-rose {
                padding: 5px 14px;
                font-size: 13px;
            }

            .skms-featured-title {
                font-size: 21px;
            }

            .skms-circle-arrow {
                width: 52px;
                height: 52px;
            }

            .skms-sub-faqs-grid {
                gap: 18px;
            }

            .skms-sub-faq-card {
                min-height: 156px;
                padding: 22px 24px;
                border-radius: 20px;
            }

            .skms-sub-faq-title {
                font-size: 17px;
                margin: 12px 0 14px;
            }

            .skms-sub-faq-foot {
                font-size: 13.5px;
            }

            .skms-footer-inner {
                padding-top: 18px;
                padding-bottom: 18px;
            }

            .skms-footer-brand {
                font-size: 14.5px;
            }
        }

        @media (max-width: 1080px) {
            .skms-bento-grid { grid-template-columns: 1fr; }
            .skms-three-col { grid-template-columns: 250px 1fr; }
            .skms-top-card { grid-column: 1 / -1; position: static; }
        }

        @media (max-width: 768px) {
            .skms-navbar-inner { display: flex; flex-wrap: wrap; justify-content: space-between; }
            .skms-three-col { grid-template-columns: 1fr; }
            .skms-filter-card { position: static; }
            .skms-topics-grid, .skms-sub-faqs-grid { grid-template-columns: 1fr; }
            .skms-hero-h1 { font-size: 28px; }
            .skms-photo-hero-content { padding: 34px 24px 56px; }
            .skms-navbar-shell { margin-top: 10px; padding: 0 14px; }
        }
    </style>
</head>
<body class="skms-student-body">

    <!-- ─── ICONIC CURVED OVAL HERO (BRIGHT WHITE + UBAYA ACCENTS) ─────────── -->
    <div class="skms-oval-hero-wrap {{ $searched ? 'searched-compact' : '' }}">
        <div class="skms-oval-bg-photo" aria-hidden="true"></div>
        <div class="skms-oval-veil" aria-hidden="true"></div>

        <!-- Top Navbar (Transparan di atas oval putih cerah) -->
        <header class="skms-navbar-shell">
            <div class="skms-navbar-inner">
                <a href="{{ route('skms.beranda') }}" class="skms-logo-link">
                    <span class="skms-logo-badge">
                        <svg width="26" height="26" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 7.5C4 6.11929 5.11929 5 6.5 5C10.5 5 14.5 6.5 17.5 9V14.5L21 17.5L17.5 20.5V29.5C14.5 27 10.5 25.5 6.5 25.5C5.11929 25.5 4 24.3807 4 23V7.5Z" fill="#8B0D18"/>
                            <path d="M32 7.5C32 6.11929 30.8807 5 29.5 5C25.5 5 21.5 6.5 18.5 9V14L22 17.5L18.5 21V29.5C21.5 27 25.5 25.5 29.5 25.5C30.8807 25.5 32 24.3807 32 23V7.5Z" fill="#E5A032"/>
                        </svg>
                    </span>
                    <div class="skms-logo-text">
                        <span class="skms-logo-title">SKMS UBAYA</span>
                        <span class="skms-logo-sub">Pusat Pengetahuan Mahasiswa</span>
                    </div>
                </a>

                <nav class="skms-nav-segment" aria-label="Navigasi Portal Mahasiswa">
                    <a href="{{ route('skms.beranda') }}" class="skms-seg-link {{ !$searched ? 'active' : '' }}">Beranda</a>
                    <a href="{{ route('skms.beranda', ['all' => 1]) }}" class="skms-seg-link {{ $searched ? 'active' : '' }}">Semua Informasi</a>
                </nav>

                <div class="skms-nav-right">
                    @include('skms.partials.help_button', ['variant' => 'hero'])
                    @if($studentNrp)
                        <div class="skms-nrp-pill" title="{{ session('student_faculty') ? session('student_faculty') . ' - ' . session('student_study_program') . ' (Angkatan ' . session('student_angkatan') . ')' : '' }}">
                            <span>
                                NRP: {{ $studentNrp }}
                                @if(session('student_study_program') && session('student_angkatan'))
                                    <span style="opacity: 0.88; font-weight: 500;">&bull; {{ session('student_study_program') }} '{{ substr((string) session('student_angkatan'), -2) }}</span>
                                @endif
                            </span>
                            <form action="{{ route('skms.logout') }}" method="POST" style="margin: 0; display: inline;">
                                @csrf
                                <button type="submit" class="skms-nrp-logout">Keluar</button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('skms.login') }}" class="skms-btn-nrp">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                                <polyline points="10 17 15 12 10 7"></polyline>
                                <line x1="15" y1="12" x2="3" y2="12"></line>
                            </svg>
                            <span>Log In</span>
                        </a>
                    @endif
                </div>
            </div>
        </header>

        <!-- Centered Hero Body & Search Bar -->
        <section class="skms-oval-hero-body">
            @if(session('success') || session('info'))
                <div style="max-width: 680px; margin: 0 auto 18px; padding: 12px 18px; border-radius: 12px; background: #FFFFFF; border: 1px solid var(--ubaya-rose-border); color: var(--ubaya-maroon); font-size: 13.5px; font-weight: 600; box-shadow: 0 4px 12px -6px rgba(139, 13, 24, 0.14);">
                    {{ session('success') ?? session('info') }}
                </div>
            @endif

            @if(!$searched)
                <h1 class="skms-hero-h1">Temukan jawaban kuliahmu <span>dalam hitungan detik.</span></h1>
                <p class="skms-hero-desc">
                    Panduan resmi akademik, keuangan, hingga kemahasiswaan Universitas Surabaya.
                </p>

                <div class="skms-floating-search-wrap">
                    <form action="{{ route('skms.beranda') }}" method="GET" class="skms-search-bar">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                        <input type="text" name="search" placeholder="Ketik pertanyaanmu di sini (misal: cuti, KRS, SPP, wisuda)..." autocomplete="off" autofocus>
                        <button type="submit" class="skms-search-submit">Cari FAQ</button>
                    </form>
                </div>

                <div class="skms-quick-hints">
                    <span>Sering dicari:</span>
                    <a href="{{ route('skms.beranda', ['search' => 'Cuti akademik']) }}" class="skms-quick-chip">Cuti Akademik</a>
                    <a href="{{ route('skms.beranda', ['search' => 'KRS']) }}" class="skms-quick-chip">KRS</a>
                    <a href="{{ route('skms.beranda', ['search' => 'SPP']) }}" class="skms-quick-chip">Pembayaran SPP</a>
                    <a href="{{ route('skms.beranda', ['search' => 'Wisuda']) }}" class="skms-quick-chip">Wisuda</a>
                </div>
            @else
                <div class="skms-floating-search-wrap">
                    <form action="{{ route('skms.beranda') }}" method="GET" class="skms-search-bar">
                        @foreach($selectedCategories as $catId)
                            <input type="hidden" name="categories[]" value="{{ $catId }}" class="hidden-search-cat">
                        @endforeach
                        @if(empty($selectedCategories) && request()->boolean('all'))
                            <input type="hidden" name="all" value="1">
                        @endif
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                        <input type="text" name="search" value="{{ $keyword }}" placeholder="Cari topik, kata kunci, atau layanan kampus..." autocomplete="off">
                        <button type="submit" class="skms-search-submit">Cari FAQ</button>
                    </form>
                </div>
            @endif
        </section>
    </div>

    @if($searched)
        <!-- ===================================================================
             MODE 2: PENCARIAN INFORMASI & FAQ
        ==================================================================== -->
        <main class="skms-main-container">
            <div class="skms-breadcrumb">
                <a href="{{ route('skms.beranda') }}">Beranda</a>
                <span>/</span>
                <span style="color: var(--ubaya-heading); font-weight: 600;">Pencarian FAQ</span>
            </div>

            @if(!empty($searchWarning))
                <div class="skms-search-alert-card">
                    <div class="skms-search-alert-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                    </div>
                    <div class="skms-search-alert-content">
                        <div class="skms-search-alert-title">Kata kunci pencarian belum jelas</div>
                        <div class="skms-search-alert-desc">
                            Kamu memasukkan kata kunci yang hanya berupa angka atau tanda baca/simbol (<code>{{ $keyword }}</code>). Agar sistem dapat menemukan jawaban yang tepat, silakan ketik kata atau nama topik yang ingin kamu cari.
                        </div>
                        <div class="skms-search-alert-tips">
                            <span>Coba topik berikut:</span>
                            <a href="{{ route('skms.beranda', ['search' => 'Cuti akademik']) }}">Cuti akademik</a>
                            <a href="{{ route('skms.beranda', ['search' => 'KRS']) }}">KRS</a>
                            <a href="{{ route('skms.beranda', ['search' => 'Pembayaran SPP']) }}">Pembayaran SPP</a>
                            <a href="{{ route('skms.beranda', ['search' => 'Wisuda']) }}">Wisuda</a>
                        </div>
                    </div>
                </div>
            @endif

            <div class="skms-results-head">
                <div class="skms-results-head-left">
                    <h2 class="skms-results-h2">Hasil pencarian</h2>
                    <span class="skms-results-count">
                        @if($keyword !== '')
                            Ditemukan {{ $results->count() }} hasil untuk "{{ $keyword }}"
                        @elseif(!empty($selectedCategories))
                            Menampilkan {{ $results->count() }} hasil pada {{ count($selectedCategories) }} kategori terpilih
                        @else
                            Menampilkan {{ $results->count() }} informasi FAQ resmi
                        @endif
                    </span>
                </div>

                @if($keyword !== '' || !empty($selectedCategories))
                    <a href="{{ route('skms.beranda', ['all' => 1]) }}" style="font-size: 12.5px; font-weight: 700; color: var(--ubaya-maroon); text-decoration: none;">
                        Atur ulang pencarian
                    </a>
                @endif
            </div>

            <div class="skms-three-col">
                <!-- ── KOLOM KIRI: FILTER KATEGORI (SEARCHABLE COMBOBOX + CHIP TAG) ── -->
                <aside class="skms-filter-card">
                    <form id="categoryFilterForm" action="{{ route('skms.beranda') }}" method="GET">
                        @if($keyword !== '')
                            <input type="hidden" name="search" value="{{ $keyword }}">
                        @else
                            <input type="hidden" name="all" value="1">
                        @endif

                        <div class="skms-filter-head">
                            <h3 class="skms-filter-title">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--ubaya-maroon)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                                </svg>
                                <span>Filter kategori</span>
                            </h3>
                            <span id="selectedCountBadge" class="skms-filter-badge-count" style="{{ empty($selectedCategories) ? 'display:none;' : '' }}">
                                {{ count($selectedCategories) }} dipilih
                            </span>
                        </div>
                        <p class="skms-filter-sub">Persempit pencarianmu.</p>

                        <div class="skms-combobox-wrap" id="catComboboxWrap">
                            <div class="skms-cat-search-box">
                                <svg class="search-ic" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                </svg>
                                <input type="text"
                                       id="catLiveSearch"
                                       class="skms-cat-search-input"
                                       placeholder="Pilih / cari kategori ({{ $categories->count() }})..."
                                       autocomplete="off">
                                <button type="button" id="catSearchClearBtn" class="skms-cat-search-clear" title="Bersihkan">&times;</button>
                                <svg class="skms-combobox-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="6 9 12 15 18 9"></polyline>
                                </svg>
                            </div>

                            <div class="skms-combobox-dropdown" id="catComboboxDropdown">
                                <label class="skms-cat-option {{ empty($selectedCategories) ? 'is-checked' : '' }}" id="allCategoriesOption" style="margin-bottom: 4px; border-bottom: 1px solid #F3ECEC; border-radius: 8px 8px 0 0;">
                                    <div class="skms-cat-option-left">
                                        <input type="checkbox" id="checkAllCategories" {{ empty($selectedCategories) ? 'checked' : '' }}>
                                        <span class="skms-cat-name">Semua kategori</span>
                                    </div>
                                    <span class="skms-cat-count-pill">{{ $categories->sum('faqs_count') }}</span>
                                </label>

                                @php
                                    $sortedCategories = $categories->sortByDesc(function ($cat) use ($selectedCategories) {
                                        return in_array($cat->id, $selectedCategories) ? 1 : 0;
                                    });
                                @endphp

                                <div class="skms-cat-list-scroll" id="categoryCheckboxList">
                                    @foreach($sortedCategories as $cat)
                                        @php $isChecked = in_array($cat->id, $selectedCategories); @endphp
                                        <label class="skms-cat-option cat-filter-item {{ $isChecked ? 'is-checked' : '' }}"
                                               data-name="{{ strtolower($cat->nama) }}"
                                               data-label="{{ $cat->nama }}"
                                               data-id="{{ $cat->id }}">
                                            <div class="skms-cat-option-left">
                                                <input type="checkbox"
                                                       name="categories[]"
                                                       value="{{ $cat->id }}"
                                                       class="cat-checkbox-input"
                                                       {{ $isChecked ? 'checked' : '' }}>
                                                <span class="skms-cat-name" title="{{ $cat->nama }}">{{ $cat->nama }}</span>
                                            </div>
                                            <span class="skms-cat-count-pill">{{ $cat->faqs_count }}</span>
                                        </label>
                                    @endforeach

                                    <div id="catEmptyNotice" class="skms-cat-empty">
                                        Kategori tidak ditemukan.
                                    </div>
                                </div>

                                <div class="skms-dropdown-footer">
                                    <span id="catVisibleCounter">{{ $categories->count() }} kategori tersedia</span>
                                    <button type="button" id="closeDropdownBtn" class="skms-dropdown-close-btn">Selesai</button>
                                </div>
                            </div>
                        </div>

                        <div id="allActiveStatusPill" class="skms-all-active-pill" style="{{ !empty($selectedCategories) ? 'display:none;' : '' }}">
                            <span style="display: inline-flex; align-items: center; gap: 6px;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                Semua kategori
                            </span>
                            <span style="font-size: 11px; background: var(--ubaya-rose-pill); padding: 1px 7px; border-radius: 999px;">{{ $categories->sum('faqs_count') }}</span>
                        </div>

                        <div id="activeChipsContainer" class="skms-active-chips-wrap" style="{{ empty($selectedCategories) ? 'display:none;' : '' }}">
                            <div class="skms-active-chips-header">
                                <span>Kategori terpilih:</span>
                                <button type="button" id="clearAllCatsBtn" class="skms-clear-all-cats">Hapus semua</button>
                            </div>
                            <div id="activeChipsList" class="skms-active-chips-list"></div>
                        </div>

                        <button type="submit" class="skms-btn-apply-filter">Terapkan filter</button>
                    </form>
                </aside>

                <!-- ── KOLOM TENGAH: DAFTAR HASIL FAQ ──────────────────────── -->
                <div class="skms-results-col">
                    @forelse($results as $faq)
                        <article class="skms-result-card">
                            <div class="skms-result-top">
                                <div class="skms-result-badges">
                                    <div class="skms-result-doc-ic">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                            <polyline points="14 2 14 8 20 8"></polyline>
                                            <line x1="8" y1="13" x2="16" y2="13"></line>
                                            <line x1="8" y1="17" x2="13" y2="17"></line>
                                        </svg>
                                    </div>
                                    @forelse($faq->categories as $cat)
                                        <span class="skms-cat-pill">{{ $cat->nama }}</span>
                                    @empty
                                        <span class="skms-cat-pill">Umum</span>
                                    @endforelse
                                </div>

                                @if(isset($faq->relevance_score) && $faq->relevance_score > 0)
                                    <span class="skms-relevance-pill">
                                        Relevansi: {{ number_format(min($faq->relevance_score * 100, 99.9), 1) }}%
                                    </span>
                                @endif
                            </div>

                            <h3 class="skms-result-title">
                                <a href="{{ route('skms.faq.show', ['faq' => $faq->id, 'q' => $keyword]) }}">
                                    {{ $faq->pertanyaan }}
                                </a>
                            </h3>

                            <p class="skms-result-excerpt">
                                {{ \Illuminate\Support\Str::limit(strip_tags($faq->jawaban), 155) }}
                            </p>

                            <div class="skms-result-meta">
                                <span>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                    {{ number_format($faq->views) }} Dilihat
                                </span>
                                <span>{{ number_format($faq->helpful ?? 0) }} Membantu</span>
                            </div>

                            <div class="skms-result-footer">
                                <a href="{{ route('skms.faq.show', ['faq' => $faq->id, 'q' => $keyword]) }}" class="skms-result-link">
                                    <span>Lihat jawaban lengkap</span>
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                        <polyline points="12 5 19 12 12 19"></polyline>
                                    </svg>
                                </a>
                            </div>
                        </article>
                    @empty
                        <div style="background: #FFFFFF; border: 1px solid var(--ubaya-border); border-radius: 16px; padding: 36px 24px; text-align: center;">
                            <div style="width: 48px; height: 48px; border-radius: 12px; background: var(--ubaya-rose-soft); color: var(--ubaya-maroon); display: inline-flex; align-items: center; justify-content: center; margin-bottom: 12px;">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                </svg>
                            </div>
                            <h3 style="font-size: 16px; font-weight: 700; color: var(--ubaya-heading); margin: 0 0 6px;">Tidak ada FAQ yang cocok</h3>
                            <p style="font-size: 13px; color: var(--ubaya-muted); margin: 0 auto 20px; max-width: 440px; line-height: 1.55;">
                                Kami tidak menemukan pertanyaan yang sesuai dengan filter atau kata kunci Anda. Anda dapat mengajukan pertanyaan ini langsung kepada staf kami.
                            </p>
                            <div style="display: flex; align-items: center; justify-content: center; gap: 10px; flex-wrap: wrap;">
                                <a href="{{ route('skms.tanya', array_filter(['q' => $keyword, 'from_empty' => 1])) }}" style="display: inline-flex; align-items: center; gap: 7px; padding: 11px 18px; background: var(--ubaya-maroon); color: #FFFFFF; border-radius: 10px; font-size: 13px; font-weight: 700; text-decoration: none;">
                                    <span>Ajukan pertanyaan baru ke staf</span>
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                        <polyline points="12 5 19 12 12 19"></polyline>
                                    </svg>
                                </a>
                                <a href="{{ route('skms.beranda', ['all' => 1]) }}" style="display: inline-flex; align-items: center; gap: 6px; padding: 11px 16px; background: #FFFFFF; border: 1px solid var(--ubaya-border); color: var(--ubaya-heading); border-radius: 10px; font-size: 13px; font-weight: 600; text-decoration: none;">
                                    Tampilkan semua FAQ
                                </a>
                            </div>
                        </div>
                    @endforelse

                    @if($keyword !== '' && $results->isNotEmpty())
                        <div style="background: #FFFFFF; border: 1px dashed var(--ubaya-rose-border); border-radius: 16px; padding: 18px 22px; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
                            <div>
                                <div style="font-size: 14px; font-weight: 700; color: var(--ubaya-heading); margin-bottom: 2px;">
                                    Belum menemukan jawaban yang sesuai?
                                </div>
                                <div style="font-size: 12.5px; color: var(--ubaya-muted);">
                                    Ajukan pertanyaan &ldquo;<strong>{{ $keyword }}</strong>&rdquo; langsung ke staf SKMS UBAYA.
                                </div>
                            </div>
                            <a href="{{ route('skms.tanya', ['q' => $keyword, 'from_empty' => 1]) }}" style="display: inline-flex; align-items: center; gap: 7px; padding: 10px 18px; background: var(--ubaya-maroon); color: #FFFFFF; border-radius: 10px; font-size: 13px; font-weight: 700; text-decoration: none; white-space: nowrap;">
                                <span>Ajukan pertanyaan ke staf</span>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                    <polyline points="12 5 19 12 12 19"></polyline>
                                </svg>
                            </a>
                        </div>
                    @endif
                </div>

                <!-- ── KOLOM KANAN: TOP FAQ TERPOPULER ─────────────────────── -->
                <aside class="skms-top-card">
                    <div class="skms-top-head">
                        <div class="skms-top-star">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                            </svg>
                        </div>
                        <div>
                            <h3 class="skms-top-title">Top FAQ Terpopuler</h3>
                            <p class="skms-top-sub">Paling sering dilihat mahasiswa</p>
                        </div>
                    </div>

                    <div class="skms-top-list">
                        @forelse($topFaqs as $index => $top)
                            <a href="{{ route('skms.faq.show', $top->id) }}" class="skms-top-item">
                                <span class="skms-top-rank">{{ $index + 1 }}</span>
                                <div>
                                    <div class="skms-top-item-q">{{ $top->pertanyaan }}</div>
                                    <div class="skms-top-item-meta">
                                        {{ number_format($top->views) }} Dilihat &bull; {{ $top->categories->first()?->nama ?? 'Umum' }}
                                    </div>
                                </div>
                            </a>
                        @empty
                            <div style="font-size: 12.5px; color: var(--ubaya-muted); padding: 8px 0;">
                                Belum ada data FAQ populer.
                            </div>
                        @endforelse
                    </div>
                </aside>
            </div>
        </main>
    @endif

    <!-- ─── MINIMAL KIOSK FOOTER ───────────────────────────────────────────── -->
    <footer class="skms-footer">
        <div class="skms-footer-inner">
            <div class="skms-footer-brand">SKMS UBAYA &mdash; Universitas Surabaya</div>
        </div>
    </footer>

    @if($searched)
    <script>
        (function () {
            const comboboxWrap = document.getElementById('catComboboxWrap');
            const searchInput = document.getElementById('catLiveSearch');
            const clearBtn = document.getElementById('catSearchClearBtn');
            const closeDropdownBtn = document.getElementById('closeDropdownBtn');
            const items = Array.from(document.querySelectorAll('.cat-filter-item'));
            const checkboxes = Array.from(document.querySelectorAll('.cat-checkbox-input'));
            const checkAll = document.getElementById('checkAllCategories');
            const allOptionLabel = document.getElementById('allCategoriesOption');
            const allActiveStatusPill = document.getElementById('allActiveStatusPill');
            const emptyNotice = document.getElementById('catEmptyNotice');
            const visibleCounter = document.getElementById('catVisibleCounter');
            const selectedBadge = document.getElementById('selectedCountBadge');
            const chipsContainer = document.getElementById('activeChipsContainer');
            const chipsList = document.getElementById('activeChipsList');
            const clearAllCatsBtn = document.getElementById('clearAllCatsBtn');
            const totalCategories = items.length;

            function openDropdown() { if (comboboxWrap) comboboxWrap.classList.add('is-open'); }
            function closeDropdown() { if (comboboxWrap) comboboxWrap.classList.remove('is-open'); }

            function syncCategoryState() {
                const checkedBoxes = checkboxes.filter(cb => cb.checked);
                const checkedCount = checkedBoxes.length;

                if (checkedCount === 0) {
                    checkAll.checked = true;
                    allOptionLabel.classList.add('is-checked');
                    selectedBadge.style.display = 'none';
                    chipsContainer.style.display = 'none';
                    if (allActiveStatusPill) allActiveStatusPill.style.display = 'flex';
                } else {
                    checkAll.checked = false;
                    allOptionLabel.classList.remove('is-checked');
                    selectedBadge.style.display = 'inline-block';
                    selectedBadge.textContent = checkedCount + ' dipilih';
                    chipsContainer.style.display = 'block';
                    if (allActiveStatusPill) allActiveStatusPill.style.display = 'none';
                }

                chipsList.innerHTML = '';
                items.forEach(item => {
                    const cb = item.querySelector('.cat-checkbox-input');
                    if (cb.checked) {
                        item.classList.add('is-checked');
                        const chip = document.createElement('span');
                        chip.className = 'skms-active-chip';
                        chip.innerHTML = `<span>${item.dataset.label}</span><button type="button" title="Hapus kategori">&times;</button>`;
                        chip.querySelector('button').addEventListener('click', function (e) {
                            e.stopPropagation();
                            cb.checked = false;
                            syncCategoryState();
                        });
                        chipsList.appendChild(chip);
                    } else {
                        item.classList.remove('is-checked');
                    }
                });
            }

            function filterCategories() {
                openDropdown();
                const q = (searchInput.value || '').trim().toLowerCase();
                clearBtn.style.display = q.length > 0 ? 'block' : 'none';
                let visible = 0;

                items.forEach(item => {
                    const match = item.dataset.name.includes(q);
                    item.style.display = match ? 'flex' : 'none';
                    if (match) visible++;
                });

                emptyNotice.style.display = visible === 0 ? 'block' : 'none';
                visibleCounter.textContent = q.length > 0
                    ? `${visible} dari ${totalCategories} kategori`
                    : `${totalCategories} kategori tersedia`;
            }

            if (searchInput) {
                searchInput.addEventListener('focus', openDropdown);
                searchInput.addEventListener('click', openDropdown);
                searchInput.addEventListener('input', filterCategories);
            }

            if (clearBtn) {
                clearBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    searchInput.value = '';
                    filterCategories();
                    searchInput.focus();
                });
            }

            if (closeDropdownBtn) {
                closeDropdownBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    closeDropdown();
                });
            }

            document.addEventListener('click', function (e) {
                if (comboboxWrap && !comboboxWrap.contains(e.target)) closeDropdown();
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closeDropdown();
            });

            checkboxes.forEach(cb => cb.addEventListener('change', syncCategoryState));

            if (checkAll) {
                checkAll.addEventListener('change', function () {
                    if (this.checked) checkboxes.forEach(cb => { cb.checked = false; });
                    syncCategoryState();
                });
            }

            if (clearAllCatsBtn) {
                clearAllCatsBtn.addEventListener('click', function () {
                    checkboxes.forEach(cb => { cb.checked = false; });
                    syncCategoryState();
                });
            }

            syncCategoryState();
        })();
    </script>
    @endif

    @include('skms.partials.idle_redirect')

    <script>
        /* ── Validasi Input Pencarian FAQ (Mencegah Angka/Simbol Murni) ─── */
        (function () {
            const toast = document.getElementById('searchWarningToast');
            const toastClose = document.getElementById('searchToastClose');
            let toastTimer = null;

            function showSearchWarning(input) {
                if (input) {
                    input.classList.add('skms-input-invalid');
                    input.focus();
                    input.select();
                    setTimeout(() => input.classList.remove('skms-input-invalid'), 1200);
                }

                if (toast) {
                    toast.classList.add('is-show');
                    if (toastTimer) clearTimeout(toastTimer);
                    toastTimer = setTimeout(() => toast.classList.remove('is-show'), 5000);
                }
            }

            if (toastClose) {
                toastClose.addEventListener('click', function () {
                    if (toast) toast.classList.remove('is-show');
                });
            }

            document.querySelectorAll('form.skms-search-bar').forEach(function (form) {
                form.addEventListener('submit', function (e) {
                    const input = form.querySelector('input[name="search"]');
                    if (!input) return;
                    const val = input.value.trim();
                    if (val === '') return;

                    const isOnlyNumbers = /^[0-9\s]+$/.test(val);
                    const letterMatches = val.match(/[\p{L}]/gu);
                    const letterCount = letterMatches ? letterMatches.length : 0;

                    if (isOnlyNumbers || letterCount < 2) {
                        e.preventDefault();
                        showSearchWarning(input);
                    }
                });
            });
        })();
    </script>

    <!-- ── Floating UI Toast Notifikasi Pencarian Awam ── -->
    <div id="searchWarningToast" class="skms-search-toast" role="alert">
        <div class="skms-search-toast-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
        </div>
        <div class="skms-search-toast-body">
            <div class="skms-search-toast-title">Kata kunci belum jelas</div>
            <div class="skms-search-toast-msg">
                Silakan ketik kata atau kalimat (misal: <em>cuti</em>, <em>krs</em>, <em>spp</em>), jangan hanya angka atau tanda baca/simbol ya.
            </div>
        </div>
        <button type="button" id="searchToastClose" class="skms-search-toast-close" title="Tutup">&times;</button>
    </div>
    @include('skms.partials.help_modal', ['pageContext' => 'beranda'])
</body>
</html>
