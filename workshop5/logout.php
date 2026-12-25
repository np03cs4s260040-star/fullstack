<?php

require 'session_config.php';

// Remove session variables
session_unset();

// Destroy session
session_destroy();

// Redirect to login
header('Location: login.php');
exit;