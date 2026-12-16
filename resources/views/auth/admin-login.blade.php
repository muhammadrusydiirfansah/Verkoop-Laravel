<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Admin | Verkoop</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/typography.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>

<body class="admin-auth-page">
    <main class="admin-login-card">
        <a class="admin-login-brand" href="{{ route('home') }}" aria-label="Kembali ke website Verkoop">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Logo Verkoop">
            <span>Verkoop <small>Admin</small></span>
        </a>

        <div class="admin-login-heading">
            <span class="admin-eyebrow">AREA ADMINISTRATOR</span>
            <h1>Selamat datang</h1>
            <p>Masuk untuk mengelola informasi Verkoop.</p>
        </div>

        @if (session('status'))
            <div class="admin-alert admin-alert-success" role="status">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="admin-alert admin-alert-error" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.login.store') }}" method="POST" class="admin-login-form">
            @csrf

            <label for="email">Email</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                autocomplete="username"
                required
                autofocus
                class="@error('email') is-invalid @enderror">

            <label for="password">Password</label>
            <input
                id="password"
                name="password"
                type="password"
                autocomplete="current-password"
                required
                class="@error('password') is-invalid @enderror">

            <label class="admin-remember">
                <input type="checkbox" name="remember" value="1">
                <span>Ingat saya di perangkat ini</span>
            </label>

            <button type="submit" class="admin-button admin-button-primary">
                Masuk ke Dashboard
                <i class="bi bi-arrow-right"></i>
            </button>
        </form>

        <a class="admin-back-link" href="{{ route('home') }}">
            <i class="bi bi-arrow-left"></i>
            Kembali ke website
        </a>
    </main>
</body>

</html>
