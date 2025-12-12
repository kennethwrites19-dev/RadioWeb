<!DOCTYPE html>
<html>

<head>
    <title>{{ $video->title }}</title>

    <style>
        body {
            margin: 0;
            background: #121212;
            color: white;
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            height: 100vh;
        }

        .header {
            background: #1e1e1e;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2px solid #333;
        }

        .header-title {
            font-size: 18px;
            font-weight: bold;
            color: white;
            cursor: pointer;
            text-decoration: none;
        }

        .content {
            display: flex;
            flex: 1;
            overflow: hidden;
        }

        .close-btn {
            background-color: rgb(36, 36, 36);
            border: none;
            color: white;
            font-size: 15px;
            cursor: pointer;
            width: 35px;
            height: 35px;
            border-radius: 100%;
        }

        .close-btn:hover {
            background-color: red;
            color: white;
        }

        /* VIDEO AREA STYLES */

        .video-area {
            flex: 2;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        /* --- VIDEO & CUSTOM CONTROLS STYLES --- */
        #videoPlayer {
            width: 100%;
            max-width: 800px;
            border-radius: 10px;
        }

        .video-time-display {
            text-align: center;
            margin-top: 10px;
            font-size: 14px;
            color: #aaa;
        }

        /* -------------------------------------- */

        /* SIDEBAR STYLES (MODIFIED FOR TOGGLING) */
        .sidebar {
            flex: none;
            background: #1e1e1e;
            width: 300px;
            max-width: 400px;
            border-left: 2px solid #333;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            resize: horizontal;
            transition: width 0.3s ease, min-width 0.3s ease, padding 0.3s ease, border-left 0.3s ease;
        }

        /* CLASS TO HIDE THE SIDEBAR */
        .sidebar.hidden {
            min-width: 0;
            width: 0;
            padding: 0;
            border-left: none;
            overflow: hidden;
        }

        .sidebar-header {
            margin-top: 5px;
            margin-bottom: 5px;
            padding: 15px;
            font-size: 18px;
            font-weight: bold;
            border-bottom: 1px solid #333;
        }

        .comments-list {
            flex: 1;
            padding: 10px;
        }

        .comment-box {
            padding: 10px;
            border-bottom: 1px solid #333;
        }

        .comment-user {
            font-weight: bold;
            color: #90caf9;
        }

        .comment-text {
            margin-top: 5px;
        }

        .comment-form {
            padding: 15px;
            border-top: 1px solid #333;
            max-width: 250px;
        }

        input,
        textarea {
            width: 100%;
            padding: 8px;
            background: #2b2b2b;
            border: 1px solid #555;
            border-radius: 5px;
            margin-bottom: 8px;
            color: white;
        }

        button {
            width: 267px;
            background: #6a5acd;
            padding: 10px;
            border: none;
            color: white;
            cursor: pointer;
            border-radius: 5px;
        }

        /* --- PLAYER CONTROLS BAR STYLES --- */
        .player-controls {
            height: 70px;
            background: #1e1e1e;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 20px;
            flex-shrink: 0;
            border-top: 2px solid #333;
            position: relative;
        }


        .left-section {
            position: absolute;
            left: 20px;
            display: flex;
            align-items: center;
            max-width: 350px;
        }

        .video-title {
            display: flex;
            width: 300px;
            margin-left: 10px;
            flex-direction: column;
            overflow: hidden;
            white-space: nowrap;
        }

        .marquee-content {
            display: inline-block;
            white-space: nowrap;
            position: relative;
            animation: scroll-left 10s linear infinite;
            animation-play-state: paused;
        }

        .video-title:hover .marquee-content {
            animation-play-state: running;
        }

        @keyframes scroll-left {
            0% {
                transform: translateX(0%);
            }

            100% {
                transform: translateX(-200%);
            }
        }

        .middle-section {
            position: absolute;
            left: 50%;
            bottom: 50px;
            transform: translateX(-50%);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .right-section {
            position: absolute;
            right: 20px;
            display: flex;
            align-items: center;
        }



        .player-controls .left-section img {
            width: 50px;
            height: 50px;
            margin-right: 10px;
            border-radius: 5px;
        }

        .player-controls .left-section .title {
            font-size: 14px;
            font-weight: bold;
        }

        .player-controls .left-section .artist {
            font-size: 12px;
            color: #999;
        }

        /* KENTOT */
        .player-controls .middle-section button,
        .player-controls .right-section button {
            background: none;
            border: none;
            cursor: pointer;
            margin: 0 5px;
            width: auto;
            padding: 5px;
            font-size: 20px;
            color: white;
            transition: color 0.2s;
        }

        .player-controls.middle-section button:hover .player-controls.right-section button:hover {
            color: #90caf9;
        }

        /* Highlight the button when the comments are open */
        .player-controls .right-section button.active {
            color: #90caf9;
        }

        /* MODIFIED PROGRESS BAR HITBOX */
        .player-controls .progress-bar {
            background: #333;
            flex: 1;
            margin: auto;
            height: 5px;
            border-radius: 5px;
            width: 650px;
            cursor: pointer;
            padding-top: 5px;
            padding-bottom: 5px;
            margin-top: -5px;
            margin-bottom: -5px;
            position: absolute;
            bottom: 35px;
            left: 50%;
            transform: translateX(-50%);
            cursor: pointer;
        }

        .player-controls .progress-bar .progress {
            height: 100%;
            background: #6a5acd;
            border-radius: 5px;
            width: 0%;
            transition: none;
        }

        /* NEW: Scrubber Thumb Style */
        .scrub-thumb {
            position: absolute;
            top: 50%;
            /* Center vertically on the bar */
            left: 0;
            width: 12px;
            height: 12px;
            background: #6a5acd;
            /* Visible thumb */
            border-radius: 50%;
            transform: translate(-50%, -50%);
            /* Centers the thumb horizontally and vertically */
            z-index: 11;
            /* Ensure it is above the bar */
            pointer-events: none;
            /* Crucial: Allows the click event to register on the container, not the thumb */
            display: block;
            /* Always visible */
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
            /* Nice visual polish */
        }

        /* --- VOLUME CONTROL STYLES --- */
        .volume-control-group {
            position: relative;
            display: flex;
            align-items: center;
        }

        .volume-slider-container {
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%) rotate(-90deg);

            visibility: hidden;
            opacity: 0;

            background: #333;
            padding: 10px 5px;
            border-radius: 8px;
            margin-bottom: 20px;
            transition: visibility 0.2s, opacity 0.2s;
            z-index: 10;
        }

        .volume-slider-container.visible {
            visibility: visible;
            opacity: 1;
        }

        #volumeSlider {
            -webkit-appearance: none;
            width: 100px;
            height: 6px;
            border-radius: 50px;
            background: transparent;
            outline: none;
            cursor: pointer;
        }

        /* Filled track (WebKit) */
        #volumeSlider::-webkit-slider-runnable-track {
            height: 6px;
            border-radius: 50px;
            background: linear-gradient(to right,
                    #b24fe0 var(--value),
                    #ddd var(--value));
        }

        /* Thumb */
        #volumeSlider::-webkit-slider-thumb {
            -webkit-appearance: none;
            height: 16px;
            width: 16px;
            border-radius: 50%;
            background: #b24fe0;
            cursor: pointer;
            margin-top: -5px;
        }


        /* -------------------------------------- */

        /* Fullscreen styles */
        :fullscreen {
            background-color: black;
        }

        :fullscreen .video-area {
            width: 100vw;
            height: 100vh;
            max-width: none;
            padding: 0;
            margin: 0;
            justify-content: center;
            align-items: center;
            display: flex;
            flex-direction: column;
        }

        :fullscreen #videoPlayer {
            width: 100%;
            height: 100%;
            max-width: none;
            border-radius: 0;
            object-fit: contain;
        }
    </style>

