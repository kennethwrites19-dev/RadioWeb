<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Profile</title>
    <style>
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

        * {
            box-sizing: border-box
        }

        body {
            margin: 0;
            font-family: Inter, system-ui, -apple-system, 'Segoe UI', Roboto, Arial;
            background: var(--bg);
            color: var(--soft);
            height: auto;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        h1, h2, h3, h4, h5, h6 {
            margin: 0;
            font-weight: 600;
            color: var(--white)
        }

        p {
            margin: 0;
            line-height: 1.6;
        }

        .header {
            padding: 10px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .header-title {
            font-size: 32px;
            font-weight: bold;
            color: white;
            cursor: pointer;
            text-decoration: none;
            margin-left: 60px;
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

        /* navbar */
        .navbar {
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            width: 64px;
            background: #1e1b1b;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 18px 8px;
            gap: 12px;
            border-right: 1px solid rgba(255, 255, 255, 0.03);
        }

        .brand {
            writing-mode: vertical-rl;
            transform: rotate(180deg);
            font-weight: 700;
            color: var(--soft);
            font-size: 14px;
            margin-top: 6px
        }

        .icon-btn, .icon-btn1 {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: #2a2727;
            display: flex;
            align-items: center;
            justify-content: center
        }

        /* Main wrapper */
        .main {
            margin-left: 64px;
            padding: 28px 48px;
            max-width: 100%;
        }

        /* Topbar */
        .topbar {
            display: flex;
            align-items: flex-start;
            gap: 28px;
            margin-bottom: -50px;
        }

        /* Left profile column */
        .left-col {
            width: 48%;
            padding-right: 18px
        }

        .avatar-wrap {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 14px
        }

        .avatar {
            margin: auto;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            overflow: hidden;
            border: 8px solid rgba(255, 255, 255, 0.03);
            background: linear-gradient(180deg, #444 0, #333 100%);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.6)
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block
        }

        .name {
            text-align: center;
            font-size: 26px;
            font-weight: 700
        }

        .edit-icon {
            width: 36px;
            height: 36px;
            color: var(--white);
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.06);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: 10px;
            cursor: pointer;
            font-size: 18px;
            margin-top: 4px;
        }

        .edit-icon:hover {
            background: rgba(255, 255, 255, 0.1);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4);
        }

        /* Overlay modal */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, .6);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 999;
        }

        .modal {
            background: #2b2b2b;
            padding: 20px;
            border-radius: 12px;
            width: auto;
            color: #fff;
            max-width: 500px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.5);
        }

        .modal input {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            margin-bottom: 15px;
            border-radius: 6px;
            border: none;
        }

        .overlay-avatar {
            display: flex;
            margin-bottom: 15px;
            justify-content: center;
        }
        
        /* Smaller avatar for modal */
        .overlay-avatar .avatar {
            width: 150px;
            height: 150px;
        }

        /* Buttons */
        .save {
            background: #4caf50;
            border: none;
            padding: 8px 12px;
            color: white;
            border-radius: 6px;
            cursor: pointer;
        }

        .close {
            background: #ff5b5b;
            border: none;
            padding: 8px 12px;
            color: white;
            border-radius: 6px;
            cursor: pointer;
            margin-left: 5px;
        }

        /* Details card */
        .right-col {
            flex: 1;
            font-size: 20px;
        }

        .details-card {
            border-radius: 22px;
            height: 400px;
            padding: 28px;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.02), rgba(255, 255, 255, 0.01));
            border: 1px solid var(--glass-border);
            min-height: 220px;
            color: var(--soft);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.5);
        }

        .details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 100px;
            padding: 10px 20px;
        }

        .detail-col { text-align: center; }
        .detail-block { margin-bottom: 22px }
        .detail-label { font-size: 18px; margin-bottom: 12px; color: var(--muted); }
        .detail-value { font-size: 18px; font-weight: 500; }
        
        /* Favs & Video styles */
        .section { margin-top: 28px; width: 100%; margin-top: 40px; }
        .section h4 { margin: 0 0 12px 0; color: var(--soft); font-size: 14px }
        .favs { display: flex; gap: 12px; overflow-x: auto; padding-bottom: 8px; padding-top: 6px; width: 100%; }
        .fav-card { width: 200px; min-width: 110px; height: 185px; background: var(--card); border-radius: 10px; padding: 8px; border: 1px solid rgba(255, 255, 255, 0.04); text-align: center }
        .fav-thumb { height: 120px; border-radius: 6px; overflow: hidden; margin-bottom: 8px }
        .fav-thumb img { width: 100%; height: 100%; object-fit: cover }
        .fav-title { font-size: 14px; font-weight: 600; margin-bottom: 4px; text-align: left; margin-left: 4px; }
        .fav-sub { font-size: 11px; color: var(--muted); text-align: left; margin-left: 4px; }
        .videos { display: flex; gap: 18px; margin-top: 18px; width: 100%; }
        .video-card { height: 250px; width: 220px; flex: 1; border-radius: 12px; overflow: hidden; background: linear-gradient(180deg, rgba(255, 255, 255, 0.02), rgba(255, 255, 255, 0.01)); padding-bottom: 12px; border: 1px solid rgba(255, 255, 255, 0.03) }
        .video-thumb { height: 170px; background: #222 }
        .video-meta { padding: 10px }
        .video-title { font-weight: 700 }
        .video-sub { color: var(--muted); font-size: 13px }
        .muted { color: var(--muted) }

        /* Responsive */
        @media (max-width:1000px) {
            .topbar { flex-direction: column }
            .left-col { width: 100% }
            .right-col { width: 100% }
            .videos { flex-direction: column }
            .avatar { width: 160px; height: 160px }
        }
    </style>
</head>

<body>
    <div class="navbar">
        <div class="icon-btn">☰</div>
        <div class="icon-btn">✎</div>
        <div class="icon-btn">◉</div>
        <div class="icon-btn">♪</div>
        <div style="flex:1"></div>
        <div class="brand">RadioWeb</div>
    </div>
    <div class="header">
        <a href="{{ url('/home') }}" class="header-title">RadioWeb</a>
        <button class="close-btn" onclick="window.location.href='{{ url('/home') }}'">X</button>
    </div>

    <main class="main">
        <div class="topbar">
            <div class="left-col">
                <div style="display:flex;align-items:center;gap:18px">
                    <div style="flex:1">
                        <div class="name">{{ Auth::user()->name }}</div>
                    </div>
                </div>

                <div style="margin-top:18px" class="avatar-wrap">
                    <div class="avatar">
                        {{-- UPDATED: Use asset() wrapper and a fallback image --}}
                        <img src="{{ Auth::user()->avatar ? asset(Auth::user()->avatar) : 'https://via.placeholder.com/350' }}" alt="avatar" />
                    </div>
                </div>
            </div>

            <button class="edit-icon" id="edit-icon" title="Edit profile">✎</button>

            <div id="overlay" class="overlay">
                <div class="modal">
                    <h2>Edit Details</h2>
                    
                    {{-- FORM START: Added enctype for file upload --}}
                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="overlay-avatar">
                            <div class="avatar-wrap">
                                <div class="avatar">
                                    {{-- PREVIEW IMAGE: Added ID for JS --}}
                                    <img id="modal-avatar-preview" src="{{ Auth::user()->avatar ? asset(Auth::user()->avatar) : 'https://via.placeholder.com/150' }}" alt="avatar" />
                                </div>
                                {{-- FILE INPUT --}}
                                <label for="avatar_upload" style="margin-top:10px; cursor:pointer; color:#4caf50; font-size:14px; text-align:center; width:100%;">
                                    Click here to change photo
                                </label>
                                <input type="file" id="avatar_upload" name="avatar" accept="image/*" style="display:none" onchange="previewImage(event)">
                            </div>
                        </div>

                        <div>
                            <label for="name">Name</label>
                            <input type="text" id="name" name="name" 
                                   value="{{ old('name', Auth::user()->name) }}" required>
                            
                            <label for="course_year">Course & Year Level</label>
                            <input type="text" id="course_year" name="course_year"
                                   value="{{ old('course_year', Auth::user()->course_year) }}">
                            
                            <label for="favorites">Favorites</label>
                            <input type="text" id="favorites" name="favorites"
                                   value="{{ old('favorites', Auth::user()->favorites) }}">
                                   
                            <div style="display:flex; justify-content:flex-end; gap:10px;">
                                <button type="submit" class="save">Save</button>
                                <button type="button" id="closeBtn" class="close">Close</button>
                            </div>
                        </div>
                    </form>
                    {{-- FORM END --}}
                </div>
            </div>

            <div class="right-col">
                <div class="details-card">
                    <div style="text-align:center;color:var(--soft);font-weight:700;margin-bottom:8px">Bio and other details</div>
                    <div class="details-grid">

                        <div class="detail-col">
                            <div class="detail-block">
                                <div class="detail-label muted">My role</div>
                                <div class="detail-value">Admin User</div>
                            </div>

                            <div class="detail-block">
                                <div class="detail-label muted">Favorites</div>
                                <div class="detail-value">{{ Auth::user()->favorites ?? 'One Dance, Laravel' }}</div>
                            </div>

                            <div class="detail-block">
                                <div class="detail-label muted">Badges</div>
                                <div class="detail-value">
                                    Co-creator<br>
                                    Admin<br>
                                    IT student
                                </div>
                            </div>
                        </div>

                        <div class="detail-col">
                            <div class="detail-block">
                                <div class="detail-label muted">Course & Year Level</div>
                                <div class="detail-value">{{ Auth::user()->course_year ?? 'BS-IT 3rd year' }}</div>
                            </div>

                            <div class="detail-block">
                                <div class="detail-label muted">Availability</div>
                                <div class="detail-value">Online Now</div>
                            </div>

                            <div class="detail-block">
                                <div class="detail-label muted">My city or Region</div>
                                <div class="detail-value">Alfonso City</div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </main>

    <main class="main">
        <div class="section">
            <h2>Favorites</h2>
            <div class="favs">
                <div class="fav-card">
                    <div class="fav-thumb"><img src="https://images.unsplash.com/photo-1519681393784-d120267933ba?auto=format&fit=crop&w=400&q=60" /></div>
                    <div class="fav-title">Drake</div>
                    <div class="fav-sub muted">One Dance</div>
                </div>
                <div class="fav-card">
                    <div class="fav-thumb"><img src="https://images.unsplash.com/photo-1518779578993-ec3579fee39f?auto=format&fit=crop&w=400&q=60" /></div>
                    <div class="fav-title">Laravel</div>
                    <div class="fav-sub muted">Prog</div>
                </div>
                </div>
        </div>

        <div class="section">
            <h2>Uploaded Videos</h2>
            <div class="videos">
                <div class="video-card">
                    <div class="video-thumb" style="background-image:url('https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=1200&q=60');background-size:cover;background-position:center"></div>
                    <div class="video-meta">
                        <div class="video-title">CPU CHECK</div>
                        <div class="video-sub muted">No One Noticed</div>
                    </div>
                </div>
                </div>
        </div>
    </main>

    <script>
        const editBtn = document.getElementById('edit-icon');
        const overlay = document.getElementById('overlay');
        const closeBtn = document.getElementById('closeBtn');

        // Toggle Modal
        editBtn.onclick = () => { overlay.style.display = 'flex'; };
        closeBtn.onclick = () => { overlay.style.display = 'none'; };
        
        // Close on click outside
        overlay.onclick = (event) => {
            if (event.target === overlay) {
                overlay.style.display = 'none';
            }
        };
        
        // NEW: Preview Image Logic
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function(){
                const output = document.getElementById('modal-avatar-preview');
                output.src = reader.result;
            };
            if(event.target.files[0]) {
                reader.readAsDataURL(event.target.files[0]);
            }
        }

        @if (session('status') === 'profile-updated')
            console.log('Profile update confirmed!');
            // You can also use alert('Profile Updated Successfully');
        @endif
    </script>
</body>
</html>