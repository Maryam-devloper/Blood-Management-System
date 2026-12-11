
<?php

require_once "php/auth.php";
require_role("admin");

require_once "php/db.php";

$name = htmlspecialchars($_SESSION["full_name"]);

try {

    // Count all users.
    $totalUsers = $conn->query(
        "SELECT COUNT(*) FROM users"
    )->fetchColumn();

    // Count donors.
    $totalDonors = $conn->query(
        "SELECT COUNT(*) FROM users WHERE role = 'donor'"
    )->fetchColumn();

    // Count requesters.
    $totalRequesters = $conn->query(
        "SELECT COUNT(*) FROM users WHERE role = 'requester'"
    )->fetchColumn();

    // Count available donors.
    $availableDonors = $conn->query(
        "SELECT COUNT(*) FROM donors WHERE availability = 1"
    )->fetchColumn();

    // Count unavailable donors.
    $unavailableDonors = $conn->query(
        "SELECT COUNT(*) FROM donors WHERE availability = 0"
    )->fetchColumn();

    // Count all blood requests.
    $totalRequests = $conn->query(
        "SELECT COUNT(*) FROM blood_requests"
    )->fetchColumn();

    // Count pending requests.
    $pendingRequests = $conn->query(
        "SELECT COUNT(*) FROM blood_requests WHERE status = 'Pending'"
    )->fetchColumn();

    // Count accepted requests.
    $acceptedRequests = $conn->query(
        "SELECT COUNT(*) FROM blood_requests WHERE status = 'Accepted'"
    )->fetchColumn();

    // Count completed requests.
    $completedRequests = $conn->query(
        "SELECT COUNT(*) FROM blood_requests WHERE status = 'Completed'"
    )->fetchColumn();

    // Get latest five blood requests.
    $recentSQL = "SELECT
                    br.request_id,
                    br.patient_name,
                    br.blood_group,
                    br.city,
                    br.urgency,
                    br.status,
                    u.full_name AS requester_name

                  FROM blood_requests br

                  INNER JOIN users u
                    ON br.requester_id = u.user_id

                  ORDER BY br.created_at DESC
                  LIMIT 5";

    $recentRequests = $conn->query($recentSQL)
                           ->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    die("Unable to load dashboard information.");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <div class="form-card admin-dashboard">

        <h1>Admin Dashboard</h1>

        <p>Welcome, <?php echo $name; ?>!</p>

        <p>Monitor and manage your Blood Donor Finder system.</p>

        <hr>

        <h2>System Statistics</h2>

        <div class="admin-stats">

            <div class="stat-card">
                <h3>Total Users</h3>
                <p><?php echo $totalUsers; ?></p>
            </div>

            <div class="stat-card">
                <h3>Total Donors</h3>
                <p><?php echo $totalDonors; ?></p>
            </div>

            <div class="stat-card">
                <h3>Total Requesters</h3>
                <p><?php echo $totalRequesters; ?></p>
            </div>

            <div class="stat-card">
                <h3>Available Donors</h3>
                <p><?php echo $availableDonors; ?></p>
            </div>

            <div class="stat-card">
                <h3>Unavailable Donors</h3>
                <p><?php echo $unavailableDonors; ?></p>
            </div>

            <div class="stat-card">
                <h3>Total Blood Requests</h3>
                <p><?php echo $totalRequests; ?></p>
            </div>

            <div class="stat-card">
                <h3>Pending Requests</h3>
                <p><?php echo $pendingRequests; ?></p>
            </div>

            <div class="stat-card">
                <h3>Accepted Requests</h3>
                <p><?php echo $acceptedRequests; ?></p>
            </div>

            <div class="stat-card">
                <h3>Completed Requests</h3>
                <p><?php echo $completedRequests; ?></p>
            </div>

        </div>

        <hr>

        <h2>Recent Blood Requests</h2>

        <?php if (count($recentRequests) > 0): ?>

        <div class="table-container">

            <table class="admin-table">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Patient</th>
                        <th>Blood Group</th>
                        <th>City</th>
                        <th>Requester</th>
                        <th>Urgency</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($recentRequests as $request): ?>

                    <tr>
                        <td><?php echo htmlspecialchars($request["request_id"]); ?></td>

                        <td><?php echo htmlspecialchars($request["patient_name"]); ?></td>

                        <td><?php echo htmlspecialchars($request["blood_group"]); ?></td>

                        <td><?php echo htmlspecialchars($request["city"]); ?></td>

                        <td><?php echo htmlspecialchars($request["requester_name"]); ?></td>

                        <td><?php echo htmlspecialchars($request["urgency"]); ?></td>

                        <td><?php echo htmlspecialchars($request["status"]); ?></td>
                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

        <?php else: ?>

            <p>No blood requests have been submitted yet.</p>

        <?php endif; ?>

        <hr>

        <h2>Admin Management</h2>

        <p>
            <a href="admin-users.php">Manage Users</a>
        </p>

        <p>
            <a href="admin-requests.php">Manage Blood Requests</a>
        </p>

        <p>
            <a href="php/logout.php">
                <button type="button">Logout</button>
            </a>
        </p>

    </div>

</div>

</body>
</html>
