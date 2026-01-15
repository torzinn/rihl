<?php
include "conexao.php";


$cpf = trim($_REQUEST["txtCpf"]);


$sql = "SELECT nome, endereco, telefone, cpf, idade, placa, empresa FROM cadastro WHERE cpf = :cpf";
$stmt = $conexao->prepare($sql);
$stmt->bindParam(':cpf', $cpf, PDO::PARAM_STR);
$stmt->execute();
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);


if (count($result) > 0) {
    // Exibe os resultados
    foreach ($result as $row) {
        echo "Dados encontrados com sucesso! Aqui estão:<br>";
        echo "Nome: " . $row["nome"] . "<br>";
        echo "Endereço: " . $row["endereco"] . "<br>";
        echo "Telefone: " . $row["telefone"] . "<br>";
        echo "CPF: " . $row["cpf"] . "<br>";
        echo "Idade: " . $row["idade"] . "<br>";
        echo "Placa do carro: " . $row["placa"] . "<br>";
        echo "Empresa: " . $row["empresa"] . "<br>";
        echo "<a href='index.html'>Pagina inicial</a><br><br><br><br>";
        
    }
} else {
    echo "Nenhum resultado encontrado.";
}


$stmt = null; // Fechar statement
$conexao = null; // Fechar conexão
?>
