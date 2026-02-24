<?php
?><!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Simple CRUD</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<nav>
    <?php if (!empty($_SESSION['user_id'])): ?>
        Logged in as <?= htmlspecialchars($_SESSION['username'] ?? '') ?>
        <a href="/">Posts</a>
        <a href="/logout">Logout</a>
    <?php else: ?>
        <a href="/login">Login</a>
        <a href="/register">Register</a>
    <?php endif; ?>
</nav>
<main>
    <?php include $viewFile; ?>
</main>
</body>
</html>
