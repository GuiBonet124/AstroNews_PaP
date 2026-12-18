# AstroNews — PAP 2026/2027 (Fase 1)

**Curso:** Técnico de Gestão e Programação de Sistemas Informáticos (12.º ano)  
**Fase atual:** 1.ª Fase (14–18 de dezembro de 2026)

## Sobre o Projeto
O **AstroNews** é uma plataforma web de notícias sobre astronomia e exploração espacial. Permite a consulta de artigos por parte dos visitantes e inclui uma área de administração para gestão de conteúdos.

## Estrutura do Projeto
- `index.php` — Página principal com a listagem de notícias
- `noticia.php` — Página de leitura de cada notícia
- `login.php` — Autenticação de utilizadores/administrador
- `admin.php` — Painel de administração
- `conexao.php` — Ligação à base de dados MySQL
- `funcoes_img.php` — Funções auxiliares para gestão de imagens
- `base_dados.sql` — Script de criação da base de dados
- `css/estilo.css` — Folha de estilos da interface
- `uploads/` — Imagens utilizadas nas notícias

## Tecnologias Utilizadas
- **Backend:** PHP
- **Base de Dados:** MySQL
- **Frontend:** HTML / CSS

## Como Executar Localmente
1. Colocar a pasta do projeto no diretório do servidor local (ex.: `htdocs` no XAMPP).
2. Importar o ficheiro `base_dados.sql` no phpMyAdmin.
3. Verificar os dados de ligação à base de dados no ficheiro `conexao.php`.
4. Aceder ao projeto através do navegador (ex.: `http://localhost/AstroNews_Fase1`).

## Estado do Desenvolvimento (1.ª Fase)
- [x] Estrutura inicial do projeto criada
- [x] Base de dados inicial (`base_dados.sql`) e ficheiro de ligação (`conexao.php`)
- [x] Primeiras páginas e estilos (`index.php`, `noticia.php`, `login.php`, `admin.php`, `estilo.css`)
- [ ] Otimização do tamanho das imagens em `uploads/`
- [ ] Evolução das operações CRUD e testes (2.ª Fase)
