<?php

require_once "auth.php";
require_role("admin");

require_once "db.php";

header("Content-Type: application/json");

try {

    // GET: Retrieve users
    if ($_SERVER["REQUEST_METHOD"] === "GET") {

        $search = trim($_GET["search"] ?? "");
        $role = $_GET["role"] ?? "";
        $city = $_GET["city"] ?? "";

        $sql = "SELECT
                    user_id,
                    full_name,
                    email,
                    phone,
                    city,
                    role,
                    is_active
                FROM users
                WHERE role IN ('donor', 'requester')";

        $params = [];

        // Search by name or email
        if ($search !== "") {
            $sql .= " AND (full_name LIKE ? OR email LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }

        // Filter by role
        if ($role !== "") {

            if (!in_array($role, ["donor", "requester"], true)) {
                throw new Exception("Invalid role filter.");
            }

            $sql .= " AND role = ?";
            $params[] = $role;
        }

        // Filter by city
        if ($city !== "") {
            $sql .= " AND city = ?";
            $params[] = $city;
        }

        $sql .= " ORDER BY user_id DESC";

        $stmt = $conn->prepare($sql);
        $stmt->execute($params);

        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            "success" => true,
            "users" => $users
        ]);

        exit;
    }

    // POST: Activate or deactivate an account
    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $data = json_decode(file_get_contents("php://input"), true);

        if (!is_array($data)) {
            throw new Exception("Invalid request data.");
        }

        // Verify CSRF token
        $token = $data["csrf_token"] ?? "";

        if (
            empty($_SESSION["csrf_token"]) ||
            !hash_equals($_SESSION["csrf_token"], $token)
        ) {
            http_response_code(403);
            throw new Exception("Security verification failed. Refresh the page.");
        }

        $userId = filter_var(
            $data["user_id"] ?? null,
            FILTER_VALIDATE_INT
        );

        $newStatus = $data["is_active"] ?? null;

        if (!$userId || !in_array($newStatus, [0, 1], true)) {
            throw new Exception("Invalid user or account status.");
        }

        // Get the target account
        $check = $conn->prepare(
            "SELECT user_id, role FROM users WHERE user_id = ?"
        );

        $check->execute([$userId]);

        $targetUser = $check->fetch(PDO::FETCH_ASSOC);

        if (!$targetUser) {
            throw new Exception("User not found.");
        }

        // Prevent changing admin accounts
        if ($targetUser["role"] === "admin") {
            throw new Exception("Administrator accounts cannot be changed here.");
        }

        // Update account status
        $update = $conn->prepare(
            "UPDATE users SET is_active = ? WHERE user_id = ?"
        );

        $update->execute([$newStatus, $userId]);

        echo json_encode([
            "success" => true,
            "message" => $newStatus
                ? "Account activated successfully."
                : "Account deactivated successfully."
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