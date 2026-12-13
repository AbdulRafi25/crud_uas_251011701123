<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login Backend Admin &middot; Medika Hospital</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('template/assets/css/fontawesome-all.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/app-bootstrap.css') }}" />
</head>
<body class="login-page d-flex align-items-center py-5">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-10 col-md-7 col-lg-5 col-xl-4">
                <div class="mr-login-box p-4 p-md-5">
                    <div class="mb-4 pb-3 border-bottom mr-border-subtle">
                        <div class="mr-kicker mb-2">Medika Hospital &middot; Panel Internal</div>
                        <h1 class="h4 fw-bold text-white mb-1">Backend Admin Login</h1>
                        <p class="text-white-50 small mb-0">Masuk dengan username dan password admin.</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger small py-2" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    @if (session('status'))
                        <div class="alert alert-success small py-2" role="status">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.login.store') }}" novalidate>
                        @csrf
                        <div class="mb-3">
                            <label for="username" class="form-label fw-semibold small">Username</label>
                            <input type="text" name="username" id="username" value="{{ old('username') }}"
                                class="form-control @error('username') is-invalid @enderror"
                                placeholder="Masukkan username admin" autocomplete="username" autofocus />
                        </div>
                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold small">Password</label>
                            <input type="password" name="password" id="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Masukkan password" autocomplete="current-password" />
                        </div>
                        <button type="submit" class="btn btn-mr-purple w-100 py-2">
                            Masuk ke Panel Admin
                        </button>
                    </form>

                    <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top mr-border-subtle small text-white-50">
                        <span>Rekayasa Web &middot; SI UNPAM</span>
                        <span class="mr-brand-dot" title="Sistem aktif"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
