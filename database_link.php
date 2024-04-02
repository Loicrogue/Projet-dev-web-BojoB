<?php
    try {
        $dbh = new PDO('mysql:host=localhost;dbname=projet_web', "root", "");
        echo "Database";
    } catch (PDOException $e) {
        echo 'Connection failed: ' . $e->getmessage();
    }
?>