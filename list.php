<?php

include 'config/db.php';

$stmt = $conn->prepare("SELECT id, title, subtitle, description, image, icon FROM tabs ORDER BY id DESC");
$stmt->execute();
$result = $stmt->get_result();
$tabs = $result->fetch_all(MYSQLI_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabs CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1">Tabs Management</h1>
                <p class="text-muted mb-0">Manage the tabs table using PHP and MySQL.</p>
            </div>
            <a href="create.php" class="btn btn-primary">Add New Tab</a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Subtitle</th>
                                <th>Description</th>
                                <th>Image</th>
                                <th>Icon</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($tabs)) : ?>
                                <?php foreach ($tabs as $tab) : ?>
                                    <tr>
                                        <td><?php echo (int)$tab['id']; ?></td>
                                        <td><?php echo htmlspecialchars($tab['title'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?php echo htmlspecialchars($tab['subtitle'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?php echo htmlspecialchars($tab['description'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?php echo htmlspecialchars($tab['image'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?php echo htmlspecialchars($tab['icon'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td class="text-end">
                                            <a href="edit.php?id=<?php echo (int)$tab['id']; ?>" class="btn btn-sm btn-outline-secondary me-2">Edit</a>
                                            <form action="delete.php" method="post" class="d-inline">
                                                <input type="hidden" name="id" value="<?php echo (int)$tab['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this tab?');">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">No tabs found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
