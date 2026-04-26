<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Admin Dashboard</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="<?= base_url('assets/dashboard.css') ?>" rel="stylesheet">
</head>
<body class="dashboard-body">
<?php
$totalUsers = (int) ($total_users ?? count($users ?? []));
$totalAuditLogs = (int) ($total_logs ?? count($logs ?? []));
$latestLog = $logs[0] ?? null;
$currentUserName = session('name') ?? 'Administrator';
?>
<div class="dashboard-shell">
	<div class="dashboard-frame">
		<aside class="dashboard-sidebar">
			<div class="brand-mark brand-mark-logo">
				<img src="<?= base_url('assets/images/billmologo.png') ?>" alt="BillMo Logo" class="brand-logo-image">
			</div>
			<div class="brand-title">BillMo Admin</div>

			<div class="sidebar-section-label">Navigation</div>
			<nav class="sidebar-nav">
				<a href="<?= site_url('admin') ?>" class="sidebar-nav-link is-active">
					<span>Dashboard</span>
					<span>01</span>
				</a>
				<a href="<?= site_url('admin/manage-users') ?>" class="sidebar-nav-link">
					<span>Manage Users</span>
					<span>02</span>
				</a>
				<a href="#audit-trails" class="sidebar-nav-link">
					<span>Audit Trails</span>
					<span>03</span>
				</a>
			</nav>

			<form action="<?= site_url('logout') ?>" method="post" class="logout-form">
				<?= csrf_field() ?>
				<button type="submit" class="logout-button">Logout</button>
			</form>
		</aside>

		<main class="dashboard-main">
			<div class="topbar-card">
				<div>
					<div class="eyebrow">Admin Workspace</div>
					<h1 class="topbar-title">Operations dashboard</h1>
				</div>
				<div class="topbar-actions">
					<span class="role-pill">Role: Admin</span>
					<a href="<?= site_url('admin/manage-users') ?>" class="primary-chip">Open User Manager</a>
				</div>
			</div>

			<section class="hero-card">
				<div class="hero-grid">
					<div class="hero-content">
						<div class="eyebrow">System Overview</div>
						<h2 class="hero-title">WELCOME, <?= esc($currentUserName) ?></h2>
						<div class="hero-chip-row">
							<a href="#users" class="primary-chip">View Users</a>
							<a href="#audit-trails" class="secondary-chip">Jump to Audit Logs</a>
						</div>
					</div>
					<div class="hero-side">
						<div class="summary-card">
							<div class="summary-logo-wrap">
								<img src="<?= base_url('assets/images/billmologo.png') ?>" alt="BillMo Logo" class="summary-logo-image">
							</div>
							<div class="summary-title">Latest Audit Timestamp</div>
							<div class="summary-value"><?= esc($latestLog['created_at'] ?? 'No logs yet') ?></div>
						</div>
					</div>
				</div>
			</section>

			<section class="metric-grid">
				<div class="stat-card">
					<div class="metric-label">Registered Users</div>
					<div class="metric-value"><?= esc((string) $totalUsers) ?></div>
				</div>
				<div class="stat-card">
					<div class="metric-label">Audit Entries</div>
					<div class="metric-value"><?= esc((string) $totalAuditLogs) ?></div>
				</div>
				<div class="stat-card">
					<div class="metric-label">Panels Available</div>
					<div class="metric-value">2</div>
				</div>
			</section>

			<div class="admin-grid">
				<section id="users" class="panel-card">
					<div class="panel-header">
						<div>
							<div class="eyebrow">Accounts</div>
							<h3 class="panel-title">User directory</h3>
						</div>
						<a href="<?= site_url('admin/manage-users') ?>" class="ghost-chip">Manage users</a>
					</div>

					<div class="table-shell table-responsive">
						<table class="table dashboard-table table-striped align-middle">
							<thead>
								<tr>
									<th>ID</th>
									<th>Name</th>
									<th>Email</th>
									<th>Role</th>
								</tr>
							</thead>
							<tbody>
								<?php if ($users === []): ?>
									<tr>
										<td colspan="4" class="empty-copy">No users found. Create records in the users table to populate this dashboard.</td>
									</tr>
								<?php else: ?>
									<?php foreach ($users as $user): ?>
										<tr>
											<td><?= esc($user['id'] ?? '') ?></td>
											<td><?= esc($user['name'] ?? '') ?></td>
											<td><?= esc($user['email'] ?? '') ?></td>
											<td><span class="table-accent"><?= esc($user['role'] ?? 'user') ?></span></td>
										</tr>
									<?php endforeach; ?>
								<?php endif; ?>
							</tbody>
						</table>
					</div>
				</section>

				<section id="audit-trails" class="panel-card audit-stream-landscape">
					<div class="panel-header">
						<div>
							<div class="eyebrow">Monitoring</div>
							<h3 class="panel-title">Audit stream</h3>
						</div>
					</div>

					<div class="table-shell table-responsive">
						<table class="table dashboard-table table-hover align-middle">
							<thead>
								<tr>
									<th>User ID</th>
									<th>Action</th>
									<th>Description</th>
									<th>Date</th>
								</tr>
							</thead>
							<tbody>
								<?php if ($logs === []): ?>
									<tr>
										<td colspan="4" class="empty-copy">No audit logs found. Audit entries will appear here when admin actions are recorded.</td>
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
			</div>
		</main>
	</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>