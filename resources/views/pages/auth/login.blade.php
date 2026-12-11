
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - AKSA-REPAIR</title>

    <link href="{{ url('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/pe-icon-7-stroke.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #dc2626;
            --primary-dark: #b91c1c;
            --orange: #f97316;
            --yellow: #facc15;
            --text-dark: #252525;
            --text-muted: #858585;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            margin: 0;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 1100px;
            min-height: 650px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #fff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 70px rgba(0, 0, 0, 0.12);
        }

        /* LEFT PANEL */

        .brand-panel {
            position: relative;
            overflow: hidden;
            background: linear-gradient(
                145deg,
                #dc2626 0%,
                #ef4444 38%,
                #f97316 72%,
                #facc15 115%
            );
            color: #fff;
            padding: 55px 50px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand-panel::before {
            content: "";
            position: absolute;
            width: 400px;
            height: 400px;
            border: 65px solid rgba(255, 255, 255, 0.08);
            border-radius: 50%;
            top: -150px;
            right: -180px;
        }

        .brand-panel::after {
            content: "";
            position: absolute;
            width: 320px;
            height: 320px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            bottom: -150px;
            left: -120px;
        }

        .brand-content {
            position: relative;
            z-index: 2;
        }

        .brand-logo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 65px;
            height: 65px;
            border-radius: 18px;
            background: #fff;
            color: var(--primary);
            font-size: 34px;
            font-weight: 800;
            margin-bottom: 30px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        }

        .brand-name {
            font-size: 34px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 12px;
        }

        .brand-description {
            font-size: 15px;
            line-height: 1.9;
            max-width: 380px;
            color: rgba(255, 255, 255, 0.9);
        }

        .brand-visual {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 35px 0;
        }

        .visual-card {
            width: 220px;
            height: 180px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 28px;
            background: rgba(255, 255, 255, 0.16);
            backdrop-filter: blur(10px);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        }

        .visual-icon {
            font-size: 75px;
            margin-bottom: 12px;
        }

        .visual-text {
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .brand-footer {
            position: relative;
            z-index: 2;
            font-size: 12px;
            color: rgba(255, 255, 255, 0.8);
        }

        /* RIGHT PANEL */

        .form-panel {
            padding: 65px 65px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-heading {
            margin-bottom: 35px;
        }

        .login-heading .welcome {
            font-size: 14px;
            font-weight: 600;
            color: var(--orange);
            margin-bottom: 10px;
        }

        .login-heading h2 {
            font-size: 30px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 12px;
        }

        .login-heading p {
            font-size: 13px;
            color: var(--text-muted);
            line-height: 1.7;
            margin: 0;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #444;
            margin-bottom: 9px;
        }

        .form-control {
            height: 50px;
            border: 1px solid #e5e5e5;
            border-radius: 10px;
            padding: 10px 15px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            box-shadow: none;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--orange);
            box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.1);
        }

        .form-control::placeholder {
            color: #b5b5b5;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper .form-control {
            padding-right: 50px;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #999;
            cursor: pointer;
            font-size: 19px;
            padding: 0;
        }

        .password-toggle:hover {
            color: var(--primary);
        }

        .show-password {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 12px;
            font-size: 12px;
            color: var(--text-muted);
            cursor: pointer;
        }

        .show-password input {
            accent-color: var(--primary);
            cursor: pointer;
        }

        .btn-login {
            width: 100%;
            height: 52px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(100deg, #dc2626, #f97316);
            color: #fff;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 0.4px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 7px 20px rgba(220, 38, 38, 0.2);
        }

        .btn-login:hover {
            background: linear-gradient(100deg, #b91c1c, #ea580c);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(220, 38, 38, 0.25);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .alert {
            font-size: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .alert ul {
            padding-left: 18px;
        }

        .login-footer {
            margin-top: 35px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            text-align: center;
            font-size: 11px;
            color: #aaa;
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            body {
                padding: 20px;
            }

            .login-wrapper {
                max-width: 750px;
                min-height: 580px;
            }

            .brand-panel {
                padding: 40px 30px;
            }

            .form-panel {
                padding: 45px 35px;
            }

            .brand-name {
                font-size: 28px;
            }

            .login-heading h2 {
                font-size: 26px;
            }
        }

        @media (max-width: 650px) {
            body {
                padding: 15px;
                align-items: flex-start;
                min-height: 100vh;
            }

            .login-wrapper {
                max-width: 430px;
                min-height: auto;
                grid-template-columns: 1fr;
                border-radius: 18px;
            }

            .brand-panel {
                min-height: 220px;
                padding: 25px 28px;
            }

            .brand-logo {
                width: 48px;
                height: 48px;
                border-radius: 13px;
                font-size: 25px;
                margin-bottom: 14px;
            }

            .brand-name {
                font-size: 25px;
                margin-bottom: 6px;
            }

            .brand-description {
                font-size: 12px;
                line-height: 1.7;
                max-width: 300px;
            }

            .brand-visual {
                display: none;
            }

            .brand-footer {
                margin-top: 20px;
                font-size: 10px;
            }

            .form-panel {
                padding: 35px 28px;
            }

            .login-heading {
                margin-bottom: 28px;
            }

            .login-heading h2 {
                font-size: 25px;
            }

            .login-footer {
                margin-top: 25px;
            }
        }

        @media (max-width: 360px) {
            body {
                padding: 10px;
            }

            .brand-panel,
            .form-panel {
                padding-left: 22px;
                padding-right: 22px;
            }
        }
    </style>
</head>

<body>

    <div class="login-wrapper">

        <!-- LEFT: BRANDING PANEL -->
        <div class="brand-panel">

            <div class="brand-content">
                <div class="brand-logo">A</div>

                <h1 class="brand-name">AKSA-REPAIR</h1>

                <p class="brand-description">
                    Sistem informasi pengelolaan perbaikan dan
                    pemeliharaan alat kesehatan secara terintegrasi.
                </p>
            </div>

            <div class="brand-visual">
                <div class="visual-card">
                    <div class="visual-icon">
                        <i class="pe-7s-tools"></i>
                    </div>
                    <div class="visual-text">
                        REPAIR & MAINTENANCE
                    </div>
                </div>
            </div>

            <div class="brand-footer">
                &copy; {{ date('Y') }} AKSA-REPAIR. All rights reserved.
            </div>

        </div>


        <!-- RIGHT: LOGIN FORM -->
        <div class="form-panel">

            <div class="login-heading">
                <div class="welcome">WELCOME BACK!</div>

                <h2>Login Account</h2>

                <p>
                    Silakan masukkan username dan password
                    untuk mengakses aplikasi AKSA-REPAIR.
                </p>
            </div>


            <!-- SUCCESS MESSAGE -->
            @if ($message = Session::get('success'))
                <div class="alert alert-success">
                    {{ $message }}
                </div>
            @endif


            <!-- VALIDATION ERRORS -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            <!-- LOGIN FORM -->
            <form action="{{ route('login-proccess') }}" method="post">
                @csrf

                <div class="form-group">
                    <label for="username">Username</label>

                    <input
                        type="text"
                        name="username"
                        id="username"
                        placeholder="Masukkan Username"
                        class="form-control"
                        value="{{ old('username') }}"
                        autocomplete="username"
                        required
                    >
                </div>


                <div class="form-group">
                    <label for="password">Password</label>

                    <div class="password-wrapper">
                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="Masukkan Password"
                            class="form-control"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            id="togglePassword"
                            onclick="hilang()"
                            aria-label="Lihat password"
                            aria-pressed="false"
                        >
                            <i class="pe-7s-look"></i>
                        </button>
                    </div>
                </div>


                <label class="show-password">
                    <input
                        type="checkbox"
                        id="showPassword"
                        onchange="hilang()"
                    >
                    <span>Lihat Password</span>
                </label>


                <div style="margin-top: 28px;">
                    <button type="submit" class="btn-login">
                        LOGIN
                    </button>
                </div>

            </form>


            <div class="login-footer">
                AKSA-REPAIR &bull; Equipment Maintenance System
            </div>

        </div>

    </div>


    <script src="{{ url('assets/js/jquery.min.js') }}"></script>
    <script src="{{ url('assets/js/bootstrap.min.js') }}"></script>

    <script>
        function hilang() {
            var password = document.getElementById('password');
            var checkbox = document.getElementById('showPassword');
            var toggleButton = document.getElementById('togglePassword');

            password.type = checkbox.checked ? 'text' : 'password';

            toggleButton.setAttribute(
                'aria-pressed',
                checkbox.checked ? 'true' : 'false'
            );

            toggleButton.setAttribute(
                'aria-label',
                checkbox.checked ? 'Sembunyikan password' : 'Lihat password'
            );

            toggleButton.innerHTML = checkbox.checked
                ? '<i class="pe-7s-close"></i>'
                : '<i class="pe-7s-look"></i>';
        }
    </script>

</body>
</html>
