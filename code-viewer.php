<?php
require_once 'auth/check.php';

$page_title = 'File Viewer';
$file_id = intval($_GET['id'] ?? 0);

if ($file_id <= 0) {
    header('Location: mini-project.php');
    exit();
}

$stmt = $conn->prepare("SELECT * FROM files WHERE id = ?");
$stmt->bind_param("i", $file_id);
$stmt->execute();
$file = $stmt->get_result()->fetch_assoc();

if (!$file) {
    header('Location: mini-project.php');
    exit();
}

$real_section = $file['section'];
$file_path = '';
$back_link = '';

if ($real_section === 'mini_project' && !empty($file['folder_id'])) {
    $stmtF = $conn->prepare("SELECT folder_name FROM folders WHERE id = ?");
    $stmtF->bind_param("i", $file['folder_id']);
    $stmtF->execute();
    $folder = $stmtF->get_result()->fetch_assoc();
    $safe_folder = str_replace(' ', '_', $folder['folder_name'] ?? '');
    $file_path = __DIR__ . '/uploads/mini_project/' . $safe_folder . '/' . $file['stored_name'];
    $back_link = 'folder-view.php?id=' . $file['folder_id'];
} else {
    $file_path = __DIR__ . '/uploads/' . $real_section . '/' . $file['stored_name'];
    $back_link = $real_section . '.php';
}

$file_content = file_exists($file_path) ? file_get_contents($file_path) : 'File not found.';
$image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
$is_image = in_array(strtolower($file['file_extension']), $image_extensions);
$code_extensions = ['php', 'html', 'css', 'js', 'txt', 'sql', 'json', 'xml'];
$is_code = in_array(strtolower($file['file_extension']), $code_extensions);

// Get the right URL path for images
$img_url = SITE_URL . '/uploads/' . ($real_section === 'mini_project' ? 'mini_project/'.$safe_folder : $real_section) . '/' . $file['stored_name'];
?>
<?php require_once 'includes/header.php'; ?>

<div class="welcome-bar">
    <span>👋 Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
    <a href="auth/logout.php">Logout</a>
</div>

<div class="page-header">
    <div>
        <h2 style="color:#0a192f; margin:0 0 5px 0; font-size:24px;">👁 Viewer: <?php echo htmlspecialchars($file['original_name']); ?></h2>
        <a href="<?php echo $back_link; ?>" style="color:#64748b; text-decoration:none; font-size:14px;">← Back</a>
    </div>
</div>

<div style="background:#0a192f; color:#fff; padding:15px 20px; border-radius:12px 12px 0 0; display:flex; justify-content:space-between; align-items:center;">
    <h3 style="font-size:16px; margin:0;">📄 <?php echo htmlspecialchars($file['original_name']); ?></h3>
    <span style="font-size:12px; background:#1e293b; padding:4px 10px; border-radius:12px; font-weight:700;"><?php echo strtoupper($file['file_extension']); ?></span>
</div>

<div style="background:#1e293b; border-radius:0 0 12px 12px; overflow:hidden; padding: 20px;">
    <?php if ($is_image): ?>
        <div style="text-align:center;">
            <img src="<?php echo $img_url; ?>" alt="File" style="max-width:100%; max-height:600px; border-radius:8px;">
        </div>
    <?php elseif ($is_code): ?>
        <div style="background:#0f172a; color:#e2e8f0; padding:20px; border-radius:8px; overflow-x:auto; font-family:'Consolas', monospace; font-size:14px; line-height:1.6; max-height:600px; overflow-y:auto;">
            <pre style="margin:0; white-space:pre-wrap; word-break:break-word;"><?php echo htmlspecialchars($file_content); ?></pre>
        </div>
    <?php else: ?>
        <div style="text-align:center; padding:50px 20px;">
            <p style="font-size:60px; margin-bottom:15px;">📎</p>
            <p style="color:#94a3b8; margin-bottom:20px;">Preview not available for this file type.</p>
            <a href="<?php echo $img_url; ?>" download style="background:#38bdf8; color:#0f172a; padding:12px 24px; border-radius:8px; text-decoration:none; font-weight:700;">⬇ Download File</a>
        </div>
    <?php endif; ?>
</div>

<p style="margin-top:15px;font-size:12px;color:#64748b; text-align:center;">📅 Uploaded: <?php echo date('M d, Y h:i A', strtotime($file['uploaded_at'])); ?></p>

</div>
</body>
</html>