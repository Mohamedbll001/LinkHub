<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | LinkHub</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/login.css">
</head>

<body class="login-page">

    <main class="login-card">

        <a href="index.php" class="login-logo">
            Link<span>Hub</span>
        </a>

        <div class="login-heading">
            <h1>Welcome back</h1>
            <p>Sign in to your Creator Studio.</p>
        </div>

        <form class="login-form"
              action="studio.php"
              method="POST">

            <div class="form-group">
                <label for="email">Email</label>

                <input type="email"
                       id="email"
                       name="email"
                       placeholder="you@example.com"
                       >
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <input type="password"
                       id="password"
                       name="password"
                       placeholder="Enter your password"
                       >
            </div>

            <button href="studio.php" type="submit" class="login-btn">
                Sign in
            </button>

        </form>

        <a href="index.php" class="back-home">
            Back to home
        </a>

    </main>

</body>

</html>