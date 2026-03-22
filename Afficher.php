<?php
require_once __DIR__ . '/other_file/Config.php';
require_once __DIR__ . '/other_file/book_flash_read.php';

$pdo = Config::getConnexion();
$rows = [];
$loadError = null;
try {
    $stmt = $pdo->query(
        'SELECT b.id, b.title, b.author, b.publication_date, b.language, b.status, b.number_of_copies,
                c.id AS category_id
         FROM book b
         LEFT JOIN category c ON c.id = b.category_id
         ORDER BY b.id ASC'
    );
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $loadError = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="page-afficher">
    <h1>All Books</h1>
    <?php if ($bookFlash !== null) : ?>
        <p class="form-message form-message-<?php echo htmlspecialchars($bookFlashType, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($bookFlash, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>
    <?php if ($loadError !== null) : ?>
        <p style="color:red;">Impossible de charger les livres : <?php echo htmlspecialchars($loadError, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php else : ?>
        <div class="books-table-wrap">
        <table class="books-table" border="0">
            <tr>
                <th>Id</th>
                <th>Title</th>
                <th>Author</th>
                <th>Publication date</th>
                <th>Language</th>
                <th>Status</th>
                <th>Copies</th>
                <th>Category</th>
            </tr>
            <?php foreach ($rows as $r) : ?>
                <tr>
                    <td><?php echo (int) $r['id']; ?></td>
                    <td><?php echo htmlspecialchars((string) $r['title'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars((string) $r['author'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo $r['publication_date'] !== null && $r['publication_date'] !== ''
                        ? htmlspecialchars((string) $r['publication_date'], ENT_QUOTES, 'UTF-8')
                        : ''; ?></td>
                    <td><?php echo htmlspecialchars((string) ($r['language'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo !empty($r['status']) ? 'Yes' : 'No'; ?></td>
                    <td><?php echo $r['number_of_copies'] !== null ? (int) $r['number_of_copies'] : ''; ?></td>
                    <td><?php
                        $cid = $r['category_id'] ?? null;
                        echo $cid !== null && $cid !== '' ? (int) $cid : '';
                    ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
        </div>
    <?php endif; ?>
    <div class="afficher-actions">
    <table>
        <tr>
            <td><button type="button" class="btn-link btn-add"><a href="Ajouter.php">Add Book</a></button></td>
            <td><button type="button" class="btn-link btn-delete"><a href="Supprimer.php">Delete Book</a></button></td>
            <td><button type="button" class="btn-link btn-modify"><a href="Modifier.php">Modify Book</a></button></td>
        </tr>
    </table>
    </div>
</body>
</html>
