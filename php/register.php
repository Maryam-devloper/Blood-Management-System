<?php

header("Content-Type: application/json");

require_once "db.php";

// Read data sent by JavaScript
$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data)) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid request."
    ]);
    exit;
}

// Get form values
$name = trim($data["full_name"] ?? "");
$email = trim($data["email"] ?? "");
$password = $data["password"] ?? "";
$phone = trim($data["phone"] ?? "");
$city = trim($data["city"] ?? "");
$role = $data["role"] ?? "";
$bloodGroup = $data["blood_group"] ?? "";
$consent = $data["consent"] ?? false;

// Check common required fields
if (
    $name === "" ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !is_string($password) ||
    strlen($password) < 8 ||
    $phone === "" ||
    $city === ""
) {
    echo json_encode([
        "success" => false,
        "message" => "Please enter valid information. Password must be at least 8 characters."
    ]);
    exit;
}

// Only allow these two roles
if (!in_array($role, ["donor", "requester"], true)) {
    echo json_encode([
        "success" => false,
        "message" => "Please select a valid account type."
    ]);
    exit;
}

// Validate donor-specific information
$validGroups = ["A+", "A-", "B+", "B-", "AB+", "AB-", "O+", "O-"];

if ($role === "donor") {

    if (
        !in_array($bloodGroup, $validGroups, true) ||
        $consent !== true
    ) {
        echo json_encode([
            "success" => false,
            "message" => "Select your blood group and accept the contact consent."
        ]);
        exit;
    }
}

try {

    // Start transaction
    $conn->beginTransaction();

    // Securely hash password
    $hashedPassword = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    // Insert account into users table
    $sql = "INSERT INTO users
            (full_name, email, password_hash, phone, city, role)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $name,
        $email,
        $hashedPassword,
        $phone,
        $city,
        $role
    ]);

    // Get the new user's ID
    $userId = $conn->lastInsertId();

    // Only donors get a record in donors table
    if ($role === "donor") {

        $sql = "INSERT INTO donors
                (user_id, blood_group, availability, notification_consent)
                VALUES (?, ?, TRUE, TRUE)";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            $userId,
            $bloodGroup
        ]);
    }

    // Save changes
    $conn->commit();

    echo json_encode([
        "success" => true,
        "message" => $role === "donor"
            ? "Donor registration successful!"
            : "Requester registration successful!"
    ]);

} catch (PDOException $e) {

    // Undo incomplete database changes
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    if ($e->getCode() == "23000") {
        $message = "This email is already registered.";
    } else {
        $message = "Registration failed. Please check your information.";
    }

    echo json_encode([
        "success" => false,
        "message" => $message
    ]);
}
?>