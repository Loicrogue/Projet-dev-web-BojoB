<?php
session_start();
session_destroy();
header("Location: http://localhost/Projet_/Projet-dev-web/login.php");