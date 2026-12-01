<?php
// Folder handler — create and delete folders
// Only accessible if logged in (checked sa mini-project.php)

require_once __DIR__ . '/config.php';

$folder_message = '';
$folder_error = '';

// ============================================
// CREATE FOLDER
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create_folder') {
    $folder_name = trim($_POST['folder_name'] ?? '');
    $live_link = trim($_POST['live_link'] ?? '');

    if (empty($folder_name)) {
        $folder_error = '❌ Folder name is required.';
    } elseif (preg_match('/[\/\\\\:*?"<>|]/', $folder_name)) {
        $folder_error = '❌ Folder name contains invalid characters.';
    } else {
        // Check if folder already exists (Option A — block duplicate)
        $stmt = $conn->prepare("SELECT id FROM folders WHERE folder_name = ?");
        $stmt->bind_param("s", $folder_name);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $folder_error = '❌ "' . htmlspecialchars($folder_name) . '" already exists!';
        } else {
            // Create folder record in database
            $stmt2 = $conn->prepare("INSERT INTO folders (folder_name, live_link) VALUES (?, ?)");
            $stmt2->bind_param("ss", $folder_name, $live_link);

            if ($stmt2->execute()) {
                // Create physical folder in uploads/
                $safe_name = preg_replace('/[^a-zA-Z0-9_\- ]/', '', $folder_name);
                $folder_path = __DIR__ . '/../uploads/mini_project/' . $safe_name;

                if (!file_exists($folder_path)) {
                    mkdir($folder_path, 0777, true);
                }

                $folder_message = '✅ Folder "' . htmlspecialchars($folder_name) . '" created successfully!';
            } else {
                $folder_error = '❌ Failed to create folder: ' . $conn->error;
            }
            $stmt2->close();
        }
        $stmt->close();
    }
}

// ============================================
// DELETE FOLDER
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_folder') {
    $folder_id = intval($_POST['folder_id'] ?? 0);

    if ($folder_id > 0) {
        // Get folder name first
        $stmt = $conn->prepare("SELECT folder_name FROM folders WHERE id = ?");
        $stmt->bind_param("i", $folder_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            $safe_name = preg_replace('/[^a-zA-Z0-9_\- ]/', '', $row['folder_name']);
            $folder_path = __DIR__ . '/../uploads/mini_project/' . $safe_name;

            // Delete physical folder (recursive)
            if (is_dir($folder_path)) {
                $files = glob($folder_path . '/*');
                foreach ($files as $file) {
                    if (is_file($file)) unlink($file);
                }
                rmdir($folder_path);
            }

            // Delete from database (CASCADE will delete files)
            $stmt2 = $conn->prepare("DELETE FROM folders WHERE id = ?");
            $stmt2->bind_param("i", $folder_id);

            if ($stmt2->execute()) {
                $folder_message = '✅ Folder deleted successfully!';
            } else {
                $folder_error = '❌ Failed to delete folder.';
            }
            $stmt2->close();
        }
        $stmt->close();
    }
}
?>