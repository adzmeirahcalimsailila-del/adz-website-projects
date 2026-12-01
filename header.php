<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' — MY WEBSITE' : 'MY WEBSITE'; ?></title>
    
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/css/style.css">
</head>
<body>

<nav class="navbar">
    <h1>MY WEBSITE</h1>
    <div class="nav-links">
        <a href="<?php echo SITE_URL; ?>/index.php" class="<?php echo $current_page === 'index.php' ? 'active' : ''; ?>">Home</a>
        <a href="<?php echo SITE_URL; ?>/learning.php" class="<?php echo $current_page === 'learning.php' ? 'active' : ''; ?>">Learning</a>
        <a href="<?php echo SITE_URL; ?>/activity.php" class="<?php echo $current_page === 'activity.php' ? 'active' : ''; ?>">Activity/Task</a>
        <a href="<?php echo SITE_URL; ?>/assignment.php" class="<?php echo $current_page === 'assignment.php' ? 'active' : ''; ?>">Assignment</a>
        <a href="<?php echo SITE_URL; ?>/mini-project.php" class="<?php echo $current_page === 'mini-project.php' ? 'active' : ''; ?>">Mini Project</a>
        <a href="<?php echo SITE_URL; ?>/portfolio.php" class="<?php echo $current_page === 'portfolio.php' ? 'active' : ''; ?>">Portfolio</a>
        <a href="<?php echo SITE_URL; ?>/contact.php" class="<?php echo $current_page === 'contact.php' ? 'active' : ''; ?>">Contact</a>
    
    </div>
</nav>

<div class="page">