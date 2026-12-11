
<?php

require_once "auth.php";
require_role("requester");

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

$patient_name = trim($data["patient_name"] ?? "");
$blood_group = $data["blood_group"] ?? "";
$city = trim($data["city"] ?? "");
$hospital_name = trim($data["hospital_name"] ?? "");
$hospital_address = trim($data["hospital_address"] ?? "");
$contact_number = trim($data["contact_number"] ?? "");

$units_required = filter_var(
    $data["units_required"] ?? null,
    FILTER_VALIDATE_INT
);

$urgency = $data["urgency"] ?? "";

$allowedGroups = [
    "A+", "A-", "B+", "B-",
    "AB+", "AB-", "O+", "O-"
];

$allowedCities = [
    "Karachi", "Lahore", "Islamabad",
    "Rawalpindi", "Wah Cantt", "Peshawar",
    "Quetta", "Multan", "Faisalabad", "Hyderabad"
];

$allowedUrgencies = ["Normal", "Urgent", "Emergency"];

if (
    $patient_name === "" ||
    strlen($patient_name) > 100 ||
    !in_array($blood_group, $allowedGroups, true) ||
    !in_array($city, $allowedCities, true) ||
    $hospital_name === "" ||
    strlen($hospital_name) > 150 ||
    $hospital_address === "" ||
    strlen($hospital_address) > 255 ||
    !preg_match('/^[0-9+\-\s()]{7,20}$/', $contact_number) ||
    $units_required === false ||
    $units_required < 1 ||
    $units_required > 100 ||
    !in_array($urgency, $allowedUrgencies, true)
) {
    echo json_encode([
        "success" => false,
        "message" => "Please enter valid information in all fields."
    ]);
    exit;
}

try {

    $conn->beginTransaction();

    // 1. Save the blood request.
    $sql = "INSERT INTO blood_requests
            (
                requester_id,
                patient_name,
                blood_group,
                city,
                hospital_name,
                hospital_address,
                contact_number,
                units_required,
                urgency
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $_SESSION["user_id"],
        $patient_name,
        $blood_group,
        $city,
        $hospital_name,
        $hospital_address,
        $contact_number,
        $units_required,
        $urgency
    ]);

    $request_id = $conn->lastInsertId();

    // 2. Find matching available donors.
    $donorSQL = "SELECT d.donor_id, d.user_id
                 FROM donors d
                 INNER JOIN users u ON d.user_id = u.user_id
                 WHERE d.blood_group = ?
                   AND LOWER(u.city) = LOWER(?)
                   AND d.availability = TRUE
                   AND d.notification_consent = TRUE
                   AND u.role = 'donor'";

    $donorStmt = $conn->prepare($donorSQL);
    $donorStmt->execute([$blood_group, $city]);

    $matchingDonors = $donorStmt->fetchAll(PDO::FETCH_ASSOC);

    // 3. Create a notification for every matching donor.
    $message = "New " . $blood_group .
               " blood request in " . $city .
               ". Please view the request.";

    $notificationSQL = "INSERT INTO notifications
                        (user_id, request_id, message)
                        VALUES (?, ?, ?)";

    $notificationStmt = $conn->prepare($notificationSQL);

    foreach ($matchingDonors as $donor) {
        $notificationStmt->execute([
            $donor["user_id"],
            $request_id,
            $message
        ]);
    }

    // 4. Update request status if donors were notified.
    if (count($matchingDonors) > 0) {

        $updateSQL = "UPDATE blood_requests
                      SET status = 'Notified'
                      WHERE request_id = ?";

        $updateStmt = $conn->prepare($updateSQL);
        $updateStmt->execute([$request_id]);
    }

    $conn->commit();

    echo json_encode([
        "success" => true,
        "message" => count($matchingDonors) > 0
            ? "Request submitted! Matching donors have been notified."
            : "Request submitted! No matching donors were found yet.",
        "notified_count" => count($matchingDonors)
    ]);

} catch (PDOException $e) {

    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to submit request. Please try again."
    ]);
}

?>
