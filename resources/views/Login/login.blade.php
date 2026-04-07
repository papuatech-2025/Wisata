<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login - Wisata Wamena</title>
    <!-- Bootstrap 5 (lebih modern) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1B5E20 0%, #2E7D32 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        /* Overlay pattern untuk efek alam */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" opacity="0.1"><path fill="white" d="M50 10 L60 30 L80 30 L65 45 L75 65 L50 55 L25 65 L35 45 L20 30 L40 30 Z" /></svg>');
            background-size: 60px 60px;
            background-repeat: repeat;
            pointer-events: none;
        }
        
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .login-header {
            background: linear-gradient(135deg, #2E7D32, #1B5E20);
            padding: 2rem;
            text-align: center;
            border-bottom: 3px solid #FF8F00;
            position: relative;
        }
        
        .login-header::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            right: 0;
            height: 10px;
            background: repeating-linear-gradient(45deg, #FF8F00, #FF8F00 10px, #FFB74D 10px, #FFB74D 20px);
        }
        
        .login-header i {
            font-size: 4rem;
            color: #FFB74D;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
            margin-bottom: 1rem;
        }
        
        .login-header h2 {
            color: white;
            font-weight: 700;
            margin-bottom: 0.5rem;
            font-size: 2rem;
        }
        
        .login-header p {
            color: rgba(255,255,255,0.9);
            margin-bottom: 0;
            font-size: 0.95rem;
        }
        
        .login-body {
            padding: 2.5rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            color: #1B5E20;
            font-weight: 600;
            margin-bottom: 0.5rem;
            display: block;
            font-size: 0.95rem;
        }
        
        .input-group {
            position: relative;
        }
        
        .input-group-text {
            background: linear-gradient(135deg, #2E7D32, #1B5E20);
            color: white;
            border: none;
            border-radius: 30px 0 0 30px;
            padding: 0.75rem 1.2rem;
        }
        
        .form-control {
            border: 2px solid #E8F5E9;
            border-left: none;
            border-radius: 0 30px 30px 0;
            padding: 0.75rem 1.2rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
        }
        
        .form-control:focus {
            border-color: #FF8F00;
            box-shadow: 0 0 0 0.25rem rgba(255, 143, 0, 0.25);
            outline: none;
        }
        
        .btn-login {
            background: linear-gradient(135deg, #2E7D32, #1B5E20);
            color: white;
            border: none;
            border-radius: 30px;
            padding: 0.9rem;
            font-weight: 600;
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 1rem;
            position: relative;
            overflow: hidden;
        }
        
        .btn-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }
        
        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(46, 125, 50, 0.4);
            background: linear-gradient(135deg, #1B5E20, #2E7D32);
        }
        
        .btn-login:hover::before {
            left: 100%;
        }
        
        .btn-login i {
            margin-right: 10px;
            color: #FFB74D;
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #FFEBEE, #FFCDD2);
            border: none;
            border-left: 5px solid #B71C1C;
            border-radius: 10px;
            color: #B71C1C;
            padding: 1rem;
            margin-bottom: 1.5rem;
            font-weight: 500;
        }
        
        .alert-danger i {
            margin-right: 10px;
            color: #B71C1C;
        }
        
        .register-link {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 2px solid #E8F5E9;
        }
        
        .register-link p {
            color: #666;
            margin-bottom: 0;
        }
        
        .register-link a {
            color: #2E7D32;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .register-link a:hover {
            color: #FF8F00;
            text-decoration: underline;
        }
        
        /* Decorative elements */
        .leaf-decoration {
            position: absolute;
            font-size: 2rem;
            color: rgba(255, 255, 255, 0.2);
            z-index: 0;
        }
        
        .leaf-1 {
            top: 10%;
            left: 5%;
            transform: rotate(-15deg);
        }
        
        .leaf-2 {
            bottom: 10%;
            right: 5%;
            transform: rotate(15deg);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .login-body {
                padding: 1.5rem;
            }
            
            .login-header {
                padding: 1.5rem;
            }
            
            .login-header i {
                font-size: 3rem;
            }
            
            .login-header h2 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Decorative elements -->
    <div class="leaf-decoration leaf-1">
        <i class="bi bi-tree"></i>
    </div>
    <div class="leaf-decoration leaf-2">
        <i class="bi bi-flower2"></i>
    </div>
    
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="login-card" data-aos="fade-up" data-aos-duration="1000">
                    <!-- Header dengan tema wisata -->
                    <div class="login-header">
                        <i class="bi bi-tree-fill"></i>
                        <h2>Wisata Wamena</h2>
                        <p>Jelajahi Keindahan Lembah Baliem</p>
                    </div>
                    
                    <!-- Body login -->
                    <div class="login-body">
                        @if(session('error'))
                        <div class="alert alert-danger" role="alert">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            {{ session('error') }}
                        </div>
                        @endif
                        
                        <form action="{{ route('actionlogin') }}" method="POST">
                            @csrf
                        
                            
                            <div class="form-group">
                                <label>
                                    <i class="bi bi-envelope-fill text-primary me-1"></i>
                                    Email
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-envelope"></i>
                                    </span>
                                    <input type="email" 
                                           name="email" 
                                           class="form-control" 
                                           placeholder="Masukkan email" 
                                           required>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>
                                    <i class="bi bi-lock-fill text-primary me-1"></i>
                                    Password
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-lock"></i>
                                    </span>
                                    <input type="password" 
                                           name="password" 
                                           class="form-control" 
                                           placeholder="Masukkan password" 
                                           required>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn-login">
                                <i class="bi bi-box-arrow-in-right"></i>
                                Masuk
                            </button>
                            
                            <div class="register-link">
                                <p>
                                    Belum punya akun? 
                                    <a href="{{ route('register') }}">
                                        Daftar sekarang <i class="bi bi-arrow-right"></i>
                                    </a>
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Footer credit -->
                <p class="text-center text-white mt-4 opacity-75 small">
                    <i class="bi bi-c-circle"></i> 2026 Wisata Wamena. 
                    Menjelajahi keindahan Lembah Baliem
                </p>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
</body>
</html>