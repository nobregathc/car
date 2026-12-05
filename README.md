# AutoFix — Portal de Oficina Automóvel

Aplicação web em **Laravel 12** para apresentação de serviços de oficina automóvel, marcações de clientes e gestão de agenda por calendário para o administrador.

Feito por **Dinis Nóbrega**.

## Estrutura Principal do Projeto

- `app/Http/Controllers/` — Controladores (`PaginaController`, `ServicoController`, `CategoriaServicoController`, `AgendamentoController`, `ProfileController`, `Auth/*`).
- `app/Http/Middleware/VerificarAdmin.php` — Middleware de proteção das rotas de administrador (registado como `'admin'` em `bootstrap/app.php`).
- `app/Models/` — Modelos Eloquent e relações (`User`, `CategoriaServico`, `Servico`, `Agendamento`).
- `app/Providers/AppServiceProvider.php` — Configuração HTTPS em produção e seleção aleatória do *Serviço em Destaque*.
- `routes/` — Rotas públicas, autenticadas e de administrador (`web.php` e `auth.php`).
- `config/` — Configurações da base de dados MySQL SSL (`database.php`), Cloudinary (`filesystems.php`, `cloudinary.php`) e aplicação (`app.php`).
- `database/migrations/` & `database/seeders/` — Estrutura das tabelas e dados iniciais (`OficinaSeeder.php`).
- `resources/views/` — Vistas Blade em modo escuro minimalista (`layouts/`, `partials/`, `servicos/`, `categorias/`, `agendamentos/`, `admin/`, `auth/`, `profile/`).
- `docs/` — Relatório e documentação do projeto (`Relatorio.docx`).
- `tests/` — Testes automatizados PHPUnit (`DestaqueAleatorioTest.php`, `ServicoCloudinaryTest.php`, `Auth/*`, `ProfileTest.php`).
