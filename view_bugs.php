<?php
session_start();
include "db.php";

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

$sql = "SELECT id, title, description, priority, status, created_at 
        FROM bugs ORDER BY created_at DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>View Bugs</title>

<style>
body {
    margin: 0;
    font-family: Arial;
    background: linear-gradient(135deg, #667eea, #764ba2);
    padding: 30px;
    color: white;
}

/* Title */
h2 {
    text-align: center;
    margin-bottom: 20px;
    animation: fadeDown 1s ease;
}

/* Glass container */
.container {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(12px);
    border-radius: 15px;
    padding: 20px;
    box-shadow: 0px 8px 25px rgba(0,0,0,0.2);
    animation: fadeUp 1s ease;
}

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
    color: white;
}

th, td {
    padding: 12px;
    text-align: center;
}

th {
    background: rgba(0,0,0,0.3);
    letter-spacing: 1px;
}

tr {
    transition: 0.3s;
}

tr:hover {
    background: rgba(255,255,255,0.2);
    transform: scale(1.01);
}

/* Priority colors */
.low { color: #00ffcc; }
.medium { color: #ffd700; }
.high { color: #ff4d4d; }

/* Status */
.done {
    color: #00ffcc;
    font-weight: bold;
}

.open {
    color: #ff4d4d;
    font-weight: bold;
}

/* Button */
.btn {
    padding: 6px 12px;
    background: #00c6ff;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    transition: 0.3s;
}

.btn:hover {
    background: #0072ff;
    transform: scale(1.1);
}

/* Done text */
.done-text {
    color: #00ffcc;
    font-weight: bold;
}

/* Animations */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(40px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes fadeDown {
    from { opacity: 0; transform: translateY(-40px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

</head>

<body>

<h2>📋 Bug Tracking Dashboard</h2>

<div class="container">

<table>

<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Description</th>
    <th>Priority</th>
    <th>Status</th>
    <th>Date</th>
    <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>

    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['title']; ?></td>
    <td><?php echo $row['description']; ?></td>

    <!-- Priority Styling -->
    <td class="<?php echo strtolower($row['priority']); ?>">
        <?php echo $row['priority']; ?>
    </td>

    <!-- Status -->
    <td>
        <?php 
        if ($row['status'] == 'Fixed') {
            echo "<span class='done'>Fixed</span>";
        } else {
            echo "<span class='open'>Open</span>";
        }
        ?>
    </td>

    <td><?php echo $row['created_at']; ?></td>

    <!-- Action -->
    <td>
        <?php if ($row['status'] == 'Open') { ?>
            <a class="btn" href="update_status.php?id=<?php echo $row['id']; ?>">
                Fix
            </a>
        <?php } else { ?>
            <span class="done-text">✔ Done</span>
        <?php } ?>
    </td>

</tr>
<?php } ?>

</table>

</div>

</body>
</html>