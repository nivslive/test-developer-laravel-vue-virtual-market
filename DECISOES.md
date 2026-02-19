# DECISOES.md - Virtual Market System

## Arquitetura e Decisões Técnicas

Este documento registra as decisões de arquitetura e design tomadas durante o desenvolvimento do sistema Virtual Market.

### 1. Stack Tecnológico
- **Framework Backend**: Laravel 12 (PHP 8.2+) - Escolhido pela robustez, ecossistema e facilidade de implementação de padrões MVC.
- **Frontend**: Vue.js 3 (Composition API) - Integrado via Vite. Escolhido pela reatividade e facilidade de integração com Laravel.
- **Banco de Dados**: SQLite (Desenvolvimento) / MySQL (Produção) - Padrão relacional. Usamos SQLite para agilidade no dev e MySQL é o target de produção.
- **Filas/Cache**: Redis - Escolhido para processamento assíncrono de alto desempenho, essencial para as operações em massa solicitadas.

### 2. Configuração Inicial
- O projeto foi criado usando `composer create-project laravel/laravel`.
- Ambiente configurado inicialmente para usar SQLite para agilizar o desenvolvimento local sem dependência de Docker/MySQL service.
- `QUEUE_CONNECTION` definido como `database` ou `redis` dependendo do ambiente.

### 3. Estrutura de Pastas
- Frontend localizado em `resources/js`, utilizando a estrutura padrão do Vite + Laravel.
- Components Vue organizados em `resources/js/components`.
- Roteamento SPA configurado com `vue-router` para navegação fluida sem recarregamento de página.

### 4. Modelagem de Dados
- **Fornecedores**: Entidade base. Possui `nome`, `email`, `cnpj`, `ativo`.
- **Produtos**: Entidade base. Possui `nome`, `codigo` (único), `preco`, `estoque`.
- **Relacionamento Fornecedor-Produto**: Many-to-Many (`fornecedor_produto`). Um fornecedor pode ter vários produtos e vice-versa.
  - Implementado com Pivot Table para permitir flexibilidade.
  - Vínculo em massa processado via **Job Assíncrono** (`ProcessarVinculoProdutosFornecedor`) para evitar timeout em grandes volumes.
- **Pedidos**: Entidade transacional. Pertence a UM Fornecedor.
  - Possui `status` (pendente, aprovado, cancelado) e `total`.
  - **Itens do Pedido**: Relacionamento One-to-Many.
  - **Regras de Negócio**:
    1. Só permite adicionar produtos que pertencem ao fornecedor do pedido.
    2. Só permite produtos ativos.
    3. Cálculo de total feito no backend para segurança (Front apenas exibe estimativa).
    4. Validações rigorosas via FormRequest e Transaction no Controller para garantir integridade.

### 5. Testes e Garantia de Qualidade
- **Backend**: Testes de Integração (Feature Tests) com PHPUnit/Pest.
  - Validam rotas, controllers, validações e persistência no banco.
  - Comandos: `php artisan test`.
- **Frontend**: Testes Unitários de Componentes com **Vitest** e **Vue Test Utils**.
  - Validam a lógica de componentes Vue isoladamente.
  - Mockam chamadas Axios para garantir que o frontend envia os dados corretos para o backend.
  - Comandos: `npx vitest`.
- **End-to-End (E2E)**: Tentativa de uso do Laravel Dusk, mas restrições de ambiente impediram execução completa. Focamos em testes de componentes para garantir a camada de apresentação.

### 6. Uso de IA
- A IA (Trae/Gemini-3-Pro) foi utilizada para:
  - Gerar estrutura inicial (Scaffolding).
  - Criar Migrations, Models e Controllers seguindo padrões.
  - Implementar testes automatizados (Feature Tests) para garantir robustez antes de avançar.
  - Criar componentes Vue.js e lógica de formulário complexa (como o Mestre-Detalhe de Pedidos).
  - Solucionar bugs de validação nos testes (ex: cast de float vs string em JSON).
  - Implementar testes de frontend com Vitest para validar a integração API.

---
*Este documento será atualizado a cada nova funcionalidade.*
