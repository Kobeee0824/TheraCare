<?php
session_start();
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: landing.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['blog_id'])) {
    $blog_id = $_POST['blog_id'];
    // Store blog_id in session or pass via GET
    header("Location: edit_form.php?blog_id=$blog_id");
    exit();
}
