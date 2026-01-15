<?php
include "conexao.php" ;


$idport =  trim ($_REQUEST ["txtIdPort"]);
$senhaport = trim ($_REQUEST ["txtSenhaPort"]);


$sql = "SELECT idport, nomeport, senhaport FROM cadastroport WHERE idport = :idport";
$stmt = $conexao->prepare($sql);


$stmt->bindParam(":idport", $idport, PDO::PARAM_STR);
// Tente executar o sql preparado
if($stmt->execute()){
    // Verifique se o nome de usuário existe, se sim, verifique a senha    
    if($stmt->rowCount() == 1){
        if($row = $stmt->fetch()){
            if($row["senhaport"] == $senhaport){
                // Armazene dados em variáveis de sessão  
                session_start() ;
                $_SESSION["logado"] = true;
                $_SESSION["idport"] = $row["idport"];
                $_SESSION["nomeport"] = $row["nomeport"];
                session_start(); // Iniciar a sessão
                $_SESSION['nome_usuario'] = $_REQUEST["txtNomePort"]; // Armazenar o nome do usuário na sessão
    // Redirecionar para a página de escolha
                header("Location: index.html");
                exit();
               
                               
            }else{
                // A senha não é válida, exibe uma mensagem de erro genérica                
                echo "Nome de usuário ou senha inválidos.";
            }
        }
    }else{
        // O nome de usuário não existe, exibe uma mensagem de erro genérica        
        echo "Nome de usuário ou senha inválidos.";
    }
}else{
    echo "Ops! Algo deu errado. Por favor, tente novamente mais tarde.";
}


// Fechar
unset($stmt);
unset($conexao);?>
