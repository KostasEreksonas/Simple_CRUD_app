<h1>Register</h1>
<?php foreach ($errors as $e): ?>
    <p style="color:red"><?= htmlspecialchars($e) ?></p>
<?php endforeach; ?>

<form method="post" action="/register">
    <label>Username
        <input type="text" name="username" required>
    </label>
    <label>Email
        <input type="email" name="email" required>
    </label>
    <label>Password
        <input type="password" name="password" required>
    </label>
    <label>Confirm Password
        <input type="password" name="confirm_password" required>
    </label>
    <button type="submit">Register</button>
</form>
