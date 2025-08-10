<?php 

header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
header("Strict-Transport-Security: max-age=31536000; includeSubDomains");
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Referrer-Policy: no-referrer");
header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdn.datatables.net; script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://code.jquery.com https://cdn.datatables.net; object-src 'none'; frame-ancestors 'none';");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ANONMARKET | REGISTER</title>
    <link rel="icon" href="./assets/image/favicon/icon.png" type="image/png" title="ANONMARKET">
    <link rel="stylesheet" href="./assets/css/login.css"/>
    <!-- Security Headers -->
    <meta name="referrer" content="no-referrer">
    <meta name="autocomplete" content="off">


</head>
<body>

    <div class="login-box">
        <h2>ANONMARKET REGISTER</h2>
        <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
        <form method="POST" action="">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required autocomplete="off">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required autocomplete="off">
            <input type="submit" value="Register" name="register">
            <a href="?page=login">Login Now</a>
        </form>
        <div class="footer-note">Your connection is private and encrypted.</div>
    </div>

</body>
</html>
