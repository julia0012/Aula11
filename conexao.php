<?php
$host = "localhost";//local do banco
$banco = "sistema_clientes";//Nome do banco de dados
$usuario = "root";//usuario do servidor web
$senha = "usbw";//senha do servidor web

try{
    $pdo = new PDO("mysql:host=$host;dbname=$banco;charset=utf8", $usuario, $senha);
    
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Conexão bem sucedida!";
}catch(PDOException $e){
    echo "Erro ao conectar: " .$e->getMessage();
}



?>
