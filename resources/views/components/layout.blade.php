@props(['title' => 'Bookshelf', 'hideTitle' => false])

<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — Bookshelf</title>
    <style>
        :root {
            --bg-top: #dce6f7;
            --bg-mid: #eef3fc;
            --bg-bottom: #f4f7fb;
            --surface: #ffffff;
            --surface-soft: #f1f5f9;
            --text: #0f172a;
            --muted: #64748b;
            --border: #e2e8f0;
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --primary-soft: rgba(37, 99, 235, 0.10);
            --nav-bg: rgba(15, 23, 42, 0.94);
            --danger: #dc2626;
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.05);
            --shadow-md: 0 10px 25px -5px rgba(15, 23, 42, 0.07), 0 4px 10px -6px rgba(15, 23, 42, 0.04);
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            font-family: "Inter", "Plus Jakarta Sans", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            font-size: 16px;
            line-height: 1.55;
            margin: 0;
            color: var(--text);
            background-color: var(--bg-bottom);
            background-image:
                radial-gradient(1000px circle at 15% 0%, rgba(37, 99, 235, 0.22), transparent 58%),
                radial-gradient(900px circle at 85% 8%, rgba(79, 70, 229, 0.18), transparent 55%),
                radial-gradient(850px circle at 50% 100%, rgba(14, 165, 233, 0.14), transparent 60%),
                radial-gradient(rgba(30, 41, 59, 0.11) 1.15px, transparent 1.15px),
                linear-gradient(180deg, var(--bg-top) 0%, var(--bg-mid) 340px, var(--bg-bottom) 100%);
            background-size: auto, auto, auto, 24px 24px, auto;
            background-attachment: fixed;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        /* Navbar moderna */
        .site-header {
            position: sticky;
            top: 0;
            z-index: 40;
            background: var(--nav-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding: 0 1.5rem;
        }

        .site-nav {
            max-width: 1200px;
            margin: 0 auto;
            min-height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .nav-left, .nav-right {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .brand-mark {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: #ffffff;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.05rem;
            letter-spacing: -0.015em;
            padding: 0.4rem 0.65rem 0.4rem 0.25rem;
            margin-right: 0.4rem;
        }

        .brand-dot {
            width: 10px;
            height: 10px;
            border-radius: 999px;
            background: linear-gradient(135deg, #60a5fa, #818cf8);
            box-shadow: 0 0 12px rgba(96, 165, 250, 0.75);
        }

        .nav-link {
            color: #cbd5e1;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.96rem;
            padding: 0.45rem 0.8rem;
            border-radius: var(--radius-sm);
            transition: background-color 0.16s ease, color 0.16s ease;
        }

        .nav-link:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.09);
        }

        .nav-link.is-active {
            color: #ffffff;
            background: rgba(59, 130, 246, 0.22);
            box-shadow: inset 0 0 0 1px rgba(147, 197, 253, 0.28);
        }

        .user-role-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.2rem 0.55rem;
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #fde68a;
            background: rgba(245, 158, 11, 0.18);
            border: 1px solid rgba(251, 191, 36, 0.35);
            white-space: nowrap;
            flex-shrink: 0;
        }

        /* Avatar circolare stile social */
        .user-pill {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            padding: 0;
            border-radius: 999px;
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.30), rgba(129, 140, 248, 0.30));
            border: 1px solid rgba(147, 197, 253, 0.35);
            color: #ffffff;
            text-decoration: none;
            font-size: 0.8rem;
            font-weight: 800;
            letter-spacing: 0.02em;
            line-height: 1;
            flex-shrink: 0;
            transition: transform 0.14s ease, background-color 0.16s ease, border-color 0.16s ease, box-shadow 0.16s ease;
        }

        .user-pill:hover,
        .user-pill.is-active {
            background: linear-gradient(135deg, #2563eb, #4f46e5);
            border-color: #bfdbfe;
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35);
        }

        .user-pill::after {
            content: "";
            position: absolute;
            right: -1px;
            bottom: -1px;
            width: 9px;
            height: 9px;
            border-radius: 999px;
            background: #34d399;
            border: 2px solid #0f172a;
            box-shadow: 0 0 0 1px rgba(255, 255, 255, 0.12);
        }

        /* Contenitore principale */
        .page-container {
            max-width: 1200px;
            margin: 2.2rem auto;
            padding: 0 1.5rem 5rem;
            display: grid;
            gap: 1rem;
            align-content: start;
        }

        .page-title {
            margin: 0 0 0.4rem;
            font-size: clamp(1.65rem, 2.4vw, 2.15rem);
            font-weight: 800;
            letter-spacing: -0.025em;
            color: var(--text);
        }

        /* Controlli & pulsanti globali */
        form.stack { display: grid; gap: 0.9rem; max-width: 540px; }
        form.inline { display: inline; margin: 0; }
        label { display: grid; gap: 0.35rem; font-weight: 600; color: #334155; }

        input, select, textarea, button {
            font: inherit;
        }

        input, select, textarea {
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            background: rgba(255, 255, 255, 0.95);
            color: var(--text);
            transition: border-color 0.16s ease, box-shadow 0.16s ease, background-color 0.16s ease;
        }

        input, select {
            height: 42px;
            padding: 0 0.85rem;
        }

        textarea {
            padding: 0.7rem 0.85rem;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            background: var(--surface);
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--primary-soft);
        }

        button, .btn {
            height: 42px;
            padding: 0 1.1rem;
            border: 0;
            border-radius: var(--radius-sm);
            background: var(--primary);
            color: #ffffff;
            font-weight: 600;
            font-size: 0.95rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            cursor: pointer;
            transition: transform 0.12s ease, background-color 0.16s ease, box-shadow 0.16s ease;
        }

        button:hover, .btn:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
        }

        button:active, .btn:active {
            transform: translateY(0);
        }

        button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .btn-logout {
            height: 34px;
            padding: 0 0.85rem;
            font-size: 0.88rem;
            background: rgba(255, 255, 255, 0.12);
            color: #f8fafc;
            border: 1px solid rgba(255, 255, 255, 0.14);
        }

        .btn-logout:hover {
            background: rgba(239, 68, 68, 0.85);
            border-color: transparent;
        }

        .btn-danger { background: var(--danger); }
        .btn-danger:hover { background: #b91c1c; }

        .btn-secondary {
            height: 34px;
            padding: 0 0.75rem;
            font-size: 0.84rem;
            background: var(--surface-soft);
            color: #334155;
            border: 1px solid var(--border);
            white-space: nowrap;
            flex-shrink: 0;
        }

        .btn-secondary:hover {
            background: #e2e8f0;
            color: var(--text);
        }

        .error { color: var(--danger); font-weight: 500; margin: 0; font-size: 0.9rem; }

        .flash {
            padding: 0.85rem 1.1rem;
            border-radius: var(--radius-md);
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
            font-weight: 500;
            margin: 0;
        }

        .cover {
            width: 120px;
            aspect-ratio: 2 / 3;
            object-fit: cover;
            object-position: top center;
            border-radius: var(--radius-sm);
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
            display: block;
            flex-shrink: 0;
            background: var(--surface-soft);
        }

        .mini {
            width: 48px;
            height: 68px;
            object-fit: cover;
            object-position: top center;
            border-radius: 6px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
            display: block;
            flex-shrink: 0;
            background: var(--surface-soft);
        }

        .mini-placeholder {
            width: 48px;
            height: 68px;
            border-radius: 6px;
            background: linear-gradient(145deg, #f8fafc, #eef2ff);
            border: 1px dashed #cbd5e1;
            color: var(--muted);
            font-size: 0.78rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            user-select: none;
        }

        nav[role=navigation] { margin-top: 0.5rem; }

        /* Widget AI flottante globale */
        .ai-fab {
            position: fixed;
            right: 24px;
            bottom: 24px;
            z-index: 60;
            height: 48px;
            padding: 0 1.2rem;
            border-radius: 999px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            font-weight: 650;
            font-size: 0.95rem;
            white-space: nowrap;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 12px 28px -6px rgba(29, 78, 216, 0.45), 0 4px 12px rgba(15, 23, 42, 0.15);
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
        }

        .ai-fab-dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: #4ade80;
            box-shadow: 0 0 8px rgba(74, 222, 128, 0.9);
            flex-shrink: 0;
        }

        .ai-drawer {
            position: fixed;
            right: 24px;
            bottom: 24px;
            z-index: 70;
            width: min(450px, calc(100vw - 32px));
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            box-shadow: 0 22px 50px -12px rgba(15, 23, 42, 0.25), 0 6px 18px rgba(15, 23, 42, 0.08);
            display: none;
            flex-direction: column;
            overflow: hidden;
        }

        .ai-drawer.is-open {
            display: flex;
        }

        .ai-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.75rem;
            padding: 0.85rem 1rem;
            background: #f8fafc;
            border-bottom: 1px solid var(--border);
        }

        .ai-title-wrap {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            min-width: 0;
        }

        .ai-header strong {
            font-size: 1rem;
            line-height: 1.25;
            letter-spacing: -0.015em;
            color: var(--text);
        }

        .ai-badge {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--primary);
            background: var(--primary-soft);
            padding: 0.2rem 0.5rem;
            border-radius: 999px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .ai-actions {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            flex-shrink: 0;
        }

        .ai-close-btn {
            height: 34px;
            width: 34px;
            min-width: 34px;
            padding: 0;
            flex-shrink: 0;
            border-radius: var(--radius-sm);
            background: transparent;
            color: var(--muted);
            font-size: 1.05rem;
        }

        .ai-close-btn:hover {
            background: #e2e8f0;
            color: var(--text);
            transform: none;
        }

        .ai-messages {
            height: 330px;
            max-height: 330px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 0.7rem;
            padding: 0.85rem;
            margin: 0.85rem;
            background: #f8fafc;
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
        }

        .ai-msg {
            padding: 0.7rem 0.95rem;
            border-radius: 14px;
            max-width: 84%;
            font-size: 0.94rem;
            line-height: 1.48;
            white-space: pre-line;
            word-break: break-word;
        }

        .ai-msg a {
            color: inherit;
            font-weight: 600;
            text-decoration: underline;
            text-underline-offset: 2px;
        }

        .ai-msg.user {
            align-self: flex-end;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            border-bottom-right-radius: 4px;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.22);
        }

        .ai-msg.assistant {
            align-self: flex-start;
            background: var(--surface);
            color: var(--text);
            border: 1px solid var(--border);
            border-bottom-left-radius: 4px;
            box-shadow: var(--shadow-sm);
        }

        .ai-msg.assistant a {
            color: var(--primary);
        }

        .ai-msg.thinking {
            opacity: 0.75;
            font-style: italic;
        }

        .ai-form {
            display: flex;
            gap: 0.65rem;
            padding: 0 0.85rem 0.85rem;
        }

        .ai-form input {
            flex: 1;
            font-size: 0.96rem;
        }

        .ai-form button[type="submit"] {
            white-space: nowrap;
            flex-shrink: 0;
        }

        /* Ottimizzazione mobile */
        @media (max-width: 640px) {
            body {
                background-attachment: scroll;
            }

            .site-header .nav-label-desktop {
                display: none;
            }

            .site-header {
                padding: 0.4rem 0.65rem;
            }

            .site-header .site-nav {
                min-height: auto;
                gap: 0.3rem;
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
                flex-wrap: nowrap;
            }

            .site-header .nav-left {
                display: flex;
                align-items: center;
                gap: 0.15rem;
                flex-wrap: nowrap;
                min-width: 0;
                flex: 1 1 auto;
                overflow-x: auto;
                scrollbar-width: none;
                -ms-overflow-style: none;
            }

            .site-header .nav-left::-webkit-scrollbar {
                display: none;
            }

            .site-header .nav-right {
                display: flex;
                align-items: center;
                gap: 0.3rem;
                flex-wrap: nowrap;
                flex-shrink: 0;
                padding-top: 0;
                border-top: 0;
            }

            .site-header .brand-mark {
                font-size: 0.86rem;
                padding: 0.25rem 0.2rem 0.25rem 0;
                margin-right: 0.05rem;
                gap: 0.35rem;
                flex-shrink: 0;
            }

            .site-header .brand-dot {
                width: 8px;
                height: 8px;
            }

            .site-header .nav-link {
                font-size: 0.76rem;
                padding: 0.3rem 0.42rem;
                white-space: nowrap;
                flex-shrink: 0;
            }

            .site-header .user-role-badge {
                font-size: 0.62rem;
                padding: 0.14rem 0.4rem;
            }

            .site-header .user-pill {
                width: 28px;
                height: 28px;
                font-size: 0.68rem;
            }

            .site-header .user-pill::after {
                width: 7px;
                height: 7px;
                right: -1px;
                bottom: -1px;
            }

            .site-header .btn-logout {
                height: 28px;
                padding: 0 0.55rem;
                font-size: 0.74rem;
                white-space: nowrap;
            }

            .page-container {
                margin: 1.25rem auto;
                padding: 0 0.9rem 5.5rem;
            }

            .page-title {
                font-size: 1.55rem;
                margin-bottom: 0.2rem;
            }

            .ai-fab {
                right: 14px;
                bottom: 14px;
                height: 40px;
                padding: 0 0.9rem;
                font-size: 0.85rem;
            }
        }
    </style>
