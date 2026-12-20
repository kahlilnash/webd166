<?php
// Chapter 13: MySQL database connection using mysqli.
// Didn't have to update these values for my LOCAL database because it was configured correctly for my computer.
$dbc = mysqli_connect('localhost', 'root', '', 'myquotes');

if (!$dbc) {
    exit('Database connection failed. Check includes/db_connect.php.');
}

mysqli_set_charset($dbc, 'utf8mb4');
