<?php
session_start();
include "db.php";

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = $_POST['title'];
    $description = $_POST['description'];
    $priority = $_POST['priority'];

    $sql = "INSERT INTO bugs (title, description, priority) 
            VALUES ('$title', '$description', '$priority')";

    if ($conn->query($sql) === TRUE) {
        echo "<p style='color:green;text-align:center;'>Bug Reported Successfully</p>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Report Bug</title>

<style>
body {
    margin: 0;
    font-family: Arial;
    height: 100vh;
    background: linear-gradient(135deg, #667eea, #764ba2);
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Glass container */
.container {
    width: 400px;
    padding: 30px;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(12px);
    border-radius: 15px;
    box-shadow: 0px 8px 25px rgba(0,0,0,0.2);
    animation: fadeIn 1s ease-in-out;
    color: white;
}

h2 {
    text-align: center;
}

/* Inputs */
input, textarea, select {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border: none;
    border-radius: 8px;
    outline: none;
}

/* Button */
button {
    width: 100%;
    padding: 12px;
    background: #00c6ff;
    border: none;
    border-radius: 8px;
    color: white;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background: #0072ff;
    transform: scale(1.05);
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

<div class="container">
    <h2>🐞 Report Bug</h2>

    <form method="POST">
        <input type="text" name="title" placeholder="Bug Title" required>

        <textarea name="description" placeholder="Bug Description" required></textarea>

        <select name="priority">
            <option>Low</option>
            <option>Medium</option>
            <option>High</option>
        </select>

        <button type="submit">Submit Bug</button>
    </form>
</div>

</body>
</html>