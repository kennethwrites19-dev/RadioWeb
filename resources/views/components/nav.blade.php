<html>
<title>

</title>
<style>
    .sidebar {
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

    .icon-btn {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: #2a2727;
        display: flex;
        align-items: center;
        justify-content: center
    }
</style>

<body>
    <div class="sidebar">
        <div class="icon-btn">☰</div>
        <div class="icon-btn">✎</div>
        <div class="icon-btn">◉</div>
        <div class="icon-btn">♪</div>
        <div style="flex:1"></div>
        <div class="brand">RadioWeb</div>
    </div>
</body>

</html>
