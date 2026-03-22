<?php
require_once __DIR__ . '/other_file/Config.php';
require_once __DIR__ . '/other_file/book_flash_read.php';

$pdo = Config::getConnexion();
$categories = [];
$books = [];
$loadError = null;
try {
    $stmt = $pdo->query('SELECT id FROM category ORDER BY id ASC');
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $stmt = $pdo->query('SELECT id, title FROM book ORDER BY id ASC');
    $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
<body class="page-form">
    <h1>Modify your Book</h1>
    <?php if (!empty($loadError)) : ?>
        <p style="color:red;">Erreur de chargement : <?php echo htmlspecialchars($loadError, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>
    <fieldset>
        <form action="Book.php" method="get" id="modify_form">
        <input type="hidden" name="action" value="update">
        <legend><h3>Modify Book</h3></legend>
        <table border="0">
            <tr>
                <td>Id</td>
                <td>
                    <select name="id" id="id" required>
                        <option value="">— Choisir un livre —</option>
                        <?php foreach ($books as $b) : ?>
                            <option value="<?php echo (int) $b['id']; ?>">
                                <?php echo (int) $b['id']; ?> — <?php echo htmlspecialchars($b['title'], ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Title</td>
                <td><input type="text" name="title" id="title" required></td>
            </tr>
            <tr>
                <td>Author</td>
                <td><input type="text" name="author" id="author" required></td>
            </tr>
            <tr>
                <td>Publication Date</td>
                <td><input type="date" name="publication_date" id="publication_date"></td>
            </tr>
            <tr>
                <td>Language</td>
                <td><input type="text" name="language" id="language"></td>
            </tr>
            <tr>
                <td>Status</td>
                <td>
                    <input type="radio" name="status" id="status_yes" value="1" checked> Yes
                    <input type="radio" name="status" id="status_no" value="0"> No
                </td>
            </tr>
            <tr>
                <td>Number of copies</td>
                <td><input type="number" name="number_of_copies" id="number_of_copies" min="0"></td>
            </tr>
            <tr>
                <td>Category</td>
                <td>
                    <select name="category_id" id="category_id">
                        <option value="">— Aucune —</option>
                        <?php foreach ($categories as $row) : ?>
                            <option value="<?php echo (int) $row['id']; ?>">
                                <?php echo (int) $row['id']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td></td>
                <td><button type="submit">Ok</button>
                <button type="reset">Cancel</button></td>
            </tr>
        </table>
        </form>
    </fieldset>
    <?php if ($bookFlash !== null) : ?>
        <p class="form-message form-message-<?php echo htmlspecialchars($bookFlashType, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($bookFlash, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>
</br>
    <div class="return-wrap">
    <button type="button" class="btn-link btn-return"><a href="Afficher.php">Return</a></button>
    </div>
    <script>
    (function () {
        var sel = document.getElementById('id');
        if (!sel) return;
        sel.addEventListener('change', function () {
            var v = sel.value;
            if (!v) return;
            fetch('Book.php?action=get_book&id=' + encodeURIComponent(v))
                .then(function (r) { return r.json(); })
                .then(function (b) {
                    if (!b.ok) return;
                    document.getElementById('title').value = b.title || '';
                    document.getElementById('author').value = b.author || '';
                    document.getElementById('publication_date').value = b.publication_date || '';
                    document.getElementById('language').value = b.language || '';
                    document.getElementById('number_of_copies').value = b.number_of_copies != null ? b.number_of_copies : '';
                    var cat = document.getElementById('category_id');
                    if (cat) cat.value = b.category_id != null ? String(b.category_id) : '';
                    if (b.status === true || b.status === 1 || b.status === '1') {
                        document.getElementById('status_yes').checked = true;
                    } else {
                        document.getElementById('status_no').checked = true;
                    }
                })
                .catch(function () {});
        });
    })();
    </script>
</body>
</html>
