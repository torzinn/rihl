<?php
    $enderecoBD = "localhost" ;
    $banco      = "portaria" ;
    $usuarioBD  = "root" ;
    $senhaBD    = "" ;




    $conexao = new PDO( "mysql:host=$enderecoBD;dbname=$banco" , $usuarioBD  , $senhaBD  ) ;




?>
