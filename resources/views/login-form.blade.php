<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>

    <!-- Icons -->
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="./style.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: sans-serif;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: url('{{ asset('guest/assets/img/bg.jpg') }}') no-repeat center center/cover;
            position: relative;
        }

        /* Dark overlay */
        body::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.1);
            backdrop-filter: brightness(80%);
            z-index: 0;
        }

        .container {
            width: 420px;
            padding: 30px 40px;
            border-radius: 10px;
            color: #fff;

            background: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(18px);
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.3);

            position: relative;
            z-index: 2;
        }

        .container h1 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 36px;
        }

        .input-box {
            width: 100%;
            height: 50px;
            margin: 20px 0;
        }

        .input-box input {
            width: 100%;
            height: 100%;
            padding: 18px 15px;
            font-size: 16px;
            color: #fff;

            border: 2px solid rgba(255, 255, 255, 0.25);
            border-radius: 5px;
            background: rgba(255, 255, 255, 0.05);
            outline: none;
        }

        .input-box input::placeholder {
            color: #e0e0e0;
        }

        .remember-forgot {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .remember-forgot a {
            color: #fff;
            text-decoration: none;
        }

        .remember-forgot a:hover {
            text-decoration: underline;
        }

        .btn {
            width: 100%;
            height: 45px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
        }

        .btn-login {
            background: #fff;
            color: #333;
            margin-bottom: 15px;
        }

        .btn-google {
            display: flex;
            align-items: center;
            justify-content: center;

            background: #fff;
            color: #444;
            border: 1px solid #ddd;
            gap: 10px;
        }

        .btn-google img {
            width: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <form action="{{ route('auth.login') }}" method="post">
            @csrf
            <h1>Login</h1>

            <div class="input-box">
                <input type="text" name="email" placeholder="email" required>
            </div>

            <div class="input-box">
                <input type="password" name="password" placeholder="Password" required>
            </div>

            <div class="remember-forgot">
                <label><input type="checkbox"> Remember me</label>
                <a href="#">Forgot password?</a>
            </div>

            <button type="submit" class="btn btn-login">Login</button>
        </form>

        <a href="{{ route('google.login') }}" class="btn btn-google">
            <img src="https://www.svgrepo.com/show/355037/google.svg" alt="Google Icon">
            Login with Google
        </a>
    </div>
</body>
</html>
