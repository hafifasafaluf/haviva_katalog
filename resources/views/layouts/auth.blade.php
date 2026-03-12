<!DOCTYPE html>
<html>
<head>
    <title>Katalog Produk - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container {
            background: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(252,182,159,0.15);
        }
    </style>
</head>
<body>

<div class="login-container" style="width: 100%; max-width: 400px;">
    @yield('content')
</div>

</body>
</html>
