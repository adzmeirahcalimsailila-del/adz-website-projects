<?php
require_once 'auth/check.php';
require_once 'includes/upload-handler.php';

$page_title = 'Folder View';
$folder_id = intval($_GET['id'] ?? 0);

if ($folder_id <= 0) {
    header('Location: mini-project.php');
    exit();
}

$stmt = $conn->prepare("SELECT * FROM folders WHERE id = ?");
$stmt->bind_param("i", $folder_id);
$stmt->execute();
$folder = $stmt->get_result()->fetch_assoc();

if (!$folder) {
    header('Location: mini-project.php');
    exit();
}

// KUNIN ANG MGA FILES MULA SA DATABASE
$files = [];
$stmt2 = $conn->prepare("SELECT * FROM files WHERE section = 'mini_project' AND folder_id = ? ORDER BY uploaded_at DESC");
$stmt2->bind_param("i", $folder_id);
$stmt2->execute();
$result = $stmt2->get_result();
while ($row = $result->fetch_assoc()) { 
    $files[] = $row; 
}
?>
<?php require_once 'includes/header.php'; ?>

<div class="welcome-bar">
    <span>👋 Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
    <a href="auth/logout.php">Logout</a>
</div>

<div class="learning-container">
    <div class="page-header" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px; flex-wrap:wrap; gap:10px;">
        <div>
            <h2 style="color:#0a192f; margin:0 0 5px 0; font-size:24px;">📁 <?php echo htmlspecialchars($folder['folder_name']); ?></h2>
            <a href="mini-project.php" style="color:#64748b; text-decoration:none; font-size:14px;">← Back to Mini Project</a>
        </div>
        <button class="btn" style="background:#0a192f; color:white; padding:10px 20px; border:none; border-radius:8px; cursor:pointer; font-weight:600;" onclick="document.getElementById('uploadModal').style.display='flex'">
            📤 Upload Files
        </button>
    </div>

    <?php if ($upload_message): ?>
        <div class="alert alert-success" style="background:#d4f5e2; color:#1a8a4a; padding:15px; border-radius:8px; margin-bottom:20px;"><?php echo $upload_message; ?></div>
    <?php endif; ?>

    <?php if ($upload_error): ?>
        <div class="alert alert-error" style="background:#ffe5e5; color:#c0392b; padding:15px; border-radius:8px; margin-bottom:20px;"><?php echo $upload_error; ?></div>
    <?php endif; ?>

    <h3 style="color:#0a192f; margin-bottom:15px; font-size:18px; border-bottom:2px solid #e2e8f0; padding-bottom:10px;">📦 Files (<?php echo count($files); ?>)</h3>

    <?php if (count($files) === 0): ?>
        <div style="text-align:center; padding:40px; border:2px dashed #cbd5e1; border-radius:12px; color:#64748b;">
            <p style="font-size:40px; margin-bottom:10px;">📄</p>
            <p>No files yet. Click <strong>Upload Files</strong> to add source code.</p>
        </div>
    <?php else: ?>
        <div style="display:flex; flex-direction:column; gap:10px;">
            <?php foreach ($files as $file): ?>
                <div style="background:#f8fafc; border:1px solid #cbd5e1; border-left:4px solid #0a192f; border-radius:8px; padding:15px 20px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px;">
                    <div style="display:flex; align-items:center; gap:15px; flex-wrap:wrap;">
                        <span style="font-size:28px;">📄</span>
                        <div>
                            <div style="font-weight:700; color:#0a192f; font-size:16px;"><?php echo htmlspecialchars($file['original_name']); ?></div>
                            <div style="font-size:12px; color:#64748b; margin-top:4px;">📅 <?php echo date('M d, Y h:i A', strtotime($file['uploaded_at'])); ?></div>
                        </div>
                    </div>
                    <div style="display:flex; gap:8px; align-items:center;">
                        <span style="font-size:11px; background:#0a192f; color:#fff; padding:4px 10px; border-radius:12px; font-weight:700;"><?php echo strtoupper($file['file_extension']); ?></span>
                        <span style="font-size:12px; color:#64748b; font-weight:600;"><?php echo number_format($file['file_size'] / 1024, 1); ?> KB</span>
                        <a href="code-viewer.php?id=<?php echo $file['id']; ?>" style="background:#fff; color:#0a192f; border:1px solid #cbd5e1; text-decoration:none; padding:6px 12px; border-radius:6px; font-size:12px; font-weight:600;">👁 View</a>
                        <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this file?');">
                            <input type="hidden" name="action" value="delete_file">
                            <input type="hidden" name="file_id" value="<?php echo $file['id']; ?>">
                            <input type="hidden" name="folder_id" value="<?php echo $folder_id; ?>">
                            <button type="submit" style="background:#fee2e2; color:#c0392b; border:1px solid #fecaca; padding:6px 12px; border-radius:6px; font-size:12px; font-weight:600; cursor:pointer;">🗑 Delete</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- UPLOAD MODAL -->
<div id="uploadModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(10,25,47,0.8); z-index:999; align-items:center; justify-content:center; backdrop-filter:blur(5px);">
    <div style="background:#fff; padding:35px; border-radius:16px; width:100%; max-width:450px; margin:20px; box-shadow:0 20px 40px rgba(0,0,0,0.5);">
        <h3 style="color:#0a192f; margin-bottom:20px; font-size:20px;">📤 Upload Files</h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="upload_file">
            <input type="hidden" name="folder_id" value="<?php echo $folder_id; ?>">
            
            <div style="margin-bottom:18px;">
                <label style="display:block; font-weight:600; color:#0a192f; margin-bottom:8px; font-size:14px;">Choose Files (Pwede marami) *</label>
                <input type="file" name="files[]" multiple required style="width:100%; padding:10px; border:2px solid #cbd5e1; border-radius:8px;">
            </div>
            
            <div style="margin-bottom:25px;">
                <label style="display:block; font-weight:600; color:#0a192f; margin-bottom:8px; font-size:14px;">Description (optional)</label>
                <textarea name="description" rows="3" style="width:100%; padding:10px; border:2px solid #cbd5e1; border-radius:8px; font-family:inherit;" placeholder="e.g., Main login page"></textarea>
            </div>
            
            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" onclick="document.getElementById('uploadModal').style.display='none'" style="background:#f1f5f9; color:#0a192f; border:1px solid #cbd5e1; padding:10px 20px; border-radius:8px; cursor:pointer; font-weight:600;">Cancel</button>
                <button type="submit" style="background:#0a192f; color:white; border:none; padding:10px 20px; border-radius:8px; cursor:pointer; font-weight:600;">Upload</button>
            </div>
        </form>
    </div>
</div>

</div>
</body>
</html>