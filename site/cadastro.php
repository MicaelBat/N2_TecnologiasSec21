<?php
$titulo = "Fale conosco";
$pagina = "cadastro.php";
include "includes/header.php";
?>
<section class="secao">
  <h1>Fale conosco</h1>
  <p>Envie sua dúvida, opinião ou sugestão. Todos os campos são obrigatórios.</p>

  <form id="formContato" class="form" action="processa.php" method="post" novalidate>
    <div class="campo">
      <label for="nome">Nome</label>
      <input type="text" id="nome" name="nome" class="entrada" minlength="3" maxlength="100" required autocomplete="name">
      <span class="erro" id="erro-nome" aria-live="polite"></span>
    </div>

    <div class="campo">
      <label for="email">E-mail</label>
      <input type="email" id="email" name="email" class="entrada" maxlength="150" required autocomplete="email">
      <span class="erro" id="erro-email" aria-live="polite"></span>
    </div>

    <div class="campo">
      <label for="tecnologia">Tecnologia de interesse</label>
      <select id="tecnologia" name="tecnologia" class="entrada" required>
        <option value="">Selecione...</option>
        <option value="IoT">IoT &ndash; Internet das Coisas</option>
        <option value="IA">Inteligência Artificial</option>
        <option value="Computação Quântica">Computação Quântica</option>
      </select>
      <span class="erro" id="erro-tecnologia" aria-live="polite"></span>
    </div>

    <div class="campo">
      <label for="mensagem">Mensagem</label>
      <textarea id="mensagem" name="mensagem" class="entrada" rows="5" minlength="10" maxlength="500" required></textarea>
      <small id="contador">0 / 500 caracteres</small>
      <span class="erro" id="erro-mensagem" aria-live="polite"></span>
    </div>

    <button type="submit" class="botao">Enviar mensagem</button>
    <p id="msgForm" class="feedback" role="status" aria-live="polite"></p>
  </form>
</section>
<?php include "includes/footer.php"; ?>
