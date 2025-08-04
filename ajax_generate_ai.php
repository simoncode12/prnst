<?php
// FILE: ajax_generate_ai.php

header('Content-Type: application/json');
require_once __DIR__ . '/app/config.php';
require_once __DIR__ . '/app/ai_helper.php';

// Validate input
$videoId = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$type = isset($_POST['type']) ? $_POST['type'] : '';

if ($videoId === 0 || !in_array($type, ['title', 'description'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid input.']);
    exit;
}

// Fetch video data from the database to build the prompt
$stmt = $pdo->prepare("SELECT title, models, categories FROM videos WHERE id = ?");
$stmt->execute([$videoId]);
$video = $stmt->fetch();

if (!$video) {
    echo json_encode(['success' => false, 'message' => 'Video not found.']);
    exit;
}

// Build a detailed prompt for the AI in English
$prompt = "Task: Create an engaging and unique SEO-friendly {$type} for an adult video.\n";
$prompt .= "Original Title: {$video['title']}\n";
$prompt .= "Models: {$video['models']}\n";
$prompt .= "Categories: {$video['categories']}\n";
$prompt .= "Instructions: Use relevant keywords, avoid overly explicit terms in the title, and create a description that encourages watching.";

// Call the AI generator function
$newText = generateAIText($prompt, $type);

// Update the database with the new text
if ($type === 'title') {
    $updateStmt = $pdo->prepare("UPDATE videos SET title = ? WHERE id = ?");
} else {
    $updateStmt = $pdo->prepare("UPDATE videos SET description = ? WHERE id = ?");
}

$success = $updateStmt->execute([$newText, $videoId]);

// Send the response back to JavaScript
if ($success) {
    echo json_encode(['success' => true, 'text' => $newText, 'type' => $type]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update database.']);
}