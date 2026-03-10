<?php

//stop the session and return to login screen
session_start();
session_destroy();

header('Location: project_login.php');
exit;
?>