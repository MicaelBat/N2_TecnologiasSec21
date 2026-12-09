<?php
$titulo = "Computação Quântica";
$pagina = "quantica.php";
include "includes/header.php";
?>
<section class="hero hero-tema">
  <h1>Computação Quântica</h1>
  <img src="imagens/computacao_quantica.jpg" alt="Representação de um computador quântico" width="600" height="300">
</section>

<section class="secao">
<h2>O que é Computação Quântica</h2>
<p>A computação quântica é um campo emergente da ciência e da engenharia da computação que aproveita as qualidades únicas da mecânica quântica para resolver problemas além da capacidade até mesmo dos computadores clássicos mais poderosos.</p>
<p>O campo da computação quântica abrange diversas disciplinas, entre elas o hardware quântico e os algoritmos quânticos. Embora ainda esteja em desenvolvimento, a tecnologia quântica logo será capaz de resolver problemas complexos que os supercomputadores clássicos não conseguem resolver (ou não resolvem com rapidez suficiente).</p>
<p>Ao aproveitar a física quântica, computadores quânticos de grande escala conseguiriam enfrentar certos problemas complexos muitas vezes mais rápido do que as máquinas clássicas modernas.Os computadores quânticos têm potencial para resolver em minutos ou horas certos problemas que, de outra forma, máquinas convencionais levariam milênios para concluir.</p>
<p>A mecânica quântica, o estudo da física em pequenas escalas, revela princípios naturais fundamentais e surpreendentes. Os computadores quânticos aproveitam especificamente esses fenômenos para acessar métodos matemáticos de resolução de problemas que a computação clássica, sozinha, não alcança.</p>
</section>

<section class="secao">
<h2>Como a Computação Quântica Surgiu?</h2>
<p>As primeiras ideias de um computador quântico surgiram na década de 1980 com a proposição feita por Paul Benioff, de que seria possível construir uma máquina de Turing utilizando um sistema de mecânica quântica. Máquina de Turing é o nome dado a um modelo matemático para computação que pode realizar uma sequência de operações muito simples. Com a sequência correta de operações uma máquina de Turing é capaz de realizar qualquer algoritmo computacional.</p>
<p>Segundo Benioff, seria possível descrever um sistema quântico que, a partir de um estado inicial especifico, iria evoluir com o tempo e cada estado que esse sistema assumisse representaria uma etapa lógica de uma máquina de Turing. Dessa forma, seria possível utilizar esse sistema quântico para calcular qualquer algoritmo computacional, mesmo que, num primeiro momento, de maneira ineficiente.</p>
<p>Em 1981, na primeira Convenção da Física da Computação, Feynman sugere que os Computadores Quânticos pudessem realizar simulações físicas que são impossíveis de serem realizadas pelos Computadores Clássicos. Conforme aumentamos o sistema quântico que desejamos simular, a eficiência da simulação cai exponencialmente se ela for feita em um computador tradicional, mas se desejamos aumentar o sistema clássico que simulamos, a eficiência cai apenas polinomialmente. Ou seja, os computadores tradicionais (ou Computadores Clássicos) são bons o suficiente para simular sistemas clássicos grandes, mas não são capazes de simular sistemas quânticos muito grandes, limitando nossas possibilidades.</p>
<p>Por isso, num computador quântico hipotético, seria possível simular sistemas quânticos maiores sem haver uma perda tão grande na eficiência dos cálculos. Esse computador quântico deveria rodar baseado nas leis da mecânica quântica para realizar seus cálculos, o que deve proporcionar a ele um ganho exponencial na velocidade de processamento se comparado ao clássico. Isso abriria portas para que uma gama de problemas fosse resolvida, ajudando a compreender o funcionamento de sistemas complexos e possibilitando a previsão de propriedades de matérias a partir da simulação de estruturas.</p>
</section>

