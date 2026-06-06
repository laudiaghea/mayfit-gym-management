<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MAYFIT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            background:
            linear-gradient(rgba(0,0,0,0.85), rgba(0,0,0,0.9)),
            url('https://images.unsplash.com/photo-1517836357463-d25dfeac3438?q=80&w=1600');
            background-size: cover;
            background-position: center;
            font-family: 'Poppins', sans-serif;
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .login-card{
            width:100%;
            max-width:430px;
            background: rgba(20,20,20,0.92);
            border:1px solid rgba(220,38,38,0.3);
            backdrop-filter: blur(10px);
            padding:40px;
            border-radius:25px;
            box-shadow: 0 0 25px rgba(220,38,38,0.25);
        }

        .logo{
            text-align:center;
            color:#DC2626;
            font-size:42px;
            font-weight:700;
            letter-spacing:2px;
        }

        .subtitle{
            text-align:center;
            color:#9CA3AF;
            margin-top:5px;
            margin-bottom:35px;
        }

        .form-label{
            color:white;
            margin-bottom:8px;
        }

        .form-control{
            background:#0F0F0F !important;
            border:1px solid #2A2A2A !important;
            color:white !important;
            border-radius:12px;
            padding:13px;
        }

        .form-control:focus{
            background:#0F0F0F !important;
            color:white !important;
            border-color:#DC2626 !important;
            box-shadow: 0 0 10px rgba(220,38,38,0.5) !important;
        }

        .btn-login{
            width:100%;
            background:#DC2626;
            border:none;
            padding:13px;
            border-radius:12px;
            color:white;
            font-weight:600;
            transition:0.3s;
        }

        .btn-login:hover{
            background:#B91C1C;
            transform:translateY(-2px);
            box-shadow: 0 0 15px rgba(220,38,38,0.4);
        }

        .register-link{
            text-align:center;
            margin-top:22px;
            color:#9CA3AF;
        }

        .register-link a{
            color:#DC2626;
            text-decoration:none;
            font-weight:600;
        }

        .password-wrapper{
            position:relative;
        }

        .toggle-password{
            position:absolute;
            top:50%;
            right:15px;
            transform:translateY(-50%);
            color:#9CA3AF;
            cursor:pointer;
            transition:0.3s;
        }

        .toggle-password:hover{
            color:#DC2626;
        }

        input::-ms-reveal,
        input::-ms-clear{
            display:none;
        }

    </style>
</head>
<body>

    <div class="login-card">

        <div class="logo">
            MayFit
        </div>

        <div class="subtitle">
            Gym Management System
        </div>

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">

            @csrf

            <div class="mb-3">

                <label class="form-label">
                    Email
                </label>

                <input type="email"
                    name="email"
                    class="form-control @error('email') is-invalid @enderror"
                    required>

                 @error('email')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">

                <label class="form-label">
                    Password
                </label>

                <div class="password-wrapper">

                    <input type="password"
                        name="password"
                        id="password"
                        class="form-control pe-5 @error('password') is-invalid @enderror"
                        required>

                    <i class="fa-solid fa-eye toggle-password"
                        id="togglePassword">
                    </i>

                </div>

                @error('password')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn-login">
                Login
            </button>

            <div class="register-link">
                Belum punya akun?
                <a href="{{ route('register') }}">
                    Register
                </a>
            </div>

        </form>

    </div>

<script>

    const togglePassword =
    document.getElementById('togglePassword');

    const password =
    document.getElementById('password');

    togglePassword.addEventListener('click', function(){

        const type =
        password.getAttribute('type') === 'password'
        ? 'text'
        : 'password';

        password.setAttribute('type', type);

        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');

    });

</script>

</body>
</html>
