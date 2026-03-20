# 🚀 EACE Dashboard

Dashboard moderno desenvolvido com **Laravel + Inertia.js + Vue 3**, focado em gerenciamento de registros, performance e experiência do usuário.

---

## 📌 Sobre o Projeto

O **EACE** é um sistema de dashboard que permite visualizar, gerenciar e interagir com dados de forma simples e eficiente. Ele foi construído com uma stack moderna, garantindo alta produtividade no desenvolvimento e uma interface fluida.

---

## 🛠️ Tecnologias Utilizadas

### Backend

* Laravel
* PHP
* Inertia.js

### Frontend

* Vue 3 (Composition API)
* JavaScript
* Tailwind CSS

### Outros

* Axios
* Vite
* Docker

---

## ⚙️ Funcionalidades

* 📊 Listagem de registros dinâmica
* 🔍 Filtros e buscas em tempo real
* 📁 Upload de arquivos
* ⚡ Interface reativa (SPA com Inertia)
* 🔐 Estrutura preparada para autenticação
* 🎨 UI moderna e responsiva

---

## 📦 Instalação

### 🔽 Clonar o repositório

```bash
git clone https://github.com/SEU-USUARIO/eace.git
cd eace
```

---

## 🐳 Rodando com Docker (Recomendado)

Suba os containers:

```bash
docker compose up -d --build
```

Acesse o projeto:

```
http://localhost:8000
```

---

## ⚙️ Instalação Manual (Sem Docker)

### Instalar dependências

```bash
composer install
npm install
```

### Configurar ambiente

```bash
cp .env.example .env
php artisan key:generate
```

Configure o banco de dados no arquivo `.env`.

### Rodar migrações

```bash
php artisan migrate
```

---

## ▶️ Rodando o Projeto

### Backend

```bash
php artisan serve
```

### Frontend

```bash
npm run build 
npm run dev
```

Acesse:

```
http://localhost:8000
```

---

## 📁 Estrutura do Projeto

```
app/
resources/
 └── js/
     ├── Pages/
     ├── Components/
routes/
```

---

## 🤝 Contribuição

Contribuições são bem-vindas!

1. Fork o projeto
2. Crie uma branch:

   ```bash
   git checkout -b minha-feature
   ```
3. Commit:

   ```bash
   git commit -m 'Minha feature'
   ```
4. Push:

   ```bash
   git push origin minha-feature
   ```
5. Abra um Pull Request

---

## 📄 Licença

Este projeto está sob a licença MIT.

---

## 👨‍💻 Autor

Desenvolvido por **Marcos Paulo**

---

## ⭐ Considerações Finais

Projeto criado com foco em boas práticas, performance e experiência do usuário utilizando Laravel + Vue.

Se esse projeto te ajudou, deixe uma ⭐ no repositório!
