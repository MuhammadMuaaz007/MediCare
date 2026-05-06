<?php
if (!isset($page_title)) {
    $page_title = 'MediCare';
}

if (!isset($css_path)) {
    $css_path = 'assets/style.css';
}

if (!isset($show_navbar)) {
    $show_navbar = true;
}

if (!isset($brand_text)) {
    $brand_text = 'MediCare';
}

if (!isset($navbar_buttons)) {
    $navbar_buttons = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <link rel="stylesheet" href="<?php echo htmlspecialchars($css_path); ?>">
</head>
<body>
<?php if ($show_navbar): ?>
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <h1 class="logo"><?php echo htmlspecialchars($brand_text); ?></h1>
            </div>
            <div class="nav-buttons">
                <?php foreach ($navbar_buttons as $button): ?>
                    <a href="<?php echo htmlspecialchars($button['href']); ?>" class="<?php echo htmlspecialchars($button['class']); ?>"><?php echo htmlspecialchars($button['label']); ?></a>
                <?php endforeach; ?>
            </div>
        </div>
    </nav>
<?php endif; ?>
