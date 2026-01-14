<?php

session_start();

require '../vendor/autoload.php';

use Cerbero\Core\Cerbero;
$user = Cerbero::identity();
if(is_null($user)) {
    $result = null;
} else{
    $result = Cerbero::unauthenticate($user);
}

?>

<!DOCTYPE html>
<html lang="pt">
    <body>
        <h1>Cerbero sample web application</h1>
        <h2>Logout</h2>


        <?php if(is_null($result)):?>
            <p>Não existe usuário autenticado para sair.</p>
        <?php elseif($result->success):?>
            <p>Usuário saiu.</p>
            <?php else: ?>
                <p>Ocorreu um erro ao sair:</p>
                <?php foreach($result->errors as $error): ?>
                    <p><?= $error->getMessage(); ?></p>
                <?php endforeach; ?>
        <?php endif?>
        <p><a href="index.php">Início</a></p>
    </body>
</html>
