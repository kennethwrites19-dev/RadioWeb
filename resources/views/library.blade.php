<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library</title>

    <style>
        /* ========== Base ========== */
        *, *::before, *::after { box-sizing: border-box; }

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

        html, body {
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Inter, system-ui, -apple-system, 'Segoe UI', Roboto, Arial;
            background: var(--bg);
            color: var(--soft);
            height: 100%;
            overflow-x: hidden;
            padding-bottom: 96px; 
            transition: all 0.3s ease; /* Smooth transition for page resize */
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

        a { text-decoration: none; color: inherit; }

        /* =========================================
           NEW NAVBAR STYLES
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

        .icon-btn.active {
            background: #EADDFF;
            color: #1d1d1e;
        }

        .icon-label {
            opacity: 0;
            max-width: 0;
            margin-left: 0;
            white-space: nowrap;
            overflow: hidden;
            transition: opacity 0.3s ease, max-width 0.3s ease, margin-left 0.3s ease;
            font-size: 14px;
        }

        /* Expanded State Logic */
        .navbar.expanded .icon-item,
        .navbar.expanded .avatar-item {
            align-items: flex-start;
            padding-left: 10px;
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
        .navbar .avatar-circle {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #ECE6F0;
            overflow: hidden;
            transition: transform 0.3s ease;
            position: relative;
        }
        
        .navbar .avatar-placeholder {
            position: absolute;
            inset: 0;
            background: radial-gradient(circle, #D0BCFF 0%, #4A4459 100%);
        }

        .navbar .avatar-name {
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

        /* ========== Main Layout ========== */
        .home-wrapper {
            margin-left: 72px; /* Updated width */
            width: 100%;
            height: fit-content; 
            padding: 40px 0 0 0;
            display: flex;
            justify-content: center;
            background: #3C3838;
        }

        .home-content {
            position: relative;
            width: min(1430px, 100% - 120px);
            display: flex;
            flex-direction: column;
            gap: 40px;
            padding-bottom: 0px; 
        }

        .home-content::before {
            content: "";
            position: absolute;
            inset: 0 -82px 0 auto; 
            width: 100%;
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
            text-decoration: none;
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

        .search-input::placeholder { color: #e0d7e7; }

        .search-icon-btn { 
            border: none; 
            background: transparent; 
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

        .app-headline { margin-top: 10px; }

        .app-title { 
            font-size: 36px; 
            line-height: 44px; 
            font-weight: 500; 
            color: #FEF7FF; 
        }

        .app-subtitle { 
            margin: 4px 0 0; 
            font-size: 16px; 
            color: #BDB5C8; 
        }

        /* ========== Button Styles (Standardized) ========== */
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
            background: rgba(255, 255, 255, 0.1); 
            text-shadow: 0 0 0 #1D1B20; 
        }

        .icon-button-circle { 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            width: 40px; 
            height: 40px;
        }

        /* "more..." button style */
        .icon-button-small .icon-button-circle {
            width: auto;           
            min-width: 60px;
            height: 32px;
            padding: 0 12px;       
            background: #EADDFF;   
            border-radius: 16px;   
            color: #1D1B20;        
            font-size: 13px;
            font-weight: 600;
            text-shadow: none;     
        }
        
        .icon-button-small:hover { background: none; }
        
        .icon-button-small:hover .icon-button-circle {
            background: #D0BCFF;
            transform: scale(1.05);
            transition: transform 0.2s, background 0.2s;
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
            margin-bottom: 12px;
        }

        .section-title { 
            font-size: 22px; 
            font-weight: 400; 
            color: #FEF7FF; 
        }

        /* Music Grid */
        .hero-row {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 24px;
        }

        .hero-card {
            height: 250px;
            border-radius: 10px;
            overflow: hidden;
            background: #1E1E1E;
            position: relative;
            cursor: pointer;
            transition: transform 0.2s ease;
        }

        .hero-card:hover { transform: translateY(-4px); }

        .hero-card a {
            position: absolute; 
            inset: 0; 
            display: flex; 
            align-items: flex-end; 
            padding: 20px; 
            z-index: 5;
        }

        .hero-album-art {
            position: absolute; 
            inset: 0; 
            width: 100%; 
            height: 100%;
            object-fit: cover; 
            opacity: 0.6; 
            filter: brightness(0.7); 
            z-index: 1;
        }

        .hero-album-art--placeholder {
            background: #3C3838; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-size: 3rem;
            width: 100%;
            height: 100%;
        }

        .music-hero-content {
            z-index: 10; 
            position: relative; 
            color: #FEF7FF;
            text-shadow: 0 0 5px rgba(0, 0, 0, 0.7);
        }

        .music-hero-content h3 {
            font-size: 1.5rem; 
            margin: 0 0 4px 0; 
            font-weight: 700;
            white-space: nowrap; 
            overflow: hidden; 
            text-overflow: ellipsis;
        }

        .music-hero-content p { 
            font-size: 1rem; 
            margin: 0; 
            color: #D0BCFF; 
        }

        /* Video Section */
        .video-carousel-wrapper { 
            position: relative; 
            padding: 0; 
        }

        .video-scroll-row {
            display: flex; 
            gap: 24px; 
            overflow-x: scroll; 
            scroll-behavior: smooth;
            padding-bottom: 20px; 
            -ms-overflow-style: none; 
            scrollbar-width: none;
        }

        .video-scroll-row::-webkit-scrollbar { display: none; }
        
        .video-card {
            flex: 0 0 280px; 
            display: flex; 
            flex-direction: column; 
            gap: 8px; 
            cursor: pointer;
            transition: transform 0.2s;
        }

        .video-card:hover { transform: scale(1.02); }

        .video-card img {
            width: 100%; 
            border-radius: 12px; 
            aspect-ratio: 16 / 9; 
            object-fit: cover;
        }

        .video-card h3 { 
            font-size: 16px; 
            font-weight: 500; 
            height: 40px; 
            overflow: hidden; 
        }

        /* Scroll Buttons */
        .scroll-btn {
            position: absolute; 
            top: 35%; 
            transform: translateY(-50%); 
            width: 40px; 
            height: 40px;
            border-radius: 50%; 
            background: rgba(255, 255, 255, 0.9); 
            border: none; 
            cursor: pointer;
            z-index: 2; 
            display: flex; 
            align-items: center; 
            justify-content: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
        }

        .scroll-btn--left { left: 10px; }
        .scroll-btn--right { right: 10px; }
        .scroll-btn[disabled] { opacity: 0; pointer-events: none; }

        .scroll-btn-icon {
            display: block;
            width: 24px;
            height: 24px;
            background-repeat: no-repeat;
            background-position: center;
            background-size: 20px 20px;
        }

        /* Categories */
        .card-carousel {
            display: flex; 
            gap: 24px; 
            overflow-x: auto; 
            padding-bottom: 16px;
            -ms-overflow-style: none; 
            scrollbar-width: none;
        }

        .card-carousel::-webkit-scrollbar { display: none; }

        .mini-card {
            flex: 0 0 140px; 
            height: 179px; 
            border-radius: 12px;
            background: #ECE6F0; 
            display: flex; 
            flex-direction: column;
            padding: 8px; 
            gap: 8px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .mini-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.3);
            background: #FEF7FF;
        }

        .mini-card-bg {
            position: relative; 
            width: 100%; 
            height: 119px; 
            border-radius: 8px;
            background: #D7CFE6; 
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .mini-card-icon {
            font-size: 64px; 
            line-height: 1;
            transition: transform 0.3s ease;
        }

        .mini-card:hover .mini-card-icon {
            transform: scale(1.15);
        }

        .mini-card-text {
            display: flex; 
            flex-direction: column; 
            justify-content: center;
            padding: 0 4px;
        }

        .mini-card-title { 
            font-size: 15px; 
            font-weight: 600; 
            color: #1D1B20; 
            margin: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .mini-card-desc { 
            font-size: 12px; 
            color: #49454F; 
            margin: 0;
        }

        /* Avatars */
        .avatar-row { 
            display: flex; 
            flex-wrap: wrap; 
            gap: 24px; 
        }

        .avatar-card { 
            width: 128px; 
            display: flex; 
            flex-direction: column; 
            align-items: center; 
            gap: 8px; 
        }

        /* Distinct from navbar avatar */
        .section--avatars .avatar-circle {
            width: 100px; 
            height: 100px; 
            border-radius: 50%;
            background: #ECE6F0; 
            position: relative; 
            overflow: hidden;
        }

        .section--avatars .avatar-placeholder {
            position: absolute; 
            inset: 0; 
            background: radial-gradient(circle, #D0BCFF 0%, #4A4459 100%);
        }

        .section--avatars .avatar-name {
            font-size: 14px;
            font-weight: 500;
            color: #FEF7FF;
        }

        .section--avatars {
            margin-bottom: 0;
            padding-bottom: 0;
        }

        /* ========== Fullscreen & Player Logic ========== */
        .fullscreen-active { overflow: hidden !important; }
        .fullscreen-active .navbar { transform: translateX(-72px); }
        .fullscreen-active .home-wrapper { margin-left: 0; width: 100vw; padding: 0; background: #121212; }
        .fullscreen-active .home-content { width: 100vw; max-width: none; padding: 0; }
        .fullscreen-active .app-bar,
        .fullscreen-active .section:not(.fullscreen-target),
        .fullscreen-active .home-content::before { display: none; }
        .fullscreen-target {
            display: block !important; position: fixed; top: 0; left: 0;
            width: 100vw; height: 100vh; background: #121212; z-index: 100;
            padding: 20px; overflow-y: auto;
        }

        .video-grid-expanded .video-scroll-row {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px; padding: 0 40px; overflow-x: hidden;
        }
        .video-grid-expanded .scroll-btn { display: none; }
        .video-grid-expanded .video-card { flex: unset; width: 100%; }

        .music-fullscreen .hero-row {
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); padding: 0 40px;
        }
        .music-fullscreen .hero-card { height: 280px; flex-direction: column; align-items: flex-start; padding: 10px; }
        .music-fullscreen .hero-card a { position: relative; height: auto; padding: 0; flex-direction: column; align-items: flex-start; }
        .music-fullscreen .hero-album-art { position: relative; height: 180px; border-radius: 8px; opacity: 1; filter: none; }
        .music-fullscreen .music-hero-content { margin-top: 10px; text-shadow: none; }

        .music-player-bar {
            position: fixed; bottom: 0; left: 72px; right: 0; height: 96px;
            background: #1D1B20; z-index: 50; display: none; align-items: center;
            padding: 0 20px; box-shadow: 0 -4px 10px rgba(0, 0, 0, 0.5); transition: left 0.3s ease;
        }
        .music-player-bar.active { display: flex; }
        .player-metadata { display: flex; align-items: center; flex: 1; max-width: 300px; margin-right: 30px; }
        .player-art { width: 64px; height: 64px; border-radius: 8px; margin-right: 15px; background: #3C3838; }
        .player-controls { display: flex; flex-direction: column; align-items: center; flex-grow: 1; }
        .control-buttons button { background: none; border: none; color: #FEF7FF; padding: 10px; cursor: pointer; font-size: 24px; }
        .play-pause-btn { font-size: 32px !important; color: #EADDFF; }
        .player-time-bar { width: 100%; display: flex; align-items: center; max-width: 600px; margin-top: 5px; gap: 8px; }
        .player-progress { flex-grow: 1; height: 4px; background: #3C3838; border-radius: 2px; cursor: pointer; }
        .player-progress-fill { height: 100%; width: 0%; background: #D0BCFF; border-radius: 2px; }
        .player-volume { flex: 1; display: flex; justify-content: flex-end; align-items: center; gap: 8px; }
    </style>
</head>
<body>

    <script>
        const fullPlaylist = [
            @foreach ($musicTracks as $track)
            {
                title: "{{ $track->title }}",
                artist: "{{ $track->artist ?? 'Unknown Artist' }}",
                file: "{{ $track->file_path }}",
                art: "{{ $track->album_art_path }}"
            },
            @endforeach
        ];
    </script>

    <div class="page">

        <div class="navbar">
            <div class="icon-btn1">☰</div>
            
            <div class="icon-item">
                <button onclick="window.location.href='/home'" class="icon-btn">
                    🏠<span class="icon-label">Home</span>
                </button>
            </div>

            <div class="icon-item">
                <button onclick="window.location.href='/library'" class="icon-btn active">
                    ♪<span class="icon-label">Library</span>
                </button>
            </div>

            <div class="icon-item">
                <button onclick="window.location.href='/videos/upload'" class="icon-btn">
                    ✚<span class="icon-label">Upload</span>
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
                            <a href="#" class="header-title">Library</a>
                        </div>
                        <div class="search-wrapper">
                            <div class="search-bar">
                                <input type="text" placeholder="Search music or videos…" class="search-input">
                                <button class="search-icon-btn"><span class="search-icon"></span></button>
                            </div>
                        </div>
                        <div class="app-trailing">
                            <button class="icon-button" onclick="window.location.href='{{ url('/notif') }}'"><span class="icon-button-circle"><span class="icon-button-icon">🔔</span></span></button>
                            <button onclick="window.location.href='{{ url('/settings') }}'" class="icon-button"><span class="icon-button-circle">⚙️</span></button>
                            <button onclick="window.location.href='{{ url('/profile') }}'" class="icon-button"><span class="icon-button-circle">👤</span></button>
                        </div>
                    </div>
                    <div class="app-headline">
                        <h1 class="app-title">Welcome to the Library 🎵🎥</h1>
                        <p class="app-subtitle">Explore {{ $videos->count() + $musicTracks->count() }} total uploaded media files.</p>
                    </div>
                </section>

                <section class="section section--hero" id="featured-music-section">
                    <div class="section-header">
                        <h2 class="section-title">Latest Music Uploads</h2>
                        <button class="icon-button icon-button-small" id="expand-music-btn" aria-expanded="false">
                            <span class="icon-button-circle"><span class="icon-button-icon">more...</span></span>
                        </button>
                    </div>
                    <div class="hero-row">
                        @forelse ($musicTracks as $index => $track)
                            <article class="hero-card" data-index="{{ $index }}" onclick="playMusicFromCard(this)">
                                <a href="javascript:void(0);">
                                    @if ($track->album_art_path)
                                        <img src="{{ $track->album_art_path }}" class="hero-album-art" alt="{{ $track->title }}" onerror="this.onerror=null;this.src='https://placehold.co/800x250/1D1B20/FEF7FF?text=Music';">
                                    @else
                                        <div class="hero-album-art hero-album-art--placeholder"><span>🎧</span></div>
                                    @endif
                                    <div class="music-hero-content">
                                        <h3 title="{{ $track->title }}">{{ Str::limit($track->title, 25) }}</h3>
                                        <p>{{ $track->artist ?? 'Unknown Artist' }}</p>
                                    </div>
                                </a>
                            </article>
                        @empty
                            <p style="padding: 0 16px; color: #bfb1b1;">No music found.</p>
                        @endforelse
                    </div>
                </section>

                <section class="section section--videos" id="featured-videos-section">
                    <div class="section-header">
                        <h2 class="section-title">Featured Videos</h2>
                        <button class="icon-button icon-button-small" id="expand-videos-btn" aria-expanded="false">
                            <span class="icon-button-circle"><span class="icon-button-icon">more...</span></span>
                        </button>
                    </div>
                    <div class="video-carousel-wrapper">
                        <button class="scroll-btn scroll-btn--left" id="left-scroll-btn" disabled>
                            <span class="scroll-btn-icon" style="background-image: url('data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%231D1B20\' stroke-width=\'2.5\' stroke-linecap=\'round\' stroke-linejoin=\'round\'%3E%3Cpolyline points=\'15 18 9 12 15 6\'/%3E%3C/svg%3E');"></span>
                        </button>
                        <div class="video-scroll-row" id="video-container">
                            @forelse ($videos as $video)
                                <article class="video-card">
                                    <a href="{{ route('videos.show', $video->id) }}">
                                        <img src="{{ asset('storage/' . $video->thumbnail) }}" alt="{{ $video->title }}" onerror="this.onerror=null;this.src='https://placehold.co/280x157/121212/FEF7FF?text=VIDEO';">
                                    </a>
                                    <h3>{{ $video->title }}</h3>
                                </article>
                            @empty
                                <p style="padding-left: 24px; color: #BDB5C8;">No videos have been uploaded yet.</p>
                            @endforelse
                        </div>
                        <button class="scroll-btn scroll-btn--right" id="right-scroll-btn">
                            <span class="scroll-btn-icon" style="background-image: url('data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%231D1B20\' stroke-width=\'2.5\' stroke-linecap=\'round\' stroke-linejoin=\'round\'%3E%3Cpolyline points=\'9 18 15 12 9 6\'/%3E%3C/svg%3E');"></span>
                        </button>
                    </div>
                </section>

                <section class="section section--cards">
                    <div class="section-header">
                        <h2 class="section-title">Categories</h2>
                        <button class="icon-button icon-button-small">
                           <span class="icon-button-circle"><span class="icon-button-icon">more...</span></span>
                        </button>
                    </div>

                    @php
                        // Rich data for categories
                        $categories = [
                            ['name' => 'Pop', 'color' => '#FFB7B2', 'icon' => '🎤'],
                            ['name' => 'Rock', 'color' => '#FFDAC1', 'icon' => '🎸'],
                            ['name' => 'Jazz', 'color' => '#E2F0CB', 'icon' => '🎷'],
                            ['name' => 'Movies', 'color' => '#B5EAD7', 'icon' => '🎬'],
                            ['name' => 'Shorts', 'color' => '#C7CEEA', 'icon' => '📹'],
                            ['name' => 'Docs', 'color' => '#F3E5F5', 'icon' => '🦁'],
                            ['name' => 'Indie', 'color' => '#E0BBE4', 'icon' => '🎹'],
                        ];
                    @endphp

                    <div class="card-carousel">
                        @foreach ($categories as $cat)
                            <a href="#" class="category-link">
                                <article class="mini-card">
                                    <div class="mini-card-bg" style="background-color: {{ $cat['color'] }};">
                                        <div class="mini-card-icon">{{ $cat['icon'] }}</div>
                                    </div>
                                    <div class="mini-card-text">
                                        <h3 class="mini-card-title">{{ $cat['name'] }}</h3>
                                        <p class="mini-card-desc">Explore</p>
                                    </div>
                                </article>
                            </a>
                        @endforeach
                    </div>
                </section>

                <section class="section section--avatars">
                    <div class="section-header">
                        <h2 class="section-title">Contributors</h2>
                        <button class="icon-button icon-button-small">
                            <span class="icon-button-circle"><span class="icon-button-icon">more...</span></span>
                        </button>
                    </div>
                    @php 
                        $contributors = ['Alice', 'Bob', 'Charlie', 'Diana', 'Eve', 'Frank']; 
                    @endphp
                    <div class="avatar-row">
                        @foreach ($contributors as $contributor)
                            <div class="avatar-card">
                                <div class="section--avatars avatar-circle">
                                    <span class="section--avatars avatar-placeholder"></span>
                                </div>
                                <span class="section--avatars avatar-name">{{ $contributor }}</span>
                            </div>
                        @endforeach
                    </div>
                </section>

            </main>
        </div>
    </div>

    <div id="musicPlayerBar" class="music-player-bar">
        <audio id="audioElement" src=""></audio>
        <div class="player-metadata">
            <img id="playerArt" class="player-art" src="" alt="Album Art">
            <div class="player-info">
                <h4 id="playerTitle">Select a Song</h4>
                <p id="playerArtist">---</p>
            </div>
        </div>
        <div class="player-controls">
            <div class="control-buttons">
                <button id="prevBtn" title="Previous">⏮️</button>
                <button id="playPauseBtn" class="play-pause-btn" title="Play">▶️</button>
                <button id="nextBtn" title="Next">⏭️</button>
            </div>
            <div class="player-time-bar">
                <span id="currentTime">0:00</span>
                <div class="player-progress" id="progressBar">
                    <div class="player-progress-fill" id="progressFill"></div>
                </div>
                <span id="duration">0:00</span>
            </div>
        </div>
        <div class="player-volume">
            <span style="font-size: 1.5em;">🔊</span>
            <input type="range" id="volumeSlider" min="0" max="1" step="0.01" value="1">
            <button id="minimizePlayerBtn" title="Minimize" style="background:none; border:none; color:#FEF7FF; padding: 10px; cursor: pointer; margin-left: 15px;">🔽</button>
        </div>
    </div>
    
    <button id="maximizePlayerBtn" style="display:none;" title="Show Music Player">🎶 Show Player</button>

    <script>
        const audio = document.getElementById('audioElement');
        const playerBar = document.getElementById('musicPlayerBar');
        const playPauseBtn = document.getElementById('playPauseBtn');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const minimizePlayerBtn = document.getElementById('minimizePlayerBtn');
        const maximizePlayerBtn = document.getElementById('maximizePlayerBtn');
        const playerTitle = document.getElementById('playerTitle');
        const playerArtist = document.getElementById('playerArtist');
        const playerArt = document.getElementById('playerArt');
        const currentTimeEl = document.getElementById('currentTime');
        const durationEl = document.getElementById('duration');
        const progressBar = document.getElementById('progressBar');
        const progressFill = document.getElementById('progressFill');
        const volumeSlider = document.getElementById('volumeSlider');
        let currentTrackIndex = -1;

        const body = document.body;
        const featuredMusicSection = document.getElementById('featured-music-section');
        const expandMusicBtn = document.getElementById('expand-music-btn');
        const videoSection = document.getElementById('featured-videos-section');
        const expandVideosBtn = document.getElementById('expand-videos-btn');
        const videoContainer = document.getElementById('video-container');

        // Added Navbar Toggle Logic
        const navbar = document.querySelector('.navbar');
        const toggleBtn = document.querySelector('.icon-btn1');
        if (toggleBtn) {
            toggleBtn.addEventListener('click', () => {
                navbar.classList.toggle('expanded');
            });
        }

        function formatTime(seconds) {
            if (isNaN(seconds) || seconds < 0) return "0:00";
            const min = Math.floor(seconds / 60);
            const sec = Math.floor(seconds % 60);
            return `${min}:${sec.toString().padStart(2, '0')}`;
        }

        function togglePlayPause() {
            if (audio.src === "" && fullPlaylist.length > 0) {
                loadTrack(0);
            } else if (audio.src === "" && fullPlaylist.length === 0) {
                return;
            }
            if (audio.paused) {
                audio.play();
                playPauseBtn.innerHTML = '⏸️';
            } else {
                audio.pause();
                playPauseBtn.innerHTML = '▶️';
            }
        }
        
        function loadTrack(index) {
            if (fullPlaylist.length === 0) return;
            currentTrackIndex = (index % fullPlaylist.length + fullPlaylist.length) % fullPlaylist.length;
            const track = fullPlaylist[currentTrackIndex];
            playerTitle.textContent = track.title;
            playerArtist.textContent = track.artist;
            playerArt.src = track.art || 'https://placehold.co/64x64/1D1B20/FEF7FF?text=M';
            playerBar.classList.add('active'); 
            maximizePlayerBtn.style.display = 'none';
            audio.src = track.file;
            audio.load();
            audio.currentTime = 0;
            audio.play();
            playPauseBtn.innerHTML = '⏸️';
        }
        
        function playNextRandom() {
            if (fullPlaylist.length === 0) return;
            if (fullPlaylist.length === 1) { audio.currentTime = 0; audio.play(); return; }
            let randomIndex;
            do { randomIndex = Math.floor(Math.random() * fullPlaylist.length); } while (randomIndex === currentTrackIndex);
            loadTrack(randomIndex);
        }
        
        function playPrev() {
            if (currentTrackIndex === -1) { loadTrack(fullPlaylist.length - 1); return; }
            loadTrack(currentTrackIndex - 1);
        }
        
        window.playMusicFromCard = function(card) {
            const index = parseInt(card.getAttribute('data-index'));
            loadTrack(index);
        }

        function setExpandIconState(buttonId, isExpanded) {
            const button = document.getElementById(buttonId);
            if (!button) return;
            const iconElement = button.querySelector('.icon-button-icon');
            if (!iconElement) return;
            iconElement.innerText = isExpanded ? "Close" : "more...";
        }

        function toggleFullscreenVideos() {
            const isExpanded = !body.classList.contains('video-grid-expanded');
            body.classList.toggle('fullscreen-active', isExpanded);
            body.classList.toggle('video-grid-expanded', isExpanded);
            videoSection.classList.toggle('fullscreen-target', isExpanded);
            setExpandIconState('expand-videos-btn', isExpanded);
            if (videoContainer) updateScrollButtonsVisibility();
            if (isExpanded) {
                body.classList.remove('music-fullscreen');
                featuredMusicSection.classList.remove('fullscreen-target');
                setExpandIconState('expand-music-btn', false);
            }
        }

        function toggleFullscreenMusic() {
            const isExpanded = !body.classList.contains('music-fullscreen');
            body.classList.toggle('fullscreen-active', isExpanded);
            body.classList.toggle('music-fullscreen', isExpanded);
            featuredMusicSection.classList.toggle('fullscreen-target', isExpanded);
            setExpandIconState('expand-music-btn', isExpanded);
            if (isExpanded) {
                body.classList.remove('video-grid-expanded');
                videoSection.classList.remove('fullscreen-target');
                setExpandIconState('expand-videos-btn', false);
            }
        }

        (function() {
            playPauseBtn.addEventListener('click', togglePlayPause);
            prevBtn.addEventListener('click', playPrev);
            nextBtn.addEventListener('click', playNextRandom);
            audio.addEventListener('loadedmetadata', () => {
                durationEl.textContent = formatTime(audio.duration);
                volumeSlider.value = audio.volume;
            });
            audio.addEventListener('timeupdate', () => {
                const current = audio.currentTime;
                currentTimeEl.textContent = formatTime(current);
                if (audio.duration) { progressFill.style.width = `${(current / audio.duration) * 100}%`; }
            });
            audio.addEventListener('ended', playNextRandom);
            volumeSlider.addEventListener('input', (e) => { audio.volume = e.target.value; });
            progressBar.addEventListener('click', (e) => {
                const rect = progressBar.getBoundingClientRect();
                if (audio.duration) {
                    const percent = (e.clientX - rect.left) / rect.width;
                    audio.currentTime = percent * audio.duration;
                }
            });
            minimizePlayerBtn.addEventListener('click', () => {
                playerBar.classList.remove('active');
                maximizePlayerBtn.style.display = 'block';
            });
            maximizePlayerBtn.addEventListener('click', () => {
                if (currentTrackIndex !== -1) {
                    playerBar.classList.add('active');
                    maximizePlayerBtn.style.display = 'none';
                }
            });
            if (expandVideosBtn) { expandVideosBtn.addEventListener('click', toggleFullscreenVideos); }
            if (expandMusicBtn) { expandMusicBtn.addEventListener('click', toggleFullscreenMusic); }

            const leftScrollBtn = document.getElementById('left-scroll-btn');
            const rightScrollBtn = document.getElementById('right-scroll-btn');
            if (videoContainer && leftScrollBtn && rightScrollBtn) {
                window.updateScrollButtonsVisibility = function() {
                    if (body.classList.contains('video-grid-expanded')) { 
                        leftScrollBtn.style.opacity = 0; rightScrollBtn.style.opacity = 0; return;
                    }
                    const maxScroll = videoContainer.scrollWidth - videoContainer.clientWidth;
                    leftScrollBtn.style.opacity = videoContainer.scrollLeft <= 5 ? 0 : 1;
                    rightScrollBtn.style.opacity = videoContainer.scrollLeft >= maxScroll - 5 ? 0 : 1;
                };
                leftScrollBtn.addEventListener('click', () => { videoContainer.scrollBy({ left: -304, behavior: 'smooth' }); });
                rightScrollBtn.addEventListener('click', () => { videoContainer.scrollBy({ left: 304, behavior: 'smooth' }); });
                videoContainer.addEventListener('scroll', updateScrollButtonsVisibility);
                setTimeout(updateScrollButtonsVisibility, 100);
            }
        })();
    </script>
</body>
</html>