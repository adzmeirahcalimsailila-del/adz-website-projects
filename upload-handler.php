<?php
require_once __DIR__ . '/config.php';

$upload_message = '';
$upload_error = '';

$allowed_extensions = ['php', 'html', 'css', 'js', 'jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx', 'txt', 'sql', 'json', 'xml', 'zip', 'md', 'rar', '7z', 'mp4', 'mp3'];
$max_size = 10 * 1024 * 1024; 

// ============================================
// UPLOAD PARA SA MINI PROJECT (May Folder)
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'upload_file') {
    $folder_id = intval($_POST['folder_id'] ?? 0);
    $description = trim($_POST['description'] ?? '');

    if ($folder_id <= 0) {
        $upload_error = '❌ Invalid folder.';
    } elseif (empty($_FILES['files']['name'][0])) {
        $upload_error = '❌ No files selected.';
    } else {
        // Kunin ang totoong pangalan ng folder mula sa database
        $stmtF = $conn->prepare("SELECT folder_name FROM folders WHERE id = ?");
        $stmtF->bind_param("i", $folder_id);
        $stmtF->execute();
        $resF = $stmtF->get_result();
        $folderRow = $resF->fetch_assoc();
        
        if ($folderRow) {
            // Palitan ang space ng underscore para iwas error sa path
            $real_folder_name = str_replace(' ', '_', $folderRow['folder_name']);
            $upload_dir = __DIR__ . '/../uploads/mini_project/' . $real_folder_name;

            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $uploaded_count = 0;

            foreach ($_FILES['files']['name'] as $key => $name) {
                if ($_FILES['files']['error'][$key] === UPLOAD_ERR_OK) {
                    $original_name = basename($name);
                    $file_size = $_FILES['files']['size'][$key];
                    $ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

                    if (!in_array($ext, $allowed_extensions) || $file_size > $max_size) continue;

                    $stored_name = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $original_name);
                    $target_path = $upload_dir . '/' . $stored_name;

                    if (move_uploaded_file($_FILES['files']['tmp_name'][$key], $target_path)) {
                        $stmt = $conn->prepare("INSERT INTO files (section, folder_id, original_name, stored_name, file_extension, file_size, description) VALUES ('mini_project', ?, ?, ?, ?, ?, ?)");
                        $stmt->bind_param("isssis", $folder_id, $original_name, $stored_name, $ext, $file_size, $description);
                        $stmt->execute();
                        $uploaded_count++;
                    }
                }
            }
            if ($uploaded_count > 0) {
                $upload_message = "✅ $uploaded_count file(s) uploaded successfully!";
            } else {
                $upload_error = '❌ No valid files were uploaded.';
            }
        } else {
            $upload_error = '❌ Folder not found in database.';
        }
    }
}

// ============================================
// UPLOAD PARA SA QUIZZES / ASSIGNMENT (Walang Folder)
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'upload_basic') {
    $section = $_POST['section'] ?? '';
    $description = trim($_POST['description'] ?? '');

   if (!in_array($section, ['quizzes', 'assignment', 'activity'])) {
        $upload_error = '❌ Invalid section.';
    } elseif (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        $upload_error = '❌ No file uploaded.';
    } else {
        $file = $_FILES['file'];
        $original_name = basename($file['name']);
        $file_size = $file['size'];
        $ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed_extensions) || $file_size > $max_size) {
            $upload_error = '❌ Invalid file type or size.';
        } else {
            $upload_dir = __DIR__ . '/../uploads/' . $section;
            if (!file_exists($upload_dir)) mkdir($upload_dir, 0777, true);

            $stored_name = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $original_name);
            $target_path = $upload_dir . '/' . $stored_name;

            if (move_uploaded_file($file['tmp_name'], $target_path)) {
                $stmt = $conn->prepare("INSERT INTO files (section, folder_id, original_name, stored_name, file_extension, file_size, description) VALUES (?, NULL, ?, ?, ?, ?, ?)");
                $stmt->bind_param("ssssis", $section, $original_name, $stored_name, $ext, $file_size, $description);

                if ($stmt->execute()) {
                    $upload_message = '✅ File uploaded successfully!';
                } else {
                    $upload_error = '❌ DB Error: ' . $conn->error;
                }
            } else {
                $upload_error = '❌ Failed to move file.';
            }
        }
    }
}

// ============================================
// DELETE FILE (Para sa lahat)
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_file') {
    $file_id = intval($_POST['file_id'] ?? 0);

    if ($file_id > 0) {
        $stmt = $conn->prepare("SELECT section, stored_name, folder_id FROM files WHERE id = ?");
        $stmt->bind_param("i", $file_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            if ($row['folder_id'] !== null) {
                $stmt3 = $conn->prepare("SELECT folder_name FROM folders WHERE id = ?");
                $stmt3->bind_param("i", $row['folder_id']);
                $stmt3->execute();
                $folder = $stmt3->get_result()->fetch_assoc();
                $safe_folder = str_replace(' ', '_', $folder['folder_name'] ?? '');
                $file_path = __DIR__ . '/../uploads/mini_project/' . $safe_folder . '/' . $row['stored_name'];
                $stmt3->close();
            } else {
    
            }

            if (file_exists($file_path)) unlink($file_path);

            $stmt2 = $conn->prepare("DELETE FROM files WHERE id = ?");
            $stmt2->bind_param("i", $file_id);
            if ($stmt2->execute()) {
                $upload_message = '✅ File deleted successfully!';
            }
        }
        $stmt->close();
    }
}
?>