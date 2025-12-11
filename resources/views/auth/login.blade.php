<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page Keren</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">
    <style>
        /* Reset dasar */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        /* Background utama dengan Gradasi */
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        /* Container Login (Efek Kaca) */
        .login-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px); /* Ini kunci efek kacanya */
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            text-align: center;
            position: relative;
        }

        /* Judul */
        .login-card h2 {
            color: #fff;
            margin-bottom: 30px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        /* Style Input Field */
        .input-group {
            position: relative;
            margin-bottom: 25px;
        }

        .input-group input {
            width: 100%;
            padding: 15px 20px;
            background: rgba(255, 255, 255, 0.2);
            border: none;
            outline: none;
            border-radius: 30px;
            color: #fff;
            font-size: 15px;
            transition: 0.3s;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Placeholder color styling */
        .input-group input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        /* Efek saat input diklik */
        .input-group input:focus {
            background: rgba(255, 255, 255, 0.3);
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.2);
        }

        /* Tombol Login */
        .btn-login {
            width: 100%;
            padding: 12px;
            background: #fff;
            color: #764ba2;
            border: none;
            border-radius: 30px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s ease;
            margin-top: 10px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            background: #f0f0f0;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        /* Link Lupa Password/Register */
        .links {
            margin-top: 20px;
            font-size: 14px;
        }

        .links a {
            color: #fff;
            text-decoration: none;
            margin: 0 10px;
            opacity: 0.8;
            transition: 0.3s;
        }

        .links a:hover {
            opacity: 1;
            text-decoration: underline;
        }

        /* Hiasan Dekoratif (Lingkaran di background) */
        .decoration {
            position: absolute;
            border-radius: 50%;
            z-index: -1;
        }
        .circle-1 {
            width: 100px;
            height: 100px;
            background: rgba(255, 255, 255, 0.2);
            top: -30px;
            left: -30px;
        }
        .circle-2 {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            bottom: -20px;
            right: -20px;
        }

    </style>
</head>
<body>

    <div class="login-card">
        <div class="decoration circle-1"></div>
        <div class="decoration circle-2"></div>

        <h2>Welcome Back</h2>

        <form action="{{ route('login') }}" method="POST">
    
    @csrf  <div class="input-group">
        <input type="text" name="email" placeholder="Email" required>
    </div>
    
    <div class="input-group">
        <input type="password" name="password" placeholder="Password" required>
    </div>

    <button type="submit" class="btn-login">LOGIN</button>

    </form>
    </div>

</body>
</html>