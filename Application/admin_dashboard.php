<?php
// DELETE
if(isset($_GET['delete_report'])){
    $id = $_GET['delete_report'];
    $conn->query("DELETE FROM reports WHERE id=$id");
}

// UPDATE
if(isset($_POST['update_report'])){
    $id = $_POST['id'];
    $title = $_POST['title'];
    $period = $_POST['period'];

    $conn->query("UPDATE reports SET title='$title', period='$period' WHERE id=$id");

    $conn->query("INSERT INTO activity_logs (user, action, module)
                  VALUES ('{$_SESSION['role']}','Updated report ID $id','Reports')");
}

// FETCH
$reports = $conn->query("SELECT * FROM reports ORDER BY created_at DESC");
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
?>