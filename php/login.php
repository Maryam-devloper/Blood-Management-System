
<?php

session_set_cookie_params([
    "httponly" => true,
    "samesite" => "Lax"
]);

session_start();

header("Content-Type: application/json");

require_once "db.php";

// Receive JSON data
$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data)) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid request."
    ]);
    exit;
}

$email = trim($data["email"] ?? "");
$password = $data["password"] ?? "";

// Validate input
if (
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !is_string($password) ||
    $password === ""
) {
    echo json_encode([
        "success" => false,
        "message" => "Please enter a valid email and password."
    ]);
    exit;
}

try {

    // Find account by email
    $sql = "SELECT user_id, full_name, email, password_hash, role, is_active
            FROM users
            WHERE email = ?";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$email]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user["is_active"]) {
    echo json_encode([
        "success" => false,
        "message" => "Your account has been deactivated. Please contact the administrator."
    ]);
    exit;
    }

    // Verify account and password
    if (!$user || !password_verify($password, $user["password_hash"])) {

        echo json_encode([
            "success" => false,
            "message" => "Incorrect email or password."
        ]);
        exit;
    }

    // Prevent session fixation
    session_regenerate_id(true);

    // Store user information in session
    $_SESSION["user_id"] = $user["user_id"];
    $_SESSION["full_name"] = $user["full_name"];
    $_SESSION["email"] = $user["email"];
    $_SESSION["role"] = $user["role"];

    // Select dashboard
    if ($user["role"] === "donor") {
        $redirect = "donor-dashboard.php";

    } elseif ($user["role"] === "requester") {
        $redirect = "requester-dashboard.php";

    } elseif ($user["role"] === "admin") {
        $redirect = "admin-dashboard.php";

    } else {
        echo json_encode([
            "success" => false,
            "message" => "This account role is not supported yet."
        ]);
        exit;
    }

    echo json_encode([
        "success" => true,
        "message" => "Login successful! Welcome back.",
        "redirect" => $redirect
    ]);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Login failed. Please try again."
    ]);
}

?>
