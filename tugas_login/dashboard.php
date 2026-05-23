<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>
    <div class="box">
        Selamat Login
        <form method="post">
            <input type="submit" name="back" value="Back">
        </form>
    </div>
</body>
</html>

<?php

if (isset($_POST['back'])) {
    header("Location: form_login.php");
    exit();
}
