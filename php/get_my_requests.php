
<?php

require_once "auth.php";
require_role("requester");

header("Content-Type: application/json");

require_once "db.php";

try {

    $sql = "SELECT
                br.request_id,
                br.patient_name,
                br.blood_group,
                br.city,
                br.hospital_name,
                br.hospital_address,
                br.units_required,
                br.urgency,
                br.status,
                br.created_at,

                SUM(
                    CASE
                        WHEN rr.response_status = 'Accepted'
                        THEN 1 ELSE 0
                    END
                ) AS accepted_count,

                SUM(
                    CASE
                        WHEN rr.response_status = 'Declined'
                        THEN 1 ELSE 0
                    END
                ) AS declined_count

            FROM blood_requests br

            LEFT JOIN request_responses rr
                ON br.request_id = rr.request_id

            WHERE br.requester_id = ?

            GROUP BY br.request_id

            ORDER BY br.created_at DESC";

    $stmt = $conn->prepare($sql);

    $stmt->execute([$_SESSION["user_id"]]);

    $requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "success" => true,
        "requests" => $requests
    ]);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to retrieve your blood requests."
    ]);
}

?>
