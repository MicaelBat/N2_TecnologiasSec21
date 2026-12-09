<?php
// Variáveis esperadas: $titulo (título da página) e $pagina (arquivo atual)
$titulo = $titulo ?? "Tecnologias do Século 21";
$pagina = $pagina ?? "";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($titulo) ?> | Tecnologias do Século 21</title>
  <link rel="stylesheet" href="css/style.css">
  <script src="js/script.js" defer></script>
</head>
<body>
<a class="pular" href="#conteudo">Pular para o conteúdo</a>
<header class="topo">
  <a class="marca" href="index.php">Tecnologias do Século 21</a>
  <button class="menu-btn" id="menuBtn" aria-expanded="false" aria-controls="menu">Menu</button>
  <nav aria-label="Menu de navegação">
    <ul id="menu" class="menu">
      <li><a href="index.php"<?= $pagina === "index.php" ? ' class="ativo" aria-current="page"' : '' ?>>Home</a></li><li><a href="iot.php"<?= $pagina === "iot.php" ? ' class="ativo" aria-current="page"' : '' ?>>IoT</a></li><li><a href="ia.php"<?= $pagina === "ia.php" ? ' class="ativo" aria-current="page"' : '' ?>>Inteligência Artificial</a></li><li><a href="quantica.php"<?= $pagina === "quantica.php" ? ' class="ativo" aria-current="page"' : '' ?>>Computação Quântica</a></li><li><a href="cadastro.php"<?= $pagina === "cadastro.php" ? ' class="ativo" aria-current="page"' : '' ?>>Fale conosco</a></li><li><a href="consulta.php"<?= $pagina === "consulta.php" ? ' class="ativo" aria-current="page"' : '' ?>>Mensagens</a></li>
    </ul>
  </nav>
</header>
<main id="conteudo">
