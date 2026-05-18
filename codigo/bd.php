<?php
$host = $_ENV['APP_HOST'];
$user = $_ENV['APP_USER'];
$pass =  $_ENV['APP_PASSWORD']; //accede al .env a la variable 'PASSWORD'
$dbName = $_ENV['APP_DB_NAME'];

$bd = new mysqli($host, $user, $pass, $dbName);