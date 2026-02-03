<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Dashboard Pengawasan KNMP</title>
    <link rel="icon" href="{{ asset('image/logo1.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --clr-primary: #2c3e50;
            --clr-white: #ffffff;
            --bg-main: #f4f7f6;
            --bg-input: #f8fafc;
            --txt-main: #1e293b;
            --txt-muted: #64748b;
            --clr-pending-txt: #7f8c8d;
        }

        body {
            font-family: "Poppins", sans-serif;
            background-color: var(--bg-main);
            color: var(--txt-main);
            margin: 0;
        }

        .login-page {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        /* 3. Master Wrapper (Box Login) */
        .master-wrapper {
            background: var(--clr-white);
            padding: 2rem;
            border-radius: 2rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05) !important;
        }

        /* 4. Logo & Typography */
        .login-logo-wrapper img {
            filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.1));
            margin-bottom: 1rem;
        }

        .text-primary {
            color: var(--clr-primary) !important;
        }

        .tagline {
            font-size: 12px;
            color: var(--txt-muted);
        }

        /* 5. Modern Forms */
        .form-label-custom {
            font-size: 12px;
            font-weight: 600;
            color: var(--clr-primary);
            margin-bottom: 6px;
            display: block;
        }

        .input-group-modern {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-group-modern i {
            position: absolute;
            left: 15px;
            color: var(--clr-pending-txt);
            font-size: 14px;
            z-index: 10;
        }

        .input-group-modern .form-control {
            padding-left: 35px;
        }

        .form-control {
            border: 1.5px solid #e2e8f0;
            border-radius: 12px !important;
            padding: 7px 10px;
            font-size: 12px;
            transition: all 0.3s ease;
            background-color: var(--bg-input);
            font-weight: 300 !important;
        }

        .form-control:focus {
            background-color: var(--clr-white);
            border-color: var(--clr-primary);
            box-shadow: 0 0 0 4px rgba(44, 62, 80, 0.1);
            color: var(--txt-main);
        }

        /* 6. Buttons */
        .btn-save-custom {
            background: var(--clr-primary);
            color: var(--clr-white);
            border: none;
            padding: 6px 12px;
            border-radius: 12px;
            font-weight: 500;
            font-size: 12px;
            display: flex;
            align-items: center;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
        }

        .btn-save-custom:hover {
            opacity: 0.9;
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(44, 62, 80, 0.3);
            color: var(--clr-white);
            background: var(--clr-primary);
        }
    </style>
</head>

<body class="login-page">

    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-12 col-sm-8 col-md-5">
                <div class="master-wrapper my-5">
                    <div class="text-center ">
                        <div class="login-logo-wrapper">
                            <img src="{{ asset('image/logo1.png') }}" alt="Logo KNMP" width="90">
                        </div>
                        <h6 class="fw-bold text-primary mb-1">Dashboard Pengawasan KNMP</h6>
                        <p class="tagline">Silakan masuk untuk akses dashboard</p>
                    </div>
                    <form action="{{ route('auth') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label-custom">Username</label>
                            <div class="input-group-modern">
                                <i class="bi bi-person"></i>
                                <input type="text" name="name" class="form-control"
                                    placeholder="Masukkan username" required autocomplete="username">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label-custom">Password</label>
                            <div class="input-group-modern">
                                <i class="bi bi-lock"></i>
                                <input type="password" name="password" class="form-control"
                                    placeholder="Masukkan password" required autocomplete="current-password">
                            </div>
                        </div>


                        <button type="submit" class="btn btn-save-custom w-100 justify-content-center">
                            Masuk Ke Sistem <i class="bi bi-arrow-right-short ms-2 fs-5"></i>
                        </button>
                    </form>
                    <p class="text-center tagline mt-4">
                        &copy; 2026 <strong>Dashboard Pengawasan KNMP</strong>
                    </p>
                </div>


            </div>
        </div>
    </div>

</body>

</html>
