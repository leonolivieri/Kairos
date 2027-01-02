<?php
/**
 * KAIRÓS VENTURES - LANDING PAGE v3.2: GESTÃO SOB MEDIDA (ACESSO ANTECIPADO)
 * -----------------------------------------------------------------------------
 * @arquivo    : gestao.php
 * @descricao  : Página de captação para o sistema de gestão web sob medida.
 * @versao     : 3.2
 * -----------------------------------------------------------------------------
 */

$titulo_pagina = 'Sistema de Gestão sob Medida | Acesso Antecipado | Kairós Ventures';
$descricao_pagina = 'Conheça o sistema de gestão web da Kairós Ventures: orçamentos, ordens de serviço, clientes e caixa gerencial. Acesso antecipado com condição de lançamento.';
$canonical_url = 'https://kairosventures.com.br/gestao.php';

require_once 'engine.php';
require_once __DIR__ . '/classes/LeadRepository.php';

$opcoes_necessidade = [
    'Orçamentos, Vendas e Pedidos',
    'Ordens de Serviço (OS)',
    'Clientes e Histórico',
    'Caixa Gerencial Simples',
    'Visão completa',
];

$opcoes_cenarios = [
    'O emissor de nota resolve o fiscal, mas não me dá controle real da gestão.',
    'As informações estão espalhadas entre WhatsApp, anotações e planilhas.',
    'Meu sistema atual é pesado, caro ou cheio de tela que ninguém usa.',
    'Estou abrindo agora e quero começar organizado desde o primeiro dia.',
];

$form_enviado = false;
$erros_form = [];
$campos = [
    'nome'                 => '',
    'empresa'              => '',
    'whatsapp'             => '',
    'email'                => '',
    'necessidade'          => 'Visão completa',
    'cenario_identificado' => '',
    'observacao'           => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $honeypot = trim((string) ($_POST['website_url'] ?? ''));

    // Proteção anti-spam: se o honeypot foi preenchido, ignora silenciosamente sem gravar
    if ($honeypot !== '') {
        $form_enviado = true;
    } else {
        $campos['nome']                 = trim((string) ($_POST['nome'] ?? ''));
        $campos['empresa']              = trim((string) ($_POST['empresa'] ?? ''));
        $campos['whatsapp']             = trim((string) ($_POST['whatsapp'] ?? ''));
        $campos['email']                = trim((string) ($_POST['email'] ?? ''));
        $campos['necessidade']          = trim((string) ($_POST['necessidade'] ?? 'Visão completa'));
        $campos['cenario_identificado'] = trim((string) ($_POST['cenario_identificado'] ?? ''));
        $campos['observacao']           = trim((string) ($_POST['observacao'] ?? ''));

        if ($campos['cenario_identificado'] !== '' && !in_array($campos['cenario_identificado'], $opcoes_cenarios, true)) {
            $campos['cenario_identificado'] = '';
        }

        if ($campos['nome'] === '') {
            $erros_form[] = 'Informe seu nome para continuar.';
        } elseif (mb_strlen($campos['nome'], 'UTF-8') > 120) {
            $erros_form[] = 'O nome deve ter no máximo 120 caracteres.';
        }

        if ($campos['whatsapp'] === '') {
            $erros_form[] = 'Informe seu WhatsApp com DDD para retorno.';
        } else {
            $digitos_whatsapp = preg_replace('/\D/', '', $campos['whatsapp']) ?? '';
            if (strlen($digitos_whatsapp) < 10 || strlen($digitos_whatsapp) > 15) {
                $erros_form[] = 'Informe um número de WhatsApp válido (com DDD).';
            }
        }

        if ($campos['email'] !== '' && !filter_var($campos['email'], FILTER_VALIDATE_EMAIL)) {
            $erros_form[] = 'Informe um endereço de e-mail válido ou deixe o campo em branco.';
        }

        if (!in_array($campos['necessidade'], $opcoes_necessidade, true)) {
            $campos['necessidade'] = 'Visão completa';
        }

        if (mb_strlen($campos['observacao'], 'UTF-8') > 1000) {
            $erros_form[] = 'A observação deve ter no máximo 1000 caracteres.';
        }

        if (empty($erros_form)) {
            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $hostReq = $_SERVER['HTTP_HOST'] ?? 'kairosventures.com.br';
            $uriReq = $_SERVER['REQUEST_URI'] ?? '/gestao.php';
            $origemUrl = $scheme . '://' . $hostReq . $uriReq;

            try {
                $detalhesLead = [
                    'necessidade' => $campos['necessidade'],
                    'observacao'  => $campos['observacao'],
                ];
                if ($campos['cenario_identificado'] !== '') {
                    $detalhesLead['cenario_identificado'] = $campos['cenario_identificado'];
                }

                $leadRepo = new LeadRepository($pdo);
                $leadRepo->salvarLead(
                    [
                        'nome'          => $campos['nome'],
                        'empresa'       => $campos['empresa'],
                        'email'         => $campos['email'],
                        'whatsapp'      => $campos['whatsapp'],
                        'origem_url'    => $origemUrl,
                        'status_funil'  => 'Novo',
                        'detalhes_json' => $detalhesLead,
                    ],
                    'gestao_acesso_antecipado',
                    3
                );

                $form_enviado = true;
                $campos = [
                    'nome'                 => '',
                    'empresa'              => '',
                    'whatsapp'             => '',
                    'email'                => '',
                    'necessidade'          => 'Visão completa',
                    'cenario_identificado' => '',
                    'observacao'           => '',
                ];
            } catch (Throwable $e) {
                $erros_form[] = 'Não foi possível registrar seu cadastro agora. Tente novamente em instantes ou chame diretamente no WhatsApp.';
            }
        }
    }
}

