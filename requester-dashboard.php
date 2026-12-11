<?php
require_once "php/auth.php";
require_role("requester");

$name = htmlspecialchars(
    $_SESSION["full_name"],
    ENT_QUOTES,
    "UTF-8"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Requester Dashboard | BloodLink</title>

    <link rel="stylesheet" href="style.css">
</head>

<body class="dashboard-body">

<div class="dashboard-layout">

    <!-- Sidebar -->
    <aside class="dashboard-sidebar">

        <div class="sidebar-brand">
            <div class="brand-icon">♥</div>
            <div>
                <h2>BloodLink</h2>
                <span>Saving Lives Together</span>
            </div>
        </div>

        <div class="sidebar-section">
            <p class="sidebar-label">MAIN MENU</p>

            <a href="requester-dashboard.php" class="sidebar-link active">
                <span>▦</span> Dashboard
            </a>

            <a href="search-donors.php" class="sidebar-link">
                <span>⌕</span> Search Donors
            </a>

            <a href="request-blood.php" class="sidebar-link">
                <span>＋</span> Request Blood
            </a>

            <a href="my-requests.php" class="sidebar-link">
                <span>☷</span> My Requests
            </a>
        </div>

        <div class="sidebar-bottom">

            <div class="sidebar-help">
                <span class="help-icon">♥</span>
                <h3>Help is closer!</h3>
                <p>Find blood donors and connect with people willing to help.</p>
            </div>

            <a href="php/logout.php" class="sidebar-logout">
                <span>↪</span> Logout
            </a>

        </div>

    </aside>


    <!-- Main Content -->
    <main class="dashboard-main">

        <header class="dashboard-topbar">

            <div>
                <p class="topbar-subtitle">REQUESTER PORTAL</p>
                <h2>Dashboard</h2>
            </div>

            <div class="topbar-user">
                <div class="user-avatar">♥</div>
                <div>
                    <strong><?php echo $name; ?></strong>
                    <span>Blood Requester</span>
                </div>
            </div>

        </header>


        <!-- Welcome Banner -->
        <section class="welcome-banner requester-banner">

            <div class="welcome-content">

                <span class="welcome-tag">WELCOME TO BLOODLINK!</span>

                <h1>Hello, <?php echo $name; ?> 👋</h1>

                <p>
                    We are here to help you connect with blood donors.
                    Search for available donors or submit a blood request
                    to find people willing to help.
                </p>

                <a href="request-blood.php" class="welcome-button">
                    Request Blood Now →
                </a>

            </div>

            <div class="welcome-illustration">
                <div class="big-heart">♥</div>
                <span>HOPE STARTS HERE</span>
                <strong>EVERY LIFE MATTERS</strong>
            </div>

        </section>


        <!-- Section Heading -->
        <section class="dashboard-heading">

            <div>
                <h2>What would you like to do?</h2>
                <p>Choose an option to continue.</p>
            </div>

        </section>


        <!-- Feature Cards -->
        <section class="dashboard-cards">


            <div class="feature-card">

                <div class="feature-icon red-icon">⌕</div>

                <span class="feature-tag">FIND DONORS</span>

                <h3>Search Blood Donors</h3>

                <p>
                    Search available blood donors by blood group
                    and city to find potential matches.
                </p>

                <a href="search-donors.php" class="feature-link">
                    Search Donors <span>→</span>
                </a>

            </div>


            <div class="feature-card">

                <div class="feature-icon orange-icon">＋</div>

                <span class="feature-tag">NEW REQUEST</span>

                <h3>Submit Blood Request</h3>

                <p>
                    Submit your blood requirement with patient
                    and hospital details to notify matching donors.
                </p>

                <a href="request-blood.php" class="feature-link">
                    Create Request <span>→</span>
                </a>

            </div>


            <div class="feature-card">

                <div class="feature-icon green-icon">☷</div>

                <span class="feature-tag">TRACK PROGRESS</span>

                <h3>My Blood Requests</h3>

                <p>
                    View your submitted requests, check their
                    current status and track donor responses.
                </p>

                <a href="my-requests.php" class="feature-link">
                    View My Requests <span>→</span>
                </a>

            </div>


        </section>


        <!-- Bottom Information -->
        <section class="dashboard-info">

            <div class="info-icon">♥</div>

            <div>
                <h3>We Are Here to Help</h3>

                <p>
                    BloodLink helps connect people who need blood
                    with potential donors. Always confirm blood
                    compatibility and donation arrangements with
                    qualified healthcare professionals.
                </p>
            </div>

        </section>


        <footer class="dashboard-footer">
            © <?php echo date("Y"); ?> BloodLink. Together, we save lives.
        </footer>

    </main>

</div>

</body>
</html>