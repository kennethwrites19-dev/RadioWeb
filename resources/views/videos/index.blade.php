<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Videos - RadioWeb</title>

    <style>
        /* ========== Base Variables (Consistent with Home) ========== */
        :root {
            --bg: #3b3636;
            --panel: #2f2a2a;
            --muted: #bfb1b1;
            --accent: #d86b6b;
            --card-bg: #1e1b1b;
            --white: #ffffff;
            --soft: #efe9e9;
            --input-bg: rgba(0, 0, 0, 0.25);
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 0;
            font-family: Inter, system-ui, -apple-system, 'Segoe UI', Roboto, Arial;
            background: var(--bg);
            color: var(--soft);
        }

        h1, h2, h3 { margin: 0; font-weight: 600; color: var(--white); }
        a { text-decoration: none; color: inherit; }

        /* ========== Sidebar (Standard) ========== */
        .navbar {
            position: fixed;
            top: 0; left: 0;
            width: 72px; height: 100vh;
            background: #121212;
            padding: 24px 0 56px;
            display: flex; flex-direction: column; align-items: center;
            gap: 30px; z-index: 40;
            border-right: 1px solid rgba(255, 255, 255, 0.03);
        }

        .brand {
            writing-mode: vertical-rl; transform: rotate(180deg);
            font-weight: 700; color: #F5EFF7; font-size: 14px;
            margin-top: 6px; letter-spacing: 0.12em;
        }

        .icon-btn {
            width: 56px; height: 36px;
            border-radius: 12px; border: none;
            background: rgba(0, 0, 0, 0.25);
            display: flex; align-items: center; justify-content: center;
            color: #EADDFF; font-size: 20px; cursor: pointer;
            transition: all 0.2s ease;
        }

        .icon-btn:hover { background: #EADDFF; color: #1d1d1e; transform: translateY(-1px); }
        .icon-btn.active { background: #EADDFF; color: #1d1d1e; }

        .icon-btn1 {
            width: 56px; height: 32px; border-radius: 16px; border: none;
            background: #2a2727; margin-bottom: 60px;
            color: #EADDFF; font-size: 18px; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
        }

        /* ========== Main Content Area ========== */
        .page-wrapper {
            margin-left: 72px;
            width: calc(100% - 72px);
            min-height: 100vh;
            background: #3C3838;
            padding: 40px;
            display: flex; justify-content: center;
        }

        .content-container {
            width: min(1400px, 100%);
            display: flex; flex-direction: column; gap: 30px;
        }

        /* ========== Header Section ========== */
        .header-section {
            display: flex; justify-content: space-between; align-items: flex-end;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .page-title { font-size: 32px; }
        .page-subtitle { color: var(--muted); font-size: 14px; margin-top: 5px; }

        .header-actions { display: flex; gap: 10px; }
        
        .action-btn {
            padding: 8px 16px;
            background: rgba(255,255,255,0.1);
            border-radius: 8px;
            color: var(--white);
            font-size: 14px;
            transition: background 0.2s;
        }
        .action-btn:hover { background: rgba(255,255,255,0.2); }

        /* ========== Success Message ========== */
        .success-banner {
            background: rgba(75, 181, 67, 0.1);
            border: 1px solid rgba(75, 181, 67, 0.4);
            color: #4bb543;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 10px;
        }

        /* ========== Video Grid Layout ========== */
        .video-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 24px;
            padding-bottom: 50px;
        }

        /* ========== Video Card Design ========== */
        .video-card {
            background: var(--card-bg);
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            display: flex; flex-direction: column;
            cursor: pointer;
            border: 1px solid transparent;
        }

        .video-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.3);
            border-color: rgba(255,255,255,0.1);
        }

        /* Thumbnail Container */
        .thumbnail-wrapper {
            position: relative;
            width: 100%;
            aspect-ratio: 16 / 9;
            background: #000;
            overflow: hidden;
        }

        .thumbnail-img {
            width: 100%; height: 100%;
            object-fit: cover;
            transition: opacity 0.3s;
        }
        
        /* Play Overlay on Hover */
        .play-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.3);
            display: flex; align-items: center; justify-content: center;
            opacity: 0;
            transition: opacity 0.2s;
        }

        .video-card:hover .play-overlay { opacity: 1; }
        
        .play-icon {
            font-size: 30px;
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(4px);
            width: 50px; height: 50px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white;
        }

        /* Card Content */
        .card-content { padding: 16px; flex: 1; display: flex; flex-direction: column; gap: 6px; }

        .video-title {
            font-size: 16px;
            line-height: 1.4;
            color: var(--white);
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .video-meta {
            font-size: 13px;
            color: var(--muted);
            margin-top: auto;
        }

        /* Handle missing thumbnails */
        .no-thumb {
            display: flex; align-items: center; justify-content: center;
            background: #2a2727; height: 100%; color: #555;
            font-size: 12px;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <div class="icon-btn1">☰</div>
        <div class="icon-btn"><button onclick="window.location.href='/videos/upload'" class="icon-btn">✚</button></div>
        <div class="icon-btn"><button onclick="window.location.href='/library'" class="icon-btn">♪</button></div>
        
        <div class="icon-btn active"><button onclick="window.location.href='/videos'" class="icon-btn active">▶</button></div>
        
        <div style="flex:1"></div>
        <div class="brand">RadioWeb</div>
    </div>

    <div class="page-wrapper">
        <div class="content-container">

            <div class="header-section">
                <div>
                    <h1 class="page-title">All Videos</h1>
                    <p class="page-subtitle">Browse the complete collection</p>
                </div>
                <div class="header-actions">
                     <a href="{{ url('/home') }}" class="action-btn">Back Home</a>
                     <a href="{{ url('/videos/upload') }}" class="action-btn" style="background: var(--accent);">Upload New</a>
                </div>
            </div>

            @if(session('success'))
                <div class="success-banner">
                    {{ session('success') }}
                </div>
            @endif

            <div class="video-grid">
                @forelse($videos as $video)
                    <a href="{{ route('videos.show', $video->id) }}">
                        <article class="video-card">
                            <div class="thumbnail-wrapper">
                                @if($video->thumbnail)
                                    <img src="{{ asset('storage/' . $video->thumbnail) }}" alt="{{ $video->title }}" class="thumbnail-img">
                                @else
                                    <div class="no-thumb">No Preview</div>
                                @endif
                                <div class="play-overlay">
                                    <span class="play-icon">▶</span>
                                </div>
                            </div>
                            
                            <div class="card-content">
                                <h3 class="video-title">{{ $video->title }}</h3>
                                <p class="video-meta">
                                    {{ Str::limit($video->description, 60) ?: 'No description' }}
                                </p>
                            </div>
                        </article>
                    </a>
                @empty
                    <div style="grid-column: 1/-1; text-align: center; padding: 50px; color: var(--muted);">
                        <h2>No videos found 🎥</h2>
                        <p>Go ahead and upload your first video!</p>
                    </div>
                @endforelse
            </div>

        </div>
    </div>

</body>
</html>