</head>
<body>
<header class="site-header">
    <nav class="site-nav" aria-label="Navigazione principale">
        <div class="nav-left">
            <a href="{{ route('books.index') }}" class="brand-mark">
                <span class="brand-dot" aria-hidden="true"></span>
                <span>Bookshelf</span>
            </a>
            <a href="{{ route('books.index') }}"
               class="nav-link {{ request()->routeIs('books.index') ? 'is-active' : '' }}">Libri</a>
            <a href="{{ route('authors.index') }}"
               class="nav-link {{ request()->routeIs('authors.*') ? 'is-active' : '' }}">Autori</a>
            @auth
                <a href="{{ route('books.create') }}"
                   class="nav-link {{ request()->routeIs('books.create') ? 'is-active' : '' }}">Nuovo <span class="nav-label-desktop">libro</span></a>
            @endauth
        </div>

        <div class="nav-right">
            @auth
                @php
                    $authUser = auth()->user();
                    $userName = trim((string) $authUser->name);
                    $nameParts = preg_split('/\s+/', $userName) ?: [];
                    $initials = count($nameParts) >= 2
                        ? \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($nameParts[0], 0, 1) . \Illuminate\Support\Str::substr(end($nameParts), 0, 1))
                        : \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($userName, 0, 2));
                @endphp
                @if ($authUser->isAdmin())
                    <span class="user-role-badge" title="Account amministratore">Admin</span>
                @endif
                <a href="{{ route('profile.show') }}"
                   class="user-pill {{ request()->routeIs('profile.show') ? 'is-active' : '' }}"
                   title="{{ $userName }} — Vai al tuo profilo"
                   aria-label="{{ $userName }} — Vai al tuo profilo">
                    {{ $initials }}
                </a>
                <form method="POST" action="{{ route('logout') }}" class="inline" id="logout-form">
                    @csrf
                    <button type="submit" class="btn-logout">Esci</button>
                </form>
            @endauth
            @guest
                <a href="{{ route('login') }}" class="nav-link">Accedi</a>
                <a href="{{ route('register') }}" class="nav-link">Registrati</a>
            @endguest
        </div>
    </nav>
