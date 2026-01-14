<?php

session_start();

require '../vendor/autoload.php';

use Cerbero\Core\Cerbero;

// print_r($_SESSION);
?>

<!DOCTYPE html>
<html lang="pt">
    <body>
        <h1>Cerbero sample web application</h1>
        <h2>Sistemas</h2>

        <?php if(!Cerbero::hasUserAuthenticated()): ?>
            <p>Não existe usuário autenticado!</p>
            <p>Ir para o <a href="index.php">início</a> ou 
                <a href="login.php">entrar</a>?
            </p>
        <?php else: ?>
            <p>Selecione um dos sistemas disponíveis:</p>
            <?php if (Cerbero::systemGrantedToUser(Cerbero::identity(), App\Systems::SYS1)):?>
                <p><a href="sample1/index.php">Exemplo 1</a></p>
            <?php endif; ?>
            <?php if (Cerbero::systemGrantedToUser(Cerbero::identity(), App\Systems::SYS2)):?>
                <p><a href="sample2/index.php">Exemplo 2</a></p>
            <?php endif; ?>
        <?php endif; ?>


    </body>
</html>