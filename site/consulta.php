<?php
require __DIR__ . "/config.php";

$titulo = "Mensagens enviadas";
$pagina = "consulta.php";
$registros = [];
$erro = "";

try {
    $pdo = conectar();
    $stmt = $pdo->prepare("SELECT id, nome, email, tecnologia, mensagem, criado_em FROM contatos ORDER BY criado_em DESC LIMIT 100");
    $stmt->execute();
    $registros = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Erro ao consultar contatos: " . $e->getMessage());
    $erro = "Não foi possível carregar as mensagens no momento.";
}

// Oculta parte do e-mail para proteger a privacidade (ex.: jo***@gmail.com)
function mascararEmail(string $email): string {
    [$usuario, $dominio] = array_pad(explode("@", $email, 2), 2, "");
    return mb_substr($usuario, 0, 2) . "***@" . $dominio;
}

include "includes/header.php";
?>
<section class="secao">
  <h1>Mensagens enviadas</h1>
  <p>Últimas mensagens gravadas no banco de dados.</p>

  <?php if ($erro): ?>
    <p class="feedback erro-box" role="alert"><?= htmlspecialchars($erro) ?></p>
  <?php elseif (!$registros): ?>
    <p class="feedback">Ainda não há mensagens. <a href="cadastro.php">Envie a primeira</a>.</p>
  <?php else: ?>
    <label for="filtro">Filtrar por nome, tecnologia ou mensagem</label>
    <input type="search" id="filtro" class="entrada" placeholder="Digite para filtrar...">
    <div class="tabela-wrap">
      <table id="tabela">
        <thead>
          <tr><th>Nome</th><th>E-mail</th><th>Tecnologia</th><th>Mensagem</th><th>Data</th></tr>
        </thead>
        <tbody>
          <?php foreach ($registros as $r): ?>
            <tr>
              <td><?= htmlspecialchars($r["nome"]) ?></td>
              <td><?= htmlspecialchars(mascararEmail($r["email"])) ?></td>
              <td><?= htmlspecialchars($r["tecnologia"]) ?></td>
              <td><?= nl2br(htmlspecialchars($r["mensagem"])) ?></td>
              <td><?= date("d/m/Y H:i", strtotime($r["criado_em"])) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>
<?php include "includes/footer.php"; ?>
