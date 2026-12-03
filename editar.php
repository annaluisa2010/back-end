<?php

include "config/conexao.php";

$id = $_GET["id"];

$sql = "SELECT * FROM tb_produtos WHERE id = $id";

$resultado = $conexao->query($sql);

$produto = $resultado->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Pet | Bicho Bom</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h1>Bicho Bom 🐶</h1>

        <p class="subtitulo">Editar Pet</p>

        <div class="formulario">

            <h2>Alterar Informação</h2>

            <form action="atualizar.php" method="POST">

                <input type="hidden" name="id"
                       value="<?php echo $produto["id"]; ?>">

                <label for="nome">Nome do Pet:</label>

                <input type="text" id="nome" name="nome"
                       value="<?php echo htmlspecialchars($produto["nome"]); ?>"
                       required>

                <label for="nome">Raça:</label>

                <input type="text" id="raca" name="raca"
                       value="<?php echo htmlspecialchars($produto["raca"]); ?>"
                       required>

                <label for="categoria">Serviço:</label>

                <select id="categoria" name="categoria" required>

                    <option value="">Selecione uma Serviço</option>

                    <option value="Tosa Simples"
                        <?php if ($produto["categoria"] == "Tosa Simples") echo "selected"; ?>>
                        Periféricos
                    </option>

                    <option value="Tosa Higiênica"
                        <?php if ($produto["categoria"] == "Tosa Higiênica") echo "selected"; ?>>
                        Componentes
                    </option>

                    <option value="Tosa Bebê"
                        <?php if ($produto["categoria"] == "Tosa Bebê") echo "selected"; ?>>
                        Monitores
                    </option>

                    <option value="Tosa Raça"
                        <?php if ($produto["categoria"] == "Tosa Raça") echo "selected"; ?>>
                        Acessórios
                    </option>

                </select>

                <label for="preco">Preço do Serviço(R$):</label>

                <input type="number" id="preco" name="preco"
                       min="0.01" step="0.01"
                       value="<?php echo $produto["preco"]; ?>"
                       required>

                <label for="quantidade">Quantidade em estoque:</label>

                <input type="number" id="quantidade" name="quantidade"
                       min="0"
                       value="<?php echo $produto["qtd"]; ?>"
                       required>

                <button type="submit">Salvar alterações</button>

            </form>

        </div>

        <p class="rodape">
            <a href="listar.php">Voltar para a lista</a>
        </p>

    </div>

</body>
</html>