<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Alunos | Etec Antonio Devisate</title>
</head>
<body>
    <form action="processa_alunos.php" method="POST">
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" required>

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required>
        <label for="senha">Senha:</label>
        <input type="password" name="senha" id="senha" required>
        <label for="telefone">Telefone:</label>
        <input type="text" name="telefone" id="telefone" required>
        <label for="sexo">Sexo:</label>
        <select name="sexo" id="sexo" required>
            <option value="M">Masculino</option>
            <option value="F">Feminino</option>
        </select>
        <button type="submit">Cadastrar</button>
    </form>
</body>
</html>