
<?php

require_once "auth.php";
require_role("donor");

header("Content-Type: application/json");

require_once "db.php";

try {

    $sql = "SELECT
                u.full_name,
                u.email,
                u.phone,
                u.city,
                d.blood_group,
                d.availability,
                d.last_donation_date

            FROM users u

            INNER JOIN donors d
                ON u.user_id = d.user_id

            WHERE u.user_id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->execute([$_SESSION["user_id"]]);

    $profile = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$profile) {

        echo json_encode([
            "success" => false,
            "message" => "Donor profile not found."
        ]);

        exit;
    }

    echo json_encode([
        "success" => true,
        "profile" => $profile
    ]);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to load donor profile."
    ]);
}

?>
