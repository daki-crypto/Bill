<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Manage Users</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="<?= base_url('assets/manage-users.css') ?>" rel="stylesheet">
</head>
<body class="manage-users-body">
<div class="manage-shell">
	<div class="manage-frame">
		<aside class="manage-sidebar">
			<div class="manage-brand-wrap">
				<img src="<?= base_url('assets/images/billmologo.png') ?>" alt="BillMo Logo" class="manage-logo">
				<div>
					<div class="manage-eyebrow">Admin Control</div>
					<div class="manage-brand-title">BillMo</div>
				</div>
			</div>

			<nav class="manage-nav">
				<a href="<?= site_url('admin') ?>" class="manage-nav-link">Dashboard</a>
				<a href="<?= site_url('admin/manage-users') ?>" class="manage-nav-link is-active">Manage Users</a>
				<a href="<?= site_url('admin#audit-trails') ?>" class="manage-nav-link">Audit Trails</a>
			</nav>
		</aside>

		<main class="manage-main">
			<section class="manage-hero-card">
				<div>
					<div class="manage-eyebrow">Workspace</div>
					<h1 class="manage-title">Manage Users</h1>
				</div>
				<div class="manage-total-pill">Total Users: <?= esc($total_users) ?></div>
			</section>

			<div id="alert-box" class="alert d-none manage-alert" role="alert"></div>

			<div class="manage-grid">
				<div class="manage-form-stack">
					<section class="manage-card">
						<div class="manage-card-header">Add User</div>
						<div class="manage-card-body">
							<form id="create-user-form" class="manage-form-grid">
								<div>
									<label for="create-name" class="form-label">Name</label>
									<input type="text" id="create-name" name="name" class="form-control">
								</div>
								<div>
									<label for="create-email" class="form-label">Email</label>
									<input type="email" id="create-email" name="email" class="form-control" required>
								</div>
								<div>
									<label for="create-role" class="form-label">Role</label>
									<select id="create-role" name="role" class="form-select">
										<option value="user">Local</option>
										<option value="admin">Admin</option>
									</select>
								</div>
								<div>
									<label for="create-password" class="form-label">Password</label>
									<input type="password" id="create-password" name="password" class="form-control" required>
								</div>
								<button type="submit" class="btn btn-primary manage-primary-btn">Create User</button>
							</form>
						</div>
					</section>

					<section class="manage-card">
						<div class="manage-card-header">Edit User</div>
						<div class="manage-card-body">
							<form id="edit-user-form" class="manage-form-grid">
								<input type="hidden" id="edit-id" name="id">
								<div>
									<label for="edit-name" class="form-label">Name</label>
									<input type="text" id="edit-name" name="name" class="form-control">
								</div>
								<div>
									<label for="edit-email" class="form-label">Email</label>
									<input type="email" id="edit-email" name="email" class="form-control">
								</div>
								<div>
									<label for="edit-role" class="form-label">Role</label>
									<select id="edit-role" name="role" class="form-select">
										<option value="user">Local</option>
										<option value="admin">Admin</option>
									</select>
								</div>
								<div>
									<label for="edit-password" class="form-label">New Password</label>
									<input type="password" id="edit-password" name="password" class="form-control">
								</div>
								<div class="manage-action-row">
									<button type="submit" class="btn manage-secondary-btn">Update User</button>
									<button type="button" id="clear-edit-form" class="btn manage-ghost-btn">Clear</button>
								</div>
							</form>
						</div>
					</section>
				</div>

				<div class="manage-content-stack">
					<section class="manage-card manage-card-wide">
						<div class="manage-card-header manage-card-header-split">
							<span>User Accounts</span>
							<button type="button" id="refresh-users" class="btn manage-ghost-btn manage-compact-btn">Refresh</button>
						</div>
						<div class="manage-card-body table-responsive">
							<table class="table manage-table align-middle mb-0" id="users-table">
								<thead>
									<tr>
										<th>ID</th>
										<th>Name</th>
										<th>Email</th>
										<th>Role</th>
										<th class="text-center">Actions</th>
									</tr>
								</thead>
								<tbody>
									<?php if ($users === []): ?>
										<tr>
											<td colspan="5" class="text-center text-muted">No users found. Use the form to create the first account.</td>
										</tr>
									<?php else: ?>
										<?php foreach ($users as $user): ?>
											<tr data-user='<?= esc(json_encode([
													'id' => (int) ($user['id'] ?? 0),
													'name' => (string) ($user['name'] ?? ''),
													'email' => (string) ($user['email'] ?? ''),
													'role' => (string) ($user['role'] ?? 'user'),
												]), 'attr') ?>'>
												<td><?= esc($user['id'] ?? '') ?></td>
												<td><?= esc($user['name'] ?? '') ?></td>
												<td><?= esc($user['email'] ?? '') ?></td>
												<td><span class="manage-role-pill"><?= esc($user['role'] ?? 'user') ?></span></td>
												<td class="text-center">
													<div class="manage-table-actions">
														<button type="button" class="btn manage-table-btn manage-table-btn-edit js-edit-user">Edit</button>
														<button type="button" class="btn manage-table-btn manage-table-btn-delete js-delete-user">Delete</button>
													</div>
												</td>
											</tr>
										<?php endforeach; ?>
									<?php endif; ?>
								</tbody>
							</table>
						</div>
					</section>

					<section class="manage-card manage-video-card">
						<div class="manage-card-body">
							<video class="manage-video" autoplay muted loop playsinline>
								<source src="<?= base_url('assets/video/electric.mp4') ?>" type="video/mp4">
							</video>
						</div>
					</section>
				</div>
			</div>
		</main>
	</div>
