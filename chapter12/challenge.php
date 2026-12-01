<?php
// WEBD166 Chapter 12 — OPTIONAL EXTRA CREDIT STARTER
// One PHP file: SELECT (list), UPDATE (edit), DELETE (confirm).
// This is a modern MySQLi adaptation of the one-file challenge concept.
// Complete TODO A–F. No PDO. Reuse db.php.

declare(strict_types=1);
require_once __DIR__ . '/db.php';

$message = '';
$entries = [];
$selected = null;
$title = '';
$entry = '';
$token = csrf_token();
$action = (string) ($_POST['action'] ?? $_GET['action'] ?? 'list');
$id = valid_id($_POST['id'] ?? $_GET['id'] ?? null);

// Only these actions are supported. Keep DELETE behind a POST confirmation.
if (!in_array($action, ['list', 'edit', 'update', 'confirm_delete', 'delete'], true)) {
    http_response_code(400);
    $message = 'Unknown action.';
    $action = 'list';
}

if (in_array($action, ['edit', 'update', 'confirm_delete', 'delete'], true) && $id === null) {
    http_response_code(400);
    $message = 'A valid record ID is required.';
    $action = 'list';
}

try {
    $dbc = db_connect();

    if ($action === 'list') {
        // A working example: the fixed SELECT query from view_entries.php.
        $result = $dbc->query(
            'SELECT id, title, entry, date_entered FROM entries ORDER BY date_entered DESC, id DESC'
        );
        $entries = $result->fetch_all(MYSQLI_ASSOC);
        $result->free();
    }

    if (($action === 'edit' || $action === 'confirm_delete') && $id !== null) {
        // TODO A: Retrieve the SELECTED record using a prepared SELECT and ID.
        // Hint: reuse the GET portion of delete_entry.php.
        // Assign the associative row to $selected; handle a missing record.
        $message = 'Complete TODO A to retrieve a selected record.';
    }

    if ($action === 'update') {
        // TODO B: Require POST and validate the CSRF token.
        // TODO C: Retrieve, trim and validate title and entry; keep them sticky.
        // TODO D: Execute a prepared UPDATE with 'ssi' parameters.
        // On success redirect with 303 to challenge.php?updated=1.
        $title = trim((string) ($_POST['title'] ?? ''));
        $entry = trim((string) ($_POST['entry'] ?? ''));
        $selected = ['title' => $title, 'entry' => $entry];
        $message = 'Complete TODO B–D to update the record.';
        $action = 'edit';
    }

    if ($action === 'delete') {
        // TODO E: Require POST and verify csrf_valid() before any DELETE.
        // TODO F: Execute a prepared DELETE WHERE id = ? LIMIT 1.
        // Check affected_rows; redirect with 303 to
        // challenge.php?deleted=1 after deleting exactly one record.
        // Never delete on a GET request.
        $message = 'Complete TODO E–F to delete the record.';
        $action = 'confirm_delete';
    }

    $dbc->close();
} catch (mysqli_sql_exception $error) {
    log_database_error($error);
    http_response_code(500);
    $message = 'Unable to complete the database request.';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>One-File Blog Challenge</title>
    <link rel="stylesheet" href="blog.css">
</head>
<body>
<main>
    <h1>One-File Blog Challenge</h1>
    <p><a href="challenge.php">View all entries</a></p>
    <?php if (($_GET['updated'] ?? '') === '1'): ?>
        <p class="notice" role="status">The blog entry has been updated.</p>
    <?php endif; ?>
    <?php if (($_GET['deleted'] ?? '') === '1'): ?>
        <p class="notice" role="status">The blog entry has been deleted.</p>
    <?php endif; ?>
    <?php if ($message !== ''): ?>
        <p class="error" role="alert"><?= e($message) ?></p>
    <?php endif; ?>

    <?php if ($action === 'list'): ?>
        <?php if ($entries === [] && $message === ''): ?>
            <p>No entries yet. Add some using add_entry.php.</p>
        <?php endif; ?>
        <?php foreach ($entries as $row): ?>
            <article>
                <h2><?= e((string) $row['title']) ?></h2>
                <p class="entry-text"><?= e((string) $row['entry']) ?></p>
                <p>
                    <a href="challenge.php?action=edit&amp;id=<?= (int) $row['id'] ?>">Edit</a>
                    <a href="challenge.php?action=confirm_delete&amp;id=<?= (int) $row['id'] ?>">Delete</a>
                </p>
            </article>
        <?php endforeach; ?>

    <?php elseif ($action === 'edit' && $selected !== null && $id !== null): ?>
        <h2>Edit entry</h2>
        <form method="post">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="<?= (int) $id ?>">
            <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" maxlength="100"
                   value="<?= e((string) $selected['title']) ?>" required>
            <label for="entry">Entry</label>
            <textarea id="entry" name="entry" rows="6" required><?= e((string) $selected['entry']) ?></textarea>
            <button type="submit">Save changes</button>
        </form>

    <?php elseif ($action === 'confirm_delete' && $selected !== null && $id !== null): ?>
        <h2>Confirm deletion</h2>
        <p>Are you sure you want to permanently delete this entry?</p>
        <article>
            <h3><?= e((string) $selected['title']) ?></h3>
            <p class="entry-text"><?= e((string) $selected['entry']) ?></p>
        </article>
        <form method="post">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?= (int) $id ?>">
            <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
            <button type="submit" class="danger">Yes, delete</button>
            <a href="challenge.php">Cancel</a>
        </form>
    <?php endif; ?>
</main>
</body>
</html>
