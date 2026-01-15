<?php
    $nomeport = $_REQUEST["txtNomePort"];
    $cpfport = $_REQUEST["txtCpfPort"];
    $telefoneport = $_REQUEST["txtTelefonePort"];
    $idport = $_REQUEST["txtIdPort"];
    $senhaport = $_REQUEST["txtSenhaPort"];

    include "conexao.php";

    try {
        $sql = "INSERT INTO cadastroport (nomeport, cpfport, telefoneport, idport, senhaport) VALUES (:nomeport, :cpfport, :telefoneport, :idport, :senhaport)";

        $stm = $conexao->prepare($sql);
        $stm->bindValue(':nomeport', $nomeport);
        $stm->bindValue(':cpfport', $cpfport);
        $stm->bindValue(':telefoneport', $telefoneport);
        $stm->bindValue(':idport', $idport);
        $stm->bindValue(':senhaport', $senhaport);

        $resultado = $stm->execute();

        if ($resultado) {
            session_start(); // Iniciar a sessão
            $nomeport = $_REQUEST["txtNomePort"];
            // Seu código de inserção no banco de dados...
            $_SESSION['nome_usuario'] = $nomeport; // Armazenar o nome do usuário na sessão
            // Redirecionar para a página inicial
            header("Location: index.html");           
        } else {
            echo "Erro ao gravar.";
        }
    } catch (PDOException $e) {
        echo "Erro no banco de dados: " . $e->getMessage();
    }

    echo "<br><br>";
?>
