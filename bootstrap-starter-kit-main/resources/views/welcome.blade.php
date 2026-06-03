<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="{{ app('settings')['theme'] ?? 'light' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
</head>

<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center fs-4" href="{{ url('/') }}">
                <i class="bi bi-boxes text-primary me-2"></i>
                <span class="fw-semibold">{{ config('app.name') }}</span>
            </a>
            <div class="d-flex gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-grid me-2"></i>Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-primary">Sign in</a>
                    <a href="{{ route('register') }}" class="btn btn-sm btn-primary">Get started</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="flex-shrink-0">
        <div class="px-4 py-5 text-center">
            <div class="col-lg-6 mx-auto">
                <h1 class="display-5 fw-bold text-body-emphasis mb-3">Bootstrap Starter Kit</h1>
                <p class="lead mb-4">
                    A simple and modern starter kit built with Laravel and Bootstrap 5. Everything you need to start
                    your next project.
                </p>
                <div class="d-flex justify-content-center gap-2">
                    <a href="{{ route('register') }}" class="btn btn-sm btn-primary px-4">
                        <i class="bi bi-rocket me-2"></i>Get Started
                    </a>
                    <a href="https://github.com/flightsadmin/bootstrap-starter-kit"
                        class="btn btn-sm btn-outline-secondary px-4" target="_blank">
                        <i class="bi bi-github me-2"></i>Source Code
                    </a>
                </div>
            </div>
        </div>

        <div class="container py-5">
            <div class="row g-4 row-cols-1 row-cols-md-3 text-center">
                <div class="col">
                    <i class="bi bi-lightning-charge fs-2 text-primary mb-3"></i>
                    <h3>Fast</h3>
                    <p class="text-muted">Built for speed and performance</p>
                </div>
                <div class="col">
                    <i class="bi bi-shield-check fs-2 text-primary mb-3"></i>
                    <h3>Secure</h3>
                    <p class="text-muted">Security features built-in</p>
                </div>
                <div class="col">
                    <i class="bi bi-gear fs-2 text-primary mb-3"></i>
                    <h3>Flexible</h3>
                    <p class="text-muted">Easy to customize</p>
                </div>
            </div>
        </div>

        <section class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <form class="p-4 rounded-4 border bg-white">
                        <div class="mb-4">
                            <h2 class="h4 mb-2">Kirim Pesan</h2>
                            <p class="text-muted mb-0">Gunakan kolom ini untuk mengirimkan saran atau melaporkan kendala teknis. Kami akan meninjau setiap masukan untuk meningkatkan aplikasi.</p>
                        </div>
                        <div class="mb-3">
                            <label for="feedbackName" class="form-label">Nama</label>
                            <input type="text" class="form-control" id="feedbackName" placeholder="Nama Anda">
                        </div>
                        <div class="mb-3">
                            <label for="feedbackEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="feedbackEmail" placeholder="Email untuk respon">
                        </div>
                        <div class="mb-3">
                            <label for="feedbackMessage" class="form-label">Pesan</label>
                            <textarea class="form-control" id="feedbackMessage" rows="5" placeholder="Tuliskan saran atau kendala teknis Anda di sini"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Kirim Pesan</button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer mt-auto py-2 border-top">
        <div class="container text-center">
            <span class="text-muted">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</span>
        </div>
    </footer>
</body>

</html>
