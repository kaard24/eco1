<?php
// logout.php (versi dengan session)
session_start();
session_destroy();
header("location: index.php?pesan=logout");
exit();
?>