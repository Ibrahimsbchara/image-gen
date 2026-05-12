<?php
ini_set('display_errors', 0);
error_reporting(0);
header('Content-Type: application/json');
require_once __DIR__ . '/db.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    switch ($action) {

        // ── Read all data for index page ──────────────────────────────────
        case 'get_data':
            echo json_encode([
                'doctor_name' => getSetting('doctor_name'),
                'titles'      => getTitles(),
                'captions'    => getCaptions(),
            ]);
            break;

        // ── Settings ──────────────────────────────────────────────────────
        case 'save_settings':
            setSetting('doctor_name', trim($_POST['doctor_name'] ?? ''));
            echo json_encode(['success' => true]);
            break;

        // ── Titles ────────────────────────────────────────────────────────
        case 'add_title':
            $v = trim($_POST['value'] ?? '');
            if ($v === '') { echo json_encode(['error' => 'Title cannot be empty']); break; }
            $db = getDB();
            $db->prepare('INSERT OR IGNORE INTO titles (title) VALUES (?)')->execute([$v]);
            $id = (int)$db->lastInsertId();
            echo json_encode(['success' => true, 'id' => $id, 'title' => $v]);
            break;

        case 'delete_title':
            getDB()->prepare('DELETE FROM titles WHERE id=?')->execute([(int)($_POST['id'] ?? 0)]);
            echo json_encode(['success' => true]);
            break;

        // ── Captions ──────────────────────────────────────────────────────
        case 'add_caption':
            $v = trim($_POST['value'] ?? '');
            if ($v === '') { echo json_encode(['error' => 'Caption cannot be empty']); break; }
            $db = getDB();
            $db->prepare('INSERT OR IGNORE INTO captions (caption) VALUES (?)')->execute([$v]);
            $id = (int)$db->lastInsertId();
            echo json_encode(['success' => true, 'id' => $id, 'caption' => $v]);
            break;

        case 'delete_caption':
            getDB()->prepare('DELETE FROM captions WHERE id=?')->execute([(int)($_POST['id'] ?? 0)]);
            echo json_encode(['success' => true]);
            break;

        // ── Generations (history) ─────────────────────────────────────────
        case 'get_generations':
            echo json_encode(['generations' => getGenerations()]);
            break;

        case 'delete_generation':
            $id = (int)($_POST['id'] ?? 0);
            $stmt = getDB()->prepare('SELECT filename FROM generations WHERE id=?');
            $stmt->execute([$id]);
            $row = $stmt->fetch();
            if ($row) {
                $file = __DIR__ . '/output/' . $row['filename'];
                if (file_exists($file)) unlink($file);
                getDB()->prepare('DELETE FROM generations WHERE id=?')->execute([$id]);
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['error' => 'Generation not found']);
            }
            break;

        default:
            echo json_encode(['error' => 'Unknown action: ' . $action]);
    }
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
