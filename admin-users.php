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
    <title>Manage Users | Blood Donor System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container admin-dashboard">

    <h1>Manage Users</h1>
    <p>View and manage registered donors and requesters.</p>

    <a href="admin-dashboard.php">← Back to Dashboard</a>

    <div class="user-filters">

        <input
            type="text"
            id="searchInput"
            placeholder="Search by name or email..."
        >

        <select id="roleFilter">
            <option value="">All Roles</option>
            <option value="donor">Donors</option>
            <option value="requester">Requesters</option>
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

        <button type="button" id="resetBtn">Reset</button>

    </div>

    <p id="message"></p>

    <div class="table-container">

        <table class="admin-table">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>City</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody id="usersTableBody">
                <tr>
                    <td colspan="8">Loading users...</td>
                </tr>
            </tbody>

        </table>

    </div>

</div>

<script>
    const csrfToken = <?= json_encode($_SESSION["csrf_token"]) ?>;
</script>

<script src="admin-users.js"></script>

</body>
</html>