<?php
    $nomeadm = $_REQUEST["txtNomeAdm"];
    $cpfadm = $_REQUEST["txtCpfAdm"];
    $telefoneadm = $_REQUEST["txtTelefoneAdm"];
    $idadm = $_REQUEST["txtIdAdm"];
    $senhaadm = $_REQUEST["txtSenhaAdm"];

    include "conexao.php";

    try {
        $sql = "INSERT INTO cadastroadm (nomeadm, cpfadm, telefoneadm, idadm, senhaadm) VALUES (:nomeadm, :cpfadm, :telefoneadm, :idadm, :senhaadm)";

        $stm = $conexao->prepare($sql);
        $stm->bindValue(':nomeadm', $nomeadm);
        $stm->bindValue(':cpfadm', $cpfadm);
        $stm->bindValue(':telefoneadm', $telefoneadm);
        $stm->bindValue(':idadm', $idadm);
        $stm->bindValue(':senhaadm', $senhaadm);

        $resultado = $stm->execute();

        if ($resultado) {
            session_start(); // Iniciar a sessão
            $nomeport = $_REQUEST["txtNomeAdm"];
            // Seu código de inserção no banco de dados...
            $_SESSION['nome_usuario'] = $nomeadm; // Armazenar o nome do usuário na sessão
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
