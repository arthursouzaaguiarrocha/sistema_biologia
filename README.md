# Sistema de Coleta Biológica

Sistema web desenvolvido em PHP e MySQL para gerenciamento de pesquisas biológicas e registro de espécies coletadas em campo.

---

## Funcionalidades

- Cadastro de dias de pesquisa
- Registro de espécies coletadas
- Controle de armadilhas
- Upload de imagens das amostras
- Download das imagens enviadas
- Estatísticas automáticas:
  - Total por armadilha
  - Total por dia
  - Média
  - Desvio padrão
- Sistema de login e cadastro
- Interface responsiva em tema escuro

---

## Tecnologias Utilizadas

- PHP
- MySQL
- HTML5
- CSS3
- JavaScript
- PDO

---

## Estrutura do Projeto

```text
📁 uploads/
📄 conexao.php
📄 index.php
📄 dia.php
📄 login.php
📄 cadastro.php
📄 styles.css
```

---

## Configuração do Banco de Dados

Crie um banco MySQL e execute as tabelas necessárias.

### Tabela `dias`

```sql
CREATE TABLE dias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100)
);
```

### Tabela `registros`

```sql
CREATE TABLE registros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    dia_id INT,
    nome VARCHAR(100),
    armadilha1 INT,
    armadilha2 INT,
    imagem VARCHAR(255)
);
```

### Tabela `pessoa`

```sql
CREATE TABLE pessoa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    senha VARCHAR(255)
);
```

---

## Configuração da Conexão

No arquivo `conexao.php` configure:

```php
$host = 'SEU_HOST';
$db   = 'SEU_BANCO';
$user = 'SEU_USUARIO';
$pass = 'SUA_SENHA';
```

---

## Como Executar

### Localmente

1. Instale o XAMPP
2. Coloque os arquivos na pasta:

```text
htdocs/
```

3. Inicie:
- Apache
- MySQL

4. Acesse:

```text
http://localhost/seu-projeto
```

---

## Hospedagem

O sistema pode ser hospedado em:

- InfinityFree
- Render
- Railway

---

## Objetivo

O projeto foi desenvolvido para auxiliar no gerenciamento e organização de pesquisas biológicas de campo, permitindo um controle simples e eficiente das coletas realizadas diariamente.

---

## Autor

### Arthur Souza Aguiar Rocha
