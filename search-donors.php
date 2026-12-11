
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
    <title>Search Blood Donors</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="form-card">

        <h1>Find Blood Donors</h1>
        <p>Welcome, <?php echo $name; ?>!</p>

        <form id="searchForm">

            <label for="blood_group">Required Blood Group</label>
            <select id="blood_group" required>
                <option value="">Select Blood Group</option>
                <option value="A+">A+</option>
                <option value="A-">A-</option>
                <option value="B+">B+</option>
                <option value="B-">B-</option>
                <option value="AB+">AB+</option>
                <option value="AB-">AB-</option>
                <option value="O+">O+</option>
                <option value="O-">O-</option>
            </select>

            <label for="city">Select City</label>

            <select id="city" required>
                <option value="">Select Your City</option>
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

            <button type="submit">Search Donors</button>

        </form>

        <div id="results"></div>

        <p>
            <a href="requester-dashboard.php">
                Back to Dashboard
            </a>
        </p>

    </div>
</div>

<script src="search-donors.js"></script>
</body>
</html>
