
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

    <title>Donor Profile</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">
    <div class="form-card">

        <h1>My Donor Profile</h1>

        <p>Welcome, <?php echo $name; ?>!</p>

        <div id="profileMessage"></div>

        <form id="profileForm">

            <label for="full_name">Full Name</label>
            <input type="text" id="full_name" maxlength="100" required>

            <label for="email">Email Address</label>
            <input type="email" id="email" readonly>

            <label for="phone">Phone Number</label>
            <input type="tel" id="phone" maxlength="20" required>

            <label for="city">City</label>
            <select id="city" required>
                <option value="">Select City</option>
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

            <label for="blood_group">Blood Group</label>
            <input type="text" id="blood_group" readonly>

            <label for="availability">Donation Availability</label>
            <select id="availability" required>
                <option value="1">Available</option>
                <option value="0">Unavailable</option>
            </select>

            <label for="last_donation_date">Last Donation Date</label>
            <input type="date" id="last_donation_date">

            <button type="submit" id="saveButton">
                Update Profile
            </button>

        </form>

        <p>
            <a href="donor-dashboard.php">Back to Dashboard</a>
        </p>

    </div>
</div>

<script src="donor-profile.js"></script>

</body>
</html>
