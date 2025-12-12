<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Notification</title>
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
            margin-top: 6px;
        }

        .icon-btn,
        .icon-btn1 {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: #2a2727;
            display: flex;
            align-items: center;
            justify-content: center;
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

        /* Main notifications section */
        .main {
            margin-left: 80px;
            padding: 20px;
        }

        .notification-item {
            background: var(--card);
            border: 1px solid var(--glass-border);
            border-radius: 10px;
            padding: 15px 20px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: background 0.2s;
        }

        .notification-item:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .notification-content p:first-child {
            color: var(--white);
            font-weight: 500;
        }

        .notification-content p:last-child {
            color: var(--muted);
            font-size: 13px;
            margin-top: 5px;
        }

        .empty-state {
            color: var(--muted);
            text-align: center;
            margin-top: 50px;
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

    <div class="main">
        <h2>Notifications</h2>

        <div class="notification-item">
            <div class="notification-content">
                <p>New video uploaded: "Learn CSS in 10 minutes"</p>
                <p>5 minutes ago</p>
            </div>
            <button class="close-btn">×</button>
        </div>

        <div class="notification-item">
            <div class="notification-content">
                <p>Your comment got a like</p>
                <p>30 minutes ago</p>
            </div>
            <button class="close-btn">×</button>
        </div>

        <div class="notification-item">
            <div class="notification-content">
                <p>New subscriber: John Doe</p>
                <p>1 hour ago</p>
            </div>
            <button class="close-btn">×</button>
        </div>

        <div class="empty-state">No more notifications</div>
    </div>
</body>

</html>
