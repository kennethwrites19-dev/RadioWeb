<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Home</title>

    <style>
        /* ========== Base ========== */
        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        :root {
            --bg: #3b3636;
            --panel: #2f2a2a;
            --muted: #bfb1b1;
            --accent: #d86b6b;
            --card: rgba(255, 255, 255, 0.06);
            --glass-border: rgba(216, 107, 107, 0.35);
            --white: #ffffff;
            --soft: #efe9e9;
        }

        html,
        body {
            margin: 0;
            padding: 0;
        }

        body {
            margin: 0;
            font-family: Inter, system-ui, -apple-system, 'Segoe UI', Roboto, Arial;
            background: var(--bg);
            color: var(--soft);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            transition: all 0.3s ease;
        }

        h1, h2, h3, h4, h5, h6 {
            margin: 0;
            font-weight: 600;
            color: var(--white);
        }

        p {
            margin: 0;
            line-height: 1.6;
        }

        /* =========================================
           NEW NAVBAR STYLES (Copied from Upload)
           ========================================= */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 72px;
            height: 100vh;
            background: #121212;
            padding: 24px 0 56px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 30px;
            z-index: 40;
            border-right: 1px solid rgba(255, 255, 255, 0.03);
            transition: width 0.3s ease;
        }

        .navbar.expanded {
            width: 200px;
        }

        .brand {
            writing-mode: vertical-rl;
            transform: rotate(180deg);
            font-weight: 700;
            color: #F5EFF7;
            font-size: 14px;
            margin-top: 6px;
            letter-spacing: 0.12em;
        }

        .icon-btn1 {
            width: 56px;
            height: 32px;
            border-radius: 16px;
            border: none;
            background: #2a2727;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #EADDFF;
            font-size: 18px;
            cursor: pointer;
            margin-bottom: 60px;
            transition: background 0.2s ease;
        }

        .icon-btn1:hover {
            background: #E8DEF8;
            color: #2b2a2d;
        }

        .icon-item,
        .avatar-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            transition: all 0.3s ease;
        }

        .icon-btn {
            width: 56px;
            height: 36px;
            border-radius: 12px;
            border: none;
            background: rgba(0, 0, 0, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #EADDFF;
            font-size: 20px;
            cursor: pointer;
            overflow: hidden;
            transition: width 0.3s, gap 0.3s, padding 0.3s, transform 0.3s;
        }

        .icon-btn:hover {
            background: #E8DEF8;
            color: #1d1d1e;
            transform: translateY(-1px);
        }

        .icon-label {
            opacity: 0;
            max-width: 0;
            margin-left: 0;
            white-space: nowrap;
            overflow: hidden;
            transition: opacity 0.3s ease, max-width 0.3s ease, margin-left 0.3s ease;
            font-size: 14px; /* Ensure font size matches */
        }

        /* Expanded State Logic */
        .navbar.expanded .icon-item,
        .navbar.expanded .avatar-item {
            align-items: flex-start; /* Align items left when expanded */
            padding-left: 10px;      /* Slight indent */
            width: 100%;
        }

        .navbar.expanded .icon-btn {
            width: 140px;
            justify-content: flex-start;
            padding-left: 12px;
            gap: 8px;
        }

        .navbar.expanded .icon-btn .icon-label {
            opacity: 1;
            max-width: 100px;
            margin-left: 8px;
        }

        /* Avatar Specifics */
        .avatar-circle {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #ECE6F0;
            overflow: hidden;
            transition: transform 0.3s ease;
            position: relative;
        }
        
        .avatar-placeholder {
            position: absolute;
            inset: 0;
            background: radial-gradient(circle, #D0BCFF 0%, #4A4459 100%);
        }

        .avatar-name {
            opacity: 0;
            max-width: 0;
            overflow: hidden;
            transition: opacity 0.3s, max-width 0.3s;
            color: #FEF7FF;
            text-align: center;
            font-size: 14px;
        }

        .navbar.expanded .avatar-name {
            opacity: 1;
            max-width: 150px;
            margin-left: 5px;
        }
        /* =========================================
           END NAVBAR STYLES
           ========================================= */

        /* ========== Home Layout ========== */
        .home-wrapper {
            margin-left: 72px; /* Updated from 30px to match new navbar width */
            width: calc(100% - 72px);
            min-height: calc(100vh - 68px);
            padding: 40px 0;
            display: flex;
            justify-content: center;
            background: #3C3838;
        }

        .home-content {
            position: relative;
            width: min(1430px, 100% - 120px);
            min-height: 100%;
            display: flex;
            flex-direction: column;
            gap: 40px;
            padding-bottom: 80px;
        }

        .home-content::before {
            content: "";
            position: absolute;
            inset: -44px -82px auto auto;
            width: 100%;
            height: 1660px;
            max-width: 100%;
            border-radius: 18px;
            border: 8px solid #CAC4D0;
            background: #FEF7FF;
            opacity: 0.07;
            z-index: -1;
        }

        /* ========== App Bar ========== */
        .app-bar {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: -40px;
        }

        .app-bar-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .icon-button {
            border: none;
            padding: 4px;
            cursor: pointer;
            background: none;
            font-size: 20px;
            margin-left: 10px;
            border-radius: 10px;
            color: transparent;
            text-shadow: 0 0 0 white;
        }

        .icon-button:hover {
            background: #E8DEF8;
            text-shadow: 0 0 0 #1D1B20;
        }

        .search-wrapper {
            flex: 1;
            display: flex;
            justify-content: center;
        }

        .search-bar {
            width: 100%;
            max-width: 750px;
            height: 37px;
            display: flex;
            align-items: center;
            padding: 0 16px;
            border-radius: 10px;
            background: rgba(217, 217, 217, 0.37);
        }

        .search-input {
            flex: 1;
            border: none;
            outline: none;
            background: transparent;
            color: #FEF7FF;
            font-size: 14px;
        }

        .search-input::placeholder {
            color: #e0d7e7;
        }

        .search-icon-btn {
            border: none;
            background: transparent;
            width: 24px;
            height: 24px;
            cursor: pointer;
        }

        .search-icon {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #FEF7FF;
            display: block;
        }

        .app-trailing {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .welcome-popup {
            position: fixed;
            top: 20px;
            left: 40%;
            transform: translate(-60%);
            background-color: var(--accent);
            color: var(--white);
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            font-weight: 500;
            opacity: 0;
            transform: translateY(-20px);
            transition: opacity 0.5s ease, transform 0.5s ease;
            z-index: 1000;
        }

        .welcome-popup.show {
            opacity: 1;
            transform: translateY(0);
        }

        .app-title {
            font-size: 36px;
            line-height: 44px;
            font-weight: 500;
            margin: 0;
            color: #FEF7FF;
        }

        .header {
            padding: 10px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            outline: none;
        }

        .header-title {
            font-size: 32px;
            font-weight: bold;
            color: white;
            cursor: pointer;
            text-decoration: none;
            margin-left: -30px;
        }

        /* ========== Sections ========== */
        .section {
            position: relative;
            padding-top: 8px;
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            margin-bottom: 12px;
        }

        .section-title {
            font-size: 22px;
            font-weight: 400;
            color: #FEF7FF;
        }

        /* Helper for the expand icon */
        .icon-button-icon {
            display: block;
            width: 24px;
            height: 24px;
            background-position: center;
            background-repeat: no-repeat;
            background-size: contain;
        }

        /* Hero Row (Featured & Highlights) */
        .hero-row {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 24px;
            padding: 0 16px;
        }

        .hero-card {
            height: 250px;
            border-radius: 10px;
            overflow: hidden;
            background: #ECE6F0;
            position: relative;
            transition: transform 0.2s ease;
        }

        .hero-card:hover {
            transform: translateY(-4px);
        }

        .hero-image {
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            background-color: #ECE6F0;
            filter: grayscale(0.1);
        }

        .hero-details-row {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 140px;
            padding: 16px 50px 0;
            color: #FEF7FF;
        }

        .detail-block {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .detail-label {
            font-size: 16px;
            letter-spacing: 0.5px;
        }

        .detail-support {
            font-size: 14px;
            letter-spacing: 0.25px;
            color: #FEF7FF;
        }

        /* Card Carousel */
        .section--cards .card-carousel {
            display: flex;
            flex-direction: row;
            align-items: flex-start;
            padding: 0 24px 16px;
            gap: 24px;
            overflow-x: auto;
        }

        .card-carousel::-webkit-scrollbar {
            height: 6px;
        }

        .card-carousel::-webkit-scrollbar-thumb {
            background: #CAC4D0;
            border-radius: 999px;
        }

        .mini-card {
            flex: 0 0 132px;
            height: 179px;
            border-radius: 12px;
            background: #ECE6F0;
            display: flex;
            flex-direction: column;
            padding: 8px;
            gap: 8px;
        }

        .mini-card-bg {
            position: relative;
            width: 100%;
            height: 119px;
            border-radius: 8px;
            background: #D7CFE6;
            overflow: hidden;
        }

        .mini-card-text {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 2px;
        }

        .mini-card-title {
            font-size: 14px;
            font-weight: 500;
            color: #1D1B20;
        }

        .mini-card-desc {
            font-size: 12px;
            color: #49454F;
        }

        /* Avatars */
        .section--avatars .avatar-row {
            display: flex;
            flex-wrap: wrap;
            gap: 24px;
            padding: 0 24px 16px;
        }

        .avatar-card {
            width: 168px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        /* EXPAND / FULLSCREEN LOGIC (Copied & Adapted) */
        .fullscreen-active {
            overflow: hidden !important;
        }

        .fullscreen-active .navbar {
            transform: translateX(-72px);
        }

        .fullscreen-active .home-wrapper {
            margin-left: 0;
            width: 100vw;
            padding: 0;
            background: #121212;
        }

        .fullscreen-active .home-content {
            width: 100vw;
            max-width: none;
            padding: 0;
        }

        .fullscreen-active .app-bar,
        .fullscreen-active .section:not(.fullscreen-target),
        .fullscreen-active .home-content::before {
            display: none;
        }

        .fullscreen-target {
            display: block !important;
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: #121212;
            z-index: 100;
            padding: 20px 40px;
            overflow-y: auto;
        }

        .fullscreen-target .hero-row {
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            padding-bottom: 50px;
        }

        .fullscreen-target .hero-details-row {
            display: none;
        }
    </style>
</head>

<body>

    <div class="navbar">
        <div class="icon-btn1">☰</div>
        
        <div class="icon-item">
            <button onclick="window.location.href='/videos/upload'" class="icon-btn">
                ✚<span class="icon-label">Upload</span>
            </button>
        </div>
        
        <div class="icon-item">
            <button onclick="window.location.href='/library'" class="icon-btn">
                ♪<span class="icon-label">Library</span>
            </button>
        </div>
        
        <div class="icon-item">
            <button onclick="window.location.href='/videos'" class="icon-btn">
                ▶<span class="icon-label">More</span>
            </button>
        </div>
        
        <div class="avatar-item">
            <div class="avatar-circle">
                 <span class="avatar-placeholder"></span>
            </div>
            <span class="avatar-name">Trisha</span>
        </div>
        
        <div class="brand">RadioWeb</div>
    </div>


    <div class="home-wrapper">
        <main class="home-content">

            <section class="app-bar">
                <div class="app-bar-row">
                    <div class="header">
                        <a href="{{ url('/home') }}" class="header-title">RadioWeb</a>
                    </div>

                    <div class="search-wrapper">
                        <div class="search-bar">
                            <input type="text" placeholder="Search…" class="search-input">
                            <button class="search-icon-btn">
                                <span class="search-icon"></span>
                            </button>
                        </div>
                    </div>

                    <div class="app-trailing">
                        <button class="icon-button" onclick="window.location.href='{{ url('/notif') }}'">
                            <span class="icon-button-circle"><span class="icon-button-icon">🔔</span></span>
                        </button>
                        <button onclick="window.location.href='{{ url('/settings') }}'" class="icon-button">
                            <span class="icon-button-circle"><span class="icon-button-icon">⚙️</span></span>
                        </button>
                        <button onclick="window.location.href='{{ url('/profile') }}'" class="icon-button">
                            <span class="icon-button-circle"><span class="icon-button-icon">👤</span></span>
                        </button>
                    </div>
                </div>

                <div id="welcome-popup" class="welcome-popup">
                    Welcome back, {{ Auth::user()->name }} 👋
                </div>
            </section>

            <section class="section section--hero" id="featured-videos-section">
                <div class="section-header">
                    <h2 class="section-title">Featured Videos</h2>
                    <button class="icon-button icon-button-small" id="expand-videos-btn">
                        <span class="icon-button-circle">
                            <span class="icon-button-icon"
                                style="background-image: url('data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%23FEF7FF\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'%3E%3Cpath d=\'M3 12h18M3 6h18M3 18h18\'/%3E%3C/svg%3E');"></span>
                        </span>
                    </button>
                </div>

                <div class="hero-row">
                    @foreach ($featuredVideos as $video)
                        <a href="{{ route('videos.show', $video->id) }}" style="text-decoration: none;">
                            <article class="hero-card">
                                <div class="hero-image"
                                    style="background-image: url('{{ asset('storage/' . $video->thumbnail) }}');">
                                </div>
                            </article>
                        </a>
                    @endforeach
                </div>

                <div class="hero-details-row">
                    <div class="detail-block">
                        <div class="detail-label">Recently viewed</div>
                        <div class="detail-support">Your latest activities here.</div>
                    </div>
                    <div class="detail-block">
                        <div class="detail-label">For you</div>
                        <div class="detail-support">Curated picks based on your work.</div>
                    </div>
                    <div class="detail-block">
                        <div class="detail-label">Trending</div>
                        <div class="detail-support">Most visited by your classmates.</div>
                    </div>
                </div>
            </section>


            <section class="section section--images" id="highlights-section">
                <div class="section-header">
                    <h2 class="section-title">Highlights</h2>
                    <button class="icon-button icon-button-small" id="expand-highlights-btn">
                        <span class="icon-button-circle">
                            <span class="icon-button-icon"
                                style="background-image: url('data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%23FEF7FF\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'%3E%3Cpath d=\'M3 12h18M3 6h18M3 18h18\'/%3E%3C/svg%3E');"></span>
                        </span>
                    </button>
                </div>

                <div class="hero-row">
                    <article class="hero-card">
                        <div class="hero-image" style="background-image: url('/images/highlight-1.png');"></div>
                    </article>
                    <article class="hero-card">
                        <div class="hero-image" style="background-image: url('/images/highlight-2.png');"></div>
                    </article>
                    <article class="hero-card">
                        <div class="hero-image" style="background-image: url('/images/highlight-3.png');"></div>
                    </article>
                </div>

                <div class="hero-details-row">
                    <div class="detail-block">
                        <div class="detail-label">Projects</div>
                        <div class="detail-support">Showcase your best work.</div>
                    </div>
                    <div class="detail-block">
                        <div class="detail-label">Case Studies</div>
                        <div class="detail-support">In-depth breakdowns.</div>
                    </div>
                    <div class="detail-block">
                        <div class="detail-label">Practice</div>
                        <div class="detail-support">Exercises and experiments.</div>
                    </div>
                </div>
            </section>

            <section class="section section--cards">
                <div class="section-header">
                    <h2 class="section-title">Shortcuts</h2>
                    <button class="icon-button icon-button-small">
                        <span class="icon-button-circle">
                            <span class="icon-button-icon">more...</span>
                        </span>
                    </button>
                </div>

                <div class="card-carousel">
                    @for ($i = 1; $i <= 12; $i++)
                        <article class="mini-card">
                            <div class="mini-card-bg">
                                <div class="mini-card-img"></div>
                            </div>
                            <div class="mini-card-text">
                                <h3 class="mini-card-title">Item {{ $i }}</h3>
                                <p class="mini-card-desc">Small description here.</p>
                            </div>
                        </article>
                    @endfor
                </div>
            </section>

            <section class="section section--avatars">
                <div class="section-header">
                    <h2 class="section-title">Contributors</h2>
                    <button class="icon-button icon-button-small">
                        <span class="icon-button-circle">
                            <span class="icon-button-icon">more...</span>
                        </span>
                    </button>
                </div>

                @php
                    $people = ['Trisha', 'Josh', 'Airies', 'Kenneth', 'Rafa', 'Mycel', 'Franco', 'Guest 1', 'Guest 2'];
                @endphp

                <div class="avatar-row">
                    @foreach ($people as $person)
                        <div class="avatar-card">
                            <div class="avatar-circle">
                                <span class="avatar-placeholder"></span>
                            </div>
                            <span class="avatar-name">{{ $person }}</span>
                        </div>
                    @endforeach
                </div>
            </section>

        </main>
    </div>

    <script>
        // Welcome popup
        window.addEventListener('DOMContentLoaded', () => {
            const popup = document.getElementById('welcome-popup');
            if (popup) {
                popup.classList.add('show');
                setTimeout(() => popup.classList.remove('show'), 2500);
            }
        });

        const body = document.body;

        const expandVideosBtn = document.getElementById('expand-videos-btn');
        const videosSection = document.getElementById('featured-videos-section');

        const expandHighlightsBtn = document.getElementById('expand-highlights-btn');
        const highlightsSection = document.getElementById('highlights-section');

        const EXPAND_ICON =
            "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23FEF7FF' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M3 12h18M3 6h18M3 18h18'/%3E%3C/svg%3E";
        const CLOSE_ICON =
            "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23FEF7FF' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cline x1='18' y1='6' x2='6' y2='18'/%3E%3Cline x1='6' y1='6' x2='18' y2='18'/%3E%3C/svg%3E";

        function setIcon(button, expanded) {
            const icon = button.querySelector('.icon-button-icon');
            if (!icon) return;
            icon.style.backgroundImage = `url('${expanded ? CLOSE_ICON : EXPAND_ICON}')`;
        }

        function toggleFullscreen(targetSection, button) {
            const active = targetSection.classList.contains('fullscreen-target');

            if (active) {
                body.classList.remove('fullscreen-active');
                targetSection.classList.remove('fullscreen-target');
                setIcon(button, false);
            } else {
                body.classList.add('fullscreen-active');
                document.querySelectorAll('.section').forEach(s => {
                    s.classList.remove('fullscreen-target');
                });
                targetSection.classList.add('fullscreen-target');
                setIcon(button, true);
            }
        }

        expandVideosBtn.addEventListener('click', () => {
            toggleFullscreen(videosSection, expandVideosBtn);
        });

        expandHighlightsBtn.addEventListener('click', () => {
            toggleFullscreen(highlightsSection, expandHighlightsBtn);
        });

        // Navbar toggle
        const navbar = document.querySelector('.navbar');
        const toggleBtn = document.querySelector('.icon-btn1');

        toggleBtn.addEventListener('click', () => {
            navbar.classList.toggle('expanded');
        });
    </script>

</body>

</html>