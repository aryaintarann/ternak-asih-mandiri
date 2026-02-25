<?php

use Illuminate\Support\Facades\DB;

$konf = DB::table('setting')->first();
?>

<!DOCTYPE html>
<html lang="id">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Buat Kata Sandi Baru | {{ $konf->instansi_setting }}</title>

	<!-- Favicon -->
	<link rel="icon" href="{{ asset('logo/'.$konf->logo_setting) }}" type="image/png" sizes="32x32">

	<!-- Stylesheets -->
	<link rel="stylesheet" href="{{ asset('web/vendor/bootstrap/css/bootstrap.min.css') }}">
	<link rel="stylesheet" href="{{ asset('fonts/font-awesome-4.7.0/css/font-awesome.min.css') }}">
	<link rel="stylesheet" href="{{ asset('web/vendor/animate/animate.css') }}">
	<link rel="stylesheet" href="{{ asset('web/vendor/css-hamburgers/hamburgers.min.css') }}">
	<link rel="stylesheet" href="{{ asset('web/vendor/select2/select2.min.css') }}">
	<link rel="stylesheet" href="{{ asset('web/css/util.css') }}">
	<link rel="stylesheet" href="{{ asset('web/css/main.css') }}">
</head>

<body>
	<div class="container-login100" style="background: url('{{ asset('web/images/1.jpg') }}') no-repeat center center; background-size: cover; background-attachment: fixed;">

		<div class="limiter">
			<div class="container-login100">
				<div class="wrap-login100">
					<div class="login100-pic js-tilt" data-tilt>
						<img src="{{ asset('logo/'.$konf->logo_setting) }}" alt="IMG">
					</div>

					<form class="login100-form validate-form" method="POST" action="{{ route('password.update') }}">
						@csrf

						{{-- Token reset (wajib, tersembunyi) --}}
						<input type="hidden" name="token" value="{{ $request->route('token') }}">

						<span class="login100-form-title">
							Buat Kata Sandi Baru
						</span>

						<p class="text-center" style="color: #666; font-size: 14px; margin-bottom: 20px;">
							Masukkan kata sandi baru Anda di bawah ini.
						</p>

						{{-- Pesan error --}}
						@if ($errors->any())
							<div class="alert alert-danger" style="border-radius: 6px; font-size: 14px;">
								<ul class="mb-0 pl-3">
									@foreach ($errors->all() as $error)
										<li>{{ $error }}</li>
									@endforeach
								</ul>
							</div>
						@endif

						{{-- Email (readonly, diisi otomatis dari link) --}}
						<div class="wrap-input100 validate-input">
							<input class="input100" type="email" name="email"
								value="{{ old('email', $request->email) }}"
								placeholder="Alamat Email" readonly
								style="background-color: #f5f5f5; cursor: not-allowed;">
							<span class="focus-input100"></span>
							<span class="symbol-input100">
								<i class="fa fa-envelope" aria-hidden="true"></i>
							</span>
						</div>

						{{-- Password Baru --}}
						<div class="wrap-input100 validate-input" data-validate="Kata sandi wajib diisi">
							<input class="input100" type="password" name="password"
								placeholder="Kata Sandi Baru" required autocomplete="new-password">
							<span class="focus-input100"></span>
							<span class="symbol-input100">
								<i class="fa fa-lock" aria-hidden="true"></i>
							</span>
						</div>

						{{-- Konfirmasi Password --}}
						<div class="wrap-input100 validate-input" data-validate="Konfirmasi kata sandi wajib diisi">
							<input class="input100" type="password" name="password_confirmation"
								placeholder="Konfirmasi Kata Sandi Baru" required autocomplete="new-password">
							<span class="focus-input100"></span>
							<span class="symbol-input100">
								<i class="fa fa-lock" aria-hidden="true"></i>
							</span>
						</div>

						<div class="container-login100-form-btn">
							<button class="login100-form-btn" type="submit">
								Simpan Kata Sandi Baru
							</button>
						</div>

						<div class="text-center p-t-136">
							<a class="txt2" href="{{ route('login') }}">
								<i class="fa fa-long-arrow-left m-l-5" aria-hidden="true"></i>
								Kembali ke Halaman Login
							</a>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
	<footer class="footer-login">
		<p class="mb-0 text-white">&copy; {{ date('Y') }} {{ $konf->instansi_setting }} - Hak Cipta Dilindungi</p>
	</footer>

	<script src="{{ asset('web/vendor/jquery/jquery-3.2.1.min.js') }}"></script>
	<script src="{{ asset('web/vendor/bootstrap/js/popper.js') }}"></script>
	<script src="{{ asset('web/vendor/bootstrap/js/bootstrap.min.js') }}"></script>
	<script src="{{ asset('web/vendor/select2/select2.min.js') }}"></script>
	<script src="{{ asset('web/vendor/tilt/tilt.jquery.min.js') }}"></script>
	<script>
		$('.js-tilt').tilt({
			scale: 1.1
		})
	</script>
	<script src="{{ asset('js/main.js') }}"></script>
</body>

</html>
