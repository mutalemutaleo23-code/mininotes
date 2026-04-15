<?php
require_once __DIR__ . '/db.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($title === '' || $message === '') {
        $errors[] = 'Both title and message are required.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO notes (title, message) VALUES (:title, :message)');
        $stmt->execute([':title' => $title, ':message' => $message]);
        header('Location: ' . $_SERVER['REQUEST_URI']);
        exit;
    }
}

$notes = $pdo->query('SELECT * FROM notes ORDER BY created_at DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>MiniNotes</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<main class="container">
    <h1>MiniNotes</h1>

    <?php if ($errors): ?>
        <div class="errors">
            <?php foreach ($errors as $e): ?>
                <div class="error"><?php echo htmlspecialchars($e); ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form id="noteForm" method="post" novalidate>
        <label for="title">Title</label>
        <input id="title" name="title" maxlength="255" required>

        <label for="message">Message</label>
        <textarea id="message" name="message" rows="4" required></textarea>

        <button type="submit">Save Note</button>
    </form>

    <section class="notes">
        <h2>Saved Notes</h2>
        <?php if (!$notes): ?>
            <p class="muted">No notes yet — add one above.</p>
        <?php else: ?>
            <?php foreach ($notes as $note): ?>
                <article class="note">
                    <h3><?php echo htmlspecialchars($note['title']); ?></h3>
                    <p class="meta"><?php echo htmlspecialchars($note['created_at']); ?></p>
                    <div class="message"><?php echo nl2br(htmlspecialchars($note['message'])); ?></div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</main>

<script src="assets/js/script.js"></script>
</body>
</html>
