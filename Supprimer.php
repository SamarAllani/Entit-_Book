<?php
require_once __DIR__ . '/other_file/Config.php';
require_once __DIR__ . '/other_file/book_flash_read.php';

$pdo = Config::getConnexion();
$books = [];
$loadError = null;
try {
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
    <h1>Delete your Book</h1>
    <?php if (!empty($loadError)) : ?>
        <p style="color:red;">Erreur de chargement : <?php echo htmlspecialchars($loadError, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>
    <fieldset>
        <form action="Book.php" method="get">
        <input type="hidden" name="action" value="delete">
        <legend><h3>Delete Book</h3></legend>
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
                <td></td>
                <td><button type="submit">Ok</button></td>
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
</body>
</html>
