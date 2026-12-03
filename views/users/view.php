<?php include __DIR__ . '/../partials/header.php'; ?>
<main class="container">
    <a href="/admin/users" class="btn btn-secondary mb-3">Back</a>
    <table class="table table-hover table-striped">
        <tbody>
            <tr>
                <th>ID</th>
                <td><?= htmlspecialchars((string)($user->id ?? '')) ?></td>
            </tr>
            <tr>
                <th>Name</th>
                <td><?= htmlspecialchars((string)($user->name ?? '')) ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?= htmlspecialchars((string)($user->email ?? '')) ?></td>
            </tr>
            <tr>
                <th>Password</th>
                <td><?= htmlspecialchars((string)($user->password ?? '')) ?></td>
            </tr>
            <tr>
                <th>Created</th>
                <td><?= htmlspecialchars((string)($user->created_at ?? '')) ?></td>
            </tr>
            <tr>
                <th>Updated</th>
                <td><?= htmlspecialchars((string)($user->updated_at ?? '')) ?></td>
            </tr>
        </tbody>
    </table>
</main>
<?php include __DIR__ . '/../partials/footer.php'; ?>