<section class="secao">
<h2>O que a Computação Quântica resolve?</h2>
<p>Na décadas seguinte começaram a surgir mais estudos a respeito da computação quântica e apenas em 1992 surgiu uma das primeiras evidências de que computadores quânticos poderiam resolver certos problemas mais facilmente do que computadores clássicos.</p>
<p>Alguns desses estudos deram origem a algoritmos quânticos que começaram a mostrar como seria possível utilizar os fenômenos quânticos para obter um ganho computacional. Entre eles está o algoritmo de Shor, para fatoração de números inteiros, o algoritmo de Deutsch-Jozsa para avaliar se funções são balanceadas ou constantes e o algoritmo de Grover de busca de elementos em uma lista desorganizada.</p>
<p>Suponha que no seu sistema exista uma função dentro de uma caixa preta e você não sabe se essa função é balanceada (o resultado muda dependendo da entrada) ou constante (o resultado é o mesmo independente da entrada). O algoritmo de Deutsch-Jozsa utiliza uma superposição de estados e transformações no sistema de forma que no final do processamento, ao realizar apenas uma medida seja possível determinar se a função é balanceada ou constante. Mesmo o melhor algoritmo clássico precisaria testar todas as possíveis entradas, uma a uma, para determinar o mesmo resultado.</p>
<p>Portanto, ele resolve de maneira eficiente e determinística esse problema, que não pode ser resolvido tão facilmente por um algoritmo clássico. Por isso, o algoritmo de Deutsch-Jozsa é um dos primeiros algoritmos quânticos a resolver um problema de maneira mais eficiente do que os clássicos e mostrou que existem problemas para os quais seria melhor utilizar um algoritmo quântico.</p>
<p>Já o algoritmo de Shor se propõe a fatorar números inteiros através da periodicidade de uma função. Ele é dividido em duas partes, uma clássica, que transforma a fatoração de um número inteiro em um problema de periodicidade, e uma parte quântica, que encontra essa periodicidade utilizando a transformada quântica de Fourier. Esse algoritmo é, na teoria, capaz de quebrar o sistema de criptografia atual, uma vez que esse sistema é baseado na fatoração de números inteiros muito grandes. Entretanto ainda há gargalos na implementação desse algoritmo e até hoje 21 foi o maior número fatorado utilizando o algoritmo de Shor.</p>
<p>Porém, para contornar essa possível quebra no sistema de criptografias existem estudos e aplicações atualmente que utilizam a mecânica quântica para criptografar dados, esse ramo é chamado de Criptografia Quântica.</p>
<p>O algoritmo de busca proposto por Grover, em um primeiro momento, apresenta um ganho quadrático se comparado com os algoritmos clássicos de busca. Isso significa que, se o algoritmo clássico leva 100 etapas para encontrar o resultado, o algoritmo de Grover levaria apenas 10. Se o clássico levasse um milhão de passos, o quântico precisaria apenas de mil para resolver o mesmo problema.</p>
<p>Entretanto para realizar as operações esse algoritmo precisa de um oráculo, que resumidamente teria a função de traduzir as informações da lista original em qubits e assim poder encontrar e nos dar o valor desejado. O problema para a aplicação desse algoritmo está na formação do oráculo, que levaria uma quantidade muito maior de passos do que o ganho proposto pelo algoritmo inicialmente, uma vez que ele precisaria ler e traduzir cada um dos elementos da lista.</p>
<p>Vários outros algoritmos quânticos surgiram de lá pra cá e muitos alegam resolver certos problemas de maneira muito mais eficiente do que os melhores algoritmos clássicos existentes. Entretanto, muitos deles se propõem a resolver apenas uma parte do problema e fazem uma séria de suposições que, quando levadas em consideração, mostram que eles não são tão eficientes se comparados com os clássicos. Alguns algoritmos não levam em consideração a complexidade que existe em inserir os dados (ou preparar os estados iniciais do sistema) nem na leitura dos resultados (ou medida dos estados do sistema final), que muitas vezes traz consigo o caráter probabilístico, algo intrínseco à mecânica quântica.</p>
</section>

<section class="secao">
  <h2>4 exemplos de aplicação da computação quântica</h2>
  <ul class="exemplos">
<li><h3>Pesquisa de novos medicamentos</h3><p>Computadores quânticos podem ajudar a simular moléculas e estudar interações químicas, embora essa aplicação ainda esteja em desenvolvimento.</p></li>
<li><h3>Simulação de materiais</h3><p>Podem auxiliar pesquisadores a estudar as propriedades de moléculas e materiais para desenvolver novas tecnologias.</p></li>
<li><h3>Criptografia e segurança digital</h3><p>Pode impactar os métodos atuais de criptografia e também contribuir para novas técnicas de comunicação segura.</p></li>
<li><h3>Simulação molecular</h3><p>Sistemas moleculares são extremamente complexos e difíceis de modelar com métodos clássicos.</p></li>
  </ul>
  <figure>
    <img src="imagens/pesquisacq.jpg" alt="Pesquisadores estudando computação quântica" width="400" height="300" loading="lazy">
  </figure>
</section>
<?php include "includes/footer.php"; ?>
