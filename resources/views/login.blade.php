<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Login | HikmalAir</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font dan CSS -->
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/loginuser.css') }}">
</head>

<body>
    <div class="container-fluid fade-in d-flex align-items-center justify-content-center min-vh-100">
        <div class="row w-100 d-flex justify-content-center align-items-center flex-lg-row flex-column px-3">

            <!-- Left Section -->
            <div class="col-lg-6 col-md-12 col-12 left-section text-center text-lg-start mb-4 mb-lg-0">
                <img src="/images/logoNoBorder.png" alt="HikmalAir Logo" class="logo mb-3">
                <div class="separator d-none d-lg-inline-block"></div>
                <div class="slogan mt-3">
                    <h1>Where Every<br>Journey Becomes<br><span class="legacy">a Legacy!</span></h1>
                </div>
            </div>

            <!-- Form Section -->
            <div class="col-lg-4 col-md-8 col-12">
                <div class="form-section">

                    <h2>Login</h2>

                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="m-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('actionlogin') }}" method="POST">
                        @csrf
                        <div class="input-group">
                            <label for="email_or_username">Email atau Username</label>
                            <input type="text" id="email_or_username" name="email_or_username" value="{{ old('email_or_username') }}" required autofocus>
                            @error('email_or_username')
                                <div style="color:red; font-size:0.8em; margin-top: 5px;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="input-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" required>
                            @error('password')
                                <div style="color:red; font-size:0.8em; margin-top: 5px;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="actions">
                            <a href="{{ route('register') }}">Belum punya akun?</a>
                            <button type="submit">Masuk</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
