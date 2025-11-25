<?php
require_once 'functions.php';
if(!is_logged_in()) { header("Location: login.php"); exit; }

$book_ID = intval($_POST['book_ID']);
$rating = intval($_POST['rating']);
$comment = esc($_POST['comment']);

$stmt = $conn->prepare("INSERT INTO review (user_ID, book_ID, rating, comment) VALUES (?,?,?,?)");
$stmt->bind_param('iiis', $_SESSION['user_id'], $book_ID, $rating, $comment);
$stmt->execute();

header("Location: product.php?id=$book_ID");
exit;
