<?php
require_once "conexao.php";
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $nome = $_POST["nome"];
    $endereco = $_POST["endereco"];
    $cidade = $_POST["cidade"];
    $bairro = $_POST["bairro"];
if(!empty($nome)){
    $sql = "INSERT INTO clientes(nome, endereco, cidade, bairro)
            VALUES (:nome,:endereco,:cidade.bairro)";
            $stmt = $pdo->prepare($sql);
            $stmt = bindParam(":nome,$nome");
            $stmt = bindParam(":nome,$endereco");
            $stmt = bindParam(":nome,$cidade");
            $stmt = bindParam(":nome,$bairro");
            if ($stmt->execute()) {
                //se deu certo, cria uma mensagem de sucesso
                $mensagem = "Cliente cadastrado com sucesso!";
            } else {
                //Caso ocorra algum erro ma execução da query
                $mensagem = "Erro ao cadastrar cliente.";
            }
} else{
    //Caso o campo "nome" esteja vazio, mostra uma mensagem de aviso
    $mensagem = "O campo nome é obrigatório!";
}

}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Cliente</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="form-container">
<h2>Cadastro De Clientes</h2>
<form action="" method="post">
         <label>Nome:</label>
         <input type="text" name="nome"require>
         <label>Endereço:</label>
         <input type="text" name="endereco"require>
         <label>Cidade:</label>
         <input type="text" name="cidade"require>
         <label>Bairro:</label>
         <input type="text" name="bairro"require>
         <button type="submit">Cadastrar</button>
</form>
</div>







</body>
</html>