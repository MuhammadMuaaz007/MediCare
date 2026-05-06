<?php
if (!isset($show_footer)) {
    $show_footer = false;
}

if (!isset($footer_text)) {
    $footer_text = '';
}

if (!isset($extra_scripts)) {
    $extra_scripts = [];
}
?>
<?php if ($show_footer): ?>
    <footer class="footer">
        <div class="container">
            <p><?php echo $footer_text; ?></p>
        </div>
    </footer>
<?php endif; ?>

<?php foreach ($extra_scripts as $script_src): ?>
    <script src="<?php echo htmlspecialchars($script_src); ?>"></script>
<?php endforeach; ?>
</body>
</html>
