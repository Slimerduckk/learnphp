<?php include __DIR__ . '/../partials/header.php'; ?>
<main class="container">
    <a href="/admin/users/create" class="btn btn-primary">New User</a>
    <table class="table table-striped table-hover">
        <thead>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Created</th>
            <th>Updated</th>
            <th>Actions</th>
        </thead>
        <tbody>
            <?php foreach (($users ?? []) as $user): ?>
                <tr>
                    <td><?= htmlspecialchars((string)($user->id ?? '')) ?></td>
                    <td><?= htmlspecialchars((string)($user->name ?? '')) ?></td>
                    <td><?= htmlspecialchars((string)($user->email ?? '')) ?></td>
                    <td><?= htmlspecialchars((string)($user->created_at ?? '')) ?></td>
                    <td><?= htmlspecialchars((string)($user->updated_at ?? '')) ?></td>
                    <td>
                        <div class="btn-group">
                            <a href="/admin/users/view?id=<?= urlencode((string)$user->id) ?>" class="btn btn-info">View</a>
                            <a href="/admin/users/edit?id=<?= urlencode((string)$user->id) ?>" class="btn btn-warning">Edit</a>
                            <a href="/admin/users/delete?id=<?= urlencode((string)$user->id) ?>" class="btn btn-danger">Delete</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
        <tfoot>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Created</th>
            <th>Updated</th>
            <th>Actions</th>
        </tfoot>
    </table>
</main>
<?php include __DIR__ . '/../partials/footer.php'; ?>
