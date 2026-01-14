<?php

session_start();

require '../../vendor/autoload.php';

use App\Systems;
use Cerbero\Core\Cerbero;

if(!Cerbero::systemOnline(App\Systems::SYS1)) {
    echo 'Sistema off-line';
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt">
    <body>
        <h1>Cerbero sample web application</h1>
        <h2>Exemplo 1</h2>

        <?php if(!Cerbero::hasUserAuthenticated()): ?>
            <p>Não existe usuário autenticado!</p>
            <p>Ir para o <a href="/index.php">início</a> ou 
                <a href="/login.php">entrar</a>?
            </p>
        <?php else: ?>
            <p>Usuário tem acesso ao sistema.</p>
            

            <?php if(Cerbero::hasRole(Systems::SYS1, Cerbero::identity(), 'role1')):?>
                <p>Regra 1</p>
            <?php endif;?>
            <?php if(Cerbero::authorize(Systems::SYS1, Cerbero::identity(), 'role2')):?>
                <p>Regra 2</p>
            <?php endif;?>

            
            <p>Ir para o <a href="/index.php">início</a></p>
        <?php endif; ?>


    </body>
</html>