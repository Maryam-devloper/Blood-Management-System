<?php

require_once "auth.php";
require_role("admin");

require_once "db.php";

header("Content-Type: application/json");

try {

    // GET: Fetch all blood requests
    if ($_SERVER["REQUEST_METHOD"] === "GET") {

        $search = trim($_GET["search"] ?? "");
        $bloodGroup = $_GET["blood_group"] ?? "";
        $city = $_GET["city"] ?? "";
        $status = $_GET["status"] ?? "";

        $sql = "SELECT
                    br.request_id,
                    br.patient_name,
                    br.blood_group,
                    br.city,
                    br.hospital_name,
                    br.hospital_address,
                    br.contact_number,
                    br.units_required,
                    br.urgency,
                    br.status,
                    br.created_at,
                    u.full_name AS requester_name
                FROM blood_requests br
                INNER JOIN users u
                    ON br.requester_id = u.user_id
                WHERE 1 = 1";

        $params = [];

        // Search patient name or hospital
        if ($search !== "") {
            $sql .= " AND (
                br.patient_name LIKE ?
                OR br.hospital_name LIKE ?
            )";

            $params[] = "%$search%";
            $params[] = "%$search%";
        }

        // Filter by blood group
        $allowedGroups = [
            "A+", "A-", "B+", "B-",
            "AB+", "AB-", "O+", "O-"
        ];

        if ($bloodGroup !== "") {

            if (!in_array($bloodGroup, $allowedGroups, true)) {
                throw new Exception("Invalid blood group filter.");
            }

            $sql .= " AND br.blood_group = ?";
            $params[] = $bloodGroup;
        }

        // Filter by city
        $allowedCities = [
            "Karachi", "Lahore", "Islamabad",
            "Rawalpindi", "Wah Cantt", "Peshawar",
            "Quetta", "Multan", "Faisalabad", "Hyderabad"
        ];

        if ($city !== "") {

            if (!in_array($city, $allowedCities, true)) {
                throw new Exception("Invalid city filter.");
            }

            $sql .= " AND br.city = ?";
            $params[] = $city;
        }

        // Filter by status
        $allowedStatuses = [
            "Pending", "Notified", "Accepted",
            "Completed", "Cancelled"
        ];

        if ($status !== "") {

            if (!in_array($status, $allowedStatuses, true)) {
                throw new Exception("Invalid status filter.");
            }

            $sql .= " AND br.status = ?";
            $params[] = $status;
        }

        $sql .= " ORDER BY br.created_at DESC";

        $stmt = $conn->prepare($sql);
        $stmt->execute($params);

        $requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            "success" => true,
            "requests" => $requests
        ]);

        exit;
    }

    // POST: Update request status
    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        if (!is_array($data)) {
            throw new Exception("Invalid request data.");
        }

        // Check CSRF token
        $token = $data["csrf_token"] ?? "";

        if (
            empty($_SESSION["csrf_token"]) ||
            !hash_equals($_SESSION["csrf_token"], $token)
        ) {
            http_response_code(403);
            throw new Exception("Security verification failed. Refresh the page.");
        }

        $requestId = filter_var(
            $data["request_id"] ?? null,
            FILTER_VALIDATE_INT
        );

        $newStatus = $data["status"] ?? "";

        $allowedStatuses = [
            "Pending",
            "Notified",
            "Accepted",
            "Completed",
            "Cancelled"
        ];

        if (!$requestId || !in_array($newStatus, $allowedStatuses, true)) {
            throw new Exception("Invalid request ID or status.");
        }

        // Check whether request exists
        $check = $conn->prepare(
            "SELECT request_id, status
             FROM blood_requests
             WHERE request_id = ?"
        );

        $check->execute([$requestId]);

        $request = $check->fetch(PDO::FETCH_ASSOC);

        if (!$request) {
            throw new Exception("Blood request not found.");
        }

        // Do not change a cancelled request back to another status.
        if (
            $request["status"] === "Cancelled" &&
            $newStatus !== "Cancelled"
        ) {
            throw new Exception("A cancelled request cannot be reopened here.");
        }

        // Update status
        $update = $conn->prepare(
            "UPDATE blood_requests
             SET status = ?
             WHERE request_id = ?"
        );

        $update->execute([$newStatus, $requestId]);

        echo json_encode([
            "success" => true,
            "message" => "Request status updated successfully."
        ]);

        exit;
    }

    http_response_code(405);
    throw new Exception("Method not allowed.");

} catch (Exception $e) {

    if (http_response_code() < 400) {
        http_response_code(400);
    }

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}

?>