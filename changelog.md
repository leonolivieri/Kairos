# CHANGELOG - Kairós Ventures Ecosystem

Todas as mudanças notáveis neste projeto serão documentadas neste arquivo.
O formato é baseado em [Keep a Changelog](https://keepachangelog.com/en/1.0.0/).

## [v3.2] - 30-12-2026
### Landing Page de Captação `gestao.php`, Tabela Universal `kairos_leads` & `LeadRepository` (OOP)
- **Banco de Dados (`database/create_table_kairos_leads.sql`):** Criada a tabela multi-tenant `kairos_leads` (executada somente no MySQL local `kairos`) com `workspace_id INT NOT NULL DEFAULT 3` (signed 32-bit, compatível com `workspaces.id`), `funil`, `status_funil` (`VARCHAR(50)`, sem `ENUM`), `detalhes_json` (`JSON`) e índice composto `idx_ws_funil_status`.
- **Repositório OOP (`classes/LeadRepository.php`):** Criada classe `LeadRepository` com injeção de `PDO`, prepared statements estritos, sanitização de `$funil`, whitelist de `status_funil`, codificação `detalhes_json` (`JSON_UNESCAPED_UNICODE`) e métodos `salvarLead()` e `listarPorFunil()`.
- **SEO & Engine (`engine.php` / `includes/header.php`):** `engine.php` passa a respeitar `$titulo_pagina`, `$descricao_pagina` e `$canonical_url` quando já definidos pela página (preservando 100% Home e artigos). `includes/header.php` evita duplicação de `| Kairós Ventures` no `<title>`.
- **Nova Landing Page (`gestao.php`):** Página **Acesso Antecipado · Condição de Lançamento** com prévia dos 4 módulos (`Orçamentos e Pedidos`, `Ordens de Serviço (OS)`, `Clientes e Histórico`, `Caixa Gerencial Simples` + nota discreta sobre `Kairós Connect`), aviso de conformidade fiscal, 3 passos e formulário `POST` com honeypot anti-spam, validação server-side e gravação em `kairos_leads` (`funil = 'gestao_acesso_antecipado'`, `workspace_id = 3`).
- **Sitemap (`sitemap.php`):** Adicionada `https://kairosventures.com.br/gestao.php` com `<priority>0.9</priority>`.

## [v3.1] - 29-12-2026
### SEO Técnico Dinâmico: Meta Description, Canonical, Open Graph & Sitemap XML
- **Engine (`engine.php`):** Criação das variáveis dinâmicas `$descricao_pagina` (única por URL, até ~150 caracteres para evitar corte no WhatsApp, Google e Bing — com resumo/subtítulo/conteúdo truncado sem quebrar palavras em artigos) e `$canonical_url` (sem `www.`, em `https://`, suportando Home, `?cidade=` e `?artigo=`).
- **Header (`includes/header.php`):** `<meta name="description">`, `<meta property="og:description">`, `<link rel="canonical">` e `<meta property="og:url">` conectados às variáveis dinâmicas com escape `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.
- **Sitemap (`sitemap.php`):** Cabeçalho atualizado para `Content-Type: application/xml; charset=utf-8` antes de qualquer saída XML e inclusão de `guaranesia` (`?cidade=guaranesia`).
- **Preservado:** `conexao.php`, `script.js`, `index.php`, `includes/footer.php`, queries SQL, `msvalidate.01`, `google-site-verification`, links Bitrix24 (`p=25860059`), `$meses_pt`, `$cidade_exibicao` e `$lista_insights`.

## [v3.0] - 28-12-2026
### Pivotagem de Posicionamento PME: Microssistemas Web PHP/MySQL, Sites & SEO Local e Bitrix24 Essencial
- **Posicionamento & Copy (`index.php`):** Foco em PMEs com soluções simples, acessíveis e de entrega rápida, destacando **40+ anos de experiência em TI** (do DOS/Delphi à web moderna em PHP/MySQL) e preservando a frase-âncora *"Seu ERP cuida do fiscal; nós cuidamos do crescimento."* e a herança **Talk Consulting** (CNPJ/faturamento e segurança de dados).
- **Remoções:** Eliminados rótulos e termos fora do foco v3.0 (`CPO as a Service`, `Bot Ativo 24/7`, `Automação de WhatsApp`, `Auditoria de CRM de 10 dias`, `Diagnóstico Express`, `+32% Conversão` e `Atuação Regional & SEO`).
- **Hero & Card Lateral (`index.php`):** Nova headline/subtítulo voltados para PMEs, atualização do card para **`Kairós OS v.3.0`** com 3 blocos contextualizados (`Sistemas sob Medida`, `Sites & SEO Local`, `Bitrix24 Essencial · 15M+ empresas base global Bitrix24`) e selo `40+ anos de experiência em TI`.
- **Soluções v3.0 (`index.php`):** Substituição dos 3 cards pelos novos pilares (`Microssistemas Web sob Medida (PHP/MySQL)` sem módulo fiscal acoplado, `Sites Profissionais & SEO Local`, `Bitrix24 Essencial (Parceiro Bronze)`).
- **Padronização de CTAs (`index.php` / `includes/footer.php`):** Uso exclusivo de **`Agendar Diagnóstico Técnico`**, **`Testar Bitrix24 Grátis`** e **`Crie sua conta grátis`** (header/rodapé), mantendo intactos os links oficiais de parceiro Bitrix24.
- **Insights & Engine (`engine.php` / `index.php`):** Adicionado array `$meses_pt` (sem depender de `setlocale`) para exibir meses abreviados em português (ex.: `05 Fev`) e normalização de acentuação em `Análise de Mercado`. `$titulo_pagina` atualizado mantendo concatenação dinâmica com `$cidade_exibicao`.
- **Header & SEO (`includes/header.php`):** Menu enxugado para **5 links + 1 CTA** (`Início`, `Soluções`, `Sobre`, `Insights`, `FAQ` + `Crie sua conta grátis`), mantendo `text-nowrap` e `flex-shrink-0`. Atualização de `meta description`, `meta keywords`, `og:title`, `og:description` e `JSON-LD` com os 3 pilares v3.0 e região atendida. Validação `msvalidate.01` preservada.
- **FAQ (`index.php`):** Atualizado com 5 perguntas e respostas objetivas sobre uso sem módulo fiscal, diferença entre Microssistema e Bitrix24 Essencial, equipes pequenas, pagamento em Reais (BRL) e Diagnóstico Técnico.
- **Rodapé (`includes/footer.php`):** Título visível alterado de `Atuação Regional & SEO` para `Cidades Atendidas`, preservando links dinâmicos de cidades, países, CNPJ/Talk Consulting, `#cookie-banner` e `script.js`.

## [v2.9] - 28-12-2026
### Pivotamento B2B da Hero Section, SEO & Responsividade
- **Hero Section (`index.php`):** Refatoração do posicionamento para autoridade B2B (Arquitetura de CRM, Integrações API/ERP e Automação Comercial), com `<h1>` em 3 linhas e proteção `text-nowrap` em "Vendas B2B".
- **CTAs & Layout (`index.php`):** Ajuste responsivo dos botões (`Agendar Diagnóstico Técnico` e `Testar Grátis`) com `flex-wrap flex-lg-nowrap`, `px-3 py-2` e `text-nowrap` para permanecerem lado a lado e alinhados no desktop.
- **Card Lateral (`index.php`):** Atualização dos itens do card `Kairós OS v.2.0` (`Arquitetura de CRM`, `Integrações & Dados` e `Automação WhatsApp B2B`).
- **Menu Superior (`includes/header.php`):** Aplicação de `text-nowrap` e `flex-shrink-0` nos links de navegação (`A Kairós`) e no CTA (`Crie sua conta grátis`) para eliminar quebras de linha.
- **SEO & Engine (`engine.php` / `includes/header.php`):** Atualização dinâmica de `<title>`, `<meta name="description">`, Open Graph (`og:title`, `og:description`) e `JSON-LD` para o posicionamento B2B.
- **Deploy:** Sincronizado no GitHub (`eadc9d2`, branch `main`) e publicado em produção via Gerenciador de Arquivos da Hostinger (`public_html`).

## [v2.8] - 03-03-2026
### Inteligência de Infraestrutura e Autoprovisionamento (Self-Healing)
- **Infraestrutura:** Transição do servidor terminal (8080) para Apache/XAMPP (8081) com suporte a arquivos de configuração distribuídos [cite: 2026-03-03].
- **Smart Connect v3.2:** `conexao.php` agora possui detecção de porta dinâmica via `$_SERVER['SERVER_PORT']` e sistema de *fallback* (contingência) caso o arquivo `.env` esteja ausente [cite: 2026-03-03].
- **.htaccess Inteligente:** Implementação de regras de redirecionamento HTTPS condicionais (latentes em Localhost, ativas em Produção) para evitar erros de protocolo SSL em ambiente de desenvolvimento [cite: 2026-03-03].
- **Auto-Provisioning:** Motor de banco de dados agora cria automaticamente chaves de configuração críticas (ex: `pais_sede_sigla`) caso não sejam encontradas no primeiro acesso [cite: 2026-03-03].
- **Engine v2.8 (Soberania Geo):** Implementação da hierarquia de país via URL (`?pais=`) com prioridade sobre configurações estáticas, permitindo alternância instantânea entre mercados (Brasil, Portugal, Angola, Moçambique) [cite: 2026-03-03].
- **Bug Fix:** Correção de conflito de cache e hierarquia de variáveis que causava o vazamento de strings globais (títulos longos) em contextos regionais específicos [cite: 2026-03-03].

## [v2.5] - 19-02-2026
### Arquitetura Glocal e Desacoplamento (Geo-Core)
- **Banco de Dados:** Criação do cofre `kairos_configuracoes` e hierarquia de `paises`.
- **Integridade Referencial:** Conexão lógica entre estados e os países do eixo lusófono.
- **Motor Kairós:** Refatoração do `engine.php` para ler o escopo global de atuação diretamente do banco, eliminando textos fixos (*hardcoded*).

## [v2.4] - 13-02-2026
### Segurança (Security Hardening)
- **Cofre de Senhas (.env):** Implementação de variáveis de ambiente para ocultar credenciais de banco de dados.
- **Proteção de Acesso:** Bloqueio de leitura do arquivo .env via `.htaccess`.
- **Refatoração:** Atualização do `conexao.php` para leitura dinâmica de ambiente (Local vs Produção).
## [Não Publicado] - Em Desenvolvimento (Localhost)

## [v2.3] - 06-02-2026
### Adicionado
- **Vitrine de Insights:** Nova seção na Home (`index.php`) para listar os 3 últimos artigos ativos.
- **Engine v2.3:** Lógica de busca (`$lista_insights`) implementada no `engine.php`.
- **DocBlocks:** Padronização de cabeçalhos de arquivo para rastreabilidade técnica.

## [v2.2] - 06-02-2026
### Adicionado
- **Hub de Conhecimento:** Sistema de renderização de artigos via URL (`?artigo=slug`).
- **View de Leitura:** Layout condicional no `index.php` para exibir conteúdo textual longo.
- **Engine v2.2:** Suporte híbrido para rotas de Cidades e Artigos.

## [v2.0] - 05-02-2026
### Adicionado
- **Smart Connect:** Arquivo `conexao.php` com detecção automática de ambiente (Local/Prod).
- **Lógica de Cidades:** Engine capaz de alterar o conteúdo da Home baseado no parâmetro `?cidade=`.
- **Infraestrutura:** Deploy inicial na Hostinger e configuração de banco de dados.

---
*Mantido pela Equipe de Engenharia Kairós.*