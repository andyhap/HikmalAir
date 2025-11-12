<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Daftar | HikmalAir</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font dan CSS -->
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/registeruser.css') }}">
</head>
<body>
    <div class="container-fluid fade-in d-flex align-items-center justify-content-center min-vh-100">
        <div class="row w-100 d-flex justify-content-center align-items-center flex-lg-row flex-column px-3">

            <!-- LEFT SECTION (ngikut loginuser.css tapi gak ubah CSS form) -->
            <div class="col-lg-6 col-md-12 col-12 left-section text-center text-lg-start mb-4 mb-lg-0">
                <img src="/images/logoNoBorder.png" alt="HikmalAir Logo" class="logo mb-3">
                <div class="separator d-none d-lg-inline-block"></div>
                <div class="slogan mt-3">
                    <h1>Where Every<br>Journey Becomes<br><span class="legacy">a Legacy!</span></h1>
                </div>
            </div>

            <!-- FORM SECTION (pakai gaya registeruser.css apa adanya) -->
            <div class="col-lg-4 col-md-8 col-12">
                <div class="form-section">
                    <h2>Sign Up</h2>

                    @if (session('success'))
                        <div style="color: green; margin-bottom: 10px;">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div style="color:red; margin-bottom: 10px;">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('actionregister') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="input-group col-md-6">
                                <label for="first_name">Nama Depan</label>
                                <input type="text" id="first_name" name="first_name" required value="{{ old('first_name') }}">
                                @error('first_name')
                                    <div style="color:red; font-size:0.8em; margin-top: -8px; margin-bottom: 5px;">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="input-group col-md-6">
                                <label for="last_name">Nama Belakang</label>
                                <input type="text" id="last_name" name="last_name" required value="{{ old('last_name') }}">
                                @error('last_name')
                                    <div style="color:red; font-size:0.8em; margin-top: -8px; margin-bottom: 5px;">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="input-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" required value="{{ old('email') }}">
                        </div>

                        <div class="input-group">
                            <label for="phone">Nomor HP</label>
                            <input type="tel" id="phone" name="phone" required value="{{ old('phone') }}">
                        </div>

                        <div class="input-group">
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username" required value="{{ old('username') }}">
                        </div>

                        <div class="input-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" required>
                        </div>

                        <div class="input-group">
                            <label for="password_confirmation">Konfirmasi Password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" required>
                        </div>

                        <div class="checkbox">
                            <label>
                                <input type="checkbox" name="terms" required>
                                dengan ini, anda menyetujui segala kebijakan dari maskapai kami
                            </label>
                        </div>

                        <div class="actions">
                            <a href="/login">Sudah memiliki akun</a>
                            <button type="submit">Buat akun</button>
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
