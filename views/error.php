<?php
session_start();

// Get message from query parameter
$message = $_SESSION["error"]['message'] ?? '';
?>

<!DOCTYPE html>
<html>

<head>
    <title>Error</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        background: #f8d7da;
        color: #721c24;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }

    .error-box {
        background: #f5c6cb;
        padding: 20px 30px;
        border: 2px solid #721c24;
        border-radius: 10px;
        max-width: 400px;
        text-align: center;
    }

    h1 {
        margin-top: 0;
    }

    a {
        display: inline-block;
        margin-top: 15px;
        padding: 10px 15px;
        background: #721c24;
        color: #fff;
        text-decoration: none;
        border-radius: 5px;
    }

    a:hover {
        background: #501217;
    }
    </style>
</head>

<body>
    <div class="error-box">
        <? $_SESSION['error']; ?>
        <h1>⚠️ Error</h1>
        <p><?= $message ?></p>
        <a href="<?php echo $_SESSION['error']['page'] ?? '' ?>">Go Back</a>
    </div>
</body>

</html>