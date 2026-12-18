=========================================================
ASTRONEWS - PROTÓTIPO INICIAL (1.ª FASE DA PAP)
=========================================================

1. COMO INSTALAR NO XAMPP:
- Copia a pasta 'AstroNews_Fase1' para 'C:\xampp\htdocs\'.
- Liga o Apache e o MySQL no XAMPP.
- Abre 'http://localhost/phpmyadmin', vai ao separador SQL, cola o conteúdo de 'base_dados.sql' e executa.
- Abre no navegador: 'http://localhost/AstroNews_Fase1/'

2. ACESSO AO BACKOFFICE:
- Clica no botão 'Admin' na barra de navegação ou acede a 'login.php'.
- Email: admin@astronews.pt
- Palavra-passe: 123

3. FUNCIONALIDADES INCLUÍDAS NESTA 1.ª FASE:
- Estrutura base e design responsivo (HTML5, CSS3, Bootstrap 5).
- Ligação à base de dados MySQL ('astronews_pap') com tabelas 'utilizadores' e 'noticias'.
- Página inicial ('index.php') com listagem dinâmica de notícias e filtro por categoria.
- Página de leitura individual da notícia ('noticia.php').
- Autenticação de administrador ('login.php') e backoffice básico ('admin.php') para inserir e remover notícias manualmente.
