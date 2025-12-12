<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Settings</title>
    <style>
        :root {
            --bg: #3b3636;
            --panel: #2f2a2a;
            --muted: #bfb1b1;
            --accent: #d86b6b;
            --glass-border: rgba(216, 107, 107, 0.35);
            --white: #ffffff;
            --soft: #efe9e9;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Inter, system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--soft);
        }

        /* [KEEPING YOUR EXISTING CSS STYLES HERE FOR BREVITY - THEY ARE FINE] */
        h1, h2, h3, h4, h5, h6 { margin: 0; font-weight: 600; color: var(--white); }
        .header { padding: 10px 20px; display: flex; align-items: center; justify-content: space-between; }
        .header-title { font-size: 32px; font-weight: bold; color: white; cursor: pointer; text-decoration: none; margin-left: 60px; }
        .navbar { position: fixed; left: 0; top: 0; bottom: 0; width: 64px; background: #1e1b1b; display: flex; flex-direction: column; align-items: center; padding: 18px 8px; gap: 12px; border-right: 1px solid rgba(255, 255, 255, 0.03); }
        .brand { writing-mode: vertical-rl; transform: rotate(180deg); font-weight: 700; color: var(--soft); font-size: 14px; margin-top: 6px }
        .icon-btn { width: 40px; height: 40px; border-radius: 10px; background: #2a2727; display: flex; align-items: center; justify-content: center; cursor: pointer; }
        .close-btn { background-color: rgb(36, 36, 36); border: none; color: white; font-size: 15px; cursor: pointer; width: 35px; height: 35px; border-radius: 50%; }
        .close-btn:hover { background-color: red; }
        .settings-wrapper { padding: 20px 20px 50px 100px; }
        .settings-panel { background: var(--panel); border: 1px solid var(--glass-border); border-radius: 12px; padding: 20px; margin-bottom: 20px; }
        .settings-title { font-size: 20px; margin-bottom: 15px; }
        .row { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; flex-wrap: wrap; border-bottom: 1px solid rgba(255, 255, 255, 0.08); }
        .row:last-child { border-bottom: none; }
        .label { font-size: 14px; color: var(--muted); }
        .action-btn { background: var(--accent); color: white; padding: 6px 14px; border: none; border-radius: 6px; cursor: pointer; transition: 0.15s; }
        .action-btn:hover { background: #c25f5f; }
        .action-btn.delete { background: #c03939; }
        .action-btn.delete:hover { background: #a83232; }
        select.dropdown { background: #252121; color: white; border-radius: 6px; padding: 6px 10px; border: 1px solid rgba(255, 255, 255, 0.12); }
        input { margin-top: 10px; }
        input.modal-input { background: #252121; color: white; border: none; border-radius: 6px; padding: 8px; width: 100%; }
        .modal-bg { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.65); display: none; align-items: center; justify-content: center; z-index: 999; }
        .modal { background: var(--panel); padding: 25px; width: 340px; border-radius: 14px; border: 1px solid var(--glass-border); }
        .modal-actions { display: flex; justify-content: flex-end; margin-top: 18px; gap: 10px; }
        .modal-btn { padding: 6px 14px; border: none; border-radius: 6px; cursor: pointer; background: #454040; color: white; transition: 0.15s; }
        .modal-btn:hover { background: #5a5454; }
        .modal-btn.confirm { background: var(--accent); }
        .modal-btn.confirm:hover { background: #c25f5f; }
        .switch { position: relative; display: inline-block; width: 44px; height: 22px; }
        .switch input { opacity: 0; width: 0; height: 0; }
        .slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background: #555; transition: .4s; border-radius: 34px; }
        .slider:before { position: absolute; content: ""; height: 16px; width: 16px; left: 3px; bottom: 3px; background: white; transition: .4s; border-radius: 50%; }
        input:checked+.slider { background: var(--accent); }
        input:checked+.slider:before { transform: translateX(22px); }
        
        /* Alerts */
        .alert { padding: 10px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; }
        .alert-success { background: rgba(46, 204, 113, 0.2); color: #2ecc71; border: 1px solid #2ecc71; }
        .alert-error { background: rgba(231, 76, 60, 0.2); color: #e74c3c; border: 1px solid #e74c3c; }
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

    <div class="settings-wrapper">

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="settings-panel">
            <h2 class="settings-title">Account & Profile</h2>
            <div class="row">
                <div class="label">Username: <span style="color:white">{{ $user->name }}</span></div>
                <button class="action-btn" onclick="openModal('usernameModal')">Edit</button>
            </div>
            <div class="row">
                <div class="label">Email: <span style="color:white">{{ $user->email }}</span></div>
                <button class="action-btn" onclick="openModal('emailModal')">Edit</button>
            </div>
            <div class="row">
                <div class="label">Password</div>
                <button class="action-btn" onclick="openModal('passwordModal')">Edit</button>
            </div>
        </div>

        <div class="settings-panel">
            <h2 class="settings-title">Playback & Video Settings</h2>
            <div class="row">
                <div class="label">Default video quality</div>
                <select class="dropdown" onchange="autoSave('video_quality', this.value)">
                    <option {{ $user->video_quality == 'Auto' ? 'selected' : '' }}>Auto</option>
                    <option {{ $user->video_quality == '480p' ? 'selected' : '' }}>480p</option>
                    <option {{ $user->video_quality == '720p' ? 'selected' : '' }}>720p</option>
                    <option {{ $user->video_quality == '1080p' ? 'selected' : '' }}>1080p</option>
                </select>
            </div>
            <div class="row">
                <div class="label">Autoplay next video</div>
                <label class="switch">
                    <input type="checkbox" {{ $user->autoplay_next ? 'checked' : '' }} onchange="autoSave('autoplay_next', this.checked ? 1 : 0)">
                    <span class="slider"></span>
                </label>
            </div>
            <div class="row">
                <div class="label">Playback speed default</div>
                <select class="dropdown" onchange="autoSave('playback_speed', this.value)">
                    <option {{ $user->playback_speed == '1x' ? 'selected' : '' }}>1x</option>
                    <option {{ $user->playback_speed == '1.25x' ? 'selected' : '' }}>1.25x</option>
                    <option {{ $user->playback_speed == '1.5x' ? 'selected' : '' }}>1.5x</option>
                </select>
            </div>
        </div>

        <div class="settings-panel">
            <h2 class="settings-title">Privacy & Safety</h2>
            <div class="row">
                <div class="label">Who can see your playlists</div>
                <select class="dropdown" onchange="autoSave('playlist_visibility', this.value)">
                    <option {{ $user->playlist_visibility == 'Public' ? 'selected' : '' }}>Public</option>
                    <option {{ $user->playlist_visibility == 'Unlisted' ? 'selected' : '' }}>Unlisted</option>
                    <option {{ $user->playlist_visibility == 'Private' ? 'selected' : '' }}>Private</option>
                </select>
            </div>
            <div class="row">
                <div class="label">Clear watch history</div>
                <button class="action-btn">Clear</button>
            </div>
        </div>

        <div class="settings-panel">
            <h2 class="settings-title">Content & Upload Settings</h2>
            <div class="row">
                <div class="label">Default video visibility</div>
                <select class="dropdown" onchange="autoSave('default_upload_visibility', this.value)">
                    <option {{ $user->default_upload_visibility == 'Public' ? 'selected' : '' }}>Public</option>
                    <option {{ $user->default_upload_visibility == 'Unlisted' ? 'selected' : '' }}>Unlisted</option>
                    <option {{ $user->default_upload_visibility == 'Private' ? 'selected' : '' }}>Private</option>
                </select>
            </div>
            <div class="row">
                <div class="label">Default tags</div>
                <input type="text" value="{{ $user->default_tags }}" placeholder="music, vlog, gaming" class="modal-input" 
                       style="width: 200px; margin-top:0" onblur="autoSave('default_tags', this.value)">
            </div>
        </div>

        <div class="settings-panel">
            <h2 class="settings-title">Appearance</h2>
            <div class="row">
                <div class="label">Theme</div>
                <select class="dropdown" onchange="autoSave('theme', this.value)">
                    <option {{ $user->theme == 'Light' ? 'selected' : '' }}>Light</option>
                    <option {{ $user->theme == 'Dark' ? 'selected' : '' }}>Dark</option>
                </select>
            </div>
            <div class="row">
                <div class="label">Language</div>
                <select class="dropdown" onchange="autoSave('language', this.value)">
                    <option {{ $user->language == 'English' ? 'selected' : '' }}>English</option>
                    <option {{ $user->language == 'Filipino' ? 'selected' : '' }}>Filipino</option>
                    <option {{ $user->language == 'Spanish' ? 'selected' : '' }}>Spanish</option>
                </select>
            </div>
        </div>

        <div class="settings-panel">
            <h2 class="settings-title">Advanced</h2>
            <div class="row">
                <div class="label">Delete account</div>
                <button class="action-btn delete" onclick="openModal('deleteAccountModal')">Delete</button>
            </div>
        </div>
    </div>

    <div id="usernameModal" class="modal-bg">
        <form class="modal" action="{{ route('settings.updateProfile') }}" method="POST">
            @csrf
            @method('PATCH')
            <h3>Change Username</h3>
            <input type="text" name="name" value="{{ $user->name }}" class="modal-input" required>
            <div class="modal-actions">
                <button type="button" class="modal-btn" onclick="closeModal('usernameModal')">Cancel</button>
                <button type="submit" class="modal-btn confirm">Save</button>
            </div>
        </form>
    </div>

    <div id="emailModal" class="modal-bg">
        <form class="modal" action="{{ route('settings.updateProfile') }}" method="POST">
            @csrf
            @method('PATCH')
            <h3>Change Email</h3>
            <input type="email" name="email" value="{{ $user->email }}" class="modal-input" required>
            <div class="modal-actions">
                <button type="button" class="modal-btn" onclick="closeModal('emailModal')">Cancel</button>
                <button type="submit" class="modal-btn confirm">Save</button>
            </div>
        </form>
    </div>

    <div id="passwordModal" class="modal-bg">
        <form class="modal" action="{{ route('settings.updatePassword') }}" method="POST">
            @csrf
            @method('PUT')
            <h3>Change Password</h3>
            <input type="password" name="current_password" placeholder="Current password" class="modal-input" required>
            <input type="password" name="password" placeholder="New password" class="modal-input" required>
            <input type="password" name="password_confirmation" placeholder="Confirm new password" class="modal-input" required>
            <div class="modal-actions">
                <button type="button" class="modal-btn" onclick="closeModal('passwordModal')">Cancel</button>
                <button type="submit" class="modal-btn confirm">Save</button>
            </div>
        </form>
    </div>

     <div id="deleteAccountModal" class="modal-bg">
        <form class="modal" action="{{ route('settings.destroy') }}" method="POST">
            @csrf
            @method('DELETE')
            <h3 style="color:#d86b6b">Delete Account?</h3>
            <p style="font-size:13px; color:#bfb1b1; margin-bottom:15px">Enter your password to confirm. This cannot be undone.</p>
            <input type="password" name="password" placeholder="Password" class="modal-input" required>
            <div class="modal-actions">
                <button type="button" class="modal-btn" onclick="closeModal('deleteAccountModal')">Cancel</button>
                <button type="submit" class="modal-btn confirm" style="background:#c03939">Delete Forever</button>
            </div>
        </form>
    </div>

    <script>
        function openModal(id) {
            document.getElementById(id).style.display = 'flex';
        }

        function closeModal(id) {
            document.getElementById(id).style.display = 'none';
        }

        document.querySelectorAll('.modal-bg').forEach(bg => {
            bg.addEventListener('click', e => {
                if (e.target === bg) bg.style.display = 'none';
            });
        });

        // AJAX Auto-Save Function
        function autoSave(key, value) {
            const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            fetch("{{ route('settings.updatePreferences') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": csrf
                },
                body: JSON.stringify({
                    [key]: value
                })
            })
            .then(response => {
                if(response.ok) {
                    console.log('Saved: ' + key);
                    // Optional: Show a small "Saved" toast notification here
                } else {
                    console.error('Save failed');
                    alert('Failed to save settings');
                }
            });
        }
    </script>
</body>

</html>