<?php

use Illuminate\Support\Facades\DB;

$konf = DB::table('setting')->first();
?>

<!DOCTYPE html>
<html lang="id">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Lupa Kata Sandi | {{ $konf->instansi_setting }}</title>

	<!-- SEO Meta Tags -->
	<meta name="description" content="{{ Str::limit(strip_tags($konf->tentang_setting), 155) }}">
	<meta name="keywords" content="{{ $konf->keyword_setting }}">
	<meta name="author" content="{{ $konf->instansi_setting }}">
	<meta name="robots" content="index, follow">

	<!-- Open Graph Meta -->
	<meta property="og:title" content="Lupa Kata Sandi - {{ $konf->instansi_setting }}">
	<meta property="og:description" content="{{ Str::limit(strip_tags($konf->tentang_setting), 155) }}">
	<meta property="og:image" content="{{ asset('logo/'.$konf->logo_setting) }}">
	<meta property="og:url" content="{{ url()->current() }}">
	<meta property="og:type" content="website">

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
						<img src="{{asset ('logo/'.$konf->logo_setting)}}" alt="IMG">
					</div>

					<form class="login100-form validate-form" action="{{ route('password.email') }}" method="POST">
						@csrf
						<span class="login100-form-title">
							Lupa Kata Sandi
						</span>

						<p class="text-center" style="color: #666; font-size: 14px; margin-bottom: 20px;">
							Masukkan email Anda dan kami akan mengirimkan tautan untuk mereset kata sandi.
						</p>

						{{-- Pesan sukses setelah email terkirim --}}
						@if (session('status'))
							<div class="alert alert-success" role="alert" style="border-radius: 6px; font-size: 14px;">
								<i class="fa fa-check-circle"></i>
								{{ session('status') }}
							</div>
						@endif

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

						<div class="wrap-input100 validate-input" data-validate="Masukkan email yang valid">
							<input class="input100" type="email" name="email" placeholder="Alamat Email" value="{{ old('email') }}" required autofocus>
							<span class="focus-input100"></span>
							<span class="symbol-input100">
								<i class="fa fa-envelope" aria-hidden="true"></i>
							</span>
						</div>

						<div class="container-login100-form-btn">
							<button class="login100-form-btn" type="submit">
								Kirim Tautan Reset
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
