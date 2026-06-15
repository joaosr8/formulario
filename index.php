<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = htmlspecialchars($_POST['nome'] ?? '');
    $sobrenome = htmlspecialchars($_POST['sobrenome'] ?? '');
    $sexo = htmlspecialchars($_POST['sexo'] ?? '');
    $nome_social = htmlspecialchars($_POST['nome_social'] ?? '');
    $identidade_genero = htmlspecialchars($_POST['identidade_genero'] ?? '');
    $data_nascimento = htmlspecialchars($_POST['data_nascimento'] ?? '');
    $cpf = htmlspecialchars($_POST['cpf'] ?? '');
    $rua = htmlspecialchars($_POST['rua'] ?? '');
    $bairro = htmlspecialchars($_POST['bairro'] ?? '');
    $cidade = htmlspecialchars($_POST['cidade'] ?? '');
    $estado = htmlspecialchars($_POST['estado'] ?? '');

    $dados = "\n";
    $dados .= "========================================\n";
    $dados .= "Data do Cadastro: " . date("d/m/Y H:i:s") . "\n";
    $dados .= "Nome: $nome\n";
    $dados .= "Sobrenome: $sobrenome\n";
    $dados .= "Sexo: $sexo\n";
    $dados .= "Nome Social: $nome_social\n";
    $dados .= "Identidade de Gênero: $identidade_genero\n";
    $dados .= "Data de Nascimento: $data_nascimento\n";
    $dados .= "CPF: $cpf\n";
    $dados .= "Rua: $rua\n";
    $dados .= "Bairro: $bairro\n";
    $dados .= "Cidade: $cidade\n";
    $dados .= "Estado: $estado\n";
    $dados .= "========================================\n";

    $pasta = "dados";
    $arquivo = $pasta . "/dados.txt";

    if (!is_dir($pasta)) {
        mkdir($pasta, 0777, true);
    }

    if (file_put_contents($arquivo, $dados, FILE_APPEND)) {
        echo "<script>alert('Cadastro salvo com sucesso!');</script>";
    } else {
        echo "<script>alert('Erro ao salvar cadastro!');</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário de Cadastro</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Formulário de Cadastro</h2>

<form action="" method="POST">

    <label><span class="required">*</span>Nome:</label>
    <input type="text" name="nome" required>

    <label><span class="required">*</span>Sobrenome:</label>
    <input type="text" name="sobrenome" required>

    <label><span class="required">*</span>Sexo:</label>
    <select name="sexo" required>
        <option value="">Selecione</option>
        <option value="M">Masculino</option>
        <option value="F">Feminino</option>
        <option value="PREFIRO NÃO INFORMAR">Prefiro não informar</option>
    </select>

    <label>Nome Social:</label>
    <input type="text" name="nome_social">

    <label>Identidade de Gênero:</label>
    <input type="text" name="identidade_genero">

    <label><span class="required">*</span>Data de Nascimento:</label>
    <input type="date" name="data_nascimento" required>

    <label><span class="required">*</span>CPF:</label>
    <input type="text" name="cpf" required>

    <label><span class="required">*</span>Rua:</label>
    <input type="text" name="rua" required>

    <label><span class="required">*</span>Bairro:</label>
    <input type="text" name="bairro" required>

    <label><span class="required">*</span>Cidade:</label>
    <input type="text" name="cidade" required>

    <label><span class="required">*</span>Estado:</label>
    <input type="text" name="estado" maxlength="2" required>

    <p class="obs">* Campo obrigatório</p>

    <button type="submit">Salvar Cadastro</button>

</form>

<button class="toggle-btn" onclick="toggleDarkMode()">🌙</button>

<script src="script.js"></script>

</body>
</html>