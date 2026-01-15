<?php
include "conexao.php";

$nome = $_REQUEST["txtNome"];
$endereco = $_REQUEST["txtEndereco"];
$telefone = $_REQUEST["txtTelefone"];
$cpf = $_REQUEST["txtCpf"];
$idade = $_REQUEST["txtIdade"];
$placa = $_REQUEST["txtPlaca"];

try {
    $sql = "UPDATE cadastro SET nome = :nome, endereco = :endereco, telefone = :telefone, idade = :idade, placa = :placa WHERE cpf = :cpf";

    $stm = $conexao->prepare($sql);
    $stm->bindValue(':nome', $nome);
    $stm->bindValue(':endereco', $endereco);
    $stm->bindValue(':telefone', $telefone);
    $stm->bindValue(':cpf', $cpf);
    $stm->bindValue(':idade', $idade);
    $stm->bindValue(':placa', $placa);

    $resultado = $stm->execute();

    if ($resultado) {
        echo "Dados atualizados com sucesso <br><br><br><br>";
        header("Location: index2.html");

    } else {
        echo "Erro ao atualizar dados.";
    }
} catch (PDOException $e) {
    echo "Erro no banco de dados: " . $e->getMessage();
}

echo "<br><br>";
?>
