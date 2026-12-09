# Tecnologias do Século 21 – Projeto Final N2

Site sobre IoT, Inteligência Artificial e Computação Quântica.

## Páginas
index.php, iot.php, ia.php, quantica.php, cadastro.php (formulário), processa.php (PHP + INSERT), consulta.php (SELECT).

## Como rodar localmente (XAMPP / Laragon)
1. Copie a pasta para `htdocs` (XAMPP) ou `www` (Laragon).
2. No phpMyAdmin, importe `sql/database.sql`.
3. Copie `config.example.php` para `config.local.php` e ajuste usuário/senha do MySQL.
4. Coloque as imagens na pasta `imagens/` (tecnologias.jpg, What_is_IoT.jpg, casainteligente.jpg, IA.jpg, chatgpt.jpg, computacao_quantica.jpg, pesquisacq.jpg).
5. Acesse http://localhost/NOME_DA_PASTA/

## Hospedagem gratuita
Ex.: InfinityFree.

## Segurança
Prepared statements (PDO), validação no cliente e no servidor, saída escapada com htmlspecialchars, credenciais fora do repositório.