include 'includes/header.php';
?>

<header class="hero-section position-relative overflow-hidden hero-bg" id="home">
    <div class="position-absolute top-0 end-0 opacity-25 translate-middle-y">
        <i class="bi bi-grid-3x3-gap-fill" style="font-size: 30rem; color: #B79538;"></i>
    </div>

    <div class="container position-relative z-1">
        <div class="row align-items-center">
            <div class="col-lg-7 mb-5 mb-lg-0">
                <div class="kairos-badge badge-authority">
                    <i class="bi bi-stars"></i> Acesso Antecipado · Condição de Lançamento
                </div>
                <br>
                <div class="kairos-badge badge-ghost">
                    <i class="bi bi-award-fill"></i> Mais de <strong>40+ anos de experiência em TI</strong> · Atendendo <strong><?php echo htmlspecialchars($cidade_exibicao, ENT_QUOTES, 'UTF-8'); ?></strong>
                </div>

                <h1 class="display-4 fw-bold text-white mb-4" style="font-size: clamp(1.9rem, 2.5vw, 2.6rem); line-height: 1.15;">
                    Sistema de Gestão Web sob Medida <span class="text-kairos-gold">para tirar sua PME da planilha.</span>
                </h1>

                <p class="lead text-white-50 mb-5" style="max-width: 560px;">
                    Orçamentos, vendas, pedidos, ordens de serviço (OS), histórico de clientes e caixa gerencial em uma única tela — feito para empresas de comércio e serviços que querem sair da planilha.
                </p>

                <div class="d-flex flex-column flex-sm-row flex-wrap flex-lg-nowrap gap-2 gap-xl-3">
                    <a href="#formulario"
                    class="btn btn-lg px-3 py-2 fw-bold shadow-lg d-flex align-items-center justify-content-center btn-kairos-gold text-nowrap flex-shrink-0"
                    style="font-size: 0.95rem;">
                        <i class="bi bi-send-check me-2"></i> Quero Acesso Antecipado
                    </a>

                    <a href="https://wa.me/5511912885989?text=Ol%C3%A1%2C%20quero%20conhecer%20o%20Sistema%20de%20Gest%C3%A3o%20sob%20Medida%20(Acesso%20Antecipado)." target="_blank" rel="noopener"
                    class="btn btn-outline-light btn-lg px-3 py-2 d-flex align-items-center justify-content-center text-nowrap flex-shrink-0"
                    style="font-size: 0.95rem;">
                        <i class="bi bi-whatsapp me-2"></i> Falar no WhatsApp
                    </a>
                </div>

                <p class="small text-white-50 mt-4 mb-0">
                    <i class="bi bi-shield-lock"></i> Atendimento direto com o especialista · Base sólida Talk Consulting.
                </p>
            </div>

            <div class="col-lg-5 text-center position-relative">
                <div class="hero-glow-effect"></div>
                <div class="card border-0 text-start p-4 shadow-lg position-relative mx-auto glass-card-dashboard">
                    <div class="d-flex justify-content-between mb-4 border-bottom border-secondary border-opacity-25 pb-3">
                        <div class="d-flex gap-2">
                            <div class="rounded-circle bg-danger" style="width:10px; height:10px;"></div>
                            <div class="rounded-circle bg-warning" style="width:10px; height:10px;"></div>
                            <div class="rounded-circle bg-success" style="width:10px; height:10px;"></div>
                        </div>
                        <span class="small text-white-50">Kairós Gestão · Visão Rápida</span>
                    </div>

                    <div class="d-flex align-items-center mb-3 p-2 rounded" style="background: rgba(0,0,0,0.3);">
                        <div class="bg-primary rounded p-2 me-3"><i class="bi bi-file-earmark-text-fill text-white"></i></div>
                        <div>
                            <h6 class="text-white mb-0">Orçamentos, Vendas e Pedidos</h6>
                            <small class="text-white-50">Do primeiro contato ao pedido fechado</small>
                        </div>
                    </div>

                    <div class="d-flex align-items-center mb-3 p-2 rounded" style="background: rgba(0,0,0,0.3);">
                        <div class="bg-warning rounded p-2 me-3"><i class="bi bi-wrench-adjustable-circle-fill text-dark"></i></div>
                        <div>
                            <h6 class="text-white mb-0">Ordens de Serviço (OS)</h6>
                            <small class="text-white-50">Acompanhamento sem papel solto</small>
                        </div>
                    </div>

                    <div class="d-flex align-items-center p-2 rounded" style="background: rgba(0,0,0,0.3);">
                        <div class="bg-success rounded p-2 me-3"><i class="bi bi-cash-stack text-white"></i></div>
                        <div>
                            <h6 class="text-white mb-0">Caixa Gerencial Simples</h6>
                            <small class="text-white-50">Entradas, saídas e visão direta do mês</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<section class="py-5 bg-light" id="modulos">
    <div class="container py-4">
        <div class="text-center mb-5">
            <span class="text-uppercase fw-bold small" style="color: #B79538; letter-spacing: 2px;">Prévia dos Módulos</span>
            <h2 class="display-6 fw-bold mt-2" style="color: #001C3E;">Tudo o que importa na rotina da sua equipe</h2>
            <p class="text-muted mb-0">Estrutura enxuta em PHP/MySQL para começar rápido, sem pagar por módulos complexos que você não usa.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card card-servico h-100 p-3 shadow-sm border-0">
                    <div class="card-body d-flex flex-column">
                        <div class="mb-3"><i class="bi bi-file-earmark-check fs-1" style="color: #001C3E;"></i></div>
                        <h5 class="card-title fw-bold" style="color: #001C3E;">Orçamentos, Vendas e Pedidos</h5>
                        <p class="card-text text-muted small mb-0">
                            Registre vendas no balcão ou propostas comerciais, acompanhe aprovações e controle pedidos de forma simples — ideal para comércio e prestadores de serviço.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card card-servico h-100 p-3 shadow-sm border-0">
                    <div class="card-body d-flex flex-column">
                        <div class="mb-3"><i class="bi bi-clipboard2-check fs-1" style="color: #001C3E;"></i></div>
                        <h5 class="card-title fw-bold" style="color: #001C3E;">Ordens de Serviço (OS)</h5>
                        <p class="card-text text-muted small mb-0">
                            Controle cada atendimento da abertura até a entrega, com responsáveis, observações técnicas e histórico fácil de consultar.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card card-servico h-100 p-3 shadow-sm border-0">
                    <div class="card-body d-flex flex-column">
                        <div class="mb-3"><i class="bi bi-people fs-1" style="color: #001C3E;"></i></div>
                        <h5 class="card-title fw-bold" style="color: #001C3E;">Clientes e Histórico</h5>
                        <p class="card-text text-muted small mb-0">
                            Reúna contatos, atendimentos anteriores e negociações em um único cadastro seguro — patrimônio da sua empresa.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card card-servico h-100 p-3 shadow-sm border-0">
                    <div class="card-body d-flex flex-column">
                        <div class="mb-3"><i class="bi bi-wallet2 fs-1" style="color: #001C3E;"></i></div>
                        <h5 class="card-title fw-bold" style="color: #001C3E;">Caixa Gerencial Simples</h5>
                        <p class="card-text text-muted small mb-0">
                            Visualize entradas, saídas, recebimentos pendentes e o saldo operacional em uma tela clara para decisões rápidas.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <p class="text-center text-muted small mt-4 mb-0">
            <i class="bi bi-info-circle me-1"></i>
            Arquitetura preparada para futura integração opcional com o <strong>Kairós Connect</strong>, caso sua operação evolua para novas conexões.
        </p>
    </div>
