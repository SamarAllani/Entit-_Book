<?php
require_once __DIR__ . '/other_file/Config.php';
require_once __DIR__ . '/other_file/book_flash_read.php';

$pdo = Config::getConnexion();
$categories = [];
$loadError = null;
try {
    $stmt = $pdo->query('SELECT id FROM category ORDER BY id ASC');
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
    <h1>Add your Book</h1>
    <?php if (!empty($loadError)) : ?>
        <p style="color:red;">Impossible de charger les catégories : <?php echo htmlspecialchars($loadError, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>
    <fieldset>
        <form action="Book.php" method="get">
        <input type="hidden" name="action" value="add">
        <legend><h3>Add Book</h3></legend>
        <table border="0">
            <tr>
                <td>Id</td>
                <td><input type="number" name="id" id="id" autofocus required></td>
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
    <button type="button" id="return" class="btn-link btn-return"><a href="Afficher.php">Return</a></button>
    </div>
</body>
</html>
