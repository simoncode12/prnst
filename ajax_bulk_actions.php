<?php
// FILE: ajax_bulk_actions.php

header('Content-Type: application/json');
require_once __DIR__ . '/app/config.php';
require_once __DIR__ . '/app/ai_helper.php';

// Ambil data yang dikirim oleh JavaScript
$action = $_POST['action'] ?? '';
$video_ids = $_POST['video_ids'] ?? [];

// Pastikan ID adalah array integer yang aman
$ids = array_map('intval', $video_ids);
$ids = array_filter($ids, fn($id) => $id > 0);

if (empty($action) || empty($ids)) {
    echo json_encode(['success' => false, 'message' => 'No action or videos selected.']);
    exit;
}

$processed_count = 0;

// Gunakan switch untuk menentukan aksi
switch ($action) {
    case 'delete':
        // Hapus banyak video sekaligus dengan klausa IN
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $pdo->prepare("DELETE FROM videos WHERE id IN ($placeholders)");
        if ($stmt->execute($ids)) {
            $processed_count = $stmt->rowCount();
        }
        break;

    case 'gen_title':
    case 'gen_desc':
    case 'gen_title_desc': // AKSI BARU DITANGANI DI SINI
        foreach ($ids as $id) {
            $stmt = $pdo->prepare("SELECT title, models, categories FROM videos WHERE id = ?");
            $stmt->execute([$id]);
            $video = $stmt->fetch();

            if ($video) {
                $newTitle = null;
                $newDesc = null;

                // Buat prompt dasar
                $basePrompt = "Original Title: {$video['title']}\n"
                            . "Models: {$video['models']}\n"
                            . "Categories: {$video['categories']}\n"
                            . "Instructions: Use relevant keywords, avoid overly explicit terms in the title, and create a description that encourages watching.";

                // Generate Title jika diperlukan
                if ($action === 'gen_title' || $action === 'gen_title_desc') {
                    $titlePrompt = "Task: Create an engaging and unique SEO-friendly title for an adult video.\n" . $basePrompt;
                    $newTitle = generateAIText($titlePrompt, 'title');
                }

                // Generate Description jika diperlukan
                if ($action === 'gen_desc' || $action === 'gen_title_desc') {
                    $descPrompt = "Task: Create an engaging and unique SEO-friendly description for an adult video.\n" . $basePrompt;
                    $newDesc = generateAIText($descPrompt, 'description');
                }
                
                // Bangun query UPDATE secara dinamis
                $updateQuery = "UPDATE videos SET ";
                $updateParams = [];
                if ($newTitle !== null) {
                    $updateQuery .= "title = ?";
                    $updateParams[] = $newTitle;
                }
                if ($newDesc !== null) {
                    $updateQuery .= ($newTitle !== null ? ", " : "") . "description = ?";
                    $updateParams[] = $newDesc;
                }
                $updateQuery .= " WHERE id = ?";
                $updateParams[] = $id;

                $updateStmt = $pdo->prepare($updateQuery);
                if ($updateStmt->execute($updateParams)) {
                    $processed_count++;
                }
            }
        }
        break;
    
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action.']);
        exit;
}

echo json_encode([
    'success' => true, 
    'message' => "Successfully processed {$processed_count} videos for action: '{$action}'."
]);