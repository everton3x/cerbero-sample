<?php

session_start();

require '../vendor/autoload.php';

use Cerbero\Core\Cerbero;
use Cerbero\Exception\IncorrectPasswordException;
use Cerbero\Exception\UserInactiveException;
use Cerbero\Exception\UserNotFoundException;

$result = Cerbero::authenticate($_POST['user'], $_POST['password']);

?>

<!DOCTYPE html>
<html lang="pt">
    <body>
        <h1>Cerbero sample web application</h1>
        <h2>Autenticação</h2>

        <?php if($result->success):?>
            <p>Usuário <?= $result->identity ?> autenticado com sucesso.</p>
            <?php else: ?>
                <p>Ocorreu um erro ao autenticar o usuário:</p>
                <?php foreach($result->errors as $error): ?>
                    <?php if(($error instanceof IncorrectPasswordException) || $error instanceof UserNotFoundException):?>
                        <p>Usuário ou senha incorreta!</p>
                    <?php elseif($error instanceof UserInactiveException):?>
                        <p>Usuário está bloqueado!</p>
                    <?php else: ?>
                        <p><?= $error->getMessage(); ?></p>
                    <?php endif;?>
            <?php endforeach; ?>
        <?php endif?>
        <p><a href="index.php">Início</a></p>
    </body>
</html>
