<?php

session_start();

require '../../vendor/autoload.php';

use Cerbero\Core\Cerbero;

if(!Cerbero::systemOnline(App\Systems::SYS2)) {
    echo 'Sistema off-line';
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt">
    <body>
        <h1>Cerbero sample web application</h1>
        <h2>Exemplo 2</h2>

        <?php if(!Cerbero::hasUserAuthenticated()): ?>
            <p>Não existe usuário autenticado!</p>
            <p>Ir para o <a href="/index.php">início</a> ou 
                <a href="/login.php">entrar</a>?
            </p>
        <?php else: ?>
            <p>Usuário tem acesso ao sistema.</p>
            <p>Ir para o <a href="/index.php">início</a></p>
        <?php endif; ?>


    </body>
</html>