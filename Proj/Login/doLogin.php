<?php
    //1) Recebendo os valores do form
    $login = $_POST['login'];
    $senha = $_POST['senha'];

    //'simulando' o DB
    if($login == "admin" && $senha == "admin")
    {
        //O bonito ai entra
        header("Location: ../Cadastro/cadastro.php");
    }
    else
    {
        //Não entra
        echo "<script> 
                alert ('Usuario Inexistente!')
                history.back();
            </script>";
    }

?>