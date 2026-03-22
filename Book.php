<?php
require_once __DIR__ . '/other_file/Config.php';

function book_flash_redirect($url, $message, $type = 'ok')
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['book_flash_msg'] = $message;
    $_SESSION['book_flash_type'] = $type;
    header('Location: ' . $url);
    exit;
}

$pdo = Config::getConnexion();

$action = isset($_GET['action']) ? (string) $_GET['action'] : '';

if ($action === 'get_book' && isset($_GET['id']) && $_GET['id'] !== '') {
    header('Content-Type: application/json; charset=utf-8');
    $id = (int) $_GET['id'];
    try {
        $stmt = $pdo->prepare(
            'SELECT id, title, author, publication_date, language, status, number_of_copies, category_id
             FROM book WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row === false) {
            echo json_encode(['ok' => false, 'error' => 'Livre introuvable.']);
            exit;
        }
        $row['ok'] = true;
        echo json_encode($row);
    } catch (PDOException $e) {
        echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

if ($action === 'delete' && isset($_GET['id']) && $_GET['id'] !== '') {
    $id = (int) $_GET['id'];
    try {
        $stmt = $pdo->prepare('DELETE FROM book WHERE id = :id');
        $stmt->execute([':id' => $id]);
        book_flash_redirect('Supprimer.php', 'Livre supprimé.', 'ok');
    } catch (PDOException $e) {
        book_flash_redirect('Supprimer.php', 'Erreur SQL : ' . $e->getMessage(), 'error');
    }
}

if ($action === 'update' && isset($_GET['id']) && $_GET['id'] !== '') {
    $id = (int) $_GET['id'];
    $title = isset($_GET['title']) ? trim((string) $_GET['title']) : '';
    if ($title === '') {
        book_flash_redirect('Modifier.php', 'Erreur : le titre est obligatoire.', 'error');
    }
    $author = isset($_GET['author']) ? trim((string) $_GET['author']) : '';
    $publication_date = isset($_GET['publication_date']) && $_GET['publication_date'] !== ''
        ? $_GET['publication_date']
        : null;
    $language = isset($_GET['language']) ? trim((string) $_GET['language']) : '';
    $status = isset($_GET['status']) ? (int) $_GET['status'] : 1;
    $number_of_copies = isset($_GET['number_of_copies']) && $_GET['number_of_copies'] !== ''
        ? (int) $_GET['number_of_copies']
        : 0;
    $category_id = isset($_GET['category_id']) && $_GET['category_id'] !== ''
        ? (int) $_GET['category_id']
        : null;

    try {
        $sql = 'UPDATE book SET
            title = :title,
            author = :author,
            publication_date = :publication_date,
            language = :language,
            status = :status,
            number_of_copies = :number_of_copies,
            category_id = :category_id
            WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':title' => $title,
            ':author' => $author,
            ':publication_date' => $publication_date,
            ':language' => $language,
            ':status' => $status,
            ':number_of_copies' => $number_of_copies,
            ':category_id' => $category_id,
            ':id' => $id,
        ]);
        book_flash_redirect('Modifier.php', 'Livre modifié.', 'ok');
    } catch (PDOException $e) {
        book_flash_redirect('Modifier.php', 'Erreur SQL : ' . $e->getMessage(), 'error');
    }
}

if ($action === 'add') {
    if (!isset($_GET['id']) || $_GET['id'] === '') {
        book_flash_redirect('Ajouter.php', 'Erreur : l’identifiant du livre (id) est obligatoire (voir tables.txt).', 'error');
    }
    $id = (int) $_GET['id'];
    $title = isset($_GET['title']) ? trim((string) $_GET['title']) : '';
    if ($title === '') {
        book_flash_redirect('Ajouter.php', 'Erreur : le titre est obligatoire.', 'error');
    }
    $author = isset($_GET['author']) ? trim((string) $_GET['author']) : '';
    if ($author === '') {
        book_flash_redirect('Ajouter.php', 'Erreur : l’auteur est obligatoire.', 'error');
    }
    $publication_date = isset($_GET['publication_date']) && $_GET['publication_date'] !== ''
        ? $_GET['publication_date']
        : null;
    $language = isset($_GET['language']) ? trim((string) $_GET['language']) : '';
    $status = isset($_GET['status']) ? (int) $_GET['status'] : 1;
    $number_of_copies = isset($_GET['number_of_copies']) && $_GET['number_of_copies'] !== ''
        ? (int) $_GET['number_of_copies']
        : 0;
    $category_id = isset($_GET['category_id']) && $_GET['category_id'] !== ''
        ? (int) $_GET['category_id']
        : null;

    try {
        $sql = 'INSERT INTO book (id, title, author, publication_date, language, status, number_of_copies, category_id)
                VALUES (:id, :title, :author, :publication_date, :language, :status, :number_of_copies, :category_id)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':id' => $id,
            ':title' => $title,
            ':author' => $author,
            ':publication_date' => $publication_date,
            ':language' => $language,
            ':status' => $status,
            ':number_of_copies' => $number_of_copies,
            ':category_id' => $category_id,
        ]);
        book_flash_redirect('Ajouter.php', 'Livre ajouté avec succès.', 'ok');
    } catch (PDOException $e) {
        book_flash_redirect('Ajouter.php', 'Erreur SQL : ' . $e->getMessage(), 'error');
    }
}

book_flash_redirect('Afficher.php', 'Action non reconnue.', 'error');