</section>

<section class="py-5 bg-white border-top border-bottom" id="conformidade-fiscal">
    <div class="container py-2">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="p-4 p-md-5 rounded-3 shadow-sm" style="background-color: #f8f9fa; border-left: 5px solid #B79538;">
                    <div class="d-flex align-items-start gap-3">
                        <i class="bi bi-shield-check fs-2 flex-shrink-0" style="color: #B79538;"></i>
                        <div>
                            <h3 class="h4 fw-bold mb-2" style="color: #001C3E;">Aviso de Conformidade Fiscal</h3>
                            <p class="text-secondary mb-2">
                                Toda empresa obrigada a emitir nota fiscal (NF-e, NFC-e ou NFS-e) deve manter seu <strong>emissor fiscal regular</strong> — seja o emissor gratuito oficial, o portal da prefeitura, a solução indicada pelo contador ou um ERP fiscal.
                            </p>
                            <p class="text-muted mb-0">
                                O microssistema web da Kairós Ventures <strong>não substitui o emissor fiscal obrigatório</strong>: ele atua como complemento leve e objetivo para a organização interna da operação (orçamentos, OS, clientes e caixa gerencial).
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5" id="como-funciona" style="background-color: #001C3E; color: #ffffff;">
    <div class="container py-4">
        <div class="text-center mb-5">
            <span class="text-uppercase fw-bold small" style="color: #B79538; letter-spacing: 2px;">Passo a Passo</span>
            <h2 class="display-6 fw-bold mt-2">Como funciona o Acesso Antecipado</h2>
            <p class="text-white-50 mb-0">Sem burocracia, direto com quem desenvolve e soma mais de 40 anos de experiência em TI.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="p-4 h-100 rounded-3 border" style="border-color: rgba(183, 149, 56, 0.25) !important; background: rgba(255,255,255,0.03);">
                    <div class="fw-bold fs-4 mb-2" style="color: #B79538;">1. Cadastro rápido</div>
                    <p class="text-white-50 small mb-0">
                        Preencha o formulário abaixo em menos de 1 minuto informando sua principal necessidade hoje.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-4 h-100 rounded-3 border" style="border-color: rgba(183, 149, 56, 0.25) !important; background: rgba(255,255,255,0.03);">
                    <div class="fw-bold fs-4 mb-2" style="color: #B79538;">2. Conversa técnica objetiva</div>
                    <p class="text-white-50 small mb-0">
                        Entendemos seu fluxo atual e confirmamos se o sistema sob medida resolve sua rotina de forma simples e rápida.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-4 h-100 rounded-3 border" style="border-color: rgba(183, 149, 56, 0.25) !important; background: rgba(255,255,255,0.03);">
                    <div class="fw-bold fs-4 mb-2" style="color: #B79538;">3. Condição de lançamento</div>
                    <p class="text-white-50 small mb-0">
                        Você recebe uma proposta clara e ajustada à sua necessidade, com condição de lançamento para quem entra no acesso antecipado.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-light" id="formulario">
    <div class="container py-4">
        <div class="row justify-content-center mb-4">
            <div class="col-lg-10">
                <div class="text-center mb-3">
                    <h3 class="h4 fw-bold mb-1" style="color: #001C3E;">Você se identifica com algum destes cenários?</h3>
                    <p class="text-muted small mb-0">Clique no que mais parece com sua rotina (opcional) para agilizar nossa conversa — ou vá direto ao formulário.</p>
                </div>
                <div class="row g-3">
                    <?php foreach ($opcoes_cenarios as $cenario):
                        $selecionado = ($campos['cenario_identificado'] === $cenario);
                    ?>
                        <div class="col-md-6">
                            <button type="button"
                                    class="cenario-card w-100 h-100 text-start p-3 rounded-3<?php echo $selecionado ? ' is-selected' : ''; ?>"
                                    data-cenario="<?php echo htmlspecialchars($cenario, ENT_QUOTES, 'UTF-8'); ?>"
                                    aria-pressed="<?php echo $selecionado ? 'true' : 'false'; ?>">
                                <span class="d-flex align-items-start gap-2">
                                    <i class="bi bi-check-circle-fill cenario-card-icon flex-shrink-0"></i>
                                    <span class="small fw-medium"><?php echo htmlspecialchars($cenario, ENT_QUOTES, 'UTF-8'); ?></span>
                                </span>
                            </button>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-lg p-4 p-md-5" style="border-radius: 16px;">
                    <div class="text-center mb-4">
                        <span class="badge mb-2 px-3 py-2 text-uppercase" style="background-color: #001C3E; color: #B79538; letter-spacing: 1px;">
                            Acesso Antecipado · Condição de Lançamento
                        </span>
                        <h2 class="fw-bold mb-2" style="color: #001C3E;">Solicite sua apresentação objetiva</h2>
                        <p class="text-muted mb-0">Deixe seus dados abaixo para conversarmos diretamente sobre o que faz mais sentido para sua empresa.</p>
                    </div>

                    <?php if ($form_enviado): ?>
                        <div class="alert alert-success border-0 shadow-sm p-4 text-center" role="alert">
                            <i class="bi bi-check-circle-fill fs-1 d-block mb-2 text-success"></i>
                            <h4 class="fw-bold mb-2">Cadastro recebido com sucesso!</h4>
                            <p class="mb-3">
                                Obrigado pelo interesse no <strong>Acesso Antecipado</strong>. Em breve entraremos em contato pelo WhatsApp informado para uma conversa técnica objetiva.
                            </p>
                            <a href="https://wa.me/5511912885989?text=Ol%C3%A1%2C%20acabei%20de%20me%20cadastrar%20no%20Acesso%20Antecipado%20do%20Sistema%20de%20Gest%C3%A3o."
                               target="_blank" rel="noopener"
                               class="btn btn-success rounded-pill px-4 fw-bold">
                                <i class="bi bi-whatsapp me-2"></i> Adiantar conversa no WhatsApp
                            </a>
                        </div>
                    <?php else: ?>

                        <?php if (!empty($erros_form)): ?>
                            <div class="alert alert-danger border-0" role="alert">
                                <ul class="mb-0 ps-3">
                                    <?php foreach ($erros_form as $erro): ?>
                                        <li><?php echo htmlspecialchars($erro, ENT_QUOTES, 'UTF-8'); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="gestao.php#formulario" novalidate>
                            <input type="hidden" id="cenario_identificado" name="cenario_identificado"
                                   value="<?php echo htmlspecialchars($campos['cenario_identificado'], ENT_QUOTES, 'UTF-8'); ?>">
                            <!-- Honeypot anti-spam -->
                            <div style="position: absolute; left: -9999px; opacity: 0; height: 0; overflow: hidden;" aria-hidden="true">
                                <label for="website_url">Não preencha este campo</label>
                                <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off" value="">
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="nome" class="form-label fw-semibold">Nome <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="nome" name="nome" maxlength="120" required
                                           placeholder="Seu nome completo"
                                           value="<?php echo htmlspecialchars($campos['nome'], ENT_QUOTES, 'UTF-8'); ?>">
                                </div>

                                <div class="col-md-6">
                                    <label for="empresa" class="form-label fw-semibold">Empresa <span class="text-muted small">(opcional)</span></label>
                                    <input type="text" class="form-control" id="empresa" name="empresa" maxlength="150"
                                           placeholder="Nome da sua empresa"
                                           value="<?php echo htmlspecialchars($campos['empresa'], ENT_QUOTES, 'UTF-8'); ?>">
                                </div>

                                <div class="col-md-6">
                                    <label for="whatsapp" class="form-label fw-semibold">WhatsApp <span class="text-danger">*</span></label>
                                    <input type="tel" class="form-control" id="whatsapp" name="whatsapp" maxlength="30" required
                                           placeholder="(19) 99999-9999"
                                           value="<?php echo htmlspecialchars($campos['whatsapp'], ENT_QUOTES, 'UTF-8'); ?>">
                                </div>

                                <div class="col-md-6">
                                    <label for="email" class="form-label fw-semibold">E-mail <span class="text-muted small">(opcional)</span></label>
                                    <input type="email" class="form-control" id="email" name="email" maxlength="160"
                                           placeholder="voce@suaempresa.com.br"
                                           value="<?php echo htmlspecialchars($campos['email'], ENT_QUOTES, 'UTF-8'); ?>">
                                </div>

                                <div class="col-12">
                                    <label for="necessidade" class="form-label fw-semibold">Principal necessidade</label>
                                    <select class="form-select" id="necessidade" name="necessidade">
                                        <?php foreach ($opcoes_necessidade as $opcao): ?>
                                            <option value="<?php echo htmlspecialchars($opcao, ENT_QUOTES, 'UTF-8'); ?>"
                                                <?php echo ($campos['necessidade'] === $opcao) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($opcao, ENT_QUOTES, 'UTF-8'); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label for="observacao" class="form-label fw-semibold">Observação breve <span class="text-muted small">(opcional)</span></label>
                                    <textarea class="form-control" id="observacao" name="observacao" rows="3" maxlength="1000"
                                              placeholder="Conte rapidamente como controla vendas, OS ou orçamentos hoje."><?php echo htmlspecialchars($campos['observacao'], ENT_QUOTES, 'UTF-8'); ?></textarea>
                                </div>

                                <div class="col-12 pt-2">
                                    <button type="submit" class="btn btn-lg w-100 fw-bold shadow-sm btn-kairos-gold rounded-pill">
                                        <i class="bi bi-check2-circle me-2"></i> Garantir meu Acesso Antecipado
                                    </button>
                                </div>
                            </div>

                            <p class="text-center text-muted small mt-3 mb-0">
                                <i class="bi bi-lock-fill me-1" style="color: #B79538;"></i>
                                Seus dados são usados exclusivamente para retorno sobre este atendimento.
                            </p>
                        </form>

                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
