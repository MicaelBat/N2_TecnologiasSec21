<?php
require __DIR__ . "/config.php";

$titulo = "Resultado do envio";
$pagina = "cadastro.php";

$tecnologiasValidas = ["IoT", "IA", "Computação Quântica"];
$erros = [];
$sucesso = false;

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: cadastro.php");
    exit;
}

// Recebimento e limpeza dos dados
$nome       = trim($_POST["nome"] ?? "");
$email      = trim($_POST["email"] ?? "");
$tecnologia = trim($_POST["tecnologia"] ?? "");
$mensagem   = trim($_POST["mensagem"] ?? "");

// Validação no servidor
if (mb_strlen($nome) < 3 || mb_strlen($nome) > 100) {
    $erros[] = "O nome deve ter entre 3 e 100 caracteres.";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
    $erros[] = "Informe um e-mail válido.";
}
if (!in_array($tecnologia, $tecnologiasValidas, true)) {
    $erros[] = "Selecione uma tecnologia de interesse válida.";
}
if (mb_strlen($mensagem) < 10 || mb_strlen($mensagem) > 500) {
    $erros[] = "A mensagem deve ter entre 10 e 500 caracteres.";
}

// Inserção com Prepared Statement
if (!$erros) {
    try {
        $pdo = conectar();
        $stmt = $pdo->prepare(
            "INSERT INTO contatos (nome, email, tecnologia, mensagem) VALUES (:nome, :email, :tecnologia, :mensagem)"
        );
        $stmt->execute([
            ":nome" => $nome,
            ":email" => $email,
            ":tecnologia" => $tecnologia,
            ":mensagem" => $mensagem,
        ]);
        $sucesso = true;
    } catch (PDOException $e) {
        error_log("Erro ao gravar contato: " . $e->getMessage());
        $erros[] = "Não foi possível salvar sua mensagem agora. Tente novamente mais tarde.";
    }
}

include "includes/header.php";
?>
<section class="secao">
  <?php if ($sucesso): ?>
    <h1>Mensagem enviada!</h1>
    <p class="feedback ok" role="status">Obrigado, <?= htmlspecialchars($nome) ?>! Sua mensagem foi salva com sucesso.</p>
    <p><a class="botao" href="consulta.php">Ver mensagens enviadas</a> <a class="botao secundario" href="index.php">Voltar ao início</a></p>
  <?php else: ?>
    <h1>Não foi possível enviar</h1>
    <div class="feedback erro-box" role="alert">
      <ul>
        <?php foreach ($erros as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
      </ul>
    </div>
    <p><a class="botao" href="cadastro.php">Voltar ao formulário</a></p>
  <?php endif; ?>
</section>
<?php include "includes/footer.php"; ?>
