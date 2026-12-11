
<?php

session_set_cookie_params([
    "httponly" => true,
    "samesite" => "Lax"
]);

session_start();

header("Content-Type: application/json");

// Only logged-in requesters can search donors.
if (
    !isset($_SESSION["user_id"]) ||
    $_SESSION["role"] !== "requester"
) {
    http_response_code(403);

    echo json_encode([
        "success" => false,
        "message" => "Please login as a requester."
    ]);

    exit;
}

require_once "db.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data)) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid request."
    ]);
    exit;
}

$blood_group = $data["blood_group"] ?? "";
$city = trim($data["city"] ?? "");

$allowedGroups = [
    "A+", "A-", "B+", "B-",
    "AB+", "AB-", "O+", "O-"
];

if (
    !in_array($blood_group, $allowedGroups, true) ||
    $city === ""
) {
    echo json_encode([
        "success" => false,
        "message" => "Please select a blood group and enter a city."
    ]);
    exit;
}

try {

    $sql = "SELECT
                u.full_name,
                u.city,
                d.blood_group
            FROM donors d
            INNER JOIN users u
                ON d.user_id = u.user_id
            WHERE d.blood_group = ?
              AND LOWER(u.city) = LOWER(?)
              AND d.availability = TRUE
              AND d.notification_consent = TRUE
              AND u.role = 'donor'
            ORDER BY u.full_name ASC";

    $stmt = $conn->prepare($sql);

    $stmt->execute([$blood_group, $city]);

    $donors = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "success" => true,
        "donors" => $donors
    ]);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Database search failed."
    ]);
}

?>
