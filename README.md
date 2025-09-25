# Mini Sistema de Gestão de Produtos 

Projeto completo solicitado pelo enunciado.

Autores:
- Rodrigo Valim Junior - RA: 60000597
- Henrique Nunes Peixoto - RA: 60300275
- Maria Fernanda Bandeira Gobo - RA: 60300664 

Tecnologias: PHP + PDO + MySQL, HTML, Bootstrap 5, JS (fetch/AJAX).

## Esboços do Sistema

### Tela de Login
![Login](login.png)

### Dashboard
![Dashboard](dashboard.png)

### Produtos
![Produtos](produtos.png)

### Fornecedores
![Fornecedores](fornecedores.png)

### Catálogo
![Catálogo](catalogo.png)

### Cesta
![Cesta](cesta.png)


Link do Figma: https://www.figma.com/design/uvIQQ22N21nGmlJxNHvbhI/Trabalho2?node-id=0-1&t=gfvqBX9RGFmFRSqz-1

## Instruções de instalação:
1. Configure o banco em `src/config.php` (host, usuário, senha).
2. Importe `sql/init_db.sql` para criar o schema e seeds.
3. Coloque a pasta `public/` como raiz do servidor web (ex: Apache).
4. Acesse `public/login.php` e use um dos usuários seeds ou registre novo usuário.
   - Usuários seeds: rodrigo@example.com / senha: senha1234  and henrique@example.com / senha: senha1234

## Observações:
- Implementado SHA-256 com salt por usuário para atender ao enunciado. Em produção, recomenda-se `password_hash()` do PHP (bcrypt/argon2).
- CSRF e HTTPS recomendados para produção.
