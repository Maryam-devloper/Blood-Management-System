<?php
require_once "php/auth.php";
require_role("donor");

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

    <title>Donor Dashboard | BloodLink</title>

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

            <a href="donor-dashboard.php" class="sidebar-link active">
                <span>▦</span> Dashboard
            </a>

            <a href="donor-notifications.php" class="sidebar-link">
                <span>♧</span> Blood Requests
            </a>

            <a href="donor-profile.php" class="sidebar-link">
                <span>♙</span> My Profile
            </a>
        </div>

        <div class="sidebar-bottom">
            <div class="sidebar-help">
                <span class="help-icon">♥</span>
                <h3>Be someone's hero!</h3>
                <p>Your donation can give someone another chance at life.</p>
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
                <p class="topbar-subtitle">DONOR PORTAL</p>
                <h2>Dashboard</h2>
            </div>

            <div class="topbar-user">
                <div class="user-avatar">♥</div>
                <div>
                    <strong><?php echo $name; ?></strong>
                    <span>Blood Donor</span>
                </div>
            </div>
        </header>


        <!-- Welcome Banner -->
        <section class="welcome-banner donor-banner">

            <div class="welcome-content">
                <span class="welcome-tag">WELCOME BACK!</span>

                <h1>Hello, <?php echo $name; ?> 👋</h1>

                <p>
                    Thank you for being a part of our blood donation community.
                    Your willingness to donate can make a life-changing difference.
                </p>

                <a href="donor-notifications.php" class="welcome-button">
                    View Blood Requests →
                </a>
            </div>

            <div class="welcome-illustration">
                <div class="big-heart">♥</div>
                <span>DONATE BLOOD</span>
                <strong>SAVE LIVES</strong>
            </div>

        </section>


        <!-- Section Heading -->
        <section class="dashboard-heading">
            <div>
                <h2>Your Dashboard</h2>
                <p>Manage your donor activities from one place.</p>
            </div>
        </section>


        <!-- Feature Cards -->
        <section class="dashboard-cards">

            <div class="feature-card">

                <div class="feature-icon red-icon">♧</div>

                <span class="feature-tag">DONATIONS</span>

                <h3>Blood Requests</h3>

                <p>
                    View blood requests from people who need your help.
                    Check request details and respond.
                </p>

                <a href="donor-notifications.php" class="feature-link">
                    View Requests <span>→</span>
                </a>

            </div>


            <div class="feature-card">

                <div class="feature-icon purple-icon">♙</div>

                <span class="feature-tag">PERSONAL DETAILS</span>

                <h3>My Donor Profile</h3>

                <p>
                    View and update your personal information,
                    blood group and contact details.
                </p>

                <a href="donor-profile.php" class="feature-link">
                    Manage Profile <span>→</span>
                </a>

            </div>


            <div class="feature-card">

                <div class="feature-icon green-icon">✓</div>

                <span class="feature-tag">AVAILABILITY</span>

                <h3>Donation Availability</h3>

                <p>
                    Manage your availability status to let the
                    system know whether you can receive requests.
                </p>

                <a href="donor-profile.php" class="feature-link">
                    Update Availability <span>→</span>
                </a>

            </div>


        </section>


        <!-- Bottom Information -->
        <section class="dashboard-info">

            <div class="info-icon">♥</div>

            <div>
                <h3>Every Drop Counts!</h3>
                <p>
                    A single blood donation can help save lives.
                    Keep your profile and availability updated
                    so requesters can find suitable donors.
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