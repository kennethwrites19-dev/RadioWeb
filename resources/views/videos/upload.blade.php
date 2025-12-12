<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Upload - RadioWeb</title>

    <style>
        /* ======= Base Variables ======= */
        :root {
            --bg: #3b3636;
            --panel: #2f2a2a;
            --muted: #bfb1b1;
            --accent: #d86b6b;
            --card: rgba(255, 255, 255, 0.06);
            --glass-border: rgba(216, 107, 107, 0.35);
            --white: #ffffff;
            --soft: #efe9e9;
            --input-bg: rgba(0, 0, 0, 0.25);
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Inter, system-ui, -apple-system, 'Segoe UI', Roboto, Arial;
            background: var(--bg);
            color: var(--soft);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            margin: 0;
            font-weight: 600;
            color: var(--white);
        }

        /* ======= Navbar ======= */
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

        .avatar-circle {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #ECE6F0;
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .navbar.expanded .avatar-circle {
            transform: translateX(10px);
        }

        .avatar-name {
            opacity: 0;
            max-width: 0;
            overflow: hidden;
            transition: opacity 0.3s, max-width 0.3s;
            color: #FEF7FF;
            text-align: center;
        }

        .navbar.expanded .avatar-name {
            opacity: 1;
            max-width: 150px;
        }

        /* ======= Main Wrapper ======= */
        .home-wrapper {
            margin-left: 72px;
            width: calc(100% - 72px);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            background: #3C3838;
            padding: 40px;
        }

        .home-content {
            width: min(1000px, 100%);
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* ======= Upload Page ======= */
        .upload-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .page-title {
            font-size: 32px;
            color: #FEF7FF;
        }

        .close-btn {
            background: rgba(0, 0, 0, 0.3);
            border: none;
            color: var(--muted);
            font-size: 16px;
            cursor: pointer;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .close-btn:hover {
            background: #ff4d4d;
            color: white;
        }

        .tab-controls {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .tab-button {
            padding: 12px 24px;
            border: none;
            background: none;
            color: var(--muted);
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
            position: relative;
            transition: color 0.3s ease;
        }

        .tab-button::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--accent);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .tab-button:hover {
            color: #FEF7FF;
        }

        .tab-button.active {
            color: #FEF7FF;
        }

        .tab-button.active::after {
            transform: scaleX(1);
        }

        .upload-section {
            background: var(--card);
            padding: 40px;
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            animation: fadeIn 0.4s ease;
        }

        .hidden {
            display: none;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 16px;
            border-radius: 12px;
            border: 1px solid transparent;
            background: var(--input-bg);
            color: #FEF7FF;
            font-size: 15px;
            font-family: inherit;
            outline: none;
            transition: border 0.2s, background 0.2s;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        input[type="text"]:focus,
        textarea:focus {
            background: rgba(0, 0, 0, 0.4);
            border-color: var(--accent);
        }

        input::placeholder,
        textarea::placeholder {
            color: rgba(255, 255, 255, 0.3);
        }

        input[type="file"] {
            background: rgba(0, 0, 0, 0.2);
            padding: 12px;
            border-radius: 12px;
            color: var(--muted);
            cursor: pointer;
        }

        input[type="file"]::-webkit-file-upload-button {
            background: var(--panel);
            color: var(--white);
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            margin-right: 12px;
            cursor: pointer;
            transition: background 0.2s;
        }

        input[type="file"]::-webkit-file-upload-button:hover {
            background: var(--accent);
        }

        button[type="submit"] {
            margin-top: 10px;
            padding: 16px;
            border-radius: 12px;
            border: none;
            background: #EADDFF;
            color: #1d1d1e;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, background 0.2s;
        }

        button[type="submit"]:hover {
            background: #d0bcff;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .message-box {
            margin-bottom: 20px;
        }

        .success {
            background: rgba(75, 181, 67, 0.15);
            color: #4bb543;
            padding: 12px 16px;
            border-radius: 8px;
            border: 1px solid rgba(75, 181, 67, 0.3);
        }

        .error {
            background: rgba(255, 77, 77, 0.15);
            color: #ff4d4d;
            padding: 12px 16px;
            border-radius: 8px;
            border: 1px solid rgba(255, 77, 77, 0.3);
            list-style: none;
            margin: 0;
        }
    </style>
</head>

<body>

    <div class="navbar">
        <div class="icon-btn1">☰</div>
        <div class="icon-item">
            <button onclick="window.location.href='/videos/upload'" class="icon-btn active">✚<span
                    class="icon-label">Upload</span></button>
        </div>
        <div class="icon-item">
            <button onclick="window.location.href='/library'" class="icon-btn">♪<span
                    class="icon-label">Library</span></button>
        </div>
        <div class="icon-item">
            <button onclick="window.location.href='/videos'" class="icon-btn">▶<span
                    class="icon-label">More</span></button>
        </div>
        <div class="avatar-item">
            <div class="avatar-circle"></div>
            <span class="avatar-name">Trisha</span>
        </div>
        <div class="brand">RadioWeb</div>
    </div>

    <div class="home-wrapper">
        <main class="home-content">

            <div class="upload-header">
                <h1 class="page-title">Upload Media</h1>
                <button class="close-btn" onclick="window.location.href='{{ url('/home') }}'" title="Close">✕</button>
            </div>

            <div class="message-box">
                @if (session('success'))
                    <div class="success">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <ul class="error">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="tab-controls">
                <button class="tab-button active" onclick="openTab('video-upload', this)" data-tab="video-upload">Video
                    Upload</button>
                <button class="tab-button" onclick="openTab('music-upload', this)" data-tab="music-upload">Music
                    Upload</button>
            </div>

            <div id="video-upload" class="upload-section">
                <form action="{{ route('videos.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="text" name="title" placeholder="Video Title" required>
                    <textarea name="description" placeholder="What's this video about?"></textarea>
                    <div>
                        <input type="file" name="video" accept="video/*" required id="vid-file">
                        <label for="vid-file">Video File (MP4, MOV, etc.)</label>
                    </div>
                    <div>
                        <input type="file" name="thumbnail" accept="image/*" id="thumb-file">
                        <label for="thumb-file">Thumbnail Image (Optional)</label>
                    </div>
                    <button type="submit">Upload Video</button>
                </form>
            </div>

            <div id="music-upload" class="upload-section hidden">
                <form action="{{ route('music.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="text" name="song_title" placeholder="Song Title" required>
                    <input type="text" name="artist" placeholder="Artist Name (optional)">
                    <div>
                        <input type="file" name="music_file" accept="audio/*" required id="audio-file">
                        <label for="audio-file">Music File (MP3, WAV, etc.)</label>
                    </div>
                    <div>
                        <input type="file" name="album_art" accept="image/*" id="art-file">
                        <label for="art-file">Album Art (Optional)</label>
                    </div>
                    <button type="submit">Upload Music</button>
                </form>
            </div>

        </main>
    </div>

    <script>
        // Navbar toggle
        const navbar = document.querySelector('.navbar');
        const toggleBtn = document.querySelector('.icon-btn1');
        toggleBtn.addEventListener('click', () => {
            navbar.classList.toggle('expanded');
        });

        // Tabs
        function openTab(tabId, clickedButton) {
            const content = document.querySelectorAll('.upload-section');
            content.forEach(section => section.classList.add('hidden'));

            const buttons = document.querySelectorAll('.tab-button');
            buttons.forEach(button => button.classList.remove('active'));

            document.getElementById(tabId).classList.remove('hidden');
            clickedButton.classList.add('active');
        }

        document.addEventListener('DOMContentLoaded', () => {
            const errorsExist = document.querySelector('.error');
            if (errorsExist) {
                @if (old('song_title'))
                    const musicButton = document.querySelector('.tab-button[data-tab="music-upload"]');
                    openTab('music-upload', musicButton);
                @endif
            }
        });
    </script>
</body>

</html>
