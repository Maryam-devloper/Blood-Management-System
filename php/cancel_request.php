
<?php

require_once "auth.php";
require_role("requester");

header("Content-Type: application/json");

require_once "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$request_id = filter_var(
    $data["request_id"] ?? null,
    FILTER_VALIDATE_INT
);

if ($request_id === false || $request_id < 1) {

    echo json_encode([
        "success" => false,
        "message" => "Invalid request ID."
    ]);

    exit;
}

try {

    $sql = "UPDATE blood_requests
            SET status = 'Cancelled'
            WHERE request_id = ?
              AND requester_id = ?
              AND status IN ('Pending', 'Notified', 'Accepted')";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $request_id,
        $_SESSION["user_id"]
    ]);

    if ($stmt->rowCount() > 0) {

        echo json_encode([
            "success" => true,
            "message" => "Blood request cancelled successfully."
        ]);

    } else {

        echo json_encode([
            "success" => false,
            "message" => "Request not found or cannot be cancelled."
        ]);

    }

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to cancel request."
    ]);

}

?>
