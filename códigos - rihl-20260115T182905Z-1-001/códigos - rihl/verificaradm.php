<?php
include "conexao.php" ;


$idadm =  trim ($_REQUEST ["txtIdAdm"]);
$senhaadm = trim ($_REQUEST ["txtSenhaAdm"]);


$sql = "SELECT idadm, nomeadm, senhaadm FROM cadastroadm WHERE idadm = :idadm";
$stmt = $conexao->prepare($sql);


$stmt->bindParam(":idadm", $idadm, PDO::PARAM_STR);
// Tente executar o sql preparado
if($stmt->execute()){
    // Verifique se o nome de usuário existe, se sim, verifique a senha    
    if($stmt->rowCount() == 1){
        if($row = $stmt->fetch()){
            if($row["senhaadm"] == $senhaadm){
                // Armazene dados em variáveis de sessão  
                session_start() ;
                $_SESSION["logado"] = true;
                $_SESSION["idadm"] = $row["idadm"];
                $_SESSION["nomeadm"] = $row["nomeadm"];
                session_start(); // Iniciar a sessão
                $_SESSION['nome_usuario'] = $_REQUEST["txtNomeAdm"]; 
                header("Location: painel.html");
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