</div>

<script>
	const usersEndpoint = '<?= site_url('admin/users') ?>';
	const manageUsersPage = '<?= site_url('admin/manage-users') ?>';
	const alertBox = document.getElementById('alert-box');
	const createForm = document.getElementById('create-user-form');
	const editForm = document.getElementById('edit-user-form');
	const usersTableBody = document.querySelector('#users-table tbody');
	const refreshButton = document.getElementById('refresh-users');
	const clearEditButton = document.getElementById('clear-edit-form');

	function showAlert(message, type = 'success') {
		alertBox.className = `alert alert-${type}`;
		alertBox.textContent = message;
	}

	function clearEditForm() {
		editForm.reset();
		document.getElementById('edit-id').value = '';
	}

	function hydrateEditForm(user) {
		document.getElementById('edit-id').value = user.id || '';
		document.getElementById('edit-name').value = user.name || '';
		document.getElementById('edit-email').value = user.email || '';
		document.getElementById('edit-role').value = user.role || 'user';
		document.getElementById('edit-password').value = '';
	}

	function renderRows(users) {
		if (!Array.isArray(users) || users.length === 0) {
			usersTableBody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">No users found. Use the form to create the first account.</td></tr>';
			return;
		}

		usersTableBody.innerHTML = users.map((user) => {
			const encodedUser = JSON.stringify({
				id: Number(user.id || 0),
				name: user.name || '',
				email: user.email || '',
				role: user.role || 'user',
			}).replace(/"/g, '&quot;');

			return `
				<tr data-user="${encodedUser}">
					<td>${user.id ?? ''}</td>
					<td>${user.name ?? ''}</td>
					<td>${user.email ?? ''}</td>
					<td><span class="manage-role-pill">${user.role ?? 'user'}</span></td>
					<td class="text-center">
						<div class="manage-table-actions">
							<button type="button" class="btn manage-table-btn manage-table-btn-edit js-edit-user">Edit</button>
							<button type="button" class="btn manage-table-btn manage-table-btn-delete js-delete-user">Delete</button>
						</div>
					</td>
				</tr>`;
		}).join('');
	}

	async function fetchUsers() {
		const response = await fetch(usersEndpoint, {
			headers: {
				'X-Requested-With': 'XMLHttpRequest',
			},
		});

		if (!response.ok) {
			throw new Error('Unable to load users.');
		}

		const payload = await response.json();
		renderRows(payload.users || []);
	}

	async function createUser(event) {
		event.preventDefault();
		const formData = new FormData(createForm);

		const response = await fetch(usersEndpoint, {
			method: 'POST',
			body: formData,
			headers: {
				'X-Requested-With': 'XMLHttpRequest',
			},
		});

		const payload = await response.json().catch(() => ({}));
		if (!response.ok) {
			throw new Error(payload.error || 'Failed to create user.');
		}

		createForm.reset();
		showAlert('User created successfully.');
		await fetchUsers();
	}

	async function updateUser(event) {
		event.preventDefault();
		const userId = document.getElementById('edit-id').value;
		if (!userId) {
			showAlert('Select a user to update first.', 'warning');
			return;
		}

		const payload = {
			name: document.getElementById('edit-name').value,
			email: document.getElementById('edit-email').value,
			role: document.getElementById('edit-role').value,
			password: document.getElementById('edit-password').value,
		};

		const response = await fetch(`${usersEndpoint}/${userId}`, {
			method: 'PUT',
			headers: {
				'Content-Type': 'application/json',
				'X-Requested-With': 'XMLHttpRequest',
			},
			body: JSON.stringify(payload),
		});

		const responsePayload = await response.json().catch(() => ({}));
		if (!response.ok) {
			throw new Error(responsePayload.error || 'Failed to update user.');
		}

		showAlert('User updated successfully.');
		clearEditForm();
		await fetchUsers();
	}

	async function deleteUser(userId) {
		const response = await fetch(`${usersEndpoint}/${userId}`, {
			method: 'DELETE',
			headers: {
				'X-Requested-With': 'XMLHttpRequest',
			},
		});

		const payload = await response.json().catch(() => ({}));
		if (!response.ok) {
			throw new Error(payload.error || 'Failed to delete user.');
		}

		showAlert('User deleted successfully.', 'secondary');
		clearEditForm();
		await fetchUsers();
	}

	createForm.addEventListener('submit', (event) => {
		createUser(event).catch((error) => showAlert(error.message, 'danger'));
	});

	editForm.addEventListener('submit', (event) => {
		updateUser(event).catch((error) => showAlert(error.message, 'danger'));
	});

	clearEditButton.addEventListener('click', clearEditForm);
	refreshButton.addEventListener('click', () => {
		fetchUsers()
			.then(() => showAlert('User list refreshed.', 'info'))
			.catch((error) => showAlert(error.message, 'danger'));
	});

	usersTableBody.addEventListener('click', (event) => {
		const button = event.target.closest('button');
		if (!button) {
			return;
		}

		const row = button.closest('tr');
		const user = JSON.parse(row.dataset.user || '{}');

		if (button.classList.contains('js-edit-user')) {
			hydrateEditForm(user);
			showAlert(`Editing user #${user.id}.`, 'info');
			return;
		}

		if (button.classList.contains('js-delete-user')) {
			if (confirm(`Delete user #${user.id}?`)) {
				deleteUser(user.id).catch((error) => showAlert(error.message, 'danger'));
			}
		}
	});

	if (window.location.href === manageUsersPage) {
		clearEditForm();
	}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
