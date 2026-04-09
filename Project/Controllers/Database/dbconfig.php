<?php

 // define("DB_HOST", "3rdeye.prangroup.com");
//define("DB_HOST", "172.17.4.154");
define("DB_HOST", "localhost");
define("DB_USER", "root");
define("DB_PASSWORD", "1qaz21`");
define("DB_DATABASE", "db_inventory_mngt");
$connect=mysqli_connect(DB_HOST,DB_USER,DB_PASSWORD,DB_DATABASE) or die('');
// $connect=mysqli_connect(DB_HOST,DB_USER,DB_PASSWORD,DB_DATABASE) or die('DB Cannot be Connecting');

// echo mysqli_connect(DB_HOST,DB_USER,DB_PASSWORD,DB_DATABASE) or die('Database Not Connect');
