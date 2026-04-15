<?php
include "db.php";

$id = $_GET['id'];

$sql = "UPDATE bugs SET status='Fixed' WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    header("Location: view_bugs.php");
} else {
    echo "Error updating record";
}
?>

<form method="POST">
    <select name="status">
        <option>Open</option>
        <option>In Progress</option>
        <option>Resolved</option>
    </select>
    <button type="submit">Update</button>
</form>