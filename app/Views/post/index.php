<h1>Your Posts</h1>

<form method="post" action="/posts/create">
    <h2>Create new</h2>
    <label>Title
        <input type="text" name="title" required>
    </label>
    <label>Body
        <textarea name="body" required></textarea>
    </label>
    <button type="submit">Add</button>
</form>

<table border="1">
    <thead>
        <tr>
            <th>ID</th><th>Title</th><th>Body</th>
            <th>Created</th><th>Updated</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($posts as $p): ?>
        <tr>
            <td><?= (int)$p['id'] ?></td>
            <td><?= htmlspecialchars($p['title']) ?></td>
            <td><?= nl2br(htmlspecialchars($p['body'])) ?></td>
            <td><?= htmlspecialchars($p['created_at']) ?></td>
            <td><?= htmlspecialchars($p['updated_at']) ?></td>
            <td>
                <form method="post" action="/posts/delete" style="display:inline">
                    <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
