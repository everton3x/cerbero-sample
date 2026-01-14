<!DOCTYPE html>
<html lang="pt">
    <body>
        <h1>Cerbero sample web application</h1>
        <h2>Entrar</h2>

        <hr>

        <form action="authenticator.php" method="post">
            <div>
                <label for="user">Usuário</label>
                <input type="text" id="user" name="user" required autofocus value="user1">
            </div>
            <div>
                <label for="password">Senha</label>
                <input type="password" id="password" name="password" required value="pass123">
            </div>
            <div>
                <button type="submit">Entrar</button>
            </div>
        </form>

        


    </body>
</html>