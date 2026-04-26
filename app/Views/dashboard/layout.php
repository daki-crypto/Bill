<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Billing Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <div class="col-md-2 bg-dark text-white min-vh-100 p-3">
            <h4>Dashboard</h4>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="#" class="btn btn-outline-light w-75 text-start">Home</a></li>
                <li class="nav-item">
                    <a href="<?= site_url('admin/manage-users') ?>" class="btn btn-outline-light w-75 text-start">Users</a></li>
                <li class="nav-item">
                    <a href="#" class="btn btn-outline-light w-75 text-start">Bills</a></li>
                <li class="nav-item">
                    <a href="#" class="btn btn-outline-light w-75 text-start">Audit Logs</a></li>
                <li class="nav-item">
                    <a href="#" class="btn btn-outline-light w-75 text-start">Logout</a></li>
            </ul>
        </div>

        <div class="col-md-10 p-4">

            <h1 class="mb-4">Dashboard Overview</h1>

            <div class="row g-3 mb-4">

                <div class="col-md-3">
                    <div class="card text-bg-primary">
                        <div class="card-body">
                            <h5 class="card-title">Total Users</h5>
                            <h3><?php echo $total_users; ?></h3>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card text-bg-warning">
                        <div class="card-body">
                            <h5 class="card-title">Total Bills</h5>
                            <h3><?php echo $total_bills; ?></h3>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card text-bg-danger">
                        <div class="card-body">
                            <h5 class="card-title">Total Revenue</h5>
                            <h3>₱<?php echo $total_revenue; ?></h3>
                        </div>
                    </div>
                </div>

            </div>

            <div class="card mb-4">
                <div class="card-header">
                    Recent Bills
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Billing Month</th>
                                <th>Units</th>
                                <th>Rate</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($bills as $bill): ?>
                            <tr>
                                <td><?php echo $bill['name']; ?></td>
                                <td><?php echo $bill['billing_month']; ?></td>
                                <td><?php echo $bill['units_consumed']; ?></td>
                                <td><?php echo $bill['rate_per_unit']; ?></td>
                                <td>₱<?php echo $bill['total_amount']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    Recent Activity Logs
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>User ID</th>
                                <th>Action</th>
                                <th>Description</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($logs as $log): ?>
                            <tr>
                                <td><?php echo $log['user_id']; ?></td>
                                <td><?php echo $log['action']; ?></td>
                                <td><?php echo $log['description']; ?></td>
                                <td><?php echo $log['created_at']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>