<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Postagem Processada</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="main-content">
        <h2>Status da Postagem</h2>
        <?php
        date_default_timezone_set('America/Sao_Paulo');
        
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            
            $title = $_POST['title'];
            $content = $_POST['content'];
            $author = $_POST['author'];
            
            echo "<div class='post'>
                  <label class='title'>" . $title . "</label>";
            echo "<label class='content'>" . nl2br($content) . "</label>";
            echo "<label class='author-line'>Publicado por <span class='author'>" . $author . "</span> às " . date("H:i d/m/Y") . "</label>
            </div>";
        } else {
            echo "<div class='access-denied'>
                <p>Acesso <span class='denied'>negado</span>. Por favor, envie o formulário de postagem.</p>
                <img src='./imgs/cadeado.png' alt='cadeado-com-selo-de-protecao'>
            </div>";
        }
        ?>

        <p>Salvamento desabilitado...</p>

        <a href="formulario.html">
            <input class="btn-back" type="button" value="Voltar">
        </a>
    </div>
</body>
</html>