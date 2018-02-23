<?php

    $server = "localhost";
    $login = "root";
    $passwd = "";
    $dbname = "school";
  //  $connect = new PDO("localhost", "root", "");
   $connect = new PDO('mysql:host='.$server.';dbname ='.$dbname.'; charset = utf8', $login, $passwd);
 
?>
