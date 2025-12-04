<?php
require "inc/db.php";
require "inc/functions.php";

if (!isset($_SESSION['user_id'])) redirect("login.php");

$id = $_GET['id'];
$pdo->query("DELETE FROM books WHERE id=$id");
$_SESSION['success'] = "Book deleted successfully!";
redirect("index.php");
?>
