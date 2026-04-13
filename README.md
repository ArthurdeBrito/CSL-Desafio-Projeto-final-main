# 📰 Portal de Notícias Esportivas

> Plataforma web para publicação e gerenciamento de notícias esportivas, com área administrativa por usuário e página principal pública.

---

## 📌 Sobre o Projeto

O **Portal de Notícias Esportivas** é uma aplicação web desenvolvida em PHP que permite que usuários se cadastrem, façam login e publiquem suas próprias notícias esportivas. O conteúdo publicado fica disponível na página principal do portal, acessível a todos os visitantes.

O projeto foi desenvolvido como **desafio final** do curso CSL, com foco em aplicar conceitos de desenvolvimento web full stack.

---

## 🚀 Funcionalidades

- ✅ Cadastro de novos usuários
- ✅ Autenticação (login/logout)
- ✅ Painel administrativo por usuário
- ✅ Criação e publicação de notícias
- ✅ Página principal pública com listagem de notícias
- ✅ Interface moderna e responsiva
- ✅ Gerenciamento de conteúdo próprio

---

## 🛠️ Tecnologias Utilizadas

| Tecnologia | Uso |
|---|---|
| PHP | Back-end e lógica da aplicação |
| CSS | Estilização e layout |
| JavaScript | Interatividade no front-end |

---

## 📂 Estrutura do Projeto

```
CSL-Desafio-Projeto-final-main/
├── projeto-final/
│   ├── admin/          # Área administrativa dos usuários
│   ├── assets/         # CSS, JS e imagens
│   └── ...             # Demais arquivos PHP
└── README.md
```

---

## ⚙️ Como Executar o Projeto

### Pré-requisitos

- PHP 7.4 ou superior
- Servidor web (Apache ou Nginx) — recomendado via [XAMPP](https://www.apachefriends.org/) ou [Laragon](https://laragon.org/)
- MySQL / MariaDB

### Passo a passo

1. **Clone o repositório:**
   ```bash
   git clone https://github.com/ArthurdeBrito/CSL-Desafio-Projeto-final-main.git
   ```

2. **Mova a pasta do projeto para o diretório do servidor:**
   ```bash
   # Exemplo com XAMPP (Windows)
   cp -r CSL-Desafio-Projeto-final-main/projeto-final C:/xampp/htdocs/portal-noticias
   ```

3. **Importe o banco de dados:**
   - Acesse o phpMyAdmin
   - Crie um banco de dados (ex: `portal_noticias`)
   - Importe o arquivo `.sql` disponível no projeto

4. **Configure a conexão com o banco:**
   - Edite o arquivo de configuração (ex: `config.php` ou `conexao.php`) com suas credenciais:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'portal_noticias');
   ```

5. **Acesse no navegador:**
   ```
   http://localhost/portal-noticias
   ```

---

## 👤 Fluxo do Usuário

```
Visitante
  └── Visualiza notícias na página principal

Usuário cadastrado
  └── Faz login
       └── Acessa painel administrativo
            ├── Cria notícias
            ├── Edita notícias próprias
            └── Gerencia publicações
```

---

## 🎨 Interface

A aplicação conta com um visual moderno, focado em:

- Boa experiência de leitura
- Organização clara das notícias
- Layout limpo e responsivo

---

## 🎯 Objetivo do Projeto

Desenvolver uma plataforma funcional onde usuários possam compartilhar notícias esportivas de forma simples, aplicando na prática os conceitos de:

- Desenvolvimento back-end com PHP
- Integração com banco de dados
- Autenticação e controle de sessão
- Estilização com CSS
- Manipulação do DOM com JavaScript

---

## 👨‍💻 Autor

**Arthur de Brito da Silva**

- GitHub: [@ArthurdeBrito](https://github.com/ArthurdeBrito)

---

## 📄 Licença

Este projeto está sob uso pessoal do autor. Para mais informações, entre em contato.
