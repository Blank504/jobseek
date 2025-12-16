<?php
session_start();
session_unset();
session_destroy();

header("Location: /jobseek/index.php");
exit;
