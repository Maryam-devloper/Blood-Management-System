
<?php

require_once "auth.php";
require_role("donor");

header("Content-Type: application/json");

require_once "db.php";

try {

    $sql = "SELECT
                n.notification_id,
                n.request_id,
                n.message,
                br.patient_name,
                br.blood_group,
                br.city,
                br.hospital_name,
                br.hospital_address,
                br.units_required,
                br.urgency,
                rr.response_status

            FROM notifications n

            INNER JOIN blood_requests br
                ON n.request_id = br.request_id

            LEFT JOIN donors d
                ON d.user_id = n.user_id

            LEFT JOIN request_responses rr
                ON rr.request_id = n.request_id
                AND rr.donor_id = d.donor_id

            WHERE n.user_id = ?

            ORDER BY n.created_at DESC";

    $stmt = $conn->prepare($sql);

    $stmt->execute([$_SESSION["user_id"]]);

    $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "success" => true,
        "notifications" => $notifications
    ]);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to retrieve notifications."
    ]);
}

?>
