# Virtual Market System 🚀

![CI/CD](https://img.shields.io/github/actions/workflow/status/seu-usuario/virtual-market/ci.yml?branch=main&style=for-the-badge&logo=github)
![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Vue.js](https://img.shields.io/badge/Vue.js-3.x-4FC08D?style=for-the-badge&logo=vue.js&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![Vitest](https://img.shields.io/badge/Vitest-3.x-6E9F18?style=for-the-badge&logo=vitest&logoColor=white)
![PHPUnit](https://img.shields.io/badge/PHPUnit-11.x-3C9CD7?style=for-the-badge&logo=php&logoColor=white)

Sistema completo de gestão de mercado virtual com Backend em Laravel e Frontend em Vue.js (SPA).

## 🌟 Destaques da Arquitetura (Sênior Level)

Este projeto foi construído seguindo as melhores práticas de engenharia de software modernas:

### Backend (Laravel 12)
- **Service Layer Pattern**: Lógica de negócios complexa (ex: criação de pedidos com validações cruzadas) isolada em Services (`App\Services\PedidoService`), mantendo Controllers magros.
- **API Resources**: Camada de transformação de dados (`JsonResource`) para garantir contratos de API consistentes e desacoplados do banco de dados.
- **Form Requests**: Validação de entrada isolada em classes dedicadas.
- **Jobs Assíncronos**: Processamento de vínculo em massa de produtos via filas (Redis/Database).
- **Testes de Integração (Feature Tests)**: Cobertura de rotas e fluxos críticos com PHPUnit.
- **Transações de Banco de Dados**: Garantia de atomicidade em operações críticas (ex: Pedido + Itens).

### Frontend (Vue 3 + Vite)
- **Composition API**: Uso moderno do Vue 3 com `<script setup>`.
- **Testes Unitários**: Componentes críticos testados com **Vitest** e **Vue Test Utils** (simulando Axios e Router).
- **Composables**: Lógica reutilizável extraída (ex: `useToast` para notificações).
- **UX Aprimorada**: Feedback visual não obstrutivo (Toasts) e validações em tempo real.
- **TailwindCSS**: Estilização utilitária para desenvolvimento rápido e responsivo.

---

## 🛠️ Instalação e Configuração

### Pré-requisitos
- PHP 8.2+
- Composer
- Node.js & NPM
- SQLite (ou MySQL configurado)

### Passo a Passo

1. **Clone o repositório**
   ```bash
   git clone https://github.com/seu-usuario/virtual-market.git
   cd virtual-market
   ```

2. **Instale as dependências de Backend**
   ```bash
   composer install
   ```

3. **Configure o ambiente**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *Certifique-se de configurar o banco de dados no `.env`. Por padrão, o projeto suporta SQLite.*

4. **Prepare o Banco de Dados**
   ```bash
   touch database/database.sqlite # Se usar SQLite
   php artisan migrate
   ```

5. **Instale as dependências de Frontend**
   ```bash
   npm install
   ```

6. **Compile os assets (Build)**
   ```bash
   npm run build
   ```

---

## 🚀 Executando o Projeto

Para desenvolvimento local, você precisará de dois terminais:

**Terminal 1 (Servidor Laravel):**
```bash
php artisan serve
```

**Terminal 2 (Worker de Filas - Opcional para vínculos em massa):**
```bash
php artisan queue:work
```
*(Se estiver usando `QUEUE_CONNECTION=sync` no .env, não é necessário rodar o worker separadamente)*

Acesse: `http://localhost:8000`

---

## 🧪 Rodando os Testes (Comprehensive)

Para rodar a suíte completa de testes com um relatório visual detalhado, utilize o comando customizado:

```bash
php artisan test:all
```

Este comando executa sequencialmente:
1.  **PHPUnit**: Testes de Feature e Unitários do Backend.
2.  **Vitest**: Testes de Componentes e Lógica do Frontend.

**Exemplo de Output:**

```text
    🚀 VIRTUAL MARKET SYSTEM
    Running full system diagnostics and automated tests...

   BACKEND  PHPUnit / Feature Tests / Services

   PASS  Tests\Feature\PedidoTest
  ✓ pode criar pedido com itens validos
  ✓ nao pode criar pedido com produto nao vinculado

   FRONTEND  Vitest / Components / Composables

 ✓ tests/frontend/PedidoForm.test.js (3 tests)

    ✅ ALL SYSTEMS OPERATIONAL
    Ready for production deployment.
```

### Comandos Individuais
```bash
# Apenas Backend
php artisan test

# Apenas Frontend
npm run test
# ou
npx vitest
```

---

## 🔄 CI/CD Pipeline

Este projeto conta com um workflow do **GitHub Actions** configurado em `.github/workflows/ci.yml`.
A cada `push` ou `pull_request` na branch `main`, o pipeline executa automaticamente:
1.  Setup do ambiente (PHP, Node, Composer, NPM).
2.  Build dos assets (Vite).
3.  Execução dos testes de Backend e Frontend.

Isso garante que a qualidade do código seja mantida em todas as iterações.

---

## 📚 Documentação da API

A API segue o padrão RESTful. Principais endpoints:

- `GET /api/fornecedores` - Lista fornecedores
- `POST /api/fornecedores` - Cria fornecedor
- `GET /api/produtos` - Lista produtos
- `POST /api/pedidos` - Cria novo pedido (Payload complexo com validação de regras de negócio)

---

## 👨‍💻 Autor

Desenvolvido com foco em Clean Code, Scalability e Developer Experience.