</head>

<body>

    <div class="header">
        <a href="{{ url('/home') }}" class="header-title">RadioWeb</a>
        <button class="close-btn" onclick="window.location.href='{{ url('/home') }}'">X</button>
    </div>

    <div class="content">
        <div class="video-area">

            {{-- The Video Player: Added preload="auto" for faster metadata loading --}}
            <video id="videoPlayer" preload="auto">
                <source src="{{ asset('storage/' . $video->file_path) }}" type="video/mp4">
            </video>

            <p>{{ $video->description }}</p>
        </div>

        {{-- SIDEBAR: Starts hidden by default with the 'hidden' class and ID --}}
        <div id="commentsSidebar" class="sidebar hidden">
            <div class="sidebar-header">Comments</div>

            <div class="comments-list">
                @foreach ($comments as $c)
                    <div class="comment-box">
                        <div class="comment-user">{{ $c->username }}</div>
                        <div class="comment-text">{{ $c->comment }}</div>
                    </div>
                @endforeach
            </div>

            <div class="comment-form">
                <form method="POST" action="{{ route('videos.comment', $video->id) }}">
                    @csrf
                    <input type="text" name="username" placeholder="Your name..." required>
                    <textarea name="comment" rows="3" placeholder="Write a comment..." required></textarea>
                    <button type="submit">Post Comment</button>
                </form>
            </div>
        </div>
    </div>

    {{-- The Custom Player Controls Bar --}}
    <div class="player-controls">
        <div class="left-section">
            <img src="{{ asset('images/thumbnail.jpg') }}" alt="Thumbnail">
            <div class="video-title">
                <div class="marquee-content">
                    <div class="title">{{ $video->title }}</div>
                </div>
                <div class="artist">{{ $video->artist }}</div>
            </div>
        </div>

        {{-- Progress Bar (Seekable) --}}
        <div id="progressBarContainer" class="progress-bar">
            {{-- Time Display for Custom Controller --}}
            <div id="progressBarFill" class="progress"></div>
            {{-- ADDED: Scrubber Thumb for smooth visual drag --}}
            <div id="scrubThumb" class="scrub-thumb"></div>
            <div class="video-time-display">
                <span id="currentTime">0:00</span> / <span id="durationTime">0:00</span>
            </div>
        </div>

        <div class="middle-section">
            {{-- Playback Control Buttons --}}
            <button id="shuffleBtn" title="Shuffle">&#x1F500;</button>
            <button id="prevBtn" title="Previous">&#x23EE;</button> {{-- The Play/Pause Button --}}
            <button id="playPauseBtn" title="Play/Pause">&#x23EF;</button>
            <button id="nextBtn" title="Next">&#x23ED;</button>
            <button id="repeatBtn" title="Repeat">&#x1F501;</button> {{-- Comment Button with ID (Will toggle the sidebar) --}}
        </div>
        <div class="right-section">
            <button id="toggleCommentsBtn" title="Comments">&#x1F4AC;</button>

            {{-- Volume Control Group --}}
            <div class="volume-control-group">
                <button id="volumeBtn" title="Volume">&#x1F50A;</button>

                <div id="volumeSliderContainer" class="volume-slider-container">
                    {{-- Range input for volume (0.0 to 1.0) --}}
                    <input type="range" id="volumeSlider" min="0" max="1" step="0.01" value="1">
                </div>
            </div>
            <button id="fullscreenBtn" title="Fullscreen">⛶</button>
        </div>
    </div>


    <script>
        // 1. Get references to the HTML elements
        const video = document.getElementById('videoPlayer');
        const playPauseBtn = document.getElementById('playPauseBtn');
        const progressBarContainer = document.getElementById('progressBarContainer');
        const progressBarFill = document.getElementById('progressBarFill');
        const currentTimeDisplay = document.getElementById('currentTime');
        const durationTimeDisplay = document.getElementById('durationTime');
        const fullscreenBtn = document.getElementById('fullscreenBtn');
        const videoArea = document.querySelector('.video-area'); // Target for fullscreen
        const volumeBtn = document.getElementById('volumeBtn');
        const volumeSlider = document.getElementById('volumeSlider');
        const volumeSliderContainer = document.getElementById('volumeSliderContainer');
        const commentsSidebar = document.getElementById('commentsSidebar');
        const toggleCommentsBtn = document.getElementById('toggleCommentsBtn');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const scrubThumb = document.getElementById('scrubThumb'); // Get the thumb element

        // --- NEW STATE VARIABLES ---
        let isScrubbing = false;
        let wasPlaying = false; // Tracks if the video was playing when scrubbing started
        let isVideoReady = false; // Tracks if duration metadata is available
        let lastScrubbedTime = 0; // CRITICAL: Remembers the last intended seek position

        // Helper function to format time (seconds to M:SS)
        function formatTime(seconds) {
            if (isNaN(seconds)) return '0:00';
            const minutes = Math.floor(seconds / 60);
            const remainingSeconds = Math.floor(seconds % 60).toString().padStart(2, '0');
            return `${minutes}:${remainingSeconds}`;
        }

        // --- Time Initialization and Updates ---
        video.addEventListener('loadedmetadata', () => {
            durationTimeDisplay.textContent = formatTime(video.duration);
            video.volume = volumeSlider.value;
            const progressWidth = progressBarContainer.clientWidth;
            scrubThumb.style.left = `${0}px`;
            isVideoReady = true; // Video is ready to be accurately sought
        });

        video.addEventListener('timeupdate', () => {
            currentTimeDisplay.textContent = formatTime(video.currentTime);

            // Only update progress and thumb if user is NOT dragging
            if (!isScrubbing) {
                const progress = (video.currentTime / video.duration);
                const progressWidth = progressBarContainer.clientWidth;
                progressBarFill.style.width = `${progress * 100}%`;
                scrubThumb.style.left = `${progress * progressWidth}px`;

                // 🔥 CRITICAL: Always update lastScrubbedTime during normal play
                lastScrubbedTime = video.currentTime;
            }
        });

        video.addEventListener('ended', () => {
            playPauseBtn.innerHTML = '&#x23EF;';
            video.currentTime = 0;
        });


        // --- Play/Pause Logic (MODIFIED: Checks and restores position) ---
        playPauseBtn.addEventListener('click', () => {
            if (!isVideoReady) return;

            if (video.paused || video.ended) {
                // 🔥 CRITICAL FIX: If the video is paused at 0:00 AND we remember a scrubbed time, restore it.
                if (video.currentTime === 0 && lastScrubbedTime > 0) {
                    video.currentTime = lastScrubbedTime;
                }

                video.play();
                playPauseBtn.innerHTML = '&#x23F8;';
            } else {
                video.pause();
                playPauseBtn.innerHTML = '&#x23EF;';
            }
        });


        // --- Seek/Scrub Logic (Robust Click and Drag) ---

        // Helper function to update the video time and thumb position
        function scrubUpdate(e) {
            // Safety check to ensure duration is loaded before calculating time
            if (!video.duration || video.duration === 0) {
                return;
            }

            const rect = progressBarContainer.getBoundingClientRect();
            const width = rect.width;

            let clickX = e.clientX - rect.left;
            clickX = Math.max(0, Math.min(width, clickX));

            const normalizedPosition = clickX / width;

            const timeToSeek = normalizedPosition * video.duration;

            // Update both the video time and the memory of the last scrubbed time
            video.currentTime = timeToSeek;
            lastScrubbedTime = timeToSeek; // Store the intended time

            // Visually move the progress fill and the thumb IMMEDIATELY
            progressBarFill.style.width = `${normalizedPosition * 100}%`;
            scrubThumb.style.left = `${clickX}px`;
        }

        // 1. Handle simple click/mousedown start
        progressBarContainer.addEventListener('mousedown', (e) => {
            e.preventDefault(); // FIX: Stops default browser drag behavior

            if (e.button !== 0 || !isVideoReady) return;

            isScrubbing = true;

            // Check and save the current playing state
            wasPlaying = !video.paused;

            // Pause video for smooth scrubbing
            video.pause();

            scrubUpdate(e); // Initial jump to the click position
        });

        // 2. Handle dragging/scrubbing (mouse move attached to the whole document)
        document.addEventListener('mousemove', (e) => {
            if (!isScrubbing) return;
            scrubUpdate(e);
        });

        // 3. Handle drag release (mouseup attached to the whole document)
        document.addEventListener('mouseup', () => {
            if (isScrubbing) {
                isScrubbing = false;

                // Resume playing only if it was playing before the scrub.
                if (wasPlaying) {
                    video.play();
                    playPauseBtn.innerHTML = '&#x23F8;';
                } else {
                    video.pause(); // Ensure it stays paused at the new location
                    playPauseBtn.innerHTML = '&#x23EF;';
                }
            }
        });


        // --- Fullscreen Logic ---
        fullscreenBtn.addEventListener('click', () => {
            if (document.fullscreenElement) {
                document.exitFullscreen();
            } else if (videoArea.requestFullscreen) {
                videoArea.requestFullscreen();
            } else if (videoArea.webkitRequestFullscreen) {
                videoArea.webkitRequestFullscreen();
            } else if (videoArea.msRequestFullscreen) {
                videoArea.msRequestFullscreen();
            }
        });


        // --- Volume Control Logic ---
        volumeBtn.addEventListener('click', (event) => {
            event.stopPropagation();
            volumeSliderContainer.classList.toggle('visible');
        });

        const slider = document.getElementById("volumeSlider");

        function updateSliderFill() {
            const value = slider.value * 100 + "%";
            slider.style.setProperty("--value", value);
        }

        slider.addEventListener("input", updateSliderFill);
        updateSliderFill();


        volumeSlider.addEventListener('input', () => {
            video.volume = volumeSlider.value;

            if (video.volume == 0) {
                volumeBtn.innerHTML = '&#x1F507;';
            } else if (video.volume < 0.5) {
                volumeBtn.innerHTML = '&#x1F508;';
            } else {
                volumeBtn.innerHTML = '&#x1F50A;';
            }
        });

        document.addEventListener('click', (e) => {
            if (!volumeBtn.contains(e.target) && !volumeSliderContainer.contains(e.target)) {
                volumeSliderContainer.classList.remove('visible');
            }
        });


        // --- Toggle Comments Sidebar Logic ---
        toggleCommentsBtn.addEventListener('click', () => {
            commentsSidebar.classList.toggle('hidden');
            toggleCommentsBtn.classList.toggle('active');
        });


        // --- Skip Forward/Backward Logic ---
        const skipTime = 10;

        // Skip backward (Previous button)
        prevBtn.addEventListener('click', () => {
            video.currentTime = Math.max(0, video.currentTime - skipTime);
        });

        // Skip forward (Next button)
        nextBtn.addEventListener('click', () => {
            video.currentTime = Math.min(video.duration, video.currentTime + skipTime);
        });
    </script>

</body>

</html>
