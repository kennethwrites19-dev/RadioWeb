<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            background-image: url('images/bg.png');
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #2f2b2c;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background-color: #3b3738;
            padding: 40px;
            width: 420px;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
        }

        h2 {
            margin-bottom: 20px;
            text-align: center;
            font-weight: 500;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
        }

        input {
            width: 94%;
            padding: 12px;
            border: none;
            border-radius: 12px;
            background-color: #e5dff5;
            font-size: 14px;
            outline: none;
            color: #2b2b2b;
        }

        input:focus {
            box-shadow: 0 0 0 2px #a892ff;
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            background-color: #9b87f5;
            color: white;
            border-radius: 14px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background-color: #7d6be6;
        }

        .login-link {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }

        .login-link a {
            color: #b8a9ff;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Create your account</h2>
        <form method="POST" action="/register">
            @csrf

            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" placeholder="Name" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="example@feucavite.edu.ph" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Password" required>
            </div>
            <br>
            <button type="submit">Register</button>
        </form>
            

        <div class="login-link">
            Already have an account? <a href="/">Login</a>
        </div>
    </div>

</body>
</html>
