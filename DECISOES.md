# DECISOES.md - Virtual Market System

## Arquitetura e Decisões Técnicas

Este documento registra as decisões de arquitetura e design tomadas durante o desenvolvimento do sistema Virtual Market.

### 1. Stack Tecnológico
- **Framework Backend**: Laravel 12 (PHP 8.2+) - Escolhido pela robustez, ecossistema e facilidade de implementação de padrões MVC.
- **Frontend**: Vue.js 3 (Composition API) - Integrado via Vite. Escolhido pela reatividade e facilidade de integração com Laravel.
- **Banco de Dados**: MySQL - Padrão de mercado, relacional, adequado para integridade de dados (pedidos, produtos).
- **Filas/Cache**: Redis - Escolhido para processamento assíncrono de alto desempenho, essencial para as operações em massa solicitadas.

### 2. Configuração Inicial
- O projeto foi criado usando `composer create-project laravel/laravel`.
- Ambiente configurado para usar MySQL e Redis no `.env`.
- `QUEUE_CONNECTION` definido como `redis` para garantir processamento assíncrono real.

### 3. Estrutura de Pastas
- Frontend localizado em `resources/js`, utilizando a estrutura padrão do Vite + Laravel.
- Components Vue serão organizados em `resources/js/components`.
- Pages/Views Vue serão organizados em `resources/js/Pages` (se usarmos Inertia) ou simplesmente integrados nas blades se for uma SPA simples ou MPAs com componentes Vue.
  - *Decisão*: Para manter simplicidade e seguir "Frontend dentro do Laravel", usaremos componentes Vue montados em views Blade ou uma abordagem SPA simples. Dado o requisito de "entregável e funcional", uma abordagem híbrida (Blade como container + Vue para interatividade) ou SPA via Inertia seria ideal. Vou optar por **Vue.js montado em Blade** para as páginas principais, ou **Inertia.js** se a complexidade aumentar. Inicialmente, farei componentes Vue consumindo API.

### 4. Uso de IA
- A IA (Trae/Gemini-3-Pro) está sendo usada para gerar a estrutura inicial, configurações e implementação incremental das funcionalidades.
- Todo código gerado é revisado para garantir conformidade com PSR-12 e boas práticas do Laravel.

---
*Este documento será atualizado a cada nova funcionalidade.*