</header>

@isset($subbar)
    <div style="max-width: 1200px; margin: 1rem auto 0; padding: 0 1.5rem;">
        {{ $subbar }}
    </div>
@endisset

<main class="page-container">
    @if (session('success'))
        <p class="flash">{{ session('success') }}</p>
    @endif

    @unless ($hideTitle)
        <h1 class="page-title">{{ $title }}</h1>
    @endunless

    {{ $slot }}
</main>

@auth
    <button type="button" id="ai-toggle" class="ai-fab" aria-expanded="false" aria-controls="ai-drawer">
        <span class="ai-fab-dot" aria-hidden="true"></span>
        <span>Bavly</span>
    </button>

    <section id="ai-drawer" class="ai-drawer" aria-label="Assistente Bavly">
        <div class="ai-header">
            <div class="ai-title-wrap">
                <strong>Bavly</strong>
                <span class="ai-badge">AI</span>
            </div>
            <div class="ai-actions">
                <button type="button" id="ai-reset" class="btn-secondary">Nuova chat</button>
                <button type="button" id="ai-close" class="ai-close-btn" title="Chiudi chat" aria-label="Chiudi chat">✕</button>
            </div>
        </div>

        <div id="ai-messages" class="ai-messages">
            <div class="ai-msg assistant">Ciao {{ auth()->user()->name }}, sono Bavly! Posso aiutarti a cercare e gestire libri, autori e generi, scoprire i trend e i like della community, darti consigli di lettura o riassumere commenti (e mettere like o commentare previa conferma).</div>
        </div>

        <form id="ai-form" class="ai-form">
            <input type="text" id="ai-input" placeholder="Chiedi a Bavly..." autocomplete="off" required>
            <button type="submit" id="ai-send">Invia</button>
        </form>
    </section>

    <script>
        (() => {
            const form = document.getElementById('ai-form');
            const input = document.getElementById('ai-input');
            const messages = document.getElementById('ai-messages');
            const sendBtn = document.getElementById('ai-send');
            const resetBtn = document.getElementById('ai-reset');
            const toggleBtn = document.getElementById('ai-toggle');
            const closeBtn = document.getElementById('ai-close');
            const drawer = document.getElementById('ai-drawer');
            const logoutForm = document.getElementById('logout-form');
            const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

            if (!form || !input || !messages || !sendBtn || !resetBtn || !toggleBtn || !closeBtn || !drawer) return;

            const USER_ID = @json(auth()->id() ?? 'guest');
            const USER_NAME = @json(auth()->user()?->name ?? '');
            const STORAGE_KEY = `bookshelf_ai_chat_v3_user_${USER_ID}`;
            const OPEN_KEY = `bookshelf_ai_open_v1_user_${USER_ID}`;

            const WELCOME_MSG = USER_NAME
                ? `Ciao ${USER_NAME}, sono Bavly! Posso aiutarti a cercare e gestire libri, autori e generi, scoprire i trend e i like della community, darti consigli di lettura o riassumere commenti (e mettere like o commentare previa conferma).`
                : 'Ciao, sono Bavly! Posso aiutarti a cercare e gestire libri, autori e generi, scoprire i trend e i like della community, darti consigli di lettura o riassumere commenti (e mettere like o commentare previa conferma).';

            let isThinking = false;

            let state = {
                conversationId: null,
                items: [
                    { role: 'assistant', text: WELCOME_MSG }
                ]
            };

            try {
                const saved = sessionStorage.getItem(STORAGE_KEY);
                if (saved) {
                    const parsed = JSON.parse(saved);
                    if (Array.isArray(parsed.items) && parsed.items.length > 0) {
                        state = parsed;
                    }
                }
            } catch (_) {}

            function escapeHtml(str) {
                return String(str)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');
            }

            function formatMessageHtml(role, text) {
                const cleaned = String(text).replace(/\n{3,}/g, '\n\n').trim();
                let safe = escapeHtml(cleaned);
                if (role === 'assistant') {
                    safe = safe.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
                    safe = safe.replace(/\[([^\]]+)\]\((\/[^)\s]+)\)/g, (_, label, href) => {
                        if (href.startsWith('//')) return `${label} (${href})`;
                        return `<a href="${href}">${label}</a>`;
                    });
                }
                return safe;
            }

            function setOpen(isOpen) {
                drawer.classList.toggle('is-open', isOpen);
                toggleBtn.style.display = isOpen ? 'none' : 'inline-flex';
                toggleBtn.setAttribute('aria-expanded', String(isOpen));
                try {
                    sessionStorage.setItem(OPEN_KEY, isOpen ? '1' : '0');
                } catch (_) {}
                if (isOpen) {
                    messages.scrollTop = messages.scrollHeight;
                    setTimeout(() => input.focus(), 50);
                }
            }

            try {
                setOpen(sessionStorage.getItem(OPEN_KEY) === '1');
            } catch (_) {
                setOpen(false);
            }

            toggleBtn.addEventListener('click', () => setOpen(true));
            closeBtn.addEventListener('click', () => setOpen(false));

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && drawer.classList.contains('is-open')) {
                    setOpen(false);
                }
            });

            logoutForm?.addEventListener('submit', () => {
                try {
                    sessionStorage.removeItem(STORAGE_KEY);
                    sessionStorage.removeItem(OPEN_KEY);
                } catch (_) {}
            });

            function saveState() {
                try {
                    sessionStorage.setItem(STORAGE_KEY, JSON.stringify(state));
                } catch (_) {}
            }

            function renderAll() {
                messages.innerHTML = '';
                for (const msg of state.items) {
                    const el = document.createElement('div');
                    el.className = `ai-msg ${msg.role}`;
                    el.innerHTML = formatMessageHtml(msg.role, msg.text);
                    messages.appendChild(el);
                }
                if (isThinking) {
                    const pending = document.createElement('div');
                    pending.className = 'ai-msg assistant thinking';
                    pending.textContent = 'Bavly sta pensando...';
                    messages.appendChild(pending);
                }
                messages.scrollTop = messages.scrollHeight;
            }

            function pushMessage(role, text) {
                state.items.push({ role, text });
                saveState();
                renderAll();
            }

            renderAll();

            resetBtn.addEventListener('click', () => {
                isThinking = false;
                state = {
                    conversationId: null,
                    items: [{
                        role: 'assistant',
                        text: USER_NAME
                            ? `Ciao ${USER_NAME}, sono Bavly! Nuova conversazione avviata.`
                            : 'Ciao, sono Bavly! Nuova conversazione avviata.'
                    }]
                };
                saveState();
                renderAll();
            });

            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                const text = input.value.trim();
                if (!text || isThinking) return;

                input.value = '';
                sendBtn.disabled = true;
                isThinking = true;
                pushMessage('user', text);

                try {
                    const res = await fetch('/ai/assistant', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                        },
                        body: JSON.stringify({
                            message: text,
                            conversation_id: state.conversationId,
                        }),
                    });

                    const data = await res.json();
                    if (!res.ok) {
                        throw new Error(data.message || `Errore HTTP ${res.status}`);
                    }

                    if (data.conversation_id) {
                        state.conversationId = data.conversation_id;
                    }

                    isThinking = false;
                    pushMessage('assistant', data.reply || 'Nessuna risposta.');
                } catch (err) {
                    isThinking = false;
                    pushMessage('assistant', 'Errore: ' + err.message);
                } finally {
                    sendBtn.disabled = false;
                    input.focus();
                }
            });
        })();
    </script>
@endauth
</body>
</html>