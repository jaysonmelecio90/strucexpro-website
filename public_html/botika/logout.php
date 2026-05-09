<?php require_once 'config.php'; logActivity('logout'); session_destroy(); redirect(BASE_URL.'index.php');
