<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apostila 3 - Formulários HTML</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            line-height: 1.6;
            background-color: #f8f9fa;
            color: #212529;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        h1 {
            background-color: #007bff;
            color: white;
            padding: 20px;
            margin: 0;
            text-align: center;
        }

        .exercicio {
            padding: 20px;
            border-bottom: 1px solid #dee2e6;
        }

        .exercicio:last-child {
            border-bottom: none;
        }

        .exercicio h3 {
            margin-top: 0;
            color: #0056b3;
            border-bottom: 2px solid #007bff;
            padding-bottom: 5px;
        }

        .resultado {
            background-color: #e9f5ff;
            border: 1px solid #b3d7ff;
            padding: 10px 15px;
            border-radius: 4px;
            margin-top: 10px;
        }

        .resultado strong {
            color: #004a99;
        }

        input,
        select,
        textarea {
            margin: 5px 0;
            width: 100%;
            max-width: 400px;
            padding: 6px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        label {
            font-weight: bold;
        }

        form {
            margin-top: 10px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Apostila 3: Introdução aos Formulários HTML 🧾</h1>

        <?php
        // ------------------------------ Exemplo 1: Estrutura Básica ------------------------------
        echo "<div class='exercicio'>";
        echo "<h3>Estrutura Básica de um Formulário</h3>";
        echo "<form method='post' action='processar_dados.php'>
                <label for='nome'>Nome:</label>
                <input type='text' id='nome' name='nome' placeholder='Digite seu nome'>
              </form>";
        echo "</div>";

        // ------------------------------ Exemplo 2: Texto Simples ------------------------------
        echo "<div class='exercicio'>";
        echo "<h3>Campo de Texto Simples</h3>";
        echo "<label for='nome'>Nome:</label>
              <input type='text' id='nome' name='nome' maxlength='100' placeholder='Digite seu nome'>";
        echo "</div>";

        // ------------------------------ Exemplo 3: Senha ------------------------------
        echo "<div class='exercicio'>";
        echo "<h3>Campo de Senha</h3>";
        echo "<label for='senha'>Senha:</label>
              <input type='password' id='senha' name='senha'>";
        echo "</div>";

        // ------------------------------ Exemplo 4: Número ------------------------------
        echo "<div class='exercicio'>";
        echo "<h3>Campo Numérico</h3>";
        echo "<label for='idade'>Idade:</label>
              <input type='number' id='idade' name='idade' min='1' max='120'>";
        echo "</div>";

        // ------------------------------ Exemplo 5: E-mail ------------------------------
        echo "<div class='exercicio'>";
        echo "<h3>Campo de E-mail</h3>";
        echo "<label for='email'>E-mail:</label>
              <input type='email' id='email' name='email' placeholder='exemplo@dominio.com'>";
        echo "</div>";

        // ------------------------------ Exemplo 6: URL ------------------------------
        echo "<div class='exercicio'>";
        echo "<h3>Campo de URL</h3>";
        echo "<label for='site'>Site:</label>
              <input type='url' id='site' name='site' placeholder='https://seusite.com'>";
        echo "</div>";

        // ------------------------------ Exemplo 7: Data e Hora ------------------------------
        echo "<div class='exercicio'>";
        echo "<h3>Campos de Data e Hora</h3>";
        echo "<label for='nascimento'>Data de Nascimento:</label>
              <input type='date' id='nascimento' name='nascimento'><br>
              <label for='horario'>Horário:</label>
              <input type='time' id='horario' name='horario'>";
        echo "</div>";

        // ------------------------------ Exemplo 8: Botão de Rádio ------------------------------
        echo "<div class='exercicio'>";
        echo "<h3>Botões de Rádio</h3>";
        echo "<label>Gênero:</label><br>
              <input type='radio' id='masculino' name='genero' value='masculino'>
              <label for='masculino'>Masculino</label><br>
              <input type='radio' id='feminino' name='genero' value='feminino'>
              <label for='feminino'>Feminino</label>";
        echo "</div>";

        // ------------------------------ Exemplo 9: Checkbox ------------------------------
        echo "<div class='exercicio'>";
        echo "<h3>Caixas de Seleção (Checkbox)</h3>";
        echo "<label>Interesses:</label><br>
              <input type='checkbox' id='musica' name='interesses[]' value='musica'>
              <label for='musica'>Música</label><br>
              <input type='checkbox' id='esporte' name='interesses[]' value='esporte'>
              <label for='esporte'>Esporte</label>";
        echo "</div>";

        // ------------------------------ Exemplo 10: Lista Suspensa ------------------------------
        echo "<div class='exercicio'>";
        echo "<h3>Lista Suspensa (Select)</h3>";
        echo "<label for='cidade'>Cidade:</label>
              <select id='cidade' name='cidade'>
                  <option value='porto_alegre'>Porto Alegre</option>
                  <option value='cachoeirinha'>Cachoeirinha</option>
              </select>";
        echo "</div>";

        // ------------------------------ Exemplo 11: Área de Texto ------------------------------
        echo "<div class='exercicio'>";
        echo "<h3>Área de Texto (Textarea)</h3>";
        echo "<label for='mensagem'>Mensagem:</label>
              <textarea id='mensagem' name='mensagem' rows='4' cols='50' placeholder='Digite sua mensagem'></textarea>";
        echo "</div>";

        // ------------------------------ Exemplo 12: Upload de Arquivo ------------------------------
        echo "<div class='exercicio'>";
        echo "<h3>Upload de Arquivo</h3>";
        echo "<label for='arquivo'>Escolha um arquivo:</label>
              <input type='file' id='arquivo' name='arquivo'>";
        echo "</div>";

        // ------------------------------ Exemplo 13: Botões ------------------------------
        echo "<div class='exercicio'>";
        echo "<h3>Botões de Envio e Limpeza</h3>";
        echo "<input type='submit' value='Enviar'>
              <input type='reset' value='Limpar'>";
        echo "</div>";

        // ------------------------------ Exemplo 14: Formulário Completo ------------------------------
        echo "<div class='exercicio'>";
        echo "<h3>Exemplo Completo de Formulário</h3>";
        echo "<form method='post' action='processar_dados.php'>
                <label for='nome'>Nome:</label>
                <input type='text' id='nome' name='nome'><br>

                <label for='email'>E-mail:</label>
                <input type='email' id='email' name='email'><br>

                <label>Gênero:</label><br>
                <input type='radio' id='masculino' name='genero' value='masculino'>
                <label for='masculino'>Masculino</label><br>

                <input type='radio' id='feminino' name='genero' value='feminino'>
                <label for='feminino'>Feminino</label><br>

                <label>Interesses:</label><br>
                <input type='checkbox' id='musica' name='interesses[]' value='musica'>
                <label for='musica'>Música</label><br>

                <input type='checkbox' id='esporte' name='interesses[]' value='esporte'>
                <label for='esporte'>Esporte</label><br>

                <label for='cidade'>Cidade:</label>
                <select id='cidade' name='cidade'>
                    <option value='porto_alegre'>Porto Alegre</option>
                    <option value='cachoeirinha'>Cachoeirinha</option>
                </select><br>

                <label for='mensagem'>Mensagem:</label><br>
                <textarea id='mensagem' name='mensagem' rows='4' cols='50'></textarea><br>

                <input type='submit' value='Enviar'>
                <input type='reset' value='Limpar'>
              </form>";
        echo "</div>";
        ?>

        <div class="exercicio">
            <h3>Referências</h3>
            <ul>
                <li>ALVES, César. <em>PHP: Programando com Orientação a Objetos.</em> São Paulo: Novatec, 2010.</li>
                <li>ZANDSTRA, Matt. <em>PHP Objects, Patterns, and Practice.</em> 5ª Edição. Apress, 2016.</li>
                <li>ULLMAN, Larry. <em>PHP e MySQL: Desenvolvimento de Aplicações Web.</em> 4ª Edição. Pearson, 2012.</li>
                <li>CASTRO, Bruno R. <em>PHP: Guia Prático para Desenvolvimento Web com POO.</em> Ciência Moderna, 2013.</li>
            </ul>
        </div>

    </div>
</body>

</html>