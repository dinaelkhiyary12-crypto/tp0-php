<?php
require "../../config/database.php";
require "../../modeles/affectation.php";
$db=(new Database())->connect();
foreach((new Affectation($db))->all() as $a){
 echo $a['nom']." - ".$a['titre']." - ".$a['role']."<br>";
}
