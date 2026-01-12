<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | POLIPNL Digital Health</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: radial-gradient(circle at top right, #001d4a 0%, #000a1a 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            overflow: hidden;
            color: white;
        }

        /* Dekorasi Background */
        .bg-blob {
            position: absolute;
            width: 500px;
            height: 500px;
            background: rgba(0, 77, 192, 0.2);
            filter: blur(80px);
            border-radius: 50%;
            z-index: -1;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 40px;
            padding: 50px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
        }

        .form-control {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 12px 20px;
            color: white;
            transition: 0.3s;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.1);
            border-color: #00d2ff;
            box-shadow: 0 0 15px rgba(0, 210, 255, 0.3);
            color: white;
        }

        .btn-admin-login {
            background: linear-gradient(135deg, #004dc0 0%, #00d2ff 100%);
            border: none;
            border-radius: 15px;
            padding: 14px;
            font-weight: 700;
            letter-spacing: 1px;
            transition: 0.3s;
            color: white;
        }

        .btn-admin-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 77, 192, 0.4);
            color: white;
        }

        .brand-logo {
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .brand-logo span {
            color: #00d2ff;
        }
    </style>
</head>
<body>

    <div class="bg-blob" style="top: -100px; right: -100px;"></div>
    <div class="bg-blob" style="bottom: -100px; left: -100px;"></div>

    <div class="login-card animate__animated animate__zoomIn">
        <div class="text-center mb-5">
            <div class="brand-logo mb-2">
                <i class="bi bi-shield-lock-fill"></i> POLI<span>PNL</span>
            </div>
            <p class="text-white-50 small fw-bold text-uppercase" style="letter-spacing: 2px;">Administrator Portal</p>
        </div>

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="form-label small fw-bold opacity-75">ADMIN EMAIL</label>
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-0 text-white-50"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" class="form-control" placeholder="admin@polipnl.ac.id" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold opacity-75">SECURE PASSWORD</label>
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-0 text-white-50"><i class="bi bi-key"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
            </div>

            <div class="mb-4 d-flex justify-content-between align-items-center">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="remember">
                    <label class="form-check-label small" for="remember">Ingat Sesi</label>
                </div>
                <a href="#" class="text-info small text-decoration-none">Lupa Password?</a>
            </div>

            <button type="submit" class="btn btn-admin-login w-100 mb-4">
                AUTHENTICATE <i class="bi bi-arrow-right-short ms-1"></i>
            </button>
            
            <div class="text-center">
                <a href="{{ url('/') }}" class="text-white-50 small text-decoration-none hover-white">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Halaman Mahasiswa
                </a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>