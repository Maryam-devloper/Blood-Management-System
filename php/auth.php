
<?php

// Start or resume the user's session
session_set_cookie_params([
    "httponly" => true,
    "samesite" => "Lax"
]);

session_start();

// Check login and account role
function require_role($requiredRole) {

    if (!isset($_SESSION["user_id"])) {
        header("Location: login.html");
        exit;
    }

    if ($_SESSION["role"] !== $requiredRole) {
        http_response_code(403);
        exit("Access denied. You are not authorized to view this page.");
    }
}

?>
