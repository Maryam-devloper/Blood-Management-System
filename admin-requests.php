<?php
require_once "php/auth.php";
require_role("admin");

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Blood Requests</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container admin-dashboard">

    <h1>Manage Blood Requests</h1>
    <p>View and manage blood requests submitted by users.</p>

    <a href="admin-dashboard.php">← Back to Dashboard</a>

    <div class="user-filters">

        <input
            type="text"
            id="searchInput"
            placeholder="Search patient or hospital..."
        >

        <select id="bloodGroupFilter">
            <option value="">All Blood Groups</option>
            <option value="A+">A+</option>
            <option value="A-">A-</option>
            <option value="B+">B+</option>
            <option value="B-">B-</option>
            <option value="AB+">AB+</option>
            <option value="AB-">AB-</option>
            <option value="O+">O+</option>
            <option value="O-">O-</option>
        </select>

        <select id="cityFilter">
            <option value="">All Cities</option>
            <option value="Karachi">Karachi</option>
            <option value="Lahore">Lahore</option>
            <option value="Islamabad">Islamabad</option>
            <option value="Rawalpindi">Rawalpindi</option>
            <option value="Wah Cantt">Wah Cantt</option>
            <option value="Peshawar">Peshawar</option>
            <option value="Quetta">Quetta</option>
            <option value="Multan">Multan</option>
            <option value="Faisalabad">Faisalabad</option>
            <option value="Hyderabad">Hyderabad</option>
        </select>

        <select id="statusFilter">
            <option value="">All Statuses</option>
            <option value="Pending">Pending</option>
            <option value="Notified">Notified</option>
            <option value="Accepted">Accepted</option>
            <option value="Completed">Completed</option>
            <option value="Cancelled">Cancelled</option>
        </select>

        <button type="button" id="resetBtn">Reset</button>

    </div>

    <p id="message"></p>

    <div class="table-container">

        <table class="admin-table">

            <thead>
                <tr>
                    <th>Request ID</th>
                    <th>Patient</th>
                    <th>Requester</th>
                    <th>Blood Group</th>
                    <th>City</th>
                    <th>Hospital</th>
                    <th>Contact</th>
                    <th>Units</th>
                    <th>Urgency</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Update Status</th>
                </tr>
            </thead>

            <tbody id="requestsTableBody">
                <tr>
                    <td colspan="12">Loading requests...</td>
                </tr>
            </tbody>

        </table>

    </div>

</div>

<script>
    const csrfToken = <?= json_encode($_SESSION["csrf_token"]) ?>;
</script>

<script src="admin-requests.js"></script>

</body>
</html>