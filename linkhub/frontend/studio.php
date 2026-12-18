
<?php
require_once __DIR__ . "/../backend/links.php";

$file = __DIR__ . "/../backend/data/links.json";

if (isset($_POST["add_link"])) {

    $title = trim($_POST["title"] ?? "");
    $url = trim($_POST["url"] ?? "");

    if ($title !== "" && filter_var($url, FILTER_VALIDATE_URL)) {

        if (addLink($file, $title, $url)) {
            header("Location: studio.php?tab=links");
            exit;
        }
    }
}

function writeData($file, $data) {
    $json = json_encode($data, JSON_PRETTY_PRINT);

    return file_put_contents($file, $json) !== false;
}

if (isset($_POST["delete_link"])) {
    $linkId = $_POST["link_id"] ?? "";

    if ($linkId !== "") {
        deleteLink($file, $linkId);
        header("Location: studio.php?tab=links");
        exit;
    }
}

$links = readData($file);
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

                        <button href="#links" class="action-btn" data-open-tab="links">
                            + Add a new link
                        </button>

                        <button href="#services" class="action-btn" data-open-tab="services">
                            + Offer a service
                        </button>

                        <button href="#profile" class="action-btn" data-open-tab="profile">
                            Edit your profile
                        </button>

                    </div>

                </div>

            </section>

            <!-- MY LINKS -->

            <section class="studio-tab" id="links">

                <div class="studio-heading links-heading">
                    <div>
                        <h1>My Links</h1>
                        <p>Manage your personal links.</p>
                    </div>
                    <button class="add-link-btn">+ Add Link</button>
                </div>

                <div class="input-group">
                    <div class="search-container">
                        <input type="text" placeholder="Search links..." id="search-links">
                        <button class="search-link-btn">Search</button>
                    </div>
                    <form class="add-link-container"
                        method="POST"
                        action="studio.php?tab=links">

                        <input type="hidden"
                            name="link_id"
                            id="edit-link-id" data-id="<?= htmlspecialchars($link["link_id"]) ?>">

                        <input type="text"
                            name="title"
                            id="new-link-title"
                            placeholder="Link Title"
                            required data-title="<?= htmlspecialchars($link["title"]) ?>">

                        <input type="url"
                            name="url"
                            id="new-link-url"
                            placeholder="Link URL"
                            required data-url="<?= htmlspecialchars($link["url"]) ?>">

                        <button type="submit"
                                class="add-link-btn"
                                id="link-submit"
                                name="add_link">
                            Add Link
                        </button>

                    </form>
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
                                
                                <button type="button">
                                    Edit
                                </button>  
                                <form method="POST" action="studio.php?tab=links">
                                    <input type="hidden" name="link_id" value="<?= htmlspecialchars($link["link_id"]) ?>">
                                    <button type="submit" name="delete_link">Delete</button>
                                </form>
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
