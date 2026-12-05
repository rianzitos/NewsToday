# NewsToday

Portal de notícias responsivo (HTML, CSS e JavaScript) que agora também tem
**back-end em PHP** com **banco de dados**: as notícias ficam salvas no banco e
um **administrador** pode publicar, editar e remover notícias por um painel com login.

## Funcionalidades

**Site (público)**
- Página inicial montada a partir do banco: notícia em destaque, 3 notícias laterais,
  cards de "Destaques", "Mais lidas" (pelas visualizações) e faixa de "Últimas notícias".
- Filtro por categoria nos botões de "Destaques" (Política, Tecnologia, Esportes, Saúde, Mundo, Educação, Economia).
- Página de cada notícia (`noticia.php?slug=...`) com "Leia também" e contador de visualizações.
- Barra de pesquisa funcional, páginas por categoria, "Ver mais lidas" e paginação (`noticias.php`).
- Inscrição na newsletter (o e-mail é salvo no banco).
- Mesma identidade visual e mesmas Media Queries do projeto original.

**Painel administrativo** (`/admin`)
- Login com senha criptografada (`password_hash`) e bloqueio após 5 tentativas erradas.
- Lista de notícias com busca, filtro por categoria, estatísticas e paginação.
- Cadastrar e editar notícia: título, resumo, texto, categoria, autor, imagem (upload com pré-visualização)
  e opção "Destaque principal".
- Excluir notícia (com confirmação; a imagem enviada também é apagada).
- Ver/remover inscritos da newsletter e alterar a senha do admin.

**Segurança**: consultas com *prepared statements* (PDO), proteção CSRF nos formulários,
escape de HTML (XSS), validação do tipo real das imagens e bloqueio de execução de PHP na pasta `uploads/`.

## Como rodar (XAMPP)

1. Copie a pasta do projeto para `C:\xampp\htdocs\NewsToday`
   (junto com a sua pasta `img/`, que não vai para o GitHub).
2. Abra o XAMPP e clique em **Start** no **Apache** e no **MySQL**.
3. Acesse **http://localhost/NewsToday**.

Pronto! Na primeira visita o sistema cria sozinho o banco `newstoday`, as tabelas
e cadastra as notícias que já existiam no site.

> Se preferir, dá para importar o arquivo `database/newstoday.sql` pelo phpMyAdmin.
> Se o seu MySQL tiver senha, ajuste em `includes/config.php`.

**Login do painel:** http://localhost/NewsToday/admin
— usuário `admin`, senha `admin123` (troque em *Alterar senha* depois do primeiro acesso).
Também há um ícone de cadeado no rodapé do site que leva ao login.

### Sem MySQL? Use SQLite
Em `includes/config.php`, troque `DB_DRIVER` para `'sqlite'`. O banco vira o arquivo
`database/newstoday.sqlite`, criado automaticamente. Também funciona com o servidor
embutido do PHP:

```bash
php -S localhost:8000
```

## Estrutura

```
index.php            página inicial
noticia.php          página de uma notícia
noticias.php         busca, categorias, mais lidas e paginação
inscrever.php        recebe o formulário da newsletter
admin/               painel: login, lista, cadastro/edição, exclusão, inscritos, senha
includes/            configuração, conexão com o banco, funções, cabeçalho e rodapé
css/style.css        estilo original do site (+ partes novas no final)
css/admin.css        estilo do painel (mesma paleta de cores)
js/                  transições de página e scripts do painel
database/            arquivo .sql opcional (e o .sqlite, se usar SQLite)
uploads/             imagens enviadas pelo painel
assets/              imagem padrão para notícias sem foto
```

## Banco de dados

| Tabela      | Para quê                                                                 |
|-------------|--------------------------------------------------------------------------|
| `noticias`  | título, slug (endereço), resumo, texto, categoria, imagem, autor, destaque, visualizações, datas |
| `usuarios`  | administradores (nome, usuário e senha criptografada)                    |
| `inscritos` | e-mails da newsletter                                                    |

---

## Respostas da situação de aprendizagem

1 - Quais melhorias foram realizadas?
    Foi-se implementado uma série de melhorias, sendo elas:
    - Cores suaves;
    - Barra de pesquisa;
    - Seções no site correspondentes a cada tópico;
    - Tipografia visualmente agradável
    - Imagens otimizadas
    - Responsividade para outros dispositivos.

2 - Quais elementos semânticos foram utilizados?
    Os elementos utilizados foram:
    - Header;
    - Section;
    - Main;
    - Footer

3 - Quais Media Queries foram implementadas?
    Foram implementadas as media queries:
    - Tablets (Tamanho de até: 1024px);
    - Celulares (Tamanho de até: 768px);
    - Dispositivos pequenos (Tamanho de até: 480px)

4 - Quais decisões de UX e UI foram adotadas?
    UX:
    - Foi-se implementado barra de pesquisa;
    - Escolha do tipo de nóticia;
    - Botão para contato;
    - Responsividade

    UI:
    - Foi-se implementado cores suaves;
    - Organização entre os elementos;
    - Tipografia agradável;