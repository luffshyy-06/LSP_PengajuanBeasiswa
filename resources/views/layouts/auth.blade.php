
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Autentikasi') - Beasiswa LSP</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .auth-card {
            width: 100%;
            max-width: 480px;
            background: white;
            border-radius: 14px;
            padding: 32px;
            box-shadow: 0 4px 20px rgba(0,0,0,.07);
        }

        .auth-brand {
            color: #1d4ed8;
            font-size: 24px;
            font-weight: bold;
        }
    </style>

    @stack('styles')
</head>

<body>

    <div class="container py-4">
        <div class="auth-card mx-auto">

            <div class="text-center mb-4">
                <div class="auth-brand">
                    <i class="bi bi-mortarboard-fill"></i>
                    Beasiswa LSP
                </div>

                <p class="text-muted mt-2 mb-0">
                    Sistem Informasi Pendaftaran Beasiswa
                </p>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>
</html>
