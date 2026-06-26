<?php // delete_member.php
require_once '../config/db.php'; requireLogin();
$id = (int)($_GET['id'] ?? 0);
$conn->query("DELETE FROM members WHERE id=$id");
setFlash('success','Member deleted.'); header('Location: members.php'); exit;
