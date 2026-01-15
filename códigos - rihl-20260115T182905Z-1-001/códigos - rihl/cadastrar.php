<?php
    $nome = $_REQUEST ["txtNome"];
    $endereco = $_REQUEST["txtEndereco"];
    $telefone = $_REQUEST ["txtTelefone"];
    $cpf = $_REQUEST ["txtCpf"];
    $idade = $_REQUEST ["txtIdade"];
    $placa = $_REQUEST ["txtPlaca"];
    $empresa = $_REQUEST ["txtEmpresa"];

    include "conexao.php";
   
    try {
        $sql = "INSERT INTO cadastro (nome, endereco, telefone, cpf, idade, placa, empresa) VALUES (:nome, :endereco, :telefone, :cpf, :idade, :placa, :empresa)";
   
        $stm = $conexao->prepare($sql);
        $stm->bindValue(':nome', $nome);
        $stm->bindValue(':endereco', $endereco);
        $stm->bindValue(':telefone', $telefone);
        $stm->bindValue(':cpf', $cpf);
        $stm->bindValue(':idade', $idade);
        $stm->bindValue(':placa', $placa);
        $stm->bindValue(":empresa", $empresa);
   
        $resultado = $stm->execute();
   
        if ($resultado) {
            echo "Dados registrados com sucesso <br><br><br><br>";
            header("Location: index1.html");
         
        } else {
            echo "Erro ao gravar.";
        }
    } catch (PDOException $e) {
        echo "Erro no banco de dados: " . $e->getMessage();
    }
   
    echo "<br><br>";
    ?>
