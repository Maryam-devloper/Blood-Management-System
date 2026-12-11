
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
    <title>Submit Blood Request</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">
    <div class="form-card">

        <h1>Submit Blood Request</h1>
        <p>Welcome, <?php echo $name; ?>!</p>
        <p>Enter the details of the required blood donation.</p>

        <form id="requestForm">

            <label for="patient_name">Patient Name</label>
            <input type="text" id="patient_name"
                   maxlength="100" required>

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

            <label for="hospital_name">Hospital Name</label>
            <input type="text" id="hospital_name"
                   maxlength="150" required>

            <label for="hospital_address">Hospital Address</label>
            <textarea id="hospital_address"
                      maxlength="255" required></textarea>

            <label for="contact_number">Contact Number</label>
            <input type="tel" id="contact_number"
                   maxlength="20" required>

            <label for="units_required">Units Required</label>
            <input type="number" id="units_required"
                   min="1" max="100" required>

            <label for="urgency">Urgency Level</label>
            <select id="urgency" required>
                <option value="Normal">Normal</option>
                <option value="Urgent">Urgent</option>
                <option value="Emergency">Emergency</option>
            </select>

            <button type="submit" id="submitButton">
                Submit Blood Request
            </button>

            <p id="message"></p>

        </form>

        <p>
            <a href="requester-dashboard.php">
                Back to Dashboard
            </a>
        </p>

    </div>
</div>

<script src="request-blood.js"></script>

</body>
</html>
