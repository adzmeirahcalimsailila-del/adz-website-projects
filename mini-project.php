<?php
require_once 'includes/folder-handler.php';

$page_title = 'Mini Project';

// Kunin lahat ng folders nang maayos
$folders = [];
$result = $conn->query("SELECT f.*, (SELECT COUNT(*) FROM files WHERE folder_id = f.id) AS file_count FROM folders f ORDER BY f.id ASC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $folders[] = $row;
    }
}
?>
<?php require_once 'includes/header.php'; ?>


<div class="learning-container">
    <div class="page-header" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px; flex-wrap:wrap; gap:10px;">
        <h2 style="color:#0a192f; margin:0; font-size:24px;">🛠 Mini Project</h2>
        <button class="btn" style="background:#0a192f; color:white; padding:10px 20px; border:none; border-radius:8px; cursor:pointer; font-weight:600;" onclick="document.getElementById('createFolderModal').style.display='flex'">
            📁 Create Folder
        </button>
    </div>

    <!-- Success at Error Messages -->
    <?php if ($folder_message): ?>
        <div class="alert alert-success" style="background:#d4f5e2; color:#1a8a4a; padding:15px; border-radius:8px; margin-bottom:20px;"><?php echo $folder_message; ?></div>
    <?php endif; ?>

    <?php if ($folder_error): ?>
        <div class="alert alert-error" style="background:#ffe5e5; color:#c0392b; padding:15px; border-radius:8px; margin-bottom:20px;"><?php echo $folder_error; ?></div>
    <?php endif; ?>

    <!-- Listahan ng Folders -->
    <?php if (count($folders) === 0): ?>
        <div style="text-align:center; padding:50px; border:2px dashed #cbd5e1; border-radius:12px; color:#64748b;">
            <p style="font-size:50px; margin-bottom:15px;">📂</p>
            <p style="font-size:16px;">No folders yet. Click "Create Folder" to get started.</p>
        </div>
    <?php else: ?>
        <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(280px, 1fr)); gap:20px;">
            <?php foreach ($folders as $folder): ?>
                <div style="background:#fff; border:1px solid #cbd5e1; border-top:5px solid #0a192f; border-radius:12px; padding:20px; box-shadow:0 4px 15px rgba(10,25,47,0.05);">
                    <div style="font-size:40px; margin-bottom:10px;">📁</div>
                    <div style="font-weight:700; color:#0a192f; font-size:17px; margin-bottom:5px;">
                        <?php echo htmlspecialchars($folder['folder_name']); ?>
                    </div>
                    <div style="font-size:13px; color:#64748b; margin-bottom:20px;">
                        📄 <?php echo $folder['file_count']; ?> file<?php echo $folder['file_count'] != 1 ? 's' : ''; ?>
                    </div>
                    <div style="display:flex; gap:10px;">
                        <a href="folder-view.php?id=<?php echo $folder['id']; ?>" style="flex:1; text-align:center; background:#0a192f; color:#fff; text-decoration:none; padding:10px; border-radius:6px; font-size:13px; font-weight:600;">📂 Open</a>
                        <form method="POST" style="flex:1;" onsubmit="return confirm('Delete this folder?');">
                            <input type="hidden" name="action" value="delete_folder">
                            <input type="hidden" name="folder_id" value="<?php echo $folder['id']; ?>">
                            <button type="submit" style="width:100%; background:#fee2e2; color:#c0392b; border:1px solid #fecaca; padding:10px; border-radius:6px; font-size:13px; font-weight:600; cursor:pointer;">🗑 Delete</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- CREATE FOLDER MODAL -->
<div id="createFolderModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(10,25,47,0.8); z-index:999; align-items:center; justify-content:center; backdrop-filter:blur(5px);">
    <div style="background:#fff; padding:35px; border-radius:16px; width:100%; max-width:450px; margin:20px; box-shadow:0 20px 40px rgba(0,0,0,0.5);">
        <h3 style="color:#0a192f; margin-bottom:20px; font-size:20px;">📁 Create New Folder</h3>
        <form method="POST">
            <input type="hidden" name="action" value="create_folder">
            <div style="margin-bottom:18px;">
                <label style="display:block; font-weight:600; color:#0a192f; margin-bottom:8px; font-size:14px;">Folder Name *</label>
                <input type="text" name="folder_name" placeholder="e.g., Case Study 6" required style="width:100%; padding:12px; border:2px solid #cbd5e1; border-radius:8px; font-size:14px;">
            </div>
            <div style="margin-bottom:25px;">
                <label style="display:block; font-weight:600; color:#0a192f; margin-bottom:8px; font-size:14px;">Live Link (optional)</label>
                <input type="url" name="live_link" placeholder="https://example.com" style="width:100%; padding:12px; border:2px solid #cbd5e1; border-radius:8px; font-size:14px;">
            </div>
            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" onclick="document.getElementById('createFolderModal').style.display='none'" style="background:#f1f5f9; color:#0a192f; border:1px solid #cbd5e1; padding:10px 20px; border-radius:8px; cursor:pointer; font-weight:600;">Cancel</button>
                <button type="submit" style="background:#0a192f; color:white; border:none; padding:10px 20px; border-radius:8px; cursor:pointer; font-weight:600;">Create Folder</button>
            </div>
        </form>
    </div>
</div>

</div>
</body>
</html>