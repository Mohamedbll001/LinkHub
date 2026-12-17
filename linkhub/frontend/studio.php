
<?php
require_once __DIR__ . "/../backend/storage.php";

$links = readData(
    __DIR__ . "/../backend/data/links.json"
);

$services = [];

$totalLinks = count($links);
$totalServices = count($services);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Creator Studio | LinkHub</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/studio.css">
</head>

<body>

    <div class="studio-layout">

        <!-- SIDEBAR -->

        <aside class="sidebar">

            <div class="studio-logo">
                Link<span>Hub</span>
            </div>

            <p class="sidebar-title">CREATOR STUDIO</p>

            <nav class="sidebar-nav">

                <button class="nav-item active" data-tab="overview">
                    Overview
                </button>

                <button class="nav-item" data-tab="links">
                    My Links
                </button>

                <button class="nav-item" data-tab="services">
                    My Services
                </button>

                <button class="nav-item" data-tab="profile">
                    Edit Profile
                </button>

                <button class="nav-item" data-tab="appearance">
                    Appearance
                </button>

            </nav>

            <div class="sidebar-bottom">
                <a href="page.php">View Public Profile</a>
                <a href="index.php">Back to Home</a>
            </div>

        </aside>

        <!-- MAIN CONTENT -->

        <main class="studio-main">

            <!-- OVERVIEW -->

            <section class="studio-tab active" id="overview">

                <div class="studio-heading">
                    <h1>Overview</h1>
                    <p>Manage your digital identity.</p>
                </div>

                <!-- STATISTICS -->

                <div class="stats-grid">

                    <div class="stat-card">
                        <p>Total Links</p>
                        <h2><?= $totalLinks ?></h2>
                    </div>

                    <div class="stat-card">
                        <p>Total Services</p>
                        <h2><?= $totalServices ?></h2>
                    </div>

                </div>

                <!-- QUICK ACTIONS -->

                <div class="quick-actions">

                    <h2>Quick Actions</h2>

                    <div class="action-buttons">

                        <button class="action-btn" data-open-tab="links">
                            + Add a new link
                        </button>

                        <button class="action-btn" data-open-tab="services">
                            + Offer a service
                        </button>

                        <button class="action-btn" data-open-tab="profile">
                            Edit your profile
                        </button>

                    </div>

                </div>

            </section>

            <!-- MY LINKS -->

            <section class="studio-tab" id="links">

                <div class="studio-heading">
                    <h1>My Links</h1>
                    <p>Manage your personal links.</p>
                </div>

                <div class="links-list">

                    <?php foreach ($links as $link): ?>

                        <div class="link-card">

                            <div class="link-info">

                                <h3>
                                    <?= htmlspecialchars($link["title"]) ?>
                                </h3>

                                <p>
                                    <?= htmlspecialchars($link["url"]) ?>
                                </p>

                            </div>

                            <div class="link-actions">
                                <button>Edit</button>
                                <button>Delete</button>
                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            </section>

            <!-- MY SERVICES -->

            <section class="studio-tab" id="services">
                <h1>My Services</h1>
                <p>create and manage your services</p>
            </section>

            <!-- EDIT PROFILE -->

            <section class="studio-tab" id="profile">
                <h1>Edit Profile</h1>
            </section>

            <!-- APPEARANCE -->

            <section class="studio-tab" id="appearance">
                <h1>Appearance</h1>
            </section>

        </main>

    </div>

    <script src="js/studio.js"></script>

</body>

</html>
