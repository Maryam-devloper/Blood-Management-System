
<?php
require_once "php/auth.php";
require_role("donor");

$name = htmlspecialchars($_SESSION["full_name"]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Donor Notifications</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">
    <div class="form-card">

        <h1>Blood Request Notifications</h1>

        <p>Welcome, <?php echo $name; ?>!</p>

        <p>Here you can view matching blood requests.</p>

        <div id="notifications">
            Loading notifications...
        </div>

        <p>
            <a href="donor-dashboard.php">
                Back to Dashboard
            </a>
        </p>

    </div>
</div>

<script src="donor-notifications.js"></script>

</body>
</html>
