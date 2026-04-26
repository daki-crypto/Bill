<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Login</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="<?= base_url('assets/login.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">
	<div class="container">
		<div class="row justify-content-center align-items-center min-vh-100">
			<div class="col-12 col-xl-10">
				<div class="card border-0 shadow-sm">
					<div class="row g-0 align-items-stretch login-layout">
						<div class="col-lg-6">
							<div class="card-body p-4 login-panel">
								<div class="text-center text-lg-start mb-4 login-brand-wrap">
									<img src="<?= base_url('assets/images/billmologo.png') ?>" alt="System Logo" class="img-fluid login-logo">
								</div>
								<?php if (session()->getFlashdata('message')): ?>
									<div class="alert alert-success" role="alert">
										<?= esc(session()->getFlashdata('message')) ?>
									</div>
								<?php endif; ?>
								<?php if (session()->getFlashdata('error')): ?>
									<div class="alert alert-danger" role="alert">
										<?= esc(session()->getFlashdata('error')) ?>
									</div>
								<?php endif; ?>
								<form action="<?= site_url('login') ?>" method="post">
									<?= csrf_field() ?>

									<div class="mb-3">
										<label for="email" class="form-label">Email</label>
										<input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" required>
									</div>

									<div class="mb-3">
										<label for="password" class="form-label">Password</label>
										<input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
									</div>

									<div class="d-flex justify-content-between align-items-center mb-4">
										<div class="form-check">
											<input class="form-check-input" type="checkbox" id="remember" name="remember">
											<label class="form-check-label" for="remember">Remember me</label>
										</div>
										<a href="#" class="text-decoration-none">Forgot password?</a>
									</div>

									<div class="d-grid">
										<button type="submit" class="btn btn-primary">Login</button>
									</div>
								</form>
							</div>
						</div>
						<div class="col-lg-6">
							<div class="login-illustration login-illustration-logo">
								<div class="login-illustration-inner">
									<img src="<?= base_url('assets/images/billmologo.png') ?>" alt="BillMo Logo" class="img-fluid login-illustration-logo-image">
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
