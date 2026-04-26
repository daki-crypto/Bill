<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Local User Dashboard</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="<?= base_url('assets/dashboard.css') ?>" rel="stylesheet">
</head>
<body class="dashboard-body">
<?php
$billCount = is_array($bills ?? null) ? count($bills) : 0;
$logCount = is_array($logs ?? null) ? count($logs) : 0;
$latestBill = $billCount > 0 ? $bills[0] : null;
$computedBill = is_array($computed_bill ?? null) ? $computed_bill : null;
$formInput = is_array($form_input ?? null) ? $form_input : [];
$computeMessage = $compute_message ?? null;
$currentUserEmail = session('email') ?? 'user@gmail.com';
$formClientName = trim((string) ($formInput['client_name'] ?? ''));
$formClientAddress = trim((string) ($formInput['client_address'] ?? ''));
$formMeterNumber = trim((string) ($formInput['meter_number'] ?? ''));
$formBillingMonth = trim((string) ($formInput['billing_month'] ?? ''));
$formUnitsConsumed = trim((string) ($formInput['units_consumed'] ?? ''));
$initialRatePerUnit = $computedBill !== null ? number_format((float) ($computedBill['rate_per_unit'] ?? 0), 2, '.', '') : '';
$initialTotalAmount = $computedBill !== null ? number_format((float) ($computedBill['total_amount'] ?? 0), 2, '.', '') : '';
$initialClientName = $computedBill['client_name'] ?? 'No client selected';
$initialClientAddress = $computedBill['client_address'] ?? 'No address provided';
$initialMeterNumber = $computedBill['meter_number'] ?? 'No meter number provided';
$initialEnergyCharge = number_format((float) ($computedBill['energy_charge'] ?? 0), 2);
$initialServiceFee = number_format((float) ($computedBill['service_fee'] ?? 0), 2);
$initialTotalPreview = number_format((float) ($computedBill['total_amount'] ?? 0), 2);
$initialPeriod = $computedBill['billing_month'] ?? 'Waiting for input.';
$currentUserName = session('name') ?? 'User';
?>
<div class="dashboard-shell">
	<div class="dashboard-frame">
		<aside class="dashboard-sidebar">
			<div class="brand-mark brand-mark-logo">
				<img src="<?= base_url('assets/images/billmologo.png') ?>" alt="BillMo Logo" class="brand-logo-image">
			</div>
			<div class="brand-title">BillMo Local</div>

			<div class="sidebar-section-label">Navigation</div>
			<nav class="sidebar-nav">
				<a href="#overview" class="sidebar-nav-link is-active">
					<span>Overview</span>
					<span>01</span>
				</a>
				<a href="#compute-bill" class="sidebar-nav-link">
					<span>Compute Bill</span>
					<span>02</span>
				</a>
				<a href="#billing-history" class="sidebar-nav-link">
					<span>Billing History</span>
					<span>03</span>
				</a>
				<a href="#action-trails" class="sidebar-nav-link">
					<span>My Action Trails</span>
					<span>04</span>
				</a>
			</nav>

			<form action="<?= site_url('logout') ?>" method="post" class="logout-form">
				<?= csrf_field() ?>
				<button type="submit" class="logout-button">Logout</button>
			</form>
		</aside>

		<main class="dashboard-main">
			<?php if (session()->getFlashdata('message')): ?>
				<div class="alert alert-success dashboard-alert" role="alert">
					<?= esc(session()->getFlashdata('message')) ?>
				</div>
			<?php endif; ?>
			<?php if ($computeMessage !== null): ?>
				<div class="alert alert-success dashboard-alert" role="alert">
					<?= esc($computeMessage) ?>
				</div>
			<?php endif; ?>

			<div class="topbar-card">
				<div>
					<div class="eyebrow">Normal User Workspace</div>
					<h1 class="topbar-title">Billing dashboard</h1>
				</div>
				<div class="topbar-actions">
					<span class="role-pill">Role: Local User</span>
					<a href="#compute-bill" class="primary-chip">Start Computation</a>
				</div>
			</div>

			<section id="overview" class="hero-card">
				<div class="hero-grid">
					<div class="hero-content">
						<div class="eyebrow">Daily Overview</div>
						<h2 class="hero-title">WELCOME, <?= esc($currentUserName) ?></h2>
						<div class="hero-chip-row">
							<a href="#compute-bill" class="primary-chip">Compute Electric Bill</a>
							<a href="#action-trails" class="secondary-chip">View Action Trails</a>
						</div>
					</div>
					<div class="hero-side">
						<div class="summary-card">
							<div class="summary-logo-wrap">
								<img src="<?= base_url('assets/images/billmologo.png') ?>" alt="BillMo Logo" class="summary-logo-image">
							</div>
							<div class="summary-title">Latest Bill Total</div>
							<div class="summary-value">₱<?= esc(number_format((float) ($latestBill['total_amount'] ?? 0), 2)) ?></div>
						</div>
					</div>
				</div>
			</section>

			<section class="metric-grid">
				<div class="stat-card">
					<div class="metric-label">Bills In History</div>
					<div class="metric-value"><?= esc((string) $billCount) ?></div>
				</div>
				<div class="stat-card">
					<div class="metric-label">Activity Entries</div>
					<div class="metric-value"><?= esc((string) $logCount) ?></div>
				</div>
			</section>

			<div class="local-grid">
				<section id="compute-bill" class="panel-card">
					<div class="panel-header">
						<div>
							<div class="eyebrow">Computation</div>
							<h3 class="panel-title">Client bill estimator</h3>
						</div>
					</div>

					<form id="bill-compute-form" class="row g-3 compute-form" action="<?= site_url('local/compute') ?>" method="post">
						<?= csrf_field() ?>
						<div class="col-md-6">
							<label for="client-name" class="form-label">Client Name</label>
							<input id="client-name" name="client_name" type="text" class="form-control" value="<?= esc($formClientName) ?>">
						</div>
						<div class="col-md-6">
							<label for="client-address" class="form-label">Address</label>
							<input id="client-address" name="client_address" type="text" class="form-control" value="<?= esc($formClientAddress) ?>">
						</div>
						<div class="col-md-6">
							<label for="meter-number" class="form-label">Meter Number</label>
							<input id="meter-number" name="meter_number" type="text" class="form-control" value="<?= esc($formMeterNumber) ?>">
						</div>
						<div class="col-md-6">
							<label for="billing-month" class="form-label">Billing Month</label>
							<input id="billing-month" name="billing_month" type="month" class="form-control" value="<?= esc($formBillingMonth) ?>" aria-describedby="billing-month-format">
							<div id="billing-month-format" class="form-text">Format: YYYY-MM</div>
						</div>
						<div class="col-md-4">
							<label for="meter-reading" class="form-label">Units Consumed</label>
							<input id="meter-reading" name="units_consumed" type="number" class="form-control" min="0" step="0.01" value="<?= esc($formUnitsConsumed) ?>">
						</div>
						<div class="col-md-4">
							<label for="rate-per-unit" class="form-label">Rate Per Unit</label>
							<input id="rate-per-unit" class="form-control" value="<?= esc($initialRatePerUnit) ?>" readonly disabled>
							<div class="form-text">Tiered rates: 1-200 KW = P10.00, 201-500 KW = P13.00, 501 KW and above = P15.00.</div>
						</div>
						<div class="col-md-4">
							<label for="total-amount-display" class="form-label">Total Amount</label>
							<input id="total-amount-display" class="form-control" value="<?= esc($initialTotalAmount) ?>" readonly disabled>
							<input id="service-fee" name="service_fee" type="hidden" value="0">
						</div>
						<div class="col-12 d-flex flex-wrap gap-2 pt-2">
							<button type="submit" class="primary-chip">Compute Total</button>
						</div>
					</form>
				</section>

				<aside class="panel-card">
					<div class="panel-header">
						<div>
							<div class="eyebrow">Preview</div>
							<h3 class="panel-title">Computed summary</h3>
						</div>
					</div>

					<div class="summary-stack">
						<div class="summary-line">
							<span>Client</span>
							<strong id="result-client"><?= esc($initialClientName) ?></strong>
						</div>
						<div class="summary-line">
							<span>Address</span>
							<strong id="result-address"><?= esc($initialClientAddress) ?></strong>
						</div>
						<div class="summary-line">
							<span>Meter Number</span>
							<strong id="result-meter"><?= esc($initialMeterNumber) ?></strong>
						</div>
						<div class="summary-line">
							<span>Energy Charge</span>
							<strong id="result-energy">₱<?= esc($initialEnergyCharge) ?></strong>
						</div>
						<div class="summary-line">
							<span>Service Fee</span>
							<strong id="result-service">₱<?= esc($initialServiceFee) ?></strong>
						</div>
						<div class="summary-line">
							<span class="fw-semibold">Total Amount</span>
							<strong class="result-total" id="result-total">₱<?= esc($initialTotalPreview) ?></strong>
						</div>
					</div>
					<div class="summary-line mt-3">
						<span>Period</span>
						<strong id="result-period"><?= esc($initialPeriod) ?></strong>
					</div>
				</aside>
			</div>

			<section id="billing-history" class="panel-card">
				<div class="panel-header">
					<div>
						<div class="eyebrow">Billing History</div>
						<h3 class="panel-title">Your recent bill computations</h3>
					</div>
				</div>

				<div class="table-shell table-responsive">
					<table class="table dashboard-table align-middle mb-0">
						<thead>
							<tr>
								<th>Client</th>
								<th>Billing Month</th>
								<th>Units</th>
								<th>Rate</th>
								<th>Total</th>
							</tr>
						</thead>
						<tbody>
							<?php if ($billCount === 0): ?>
								<tr>
									<td colspan="5" class="empty-copy">No billing history is available yet for this user.</td>
								</tr>
							<?php else: ?>
								<?php foreach ($bills as $bill): ?>
									<tr>
										<td><?= esc($bill['name'] ?? 'Unknown client') ?></td>
										<td><?= esc($bill['billing_month'] ?? 'Not set') ?></td>
										<td><?= esc($bill['units_consumed'] ?? '0') ?></td>
										<td>₱<?= esc(number_format((float) ($bill['rate_per_unit'] ?? 0), 2)) ?></td>
										<td><span class="table-accent">₱<?= esc(number_format((float) ($bill['total_amount'] ?? 0), 2)) ?></span></td>
									</tr>
								<?php endforeach; ?>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</section>

			<section id="action-trails" class="panel-card">
				<div class="panel-header">
					<div>
						<div class="eyebrow">Activity</div>
						<h3 class="panel-title">Your recent action trails</h3>
					</div>
				</div>

				<div class="table-shell table-responsive">
					<table class="table dashboard-table align-middle mb-0">
						<thead>
							<tr>
								<th>User ID</th>
								<th>Action</th>
								<th>Description</th>
								<th>Date</th>
							</tr>
						</thead>
						<tbody>
							<?php if ($logCount === 0): ?>
								<tr>
									<td colspan="4" class="empty-copy">No action trails are available yet for this user.</td>
								</tr>
							<?php else: ?>
								<?php foreach ($logs as $log): ?>
									<tr>
										<td><?= esc($log['user_id'] ?? '') ?></td>
										<td><span class="table-accent"><?= esc($log['action'] ?? '') ?></span></td>
										<td><?= esc($log['description'] ?? '') ?></td>
										<td><?= esc($log['created_at'] ?? '') ?></td>
									</tr>
								<?php endforeach; ?>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</section>
		</main>
	</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/local-dashboard.js') ?>"></script>
</body>
</html>