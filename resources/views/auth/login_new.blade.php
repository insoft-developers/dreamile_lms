<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Log In | LMS - Dreamile International </title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <meta content="CRM - Dreamile International" name="description" />
    <meta content="Pixeleyez" name="author" />

    <!-- layout setup -->
    <script type="module" src="{{ asset('template/crm') }}/assets/js/layout-setup.js"></script>

    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('images/logo_trans.png') }}"> <!-- Simplebar Css -->
    <link rel="stylesheet" href="{{ asset('template/crm') }}/assets/libs/simplebar/simplebar.min.css">
    <!-- Swiper Css -->
    <link href="{{ asset('template/crm') }}/assets/libs/swiper/swiper-bundle.min.css" rel="stylesheet">
    <!-- Nouislider Css -->
    <link href="{{ asset('template/crm') }}/assets/libs/nouislider/nouislider.min.css" rel="stylesheet">
    <!-- Bootstrap Css -->
    <link href="{{ asset('template/crm') }}/assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet"
        type="text/css">
    <!--icons css-->
    <link href="{{ asset('template/crm') }}/assets/css/icons.min.css" rel="stylesheet" type="text/css">
    <!-- App Css-->
    <link href="{{ asset('template/crm') }}/assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css">

    <style>
        .dreamile-title {
            position: absolute;
            left: 111px;
        }


        .login-role-wrapper {
            display: flex;
            gap: 12px;
            width: 100%;
        }

        .login-role-option {
            flex: 1;
            display: block;
            cursor: pointer;
            margin: 0;
        }

        .login-role-option input[type="radio"] {
            display: none !important;
        }

        .login-role-option .role-content {
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: row;
            gap: 9px;
            padding: 10px;
            border: 1.5px solid #DCE4EF;
            border-radius: 10px;
            background: #F8FAFD;
            transition: all .2s ease;
        }

        .login-role-option .role-content i {
            display: inline-block !important;
            font-size: 22px;
            color: #8294AA;
            margin: 0 !important;
            line-height: 1;
        }

        .login-role-option .role-content span {
            display: inline-block;
            font-size: 14px;
            font-weight: 600;
            color: #344B68;
            margin: 0;
        }

        .login-role-option input:checked+.role-content {
            background: #EDF4FF;
            border: 1.5px solid #2457A7;
            box-shadow: 0 3px 10px rgba(36, 87, 167, .10);
        }

        .login-role-option input:checked+.role-content i,
        .login-role-option input:checked+.role-content span {
            color: #2457A7;
        }

        .login-role-option:hover .role-content {
            border-color: #3981CC;
        }
    </style>


    <style>
        :root {
            --dreamile-primary: #2457A7;
            --dreamile-dark: #142B4A;
            --dreamile-accent: #16A6A1;
        }

        body {
            background: #F2F5FA;
            color: #26364A;
        }

        /* Background */
        .bg-pattern {
            background:
                radial-gradient(circle at 10% 15%, rgba(36, 87, 167, .12), transparent 35%),
                radial-gradient(circle at 90% 85%, rgba(22, 166, 161, .12), transparent 35%),
                linear-gradient(135deg, #F4F7FC 0%, #EAF0F8 100%);
        }

        .auth-pattern-shapes,
        .auth-pattern-outline,
        .auth-pattern-shape,
        .auth-pattern-extra {
            opacity: .25;
        }

        /* Header */
        header {
            padding-top: 25px !important;
        }

        .dreamile-title {
            position: absolute;
            left: 111px;
            color: #18365C !important;
            font-size: 21px;
            font-weight: 700;
            letter-spacing: -.4px;
        }

        /* Login Card */
        .card {
            border: 1px solid rgba(36, 87, 167, .08);
            border-radius: 18px;
            background: rgba(255, 255, 255, .97);
            box-shadow: 0 15px 45px rgba(25, 50, 85, .10) !important;
            overflow: hidden;
        }

        .card-body {
            padding: 42px !important;
        }

        .card h3 {
            color: #18365C;
            font-size: 27px;
            font-weight: 700 !important;
            margin-bottom: 30px;
        }

        /* Form */
        .form-label {
            color: #344B68;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .form-control {
            height: 48px;
            border: 1px solid #DCE4EF;
            border-radius: 9px;
            background: #F9FBFE;
            color: #26364A;
            padding: 10px 14px;
            transition: all .2s ease;
        }

        .form-control:focus {
            border-color: #3981CC;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(36, 87, 167, .10);
        }

        .form-control::placeholder {
            color: #A0ADBD;
        }

        /* Login Button */
        .btn-primary {
            height: 49px;
            border: none;
            border-radius: 9px;
            background: linear-gradient(120deg, #2457A7, #287BC1);
            font-weight: 600;
            font-size: 15px;
            letter-spacing: .3px;
            box-shadow: 0 5px 15px rgba(36, 87, 167, .22);
            transition: all .25s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(120deg, #183F7D, #2169A8);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(36, 87, 167, .28);
        }

        /* Links */
        .link {
            color: #287BC1;
            font-weight: 500;
        }

        .link:hover {
            color: #16A6A1;
        }

        .form-check-input:checked {
            background-color: #2457A7;
            border-color: #2457A7;
        }

        /* Footer */
        .fs-13 {
            color: #8290A3;
        }

        /* Error Message */
        .login-error {
            padding: 11px 14px;
            border-radius: 8px;
            background: #FFF1F1;
            border: 1px solid #FFD5D5;
            color: #C03939;
            font-size: 13px;
            margin-bottom: 20px;
        }

        @media (max-width: 576px) {
            .dreamile-title {
                left: 95px;
                font-size: 15px;
            }

            header img {
                height: 65px !important;
            }

            .card-body {
                padding: 28px 22px !important;
            }
        }
    </style>

</head>

<body>
    <!-- START -->
    <div class="position-fixed top-0 bottom-0 end-0 start-0 z-0 bg-pattern"></div>
    <div class="auth-pattern-shapes d-none d-lg-block"></div>
    <div class="auth-pattern-outline d-none d-lg-block"></div>
    <div class="auth-pattern-shape extra d-none d-lg-block"></div>
    <div class="auth-pattern-extra d-none d-lg-block"></div>
    <header
        class="px-3 px-md-8 py-5 position-absolute top-0 d-flex justify-content-between align-items-center w-100 z-1">
        <a href="{{ url('/') }}" class="d-flex align-items-end logo-main">
            <img height="85" class="logo-dark" alt="Dark Logo" src="{{ asset('images/logo_trans.png') }}">

        </a>
        <h2 class="text-body-emphasis fw-bolder mb-0 ms-1 dreamile-title">LMS - Dreamile International</h2>

    </header>
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100 pt-20 pb-10">
            <div class="col-12 col-md-8 col-lg-6 col-xl-5">
                <div class="card mx-xxl-8 shadow-none">
                    <div class="card-body p-8">
                        <h3 class="fw-medium text-center">Login</h3>
                        @if ($errors->any())
                        <div class="login-error">
                            <i class="ri-error-warning-line me-1"></i>
                            {{ $errors->first() }}
                        </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}">
                            @csrf




                            <div class="mb-4">
                                <label class="form-label mb-2">Login Sebagai</label>

                                <div class="login-role-wrapper">

                                    <label class="login-role-option" for="role_admin">
                                        <input type="radio" name="account_type"
                                            id="role_admin" value="admin" checked>

                                        <div class="role-content">
                                            <i class="ri-shield-user-line"></i>
                                            <span>Admin</span>
                                        </div>
                                    </label>

                                    <label class="login-role-option" for="role_teacher">
                                        <input type="radio" name="account_type"
                                            id="role_teacher" value="teacher">

                                        <div class="role-content">
                                            <i class="ri-graduation-cap-line"></i>
                                            <span>Dosen</span>
                                        </div>
                                    </label>

                                </div>
                            </div>



                            <div class="mb-4">
                                <label for="email" class="form-label">Email <span
                                        class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email"
                                    placeholder="Enter your email" required>
                            </div>
                            <div class="mb-4">
                                <label for="password" class="form-label">Password <span
                                        class="text-danger">*</span></label>
                                <div class="position-relative">
                                    <input type="password" class="form-control" id="password" name="password"
                                        placeholder="Enter your password" required>
                                    <button type="button"
                                        class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted toggle-password"
                                        id="toggle-password" data-target="password"><i
                                            class="ri-eye-off-line align-middle"></i></button>
                                </div>
                            </div>
                            <div class="my-6">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="rememberMe">
                                        <label class="form-check-label" for="rememberMe">Remember me</label>
                                    </div>
                                    <div class="form-text">
                                        <a href="auth-forgot-password.html" class="link">Forgot password?</a>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <button type="submit" class="btn btn-primary w-100 mb-4">Login</button>

                            </div>
                        </form>

                    </div>
                </div>
                <p class="position-relative text-center fs-13 mb-0">©
                    <script>
                        document.write(new Date().getFullYear())
                    </script> Dreamile International.
                </p>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT -->
    <script src="{{ asset('template/crm') }}/assets/libs/swiper/swiper-bundle.min.js"></script>
    <script src="{{ asset('template/crm') }}/assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('template/crm') }}/assets/libs/simplebar/simplebar.min.js"></script>
    <script src="{{ asset('template/crm') }}/assets/js/scroll-top.init.js"></script>
    <script src="{{ asset('template/crm') }}/assets/js/auth/auth.init.js"></script>
</body>

</html>