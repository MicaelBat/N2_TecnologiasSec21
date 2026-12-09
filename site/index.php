<?php
$titulo = "Home";
$pagina = "index.php";
include "includes/header.php";
?>
<section class="hero">
  <h1>Bem-vindo ao site</h1>
  <img src="imagens/tecnologias.jpg" alt="Tecnologias do século 21" width="600" height="300">
  <p class="lead">Aqui você conhece as 3 principais tecnologias do século 21, com fatos e exemplos sobre cada uma delas.</p>
</section>

<section class="secao">
  <h2>Escolha uma tecnologia</h2>
  <div class="cards">
    <article class="card">
      <h3>IoT &ndash; Internet das Coisas</h3>
      <p>Objetos do dia a dia conectados à internet, coletando dados e respondendo de forma inteligente.</p>
      <a class="botao" href="iot.php">Ler sobre IoT</a>
    </article>
    <article class="card">
      <h3>Inteligência Artificial (IA)</h3>
      <p>Computadores que aprendem, raciocinam e realizam tarefas que antes exigiam inteligência humana.</p>
      <a class="botao" href="ia.php">Ler sobre IA</a>
    </article>
    <article class="card">
      <h3>Computação Quântica</h3>
      <p>Máquinas que usam a mecânica quântica para resolver problemas fora do alcance dos computadores clássicos.</p>
      <a class="botao" href="quantica.php">Ler sobre computação quântica</a>
    </article>
  </div>
</section>

<section class="secao">
  <h2>Teste seus conhecimentos</h2>
  <p>Responda a pergunta abaixo e veja o resultado na hora.</p>
  <form id="quiz" class="quiz" novalidate>
    <fieldset>
      <legend>Qual tecnologia conecta objetos comuns, como lâmpadas e relógios, à internet?</legend>
      <label><input type="radio" name="resposta" value="ia"> Inteligência Artificial</label>
      <label><input type="radio" name="resposta" value="iot"> Internet das Coisas</label>
      <label><input type="radio" name="resposta" value="cq"> Computação Quântica</label>
    </fieldset>
    <button type="submit" class="botao">Responder</button>
    <p id="quizMsg" class="feedback" role="status" aria-live="polite"></p>
  </form>
</section>

<section class="secao">
  <h2>Quer enviar uma mensagem?</h2>
  <p>Use o formulário de contato para dar sua opinião ou sugerir um tema. <a href="cadastro.php">Ir para o formulário</a>.</p>
</section>
<?php include "includes/footer.php"; ?>
