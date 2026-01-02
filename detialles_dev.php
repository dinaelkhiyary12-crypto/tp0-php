<?php
require "../../config/database.php";
require "../../modeles/dev.php";
$db=(new Database())->connect();
$d=(new Developpeur($db))->find($_GET['id']);
echo $d['nom']."<br>".$d['email']."<br>".$d['specialite'];
