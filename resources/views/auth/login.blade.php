<?php

use Illuminate\Support\Facades\DB;

$konf = DB::table('setting')->first();
?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>{{ $konf->instansi_setting }} | Ayam Sehat</title>

	<!-- SEO Meta Tags -->
	<meta name="description" content="{{ Str::limit(strip_tags($konf->tentang_setting), 155) }}">
	<meta name="keywords" content="{{ $konf->keyword_setting }}">
	<meta name="author" content="{{ $konf->instansi_setting }}">
	<meta name="robots" content="index, follow">

	<!-- Open Graph Meta -->
	<meta property="og:title" content="Login - {{ $konf->instansi_setting }}">
	<meta property="og:description" content="{{ Str::limit(strip_tags($konf->tentang_setting), 155) }}">
	<meta property="og:image" content="{{ asset('logo/'.$konf->logo_setting) }}">
	<meta property="og:url" content="{{ url()->current() }}">
	<meta property="og:type" content="website">

	<!-- Twitter Card -->
	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:title" content="Login - {{ $konf->instansi_setting }}">
	<meta name="twitter:description" content="{{ Str::limit(strip_tags($konf->tentang_setting), 155) }}">
	<meta name="twitter:image" content="{{ asset('logo/'.$konf->logo_setting) }}">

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
	<style>
		.bg-login {
			background: url('{{ asset(' web/images/1.jpg') }}') no-repeat center center;
			background-size: cover;
			background-attachment: fixed;
		}
	</style>
</head>

<body>
	<div class="container-login100" style="background: url('{{ asset('web/images/1.jpg') }}') no-repeat center center; background-size: cover; background-attachment: fixed;">


		<div class="limiter">
			<div class="container-login100">
				<div class="wrap-login100">
					<div class="login100-pic js-tilt" data-tilt>
						<img src="{{asset ('logo/'.$konf->logo_setting)}}" alt="IMG">
					</div>

					<form action="{{ route('login') }}" method="POST">
						{{-- csrf done --}}
						@csrf
						<span class="login100-form-title">
							Halaman Login
						</span>

						<div class="wrap-input100 validate-input" data-validate="Email yang valid wajib diisi: ex@abc.xyz">
							<input class="input100" type="text" name="email" placeholder="Email" required>
							<span class="focus-input100"></span>
							<span class="symbol-input100">
								<i class="fa fa-envelope" aria-hidden="true"></i>
							</span>
						</div>

						<div class="wrap-input100 validate-input" data-validate="Kata sandi wajib diisi">
							<input class="input100" type="password" name="password" placeholder="Kata Sandi" required>
							<span class="focus-input100"></span>
							<span class="symbol-input100">
								<i class="fa fa-lock" aria-hidden="true"></i>
							</span>
						</div>
						
						<div class="text-right p-t-12">
							<span class="txt1">
								Lupa
							</span>
							<a class="txt2" href="{{ route('password.request') }}">
								Kata Sandi?
							</a>
						</div>

						<div class="container-login100-form-btn">
							<button class="login100-form-btn" type="submit">
								Masuk
							</button>
						</div>




					</form>
				</div>
			</div>
		</div>
	</div>
	<footer class="footer-login">
		<p class="mb-0 text-white">&copy; {{ date('Y') }} {{ $konf->instansi_setting }} - Hak Cipta Dilindungi</p>
	</footer>

	<script src="web/vendor/jquery/jquery-3.2.1.min.js"></script>
	<script src="web/vendor/bootstrap/js/popper.js"></script>
	<script src="web/vendor/bootstrap/js/bootstrap.min.js"></script>
	<script src="web/vendor/select2/select2.min.js"></script>
	<script src="web/vendor/tilt/tilt.jquery.min.js"></script>
	<script>
		$('.js-tilt').tilt({
			scale: 1.1
		})
	</script>
	<script src="{{ asset('js/main.js') }}" defer></script>
</body>

</html>