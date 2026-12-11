
<?php

require_once "auth.php";
require_role("donor");

header("Content-Type: application/json");

require_once "db.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data)) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid request."
    ]);
    exit;
}

$full_name = trim($data["full_name"] ?? "");
$phone = trim($data["phone"] ?? "");
$city = $data["city"] ?? "";
$availability = $data["availability"] ?? "";
$last_donation_date = $data["last_donation_date"] ?? "";

$allowedCities = [
    "Karachi", "Lahore", "Islamabad",
    "Rawalpindi", "Wah Cantt", "Peshawar",
    "Quetta", "Multan", "Faisalabad", "Hyderabad"
];

if (
    $full_name === "" ||
    strlen($full_name) > 100 ||
    !preg_match('/^[0-9+\-\s()]{7,20}$/', $phone) ||
    !in_array($city, $allowedCities, true) ||
    !in_array((string)$availability, ["0", "1"], true)
) {
    echo json_encode([
        "success" => false,
        "message" => "Please enter valid profile information."
    ]);
    exit;
}

// Validate donation date if provided.
if ($last_donation_date !== "") {

    $date = DateTime::createFromFormat(
        "!Y-m-d",
        $last_donation_date
    );

    if (
        !$date ||
        $date->format("Y-m-d") !== $last_donation_date ||
        $last_donation_date > date("Y-m-d")
    ) {
        echo json_encode([
            "success" => false,
            "message" => "Please enter a valid past donation date."
        ]);
        exit;
    }
} else {
    $last_donation_date = null;
}

try {

    $conn->beginTransaction();

    // Update users table.
    $userSQL = "UPDATE users
                SET full_name = ?, phone = ?, city = ?
                WHERE user_id = ?";

    $userStmt = $conn->prepare($userSQL);

    $userStmt->execute([
        $full_name,
        $phone,
        $city,
        $_SESSION["user_id"]
    ]);

    // Update donors table.
    $donorSQL = "UPDATE donors
                 SET availability = ?,
                     last_donation_date = ?
                 WHERE user_id = ?";

    $donorStmt = $conn->prepare($donorSQL);

    $donorStmt->execute([
        (int)$availability,
        $last_donation_date,
        $_SESSION["user_id"]
    ]);

    $conn->commit();

    // Update session name too.
    $_SESSION["full_name"] = $full_name;

    echo json_encode([
        "success" => true,
        "message" => "Donor profile updated successfully!"
    ]);

} catch (PDOException $e) {

    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to update donor profile."
    ]);
}

?>
