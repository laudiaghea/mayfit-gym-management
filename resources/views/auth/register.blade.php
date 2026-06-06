<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - MAYFIT</title>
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
            url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=1600');
            background-size:cover;
            background-position:center;
            font-family:'Poppins', sans-serif;
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:50px 0;
        }

        .register-card{
            width:100%;
            max-width:450px;

            background:rgba(20,20,20,0.92);

            border:1px solid rgba(220,38,38,0.3);

            backdrop-filter:blur(10px);

            padding:40px;

            border-radius:25px;

            box-shadow:
            0 0 25px rgba(220,38,38,0.25);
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

            box-shadow:
            0 0 10px rgba(220,38,38,0.5) !important;
        }

        .btn-register{
            width:100%;

            background:#DC2626;

            border:none;

            padding:13px;

            border-radius:12px;

            color:white;

            font-weight:600;

            transition:0.3s;
        }

        .btn-register:hover{
            background:#B91C1C;

            transform:translateY(-2px);

            box-shadow:
            0 0 15px rgba(220,38,38,0.4);
        }

        .login-link{
            text-align:center;
            margin-top:22px;
            color:#9CA3AF;
        }

        .login-link a{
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

<div class="register-card">

    <div class="logo">
        MayFit
    </div>

    <div class="subtitle">
        Buat Akun Admin Gym
    </div>

    <form method="POST" action="{{ route('register.post') }}">

        @csrf

        <div class="mb-3">

            <label class="form-label">
                Name
            </label>

            <input type="text"
                name="name"
                class="form-control"
                required>

        </div>

        <div class="mb-3">

            <label class="form-label">
                Email
            </label>

            <input type="email"
                name="email"
                class="form-control"
                required>

        </div>

        <div class="mb-3">

            <label class="form-label">
                Password
            </label>

            <div class="password-wrapper">

                <input type="password"
                    name="password"
                    id="password"
                    class="form-control pe-5"
                    required>

                <i class="fa-solid fa-eye toggle-password"
                    id="togglePassword">
                </i>

            </div>

        </div>

        <button type="submit" class="btn-register">
            Register
        </button>

        <div class="login-link">
            Sudah punya akun?
            <a href="{{ route('login') }}">
                Login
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

const toggleConfirmPassword =
document.getElementById('toggleConfirmPassword');

const confirmPassword =
document.getElementById('confirmPassword');

toggleConfirmPassword.addEventListener('click', function(){

    const type =
    confirmPassword.getAttribute('type') === 'password'
    ? 'text'
    : 'password';

    confirmPassword.setAttribute('type', type);

    this.classList.toggle('fa-eye');
    this.classList.toggle('fa-eye-slash');

});

</script>

</body>
</html>
