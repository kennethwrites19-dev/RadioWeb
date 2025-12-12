<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Login</title>

  <style>
    :root {
      --modal-bg: #e9f7e5;
      --accent: #1f6d2a;
      --border: #c7d9c4;
    }

    html, body {
      height: 100%;
      margin: 0;
      font-family: Inter, "Segoe UI", Roboto, Arial, sans-serif;
    }

    body {
      background-image: url('images/bg.png');
      background-size: cover;
      background-position: center;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    /* ---------------- MAIN CARD ---------------- */
    .card {
      width: 100%;
      max-width: 450px; /* Unified width for logo + inputs */
      background: var(--modal-bg);
      border-radius: 18px;
      padding: 40px 35px;
      box-shadow: 0 12px 35px rgba(0, 0, 0, 0.25);
      text-align: center;
      display: flex;
      flex-direction: column;
      align-items: center;
      animation: fadeIn 0.5s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* ---------------- LOGO + TITLES ---------------- */
    .logo {
      width: 120px;
      height: 120px;
      margin-bottom: 10px;
    }

    .signin-title {
      font-size: 26px;
      font-weight: 700;
      color: #1c4b29;
      margin-bottom: 4px;
    }

    .subtext {
      font-size: 14px;
      color: #355940;
      margin-bottom: 25px;
    }

    /* ---------------- FORM ---------------- */
    .form-container {
      width: 100%;
      max-width: 380px; /* Inputs and button match logo block */
      display: flex;
      flex-direction: column;
      gap: 14px;
    }

    .input {
      width: 100%;
      padding: 12px;
      font-size: 15px;
      border-radius: 8px;
      background: #f6faff;
      border: 2px solid var(--border);
      transition: 0.2s ease;
    }

    .input:focus {
      border-color: var(--accent);
      outline: none;
      box-shadow: 0 0 0 4px rgba(42, 125, 61, 0.15);
    }

    /* ---------------- BUTTON ---------------- */
    .next-btn {
      width: 100%;
      padding: 12px;
      background: var(--accent);
      color: #fff;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      margin-top: 10px;
      transition: 0.2s ease;
    }

    .next-btn:hover {
      opacity: 0.9;
      transform: translateY(-1px);
    }

    /* Errors */
    .error {
      color: red;
      font-size: 12px;
      margin-top: -8px;
    }
  </style>
</head>

<body>

  <section class="card">
    <img src="../images/feu.png" alt="FEU Logo" class="logo">

    <div class="signin-title">Login</div>
    <div class="subtext">Use your FEU Account</div>

    <form id="login-form" action="{{ route('login.perform') }}" method="POST" class="form-container">
      @csrf

      <input class="input" id="email" type="email" placeholder="FEU Email" name="email" required />
      <div id="email-error" class="error"></div>

      <input class="input" id="password" type="password" placeholder="Enter Your Password" name="password" required />
      <div id="password-error" class="error"></div>

      <button class="next-btn" type="submit">Login</button>
      <div class="register-link">
            Don't have an account? <a href="/register">Sign in</a>
        </div>
    </form>
  </section>

  <script>
    document.getElementById('login-form').addEventListener('submit', function (event) {
      event.preventDefault();

      const email = document.getElementById('email').value.trim();
      const password = document.getElementById('password').value.trim();

      fetch('/login', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ email, password }),
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          window.location.href = data.redirect;
        } else {
          alert(data.message || 'Login failed');
        }
      })
      .catch(error => {
        console.error('Error:', error);
        alert('Something went wrong.');
      });
    });
  </script>

</body>
</html>
