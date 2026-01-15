<?php
include "conexao.php";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cpf = $_POST['txtCpf'];


    $sql = "SELECT * FROM cadastro WHERE cpf = :cpf";
    $stmt = $conexao->prepare($sql);
    $stmt->bindParam(':cpf', $cpf, PDO::PARAM_STR); // Corrigido aqui
    $stmt->execute();
    $registro = $stmt->fetch(PDO::FETCH_ASSOC);


    if ($registro) {
?>
        <form action="atualizar.php" method="post">
            
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="txtNome" value="<?php echo $registro['nome']; ?>"><br>
            <label for="endereco">Endereço:</label>
            <input type="text" id="endereco" name="txtEndereco" value="<?php echo $registro['endereco']; ?>"><br>
            <label for="telefone">Telefone:</label>
            <input type="text" id="telefone" name="txtTelefone" value="<?php echo $registro['telefone']; ?>"><br>
            <label for="cpf">CPF:</label>
            <input type="text" id="cpf" name="txtCpf" value="<?php echo $registro['cpf']; ?>" ><br> 
            <label for="idade">Idade:</label>
            <input type="text" id="idade" name="txtIdade" value="<?php echo $registro['idade']; ?>"><br>
            <label for="placa">Placa do Carro:</label>
            <input type="text" id="placa" name="txtPlaca" value="<?php echo $registro['placa']; ?>"><br>
           
            <label for="empresa">Empresa:</label>
            <input type="text" id="empresa" name="txtEmpresa" value="<?php echo $registro['empresa']; ?>"><br>
            <button type="submit">Salvar Alterações</button>
        </form>
<?php
    } else {
        echo "Nenhum registro encontrado com o CPF fornecido.";
    }
}
?>
