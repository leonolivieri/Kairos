# Contexto do Projeto — Kairós Ventures

Retrato oficial da arquitetura, regras de negócio e posicionamento atual (**v3.2**).

## Stack & Ambientes
- **Backend / Frontend:** PHP + Bootstrap 5 + CSS (`style.css`) e JS (`script.js`) em arquivos próprios (evitar `<style>`/`<script>` inline).
- **Banco de Dados:** MySQL (`utf8mb4_unicode_ci`) — local: `kairos` (XAMPP) | produção Hostinger: `u818458777_BDKairos`.
- **Credenciais:** `.env` via `conexao.php` (nunca expor ou versionar segredos).

## Posicionamento Oficial (v3.2)
- **Experiência:** 40+ anos em TI e desenvolvimento de sistemas (DOS/Delphi → PHP/MySQL).
- **3 Pilares:**
  1. **Microssistemas Web sob Medida** — comércio e serviços (orçamentos, vendas, pedidos, OS, clientes e caixa gerencial simples).
  2. **Sites Profissionais & SEO Local** — rápidos, focados em Google/Bing regional.
  3. **Bitrix24 Essencial** — Parceiro Oficial Bronze, implantação enxuta (planos em BRL com NF brasileira).
- **Página de captação:** `gestao.php` (**Acesso Antecipado · Condição de Lançamento**).
- **Base de confiança:** CNPJ/faturamento e segurança de dados via **Talk Consulting**.

## Regra Fiscal Obrigatória
- Toda empresa obrigada a emitir nota fiscal (NF-e, NFC-e ou NFS-e) **deve manter um emissor fiscal regular**.
- O microssistema web da Kairós **não substitui** o emissor fiscal obrigatório; atua como complemento de gestão interna.

## Banco de Dados Principal
- **`workspaces`:** `id` é `INT` signed (32-bit); workspace Kairós em produção = **`3`**.
- **`kairos_conhecimento`:** artigos do Hub de Insights (`categoria` ENUM `'Analise de Mercado' | 'Doutrina Tecnica' | 'Manual de Ferramenta'`, `setor_alvo` ENUM `'Geral' | 'Comercio' | 'Industria' | 'Agronegocio' | 'Servicos'`, `status` ENUM `'Rascunho' | 'Ativo' | 'Arquivado'`). Carrossel na Home busca todos os registros `status = 'Ativo'` (sem `LIMIT`), ordenados por `data_publicacao DESC, id DESC`.
- **`kairos_leads`:** tabela universal multi-tenant (`workspace_id INT NOT NULL DEFAULT 3`, `funil VARCHAR(60)`, `status_funil VARCHAR(50)` sem `ENUM`, `detalhes_json JSON`, índice `idx_ws_funil_status`). Sem FK rígida para `workspaces` nesta etapa.

## Classe OOP
- **`classes/LeadRepository.php`:** injeção de `PDO`, prepared statements estritos, sanitização de `funil`, whitelist de `status_funil` (`Novo`, `Contatado`, `Em Negociacao`, `Fechado`, `Perdido`) e métodos `salvarLead()` e `listarPorFunil()`.

## Termos Proibidos na Copy
Não usar em páginas, formulários, SEO ou artigos:
- *"Vagas Limitadas"* · *"Projeto-Piloto"* · *"Beta teste"* · *"Grupo Fundador"*
- *"CPO as a Service"* · *"Bot Ativo 24/7"* · *"Automação de WhatsApp"*
