<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="csrf-token" content="{{ csrf_token() }}">

	<title>@yield('title', config('app.name', 'Laravel'))</title>

	<link
		href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
		rel="stylesheet"
		integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
		crossorigin="anonymous"
	>

	@stack('styles')
</head>
<body class="bg-light min-vh-100 d-flex flex-column">
	<header class="border-bottom bg-white py-3">
		<div class="container d-flex justify-content-between align-items-center">
			<a class="text-decoration-none fw-semibold fs-5 text-dark" href="{{ url('/') }}">
				{{ config('app.name', 'Laravel') }}
			</a>
			<nav class="navbar navbar-expand-lg bg-body-tertiary">
                <div class="container-fluid">
                    <a class="navbar-brand" href="#">Navbar</a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="{{ route('home') }}">Home</a>
                        </li>
                        <li class="nav-item">
                            @if(Auth::check())
								<label>{{ Auth::user()->name }}</label>
								<form action="{{ route('users.logout') }}" method="POST" class="d-inline">
									@csrf
									<button type="submit" class="btn btn-link nav-link">Logout</button>
								</form>
                            @else
                                <a class="nav-link" href="{{ route('login') }}">Login</a>
                            @endif
                        </li>
                    </ul>
                    </div>
                </div>
            </nav>
		</div>
	</header>

	<main class="flex-grow-1 d-flex align-items-center py-5">
		<div class="container" style="max-width: 640px;">
			<div class="card border-0 shadow-sm">
				<div class="">
					@yield('content')
				</div>
			</div>
		</div>
	</main>

	<footer class="py-3 text-center text-muted small">
		&copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}
	</footer>

	<script
		src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
		integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
		crossorigin="anonymous"
	></script>

	@stack('scripts')
</body>
</html>
