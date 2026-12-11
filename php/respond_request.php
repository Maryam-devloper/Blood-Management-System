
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

$request_id = filter_var(
    $data["request_id"] ?? null,
    FILTER_VALIDATE_INT
);

$response_status = $data["response_status"] ?? "";

if (
    $request_id === false ||
    $request_id < 1 ||
    !in_array($response_status, ["Accepted", "Declined"], true)
) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid response information."
    ]);
    exit;
}

try {

    // Find the logged-in user's donor ID.
    $donorSQL = "SELECT donor_id
                 FROM donors
                 WHERE user_id = ?";

    $donorStmt = $conn->prepare($donorSQL);

    $donorStmt->execute([$_SESSION["user_id"]]);

    $donor = $donorStmt->fetch(PDO::FETCH_ASSOC);

    if (!$donor) {
        echo json_encode([
            "success" => false,
            "message" => "Donor profile not found."
        ]);
        exit;
    }

    $donor_id = $donor["donor_id"];

    // Confirm that this request was actually notified to this donor.
    $checkSQL = "SELECT notification_id
                 FROM notifications
                 WHERE user_id = ?
                   AND request_id = ?";

    $checkStmt = $conn->prepare($checkSQL);

    $checkStmt->execute([
        $_SESSION["user_id"],
        $request_id
    ]);

    if (!$checkStmt->fetch()) {
        http_response_code(403);

        echo json_encode([
            "success" => false,
            "message" => "This request is not available to your account."
        ]);
        exit;
    }

    // Save the donor's response.
    $insertSQL = "INSERT INTO request_responses
                  (donor_id, request_id, response_status)
                  VALUES (?, ?, ?)";

    $insertStmt = $conn->prepare($insertSQL);

    $insertStmt->execute([
        $donor_id,
        $request_id,
        $response_status
    ]);

    // Mark the notification as read.
    $updateSQL = "UPDATE notifications
                  SET is_read = TRUE
                  WHERE user_id = ?
                    AND request_id = ?";

    $updateStmt = $conn->prepare($updateSQL);

    $updateStmt->execute([
        $_SESSION["user_id"],
        $request_id
    ]);

    // Update overall request status if the donor accepts.
    if ($response_status === "Accepted") {

        $statusSQL = "UPDATE blood_requests
                      SET status = 'Accepted'
                      WHERE request_id = ?";

        $statusStmt = $conn->prepare($statusSQL);

        $statusStmt->execute([$request_id]);
    }

    echo json_encode([
        "success" => true,
        "message" => "Your response has been saved: " . $response_status
    ]);

} catch (PDOException $e) {

    // SQLSTATE 23000 means a duplicate response or another constraint error.
    if ($e->getCode() === "23000") {

        echo json_encode([
            "success" => false,
            "message" => "You have already responded to this request."
        ]);

        exit;
    }

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to save your response."
    ]);
}

?>
