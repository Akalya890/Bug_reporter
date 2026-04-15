<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Dashboard</title>

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
}

/* Header */
.header {
    padding: 20px;
    text-align: center;
    font-size: 24px;
    font-weight: bold;
}

/* Container */
.container {
    display: flex;
    justify-content: center;
    gap: 30px;
    margin-top: 50px;
}

/* Cards */
.card {
    width: 220px;
    padding: 30px;
    text-align: center;
    border-radius: 15px;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(12px);
    box-shadow: 0px 8px 25px rgba(0,0,0,0.2);
    transition: 0.3s;
    animation: fadeIn 1s ease-in-out;
}

/* Hover effect */
.card:hover {
    transform: translateY(-10px) scale(1.05);
}

/* Links */
.card a {
    display: inline-block;
    margin-top: 15px;
    padding: 10px 15px;
    background: #00c6ff;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    transition: 0.3s;
}

.card a:hover {
    background: #0072ff;
}

/* Logout */
.logout {
    text-align: center;
    margin-top: 40px;
}

.logout a {
    color: #ff4d4d;
    text-decoration: none;
    font-weight: bold;
}

/* Animation */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(40px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

</head>

<body>

<div class="header">
    Welcome, <?php echo $_SESSION['user']; ?> 👋
</div>

<div class="container">

    <div class="card">
        <h3>🐞 Report Bug</h3>
        <p>Add new bug details</p>
        <a href="report_bug.php">Go</a>
    </div>

    <div class="card">
        <h3>📋 View Bugs</h3>
        <p>See all reported bugs</p>
        <a href="view_bugs.php">Go</a>
    </div>

</div>

<div class="logout">
    <a href="logout.php">Logout</a>
</div>

</body>
</html>