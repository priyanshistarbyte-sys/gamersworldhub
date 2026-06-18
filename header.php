<?php
$ROOT_URL = (str_contains($_SERVER['SERVER_NAME'], "localhost")) ? "http://localhost/gamersworldhub/" : "https://" . $_SERVER['SERVER_NAME'] . "/";
$primary_id = 0;
if (isset($_REQUEST['id'])) {
    $primary_id = $_REQUEST['id'];
}
?>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GamersWorldHub - Play Free Games Online</title>
    <meta name="description" content="Play 500+ free online games instantly. No downloads, no sign-up required.">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='80'>🎮</text></svg>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <script>
        var ROOT_URL = "<?php echo $ROOT_URL; ?>";
        var PRIMARY_ID = '<?php echo $primary_id; ?>';
    </script>
    <script>
        window.googletag = window.googletag || { cmd: [] };
        googletag.cmd.push(() => {
            googletag.defineSlot("/23334516659/h5_1", [[970, 90], [728, 90], [300, 250]], "banner-ad").addService(googletag.pubads());
            googletag.enableServices();
        });
        let anchorSlot;
        googletag.cmd.push(() => {
            anchorSlot = googletag.defineOutOfPageSlot("/23334516659/h5_3", document.body.clientWidth <= 500 ? googletag.enums.OutOfPageFormat.BOTTOM_ANCHOR : googletag.enums.OutOfPageFormat.BOTTOM_ANCHOR);
            if (anchorSlot) { anchorSlot.addService(googletag.pubads()); }
            googletag.pubads().enableSingleRequest();
            googletag.enableServices();
        });
    </script>
    <style>
        :root {
            --primary: #00d9ff;
            --accent: #ff6b35;
            --bg: #0f0f1a;
            --bg2: #1a1f3a;
            --border: #2a3f5f;
            --text: #f1f5f9;
            --muted: #a8bfd4;
        }
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* ── NAV ──────────────────────────────────────────── */
        .site-nav {
            background: rgba(15,15,26,0.96);
            border-bottom: 1px solid var(--border);
            padding: 0 24px;
            position: sticky;
            top: 0;
            z-index: 200;
            backdrop-filter: blur(14px);
        }
        .nav-inner {
            max-width: 1280px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            gap: 24px;
            height: 68px;
            position: relative;
            flex-wrap: wrap;
        }
        .nav-brand a {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        .nav-logo { font-size: 1.5rem; }
        .nav-title {
            font-weight: 800;
            font-size: 1.1rem;
            color: var(--text);
            white-space: nowrap;
        }
        .nav-links {
            display: flex;
            gap: 28px;
            margin-left: auto;
        }
        .nav-link {
            color: var(--muted);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            transition: color 0.2s;
            white-space: nowrap;
        }
        .nav-link:hover { color: var(--primary); }
        .nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .search-wrap { position: relative; }
        .search-bar {
            background: rgba(26,31,58,0.9);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 8px 14px;
            color: var(--text);
            font-size: 0.85rem;
            width: 200px;
            outline: none;
            font-family: 'Inter', sans-serif;
            transition: border-color 0.2s;
        }
        .search-bar::placeholder { color: var(--muted); }
        .search-bar:focus { border-color: var(--primary); }
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), #0099cc);
            border: none;
            border-radius: 8px;
            padding: 8px 20px;
            color: #0f0f1a;
            font-weight: 700;
            font-size: 0.85rem;
            cursor: pointer;
            white-space: nowrap;
            transition: opacity 0.2s;
        }
        .btn-primary:hover { opacity: 0.85; }

        /* Mobile menu button – hidden on desktop, shown on mobile */
        #mobile-menu-btn {
            display: none;
            background: none;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 7px;
            cursor: pointer;
            color: var(--text);
            align-items: center;
            justify-content: center;
        }

        /* Mobile menu – hidden by default, shown via .open class */
        #mobile-menu {
            display: none;
            width: 100%;
            padding: 16px 0 12px;
            border-top: 1px solid var(--border);
        }
        #mobile-menu.open { display: block; }
        #mobile-menu .nav-link {
            display: block;
            padding: 10px 0;
            border-bottom: 1px solid rgba(42,63,95,0.4);
            font-size: 0.95rem;
        }
        #mobile-menu .search-bar {
            width: 100%;
            margin-top: 12px;
        }

        /* ── BUTTONS ──────────────────────────────────────── */
        .btn-play {
            background: linear-gradient(135deg, var(--primary), #0099cc);
            border: none;
            border-radius: 12px;
            padding: 16px 36px;
            color: #0f0f1a;
            font-weight: 800;
            font-size: 1rem;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            white-space: nowrap;
        }
        .btn-play:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0,217,255,0.4);
        }
        .btn-outline {
            background: transparent;
            border: 2px solid var(--border);
            border-radius: 12px;
            padding: 14px 32px;
            color: var(--text);
            font-weight: 700;
            font-size: 0.95rem;
            cursor: pointer;
            transition: border-color 0.2s, color 0.2s;
            white-space: nowrap;
        }
        .btn-outline:hover { border-color: var(--primary); color: var(--primary); }
        .btn-load {
            background: transparent;
            border: 2px solid var(--border);
            border-radius: 12px;
            padding: 14px 40px;
            color: var(--text);
            font-weight: 700;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-load:hover { border-color: var(--primary); color: var(--primary); }

        /* ── HERO ─────────────────────────────────────────── */
        .hero-section {
            padding: 100px 0 80px;
            background: radial-gradient(ellipse at top, rgba(0,217,255,0.12) 0%, transparent 65%);
            min-height: 90vh;
            display: flex;
            align-items: center;
        }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(0,217,255,0.1);
            border: 1px solid rgba(0,217,255,0.3);
            border-radius: 50px;
            padding: 8px 18px;
            color: var(--primary);
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 24px;
        }
        .hero-title {
            font-size: clamp(2.5rem,6vw,4.5rem);
            font-weight: 900;
            line-height: 1.1;
            letter-spacing: -0.02em;
            margin-bottom: 24px;
            color: #fff;
        }
        .grad-text {
            background: linear-gradient(135deg, var(--primary), #a855f7, var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .hero-desc {
            color: var(--muted);
            font-size: 1.1rem;
            line-height: 1.7;
            margin-bottom: 36px;
            max-width: 520px;
        }
        .stat-card {
            background: rgba(26,31,58,0.8);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
            text-align: center;
            backdrop-filter: blur(8px);
        }
        .stat-num {
            font-size: 2rem;
            font-weight: 900;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* ── SECTIONS ─────────────────────────────────────── */
        .section-label {
            display: inline-block;
            background: rgba(0,217,255,0.1);
            border: 1px solid rgba(0,217,255,0.3);
            border-radius: 50px;
            padding: 6px 18px;
            color: var(--primary);
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            margin-bottom: 16px;
        }
        .section-title {
            font-size: clamp(1.8rem,4vw,2.8rem);
            font-weight: 900;
            letter-spacing: -0.02em;
        }

        /* ── CATEGORY PILLS ───────────────────────────────── */
        .cat-pill {
            background: rgba(26,31,58,0.9);
            border: 1px solid var(--border);
            border-radius: 50px;
            padding: 10px 22px;
            color: var(--muted);
            font-size: 0.88rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            white-space: nowrap;
            font-family: 'Inter', sans-serif;
        }
        .cat-pill:hover, .cat-pill.active {
            background: var(--primary);
            border-color: var(--primary);
            color: #0f0f1a;
        }

        /* ── GAME CARDS ───────────────────────────────────── */
        .game-card {
            background: rgba(26,31,58,0.8);
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
        }
        .game-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(0,217,255,0.2);
            border-color: rgba(0,217,255,0.4);
        }
        .card-img {
            width: 100%;
            height: 160px;
            object-fit: cover;
            display: block;
            transition: transform 0.3s;
        }
        .game-card:hover .card-img { transform: scale(1.05); }
        .badge-new {
            background: var(--primary);
            color: #0f0f1a;
            font-size: 0.65rem;
            font-weight: 800;
            padding: 3px 8px;
            border-radius: 4px;
        }
        .badge-top {
            background: var(--accent);
            color: #fff;
            font-size: 0.65rem;
            font-weight: 800;
            padding: 3px 8px;
            border-radius: 4px;
        }
        .play-btn {
            width: 100%;
            background: linear-gradient(135deg, var(--primary), #0099cc);
            border: none;
            border-radius: 8px;
            padding: 10px;
            color: #0f0f1a;
            font-weight: 700;
            font-size: 0.85rem;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            transition: opacity 0.2s;
        }
        .play-btn:hover { opacity: 0.85; }

        /* ── FEATURES ─────────────────────────────────────── */
        .feature-card {
            background: rgba(26,31,58,0.8);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 36px 30px;
            transition: transform 0.2s, border-color 0.2s;
        }
        .feature-card:hover {
            transform: translateY(-4px);
            border-color: rgba(0,217,255,0.4);
        }
        .feature-icon {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            margin-bottom: 20px;
        }

        /* ── CONTACT ──────────────────────────────────────── */
        .contact-input {
            background: rgba(15,15,26,0.9);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 14px 18px;
            color: var(--text);
            font-size: 0.95rem;
            font-family: 'Inter', sans-serif;
            width: 100%;
            outline: none;
            transition: border-color 0.2s;
        }
        .contact-input::placeholder { color: var(--muted); }
        .contact-input:focus { border-color: var(--primary); }

        /* ── FOOTER ───────────────────────────────────────── */
        .site-footer {
            background: #090912;
            border-top: 1px solid var(--border);
            padding: 64px 24px 0;
        }
        .footer-grid {
            max-width: 1280px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 48px;
            padding-bottom: 60px;
        }
        .footer-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            margin-bottom: 16px;
        }
        .footer-logo { font-size: 1.5rem; }
        .footer-title {
            font-weight: 800;
            font-size: 1.1rem;
            color: var(--text);
        }
        .footer-desc {
            color: var(--muted);
            font-size: 0.88rem;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        .footer-links h4 {
            color: var(--text);
            font-weight: 700;
            font-size: 0.9rem;
            margin-bottom: 16px;
        }
        .footer-links ul {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .footer-links a {
            color: var(--muted);
            text-decoration: none;
            font-size: 0.88rem;
            transition: color 0.2s;
        }
        .footer-links a:hover { color: var(--primary); }
        .social-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            background: rgba(26,31,58,0.9);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--muted);
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.2s;
        }
        .social-icon:hover { border-color: var(--primary); color: var(--primary); }
        .footer-bottom {
            max-width: 1280px;
            margin: 0 auto;
            border-top: 1px solid var(--border);
            padding: 24px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }
        .footer-bottom p { color: var(--muted); font-size: 0.82rem; }
        .footer-bottom a {
            color: var(--muted);
            text-decoration: none;
            font-size: 0.82rem;
            transition: color 0.2s;
        }
        .footer-bottom a:hover { color: var(--primary); }

        /* ── LAYOUT UTILITIES ─────────────────────────────── */
        .container-xl { max-width: 1280px; margin: 0 auto; padding: 0 24px; }
        .max-w-7xl  { max-width: 80rem; }
        .max-w-4xl  { max-width: 56rem; }
        .max-w-2xl  { max-width: 42rem; }
        .mx-auto    { margin-left: auto; margin-right: auto; }
        .px-4       { padding-left: 1rem; padding-right: 1rem; }
        .relative   { position: relative; }
        .z-10       { z-index: 10; }
        .flex       { display: flex; }
        .flex-col   { flex-direction: column; }
        .flex-1     { flex: 1 1 0%; }
        .flex-shrink-0 { flex-shrink: 0; }
        .items-center  { align-items: center; }
        .gap-16  { gap: 4rem; }
        .gap-20  { gap: 5rem; }
        .text-center  { text-align: center; }
        .text-white   { color: #ffffff; }
        .w-full       { width: 100%; }

        @media (min-width: 640px)  { .sm\:px-6 { padding-left: 1.5rem; padding-right: 1.5rem; } }
        @media (min-width: 1024px) {
            .lg\:px-8    { padding-left: 2rem; padding-right: 2rem; }
            .lg\:flex-row  { flex-direction: row; }
            .lg\:text-left { text-align: left; }
            .lg\:w-auto    { width: auto; }
            .lg\:gap-20    { gap: 5rem; }
        }

        /* ── RESPONSIVE ───────────────────────────────────── */
        @media (max-width: 1024px) {
            .footer-grid { grid-template-columns: 1fr 1fr; }
            .nav-links   { display: none; }
            #mobile-menu-btn { display: flex; }
            .search-wrap     { display: none; }
            .nav-inner { height: auto; padding: 14px 0; }
        }
        @media (max-width: 768px) {
            .hero-section { padding: 80px 0 60px; min-height: auto; }
            .hero-title   { font-size: clamp(2rem, 7vw, 3rem); }
            .hero-desc    { font-size: 1rem; }
            .btn-play, .btn-outline { padding: 13px 24px; font-size: 0.9rem; }
        }
        @media (max-width: 640px) {
            .footer-grid   { grid-template-columns: 1fr; }
            .footer-bottom { flex-direction: column; text-align: center; }
            .btn-play, .btn-outline { width: 100%; justify-content: center; }
        }
        @media (max-width: 480px) {
            .site-nav  { padding: 0 16px; }
            .stat-card { padding: 16px; }
            .stat-num  { font-size: 1.6rem; }
            .hero-section { padding: 60px 0 40px; }
        }
        @media (max-width: 360px) {
            .nav-title { font-size: 0.95rem; }
            .hero-title { font-size: 1.9rem; }
        }
    </style>
</head>
<body>

    <nav class="site-nav">
        <div class="nav-inner">
            <!-- Brand -->
            <div class="nav-brand">
                <a href="<?php echo $ROOT_URL; ?>index.php">
                    <div class="nav-logo">🎮</div>
                    <span class="nav-title">GamersWorldHub</span>
                </a>
            </div>

            <!-- Desktop links -->
            <div class="nav-links">
                <a href="<?php echo $ROOT_URL; ?>index.php" class="nav-link">Home</a>
                <a href="<?php echo $ROOT_URL; ?>index.php#about" class="nav-link">About</a>
                <a href="<?php echo $ROOT_URL; ?>index.php#categories" class="nav-link">Games</a>
                <a href="<?php echo $ROOT_URL; ?>index.php#contact" class="nav-link">Contact</a>
            </div>

            <!-- Desktop actions -->
            <div class="nav-actions" style="margin-left:auto">
                <div class="search-wrap">
                    <input type="text" placeholder="Search games..." class="search-bar" id="desktop-search">
                </div>
                <button class="btn-primary" onclick="document.getElementById('categories')?.scrollIntoView({behavior:'smooth'})">Play</button>
                <button id="mobile-menu-btn" aria-label="Toggle menu">
                    <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>

            <!-- Mobile dropdown -->
            <div id="mobile-menu">
                <a href="<?php echo $ROOT_URL; ?>index.php" class="nav-link">Home</a>
                <a href="<?php echo $ROOT_URL; ?>index.php#categories" class="nav-link">Games</a>
                <a href="<?php echo $ROOT_URL; ?>index.php#about" class="nav-link">About</a>
                <a href="<?php echo $ROOT_URL; ?>index.php#contact" class="nav-link">Contact</a>
                <input type="text" placeholder="Search games..." class="search-bar" id="mobile-search">
            </div>
        </div>
    </nav>

    <div>