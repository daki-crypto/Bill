<?php

$logs = $logs ?? [];
$totalLogs = (int) ($total_logs ?? count($logs));
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Audit Trails</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
	<div class="container py-5">
		<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
			<div>
				<h1 class="h3 mb-1">Audit Trails</h1>
				<p class="text-muted mb-0">All recorded activity performed by admin and normal users.</p>
			</div>
			<div class="d-flex flex-column flex-md-row align-items-md-center gap-3">
				<div class="text-md-end">
					<div class="fw-semibold">Total Activity Records</div>
					<div class="display-6"><?= esc((string) $totalLogs) ?></div>
				</div>
				<form action="<?= site_url('logout') ?>" method="post" class="mb-0">
					<?= csrf_field() ?>
					<button type="submit" class="btn btn-outline-secondary">Logout</button>
				</form>
			</div>
		</div>

		<div class="card shadow-sm">
			<div class="card-body table-responsive">
				<table class="table table-hover align-middle mb-0">
					<thead>
						<tr>
							<th>User ID</th>
							<th>Name</th>
							<th>Role</th>
							<th>Email</th>
							<th>Action</th>
							<th>Description</th>
							<th>Date</th>
						</tr>
					</thead>
					<tbody>
						<?php if ($logs === []): ?>
							<tr>
								<td colspan="7" class="text-center text-muted py-5">No activity has been recorded yet.</td>
							</tr>
						<?php else: ?>
							<?php foreach ($logs as $log): ?>
								<tr>
									<td><?= esc((string) ($log['user_id'] ?? '')) ?></td>
									<td><?= esc($log['actor_name'] ?? 'Unknown user') ?></td>
									<td><span class="badge text-bg-secondary text-uppercase"><?= esc($log['actor_role'] ?? 'unknown') ?></span></td>
									<td><?= esc($log['actor_email'] ?? '') ?></td>
									<td><?= esc($log['action'] ?? '') ?></td>
									<td><?= esc($log['description'] ?? '') ?></td>
									<td><?= esc($log['created_at'] ?? '') ?></td>
								</tr>
							<?php endforeach; ?>
						<?php endif; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</body>
</html>
