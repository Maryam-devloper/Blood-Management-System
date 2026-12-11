
<?php
require_once "php/auth.php";
require_role("requester");

$name = htmlspecialchars($_SESSION["full_name"]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Blood Requests</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="form-card">

        <h1>My Blood Requests</h1>
        <p>Welcome, <?php echo $name; ?>!</p>
        <p>Track your submitted blood requests and donor responses.</p>

        <div id="requests">
            Loading your requests...
        </div>

        <p>
            <a href="requester-dashboard.php">Back to Dashboard</a>
        </p>

    </div>
</div>

<script src="my-requests.js"></script>

</body>
</html>
