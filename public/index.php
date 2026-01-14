<?php

session_start();

require '../vendor/autoload.php';

use Cerbero\Core\Cerbero;

?>

<!DOCTYPE html>
<html lang="pt">
    <body>
        <h1>Cerbero sample web application</h1>

        <?php if(Cerbero::hasUserAuthenticated()): ?>
            <p>Existe usuário autenticado!</p>
            <p>Ir para os <a href="systems.php">sistemas</a> ou 
                <!-- <a href="logout.php">Sair</a> -->
                <a href="http://localhost:9000/logout?return=http://localhost:8000/">Sair</a>
            </p>
        <?php else: ?>
            <p>Nenhum usuário está autenticado!</p>
            <p>
                <!--Faça login: <a href="login.php">entrar</a>-->
                Faça login: <a href="http://localhost:9000/login?return=http://localhost:8000/">entrar</a>
            </p>
        <?php endif; ?>


    </body>
</html>