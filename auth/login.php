<?php
// Redirect old login.php to new user-login.php
// This maintains backward compatibility with any old bookmarks or links
header("Location: user-login.php", true, 301);
exit();
?>
