
<?php include 'engine.php'; ?>
<?php include 'includes/header.php'; ?>

<?php if ($tipo_conteudo == 'artigo'): ?>

    <article class="py-5 bg-light">
        <div class="container" style="max-width: 800px;">
            <header class="mb-5 text-center">
                <?php
                    $categoria_artigo = $conteudo_view['categoria'];
                    if (strcasecmp(trim($categoria_artigo), 'Analise de Mercado') === 0) {
                        $categoria_artigo = 'Análise de Mercado';
                    }
                ?>
                <span class="badge bg-primary mb-2"><?php echo $categoria_artigo; ?></span>
                <h1 class="fw-bold display-5 mb-3"><?php echo $titulo_pagina; ?></h1>
                <h2 class="h5 text-muted fw-normal mb-4"><?php echo $conteudo_view['titulo_tecnico']; ?></h2>
                <div class="d-flex justify-content-center align-items-center text-muted small">
                    <i class="bi bi-calendar-event me-2"></i>
                    <span>Publicado em: <?php echo date('d/m/Y', strtotime($conteudo_view['data_publicacao'])); ?></span>
                </div>
            </header>

            <div class="artigo-conteudo bg-white p-5 rounded shadow-sm">
                <?php echo $conteudo_view['conteudo']; ?>
            </div>

            <div class="text-center mt-5">
                <a href="/" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Voltar para Home
                </a>
            </div>
        </div>
    </article>

<?php else: ?>

        <header class="hero-section position-relative overflow-hidden hero-bg" id="home">
                
                <div class="position-absolute top-0 end-0 opacity-25 translate-middle-y">
                    <i class="bi bi-grid-3x3-gap-fill" style="font-size: 30rem; color: #B79538;"></i>
                </div>

                <div class="container position-relative z-1">
                    <div class="row align-items-center">
                        
                        <div class="col-lg-6 mb-5 mb-lg-0">
                            
                            <div class="kairos-badge badge-authority">
                                <i class="bi bi-trophy-fill"></i> Bitrix24 Official Bronze Partner
                            </div>
                            <br> <div class="kairos-badge badge-ghost">
                                <i class="bi bi-crosshair"></i> Atendendo empresas de <strong><?php echo $cidade_exibicao; ?></strong>
                            </div>

                            <h1 class="display-4 fw-bold text-white mb-4" style="font-size: clamp(1.85rem, 2.4vw, 2.45rem); line-height: 1.15;">
                                Sistemas Simples, Sites Rápidos e Bitrix24 Essencial <span class="text-kairos-gold">para sua empresa vender mais.</span>
                            </h1>

                            <p class="lead text-white-50 mb-5" style="max-width: 500px;">
                                Mais de <strong>40 anos de experiência em TI</strong> entregando controle de vendas, orçamentos e OS sem complicação, presença forte no Google e implantação enxuta de CRM.
                            </p>
                            <div class="d-flex flex-column flex-sm-row flex-wrap flex-lg-nowrap gap-2 gap-xl-3">
                                <a href="https://kairosventures.bitrix24.com.br/~sN0I6" target="_blank" 
                                class="btn btn-lg px-2 px-xl-3 py-2 fw-bold shadow-lg d-flex align-items-center justify-content-center btn-kairos-gold text-nowrap flex-shrink-0"
                                style="font-size: 0.9rem;">
                                    <i class="bi bi-calendar-check me-2"></i> Agendar Diagnóstico Técnico
                                </a>
                                
                                <a href="https://www.bitrix24.com.br/create.php?p=25860059" target="_blank" rel="noindex nofollow"
                                class="btn btn-outline-light btn-lg px-2 px-xl-3 py-2 d-flex align-items-center justify-content-center text-nowrap flex-shrink-0"
                                style="font-size: 0.9rem;">
                                    <i class="bi bi-play-circle me-2"></i> Testar Bitrix24 Grátis
                                </a>
                            </div>
                            
                            <p class="small text-white-50 mt-4">
                                <i class="bi bi-shield-lock"></i> Implementação segura certificada pela Kairós Ventures.
                            </p>
                        </div>

                        <div class="col-lg-6 text-center position-relative">
                            
                            <div class="hero-glow-effect"></div>
                            
                            <div class="card border-0 text-start p-4 shadow-lg position-relative mx-auto glass-card-dashboard">
                                
                                <div class="d-flex justify-content-between mb-4 border-bottom border-secondary border-opacity-25 pb-3">
                                    <div class="d-flex gap-2">
                                        <div class="rounded-circle bg-danger" style="width:10px; height:10px;"></div>
                                        <div class="rounded-circle bg-warning" style="width:10px; height:10px;"></div>
                                        <div class="rounded-circle bg-success" style="width:10px; height:10px;"></div>
                                    </div>
                                    <span class="small text-white-50">Kairós OS v.3.0</span>
                                </div>

                                <div class="d-flex align-items-center mb-3 p-2 rounded" style="background: rgba(0,0,0,0.3);">
                                    <div class="bg-primary rounded p-2 me-3"><i class="bi bi-kanban-fill text-white"></i></div>
                                    <div>
                                        <h6 class="text-white mb-0">Sistemas sob Medida</h6>
                                        <small class="text-white-50">Vendas, Orçamentos e OS em PHP/MySQL</small>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center mb-3 p-2 rounded" style="background: rgba(0,0,0,0.3);">
                                    <div class="bg-warning rounded p-2 me-3"><i class="bi bi-globe text-dark"></i></div>
                                    <div>
                                        <h6 class="text-white mb-0">Sites & SEO Local</h6>
                                        <small class="text-white-50">Rápidos e preparados para o Google</small>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center p-2 rounded" style="background: rgba(0,0,0,0.3);">
                                    <div class="bg-success rounded p-2 me-3"><i class="bi bi-people-fill text-white"></i></div>
                                    <div>
                                        <h6 class="text-white mb-0">Bitrix24 Essencial</h6>
                                        <small class="text-white-50">Parceiro Bronze · 15M+ empresas (base global Bitrix24)</small>
                                    </div>
                                </div>

                            </div>
                            
                            <div class="position-absolute bottom-0 end-0 mb-n4 me-5 d-none d-md-block">
                                <div class="bg-white text-dark px-3 py-2 rounded shadow fw-bold">
                                    <i class="bi bi-award-fill text-warning"></i> 40+ anos de experiência em TI
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
        </header>

<?php if (!empty($lista_insights)): ?>
            
        <section class="py-5 insights-section" id="insights">
            <div class="container py-4">
                
                <div class="row mb-4 align-items-end justify-content-between">
                    <div class="col-md-8 text-center text-md-start mb-3 mb-md-0">
                        <span class="text-uppercase fw-bold small insights-eyebrow">
                            Kairós Intelligence
                        </span>
                        <h2 class="display-6 fw-bold mt-2 mb-0 text-white">
                            Perspectiva Estratégica
                        </h2>
                    </div>

                    <div class="col-md-4 d-flex justify-content-center justify-content-md-end gap-2">
                        <button type="button" class="insights-nav-btn" id="insightsPrev" aria-label="Artigo anterior">
                            &lsaquo;
                        </button>
                        <button type="button" class="insights-nav-btn" id="insightsNext" aria-label="Próximo artigo">
                            &rsaquo;
                        </button>
                    </div>
                </div>

                <div class="insights-carousel-track" id="insightsTrack">
                    <?php foreach ($lista_insights as $insight):
                        $ts_insight = strtotime($insight['data_publicacao']);
                        $dia_insight = date('d', $ts_insight);
                        $num_mes = date('m', $ts_insight);
                        $mes_insight = isset($meses_pt[$num_mes]) ? $meses_pt[$num_mes] : date('M', $ts_insight);

                        $categoria_insight = $insight['categoria'];
                        if (strcasecmp(trim($categoria_insight), 'Analise de Mercado') === 0) {
                            $categoria_insight = 'Análise de Mercado';
                        }
                    ?>
                        <article class="insights-carousel-item d-flex">
                            <div class="card border-0 shadow-sm overflow-hidden w-100 d-flex flex-column insights-card bg-white">
                                <div class="position-relative" style="height: 190px; background-color: #001C3E;">
                                    <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-1.2.1&auto=format&fit=crop&w=900&q=80"
                                         class="w-100 h-100"
                                         alt="<?php echo htmlspecialchars($insight['titulo_popular'], ENT_QUOTES, 'UTF-8'); ?>"
                                         style="object-fit: cover; opacity: 0.72;">
                                    <div class="position-absolute top-0 start-0 m-3">
                                        <div class="bg-white px-3 py-1 rounded shadow-sm text-center" style="border-bottom: 3px solid #B79538;">
                                            <span class="d-block fw-bold fs-5" style="line-height: 1.05; color: #001C3E;">
                                                <?php echo $dia_insight; ?>
                                            </span>
                                            <span class="text-uppercase fw-bold text-muted" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                                                <?php echo $mes_insight; ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-body p-4 d-flex flex-column flex-grow-1">
                                    <div class="d-flex align-items-center mb-3">
                                        <span style="width: 28px; height: 2px; background-color: #B79538;"></span>
                                        <span class="ms-2 text-uppercase fw-bold" style="font-size: 0.72rem; letter-spacing: 1.5px; color: #B79538;">
                                            <?php echo htmlspecialchars($categoria_insight, ENT_QUOTES, 'UTF-8'); ?>
                                        </span>
                                    </div>

                                    <h3 class="h5 fw-bold mb-3" style="line-height: 1.35;">
                                        <a href="?artigo=<?php echo rawurlencode($insight['slug']); ?>"
                                           class="text-decoration-none hover-gold"
                                           style="color: #001C3E;"
                                           aria-label="Ler artigo completo: <?php echo htmlspecialchars($insight['titulo_popular'], ENT_QUOTES, 'UTF-8'); ?>">
                                            <?php echo htmlspecialchars($insight['titulo_popular'], ENT_QUOTES, 'UTF-8'); ?>
                                        </a>
                                    </h3>

                                    <p class="text-secondary small mb-4 insights-card-excerpt" style="line-height: 1.6;">
                                        <?php echo htmlspecialchars((string) $insight['titulo_tecnico'], ENT_QUOTES, 'UTF-8'); ?>
                                    </p>

                                    <div class="mt-auto">
                                        <a href="?artigo=<?php echo rawurlencode($insight['slug']); ?>"
                                           class="btn btn-sm rounded-pill px-4 py-2 fw-semibold text-white shadow-sm"
                                           style="background-color: #001C3E; border: none;">
                                            Ler Artigo Completo
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

            </div>
        </section>
    <?php endif; ?>
        <section class="py-5" id="desafios" style="background-color: #f8f9fa;">
            <div class="container py-4">
                    
                <div class="row align-items-center">
                            
                    <div class="col-lg-5 mb-5 mb-lg-0">
                        <div class="ps-4 border-start border-4" style="border-color: #B79538 !important;">
                            <h5 class="fw-bold text-uppercase mb-3" style="color: #B79538; letter-spacing: 2px;">
                                Cenário Atual
                            </h5>
                            <h2 class="display-5 fw-bold mb-4" style="color: #001C3E;">
                                O desafio de escalar<br>com organização.
                            </h2>
                            <p class="lead text-secondary mb-4">
                                O crescimento traz complexidade. Em determinado momento, as ferramentas que trouxeram sua empresa até aqui deixam de ser suficientes para o próximo nível.
                            </p>
                            <p class="text-muted">
                                Nossa missão é implementar a estrutura necessária para que você continue crescendo sem perder o controle da operação.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-6 offset-lg-1">
                        
                        <div class="d-flex mb-4 p-4 bg-white rounded shadow-sm border border-light k-list-item">
                            <div class="flex-shrink-0 me-4">
                                <div class="icon-box rounded-circle d-flex align-items-center justify-content-center" 
                                    style="width: 60px; height: 60px;">
                                    <i class="bi bi-diagram-3-fill fs-3"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1"> <h5 class="fw-bold mb-2" style="color: #001C3E;">Ecossistema Conectado</h5>
                                <p class="mb-0 text-muted small">
                                    Seu ERP cuida do fiscal; nós cuidamos do crescimento. Criamos controles simples de vendas, orçamentos e OS que funcionam lado a lado com o seu emissor fiscal, sem duplicidade.
                                </p>
                            </div>
                        </div>

                        <div class="d-flex mb-4 p-4 bg-white rounded shadow-sm border border-light k-list-item">
                            <div class="flex-shrink-0 me-4">
                                <div class="icon-box rounded-circle d-flex align-items-center justify-content-center" 
                                    style="width: 60px; height: 60px;">
                                    <i class="bi bi-people-fill fs-3"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="fw-bold mb-2" style="color: #001C3E;">Retenção do Histórico Comercial</h5>
                                <p class="mb-0 text-muted small">
                                    Transformamos negociações soltas em planilhas, cadernos ou celulares individuais em um histórico organizado da empresa. Orçamentos e clientes ficam seguros e acessíveis.
                                </p>
                            </div>
                        </div>

                        <div class="d-flex p-4 bg-white rounded shadow-sm border border-light k-list-item">
                            <div class="flex-shrink-0 me-4">
                                <div class="icon-box rounded-circle d-flex align-items-center justify-content-center" 
                                    style="width: 60px; height: 60px;">
                                    <i class="bi bi-clock-history fs-3"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="fw-bold mb-2" style="color: #001C3E;">Mais Tempo para a Gestão</h5>
                                <p class="mb-0 text-muted small">
                                    Entregamos fluxos claros e diretos ao ponto para dar autonomia à sua equipe e liberar o dono da empresa do improviso operacional diário.
                                </p>
                            </div>
                        </div>

                    </div> 
                </div>
            </div>
        </section>

        <section class="py-5" id="sobre" style="background-color: #001C3E; color: #ffffff;">
            <div class="container py-5">
                
                <div class="row justify-content-center text-center mb-5">
                    <div class="col-lg-8">
                        <h5 class="text-uppercase" style="color: #B79538; letter-spacing: 3px; font-weight: 600;">
                            Nossa Origem
                        </h5>
                        <h2 class="display-4 fw-bold mt-3 mb-4">
                            Segurança de Dados com<br>
                            <span style="border-bottom: 3px solid #B79538;">Inteligência de Vendas.</span>
                        </h2>
                        <p class="lead" style="color: #e0e0e0; font-weight: 300;">
                            Mais de 40 anos de experiência em TI e desenvolvimento de software — do DOS/Delphi à web moderna em PHP/MySQL.
                        </p>
                    </div>
                </div>

                <div class="row g-4 justify-content-center align-items-stretch">
                    
                    <div class="col-md-5">
                        <div class="p-4 h-100 border rounded-3 shadow-sm" 
                            style="border-color: rgba(183, 149, 56, 0.2) !important; background: rgba(255, 255, 255, 0.03);">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-shield-lock-fill fs-3 me-3" style="color: #B79538;"></i>
                                <h4 class="fw-bold mb-0">Talk Consulting</h4>
                            </div>
                            <p class="small text-white-50 mb-3">Estabilidade e Segurança</p>
                            <p class="fw-light">
                                Herança sólida em segurança de dados e estabilidade de sistemas. CNPJ e faturamento operados pela Talk Consulting, garantindo confiança e continuidade para sua empresa.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-auto d-none d-md-flex align-items-center justify-content-center">
                        <i class="bi bi-plus-lg fs-2" style="color: #B79538; opacity: 0.5;"></i>
                    </div>

                    <div class="col-md-5">
                        <div class="p-4 h-100 border rounded-3 shadow" 
                            style="border-color: #B79538 !important; background: linear-gradient(135deg, rgba(183, 149, 56, 0.1) 0%, rgba(0, 28, 62, 0.5) 100%);">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-graph-up-arrow fs-3 me-3" style="color: #B79538;"></i>
                                <h4 class="fw-bold mb-0 text-white">Kairós Ventures</h4>
                            </div>
                            <p class="small mb-3" style="color: #B79538;">Simplicidade e Resultado</p>
                            <p class="fw-light">
                                Transformamos experiência prática em programação em soluções enxutas para PMEs: microssistemas em PHP/MySQL, sites rápidos para o Google e Bitrix24 Essencial, direto ao ponto.
                            </p>
                        </div>
                    </div>

                </div>

                <div class="row mt-5 text-center">
                    <div class="col-12">
                        <p class="fst-italic mb-4" style="color: #B79538; font-family: serif;">
                            "A infraestrutura protege o que você já conquistou. A Kairós constrói o que você ainda vai alcançar."
                        </p>
                        
                        <a href="https://www.talkconsulting.com.br" target="_blank" 
                        class="btn btn-outline-light px-5 py-2 rounded-pill"
                        style="border-color: #B79538; color: #fff;"
                        onmouseover="this.style.backgroundColor='#B79538'; this.style.borderColor='#B79538';"
                        onmouseout="this.style.backgroundColor='transparent'; this.style.borderColor='#B79538';">
                            Conhecer a Base Técnica (Talk)
                        </a>
                    </div>
                </div>

            </div>
        </section>

        <section class="py-5" id="manifesto">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h2 class="fw-bold mb-3">Nossa Abordagem</h2>
                        <p class="text-muted">A Kairós Ventures entrega tecnologia simples, estável e acessível — sem projetos longos ou inchados que demoram meses para dar retorno.</p>
                        <p>Nascemos da solidez da <strong>Talk Consulting</strong> e de mais de <strong>40 anos de experiência prática em programação</strong> (do DOS/Delphi à web moderna em PHP/MySQL).</p>
                        <ul class="list-unstyled">
                            <li><i class="bi bi-check-circle-fill text-primary"></i> Microssistemas Web sob Medida (PHP/MySQL)</li>
                            <li><i class="bi bi-check-circle-fill text-primary"></i> Sites Profissionais com SEO Local</li>
                            <li><i class="bi bi-check-circle-fill text-primary"></i> Bitrix24 Essencial (Parceiro Bronze)</li>
                        </ul>
                    </div>
                    <div class="col-md-6 text-center">
                        <div class="p-5 bg-light rounded border">
                            <h3><i class="bi bi-buildings display-1 text-secondary"></i></h3>
                            <p class="small text-muted">Estrutura Talk Consulting & Kairós</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-5 position-relative overflow-hidden diferenciais-bg" id="diferenciais">
                
                <div class="diferenciais-spotlight"></div>

                <div class="container py-4 position-relative z-1">
                    <div class="row align-items-center">
                        
                        <div class="col-lg-5 mb-5 mb-lg-0">
                            <div class="d-inline-block border border-secondary rounded-pill px-3 py-1 mb-3 glass-badge">
                                <small class="text-uppercase fw-bold text-white-50" style="letter-spacing: 2px;">Por que Kairós?</small>
                            </div>
                            
                            <h2 class="display-5 fw-bold mb-4">
                                Direto ao ponto.<br>
                                <span class="text-kairos-gold">Sistemas Feitos para Uso Real.</span>
                            </h2>
                            
                            <p class="lead text-white-50 mb-4">
                                Sem promessas exageradas nem implantações pesadas. Experiência real em desenvolvimento aplicada ao que resolve o dia a dia de pequenas e médias empresas.
                            </p>
                            
                            <div class="d-flex align-items-center text-white-50 mb-4">
                                <i class="bi bi-quote fs-1 me-3 text-kairos-gold opacity-50"></i>
                                <p class="mb-0 fst-italic small">
                                    "A tecnologia certa para uma PME não é a mais complexa — é a que a equipe realmente usa todos os dias."
                                </p>
                            </div>

                            <a href="https://kairosventures.bitrix24.com.br/~sN0I6" target="_blank"
                            class="btn btn-outline-light rounded-pill px-4 mt-2 btn-kairos-outline">
                                Agendar Diagnóstico Técnico
                            </a>
                        </div>

                        <div class="col-lg-6 offset-lg-1">
                            
                            <div class="diff-card p-4 rounded-3 mb-3 d-flex align-items-center">
                                <div class="icon-wrapper rounded-3 d-flex align-items-center justify-content-center me-4" 
                                    style="width: 60px; height: 60px; background: rgba(255,255,255,0.05); color: #B79538; transition: all 0.3s;">
                                    <i class="bi bi-code-square fs-3"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-1">40+ Anos de Experiência em TI</h5>
                                    <p class="small text-white-50 mb-0">
                                        Trajetória real de programação, do DOS e Delphi até sistemas web modernos em PHP/MySQL, sempre escolhendo o caminho mais simples e seguro.
                                    </p>
                                </div>
                            </div>

                            <div class="diff-card p-4 rounded-3 mb-3 d-flex align-items-center">
                                <div class="icon-wrapper rounded-3 d-flex align-items-center justify-content-center me-4" 
                                    style="width: 60px; height: 60px; background: rgba(255,255,255,0.05); color: #B79538; transition: all 0.3s;">
                                    <i class="bi bi-shield-lock-fill fs-3"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-1">Solidez Talk Consulting</h5>
                                    <p class="small text-white-50 mb-0">
                                        Herança da <strong>Talk Consulting</strong> em segurança de dados, CNPJ e faturamento estruturado — estabilidade de ponta para o seu negócio.
                                    </p>
                                </div>
                            </div>

                            <div class="diff-card p-4 rounded-3 d-flex align-items-center">
                                <div class="icon-wrapper rounded-3 d-flex align-items-center justify-content-center me-4" 
                                    style="width: 60px; height: 60px; background: rgba(255,255,255,0.05); color: #B79538; transition: all 0.3s;">
                                    <i class="bi bi-person-badge-fill fs-3"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-1">Atendimento Direto com o Especialista</h5>
                                    <p class="small text-white-50 mb-0">
                                        Você fala diretamente com quem entende e constrói sua solução — sem estagiários, sem robôs e com foco em retorno rápido.
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
        </section>  
            
        <section class="py-5 bg-light" id="solucoes">
            <div class="container">
                
                <div class="text-center mb-5">
                    <h2 class="fw-bold mb-2">Soluções para sua Empresa</h2>
                    <p class="text-muted">Projetos simples, acessíveis e de entrega rápida para pequenas e médias empresas.</p>
                </div>
                
                <div class="row g-4">
                    
                    <div class="col-md-4">
                        <div class="card card-servico h-100 p-3 shadow-sm border-0">
                            <div class="card-body text-center d-flex flex-column">
                                <i class="bi bi-window-stack display-4 text-primary mb-3"></i>
                                <h4 class="card-title fw-bold">Microssistemas Web sob Medida (PHP/MySQL)</h4>
                                <p class="card-text flex-grow-1 text-muted">
                                    Controle interno simples de vendas, pedidos, orçamentos, ordens de serviço (OS) e caixa gerencial para tirar sua empresa da planilha e do caderninho. Sem módulo fiscal acoplado: leve, direto ao ponto e sob medida para o seu fluxo.
                                </p>
                                
                                <a href="https://wa.me/5511912885989?text=Olá,%20quero%20agendar%20um%20Diagnóstico%20Técnico%20para%20Microssistema%20sob%20Medida" 
                                class="btn btn-outline-primary mt-3 rounded-pill fw-bold">
                                Agendar Diagnóstico Técnico
                                </a>

                                <a href="gestao.php" class="small fw-semibold text-decoration-none mt-2" style="color: #001C3E;">
                                    Conhecer o Sistema de Gestão &rarr;
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card card-servico h-100 p-3 border border-2 border-primary shadow">
                            <div class="card-body text-center d-flex flex-column">
                                <div class="badge bg-primary mb-3 mx-auto px-3 py-2 rounded-pill">Presença no Google</div>
                                
                                <i class="bi bi-globe display-4 text-primary mb-3"></i>
                                <h4 class="card-title fw-bold">Sites Profissionais & SEO Local</h4>
                                <p class="card-text flex-grow-1 text-muted">
                                    Sites rápidos, claros e otimizados para aparecer no Google e no Bing na sua região, transformando buscas locais em conversas reais no WhatsApp e pedidos de orçamento.
                                </p>
                                
                                <a href="https://wa.me/5511912885989?text=Olá,%20quero%20agendar%20um%20Diagnóstico%20Técnico%20para%20Site%20Profissional%20e%20SEO%20Local" 
                                class="btn btn-primary mt-3 rounded-pill fw-bold py-2">
                                Agendar Diagnóstico Técnico
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card card-servico h-100 p-3 shadow-sm border-0">
                            <div class="card-body text-center d-flex flex-column">
                                <i class="bi bi-people-fill display-4 text-primary mb-3"></i>
                                <h4 class="card-title fw-bold">Bitrix24 Essencial (Parceiro Bronze)</h4>
                                <p class="card-text flex-grow-1 text-muted">
                                    Implantação enxuta do CRM de vendas e gestão de tarefas para equipes que precisam se organizar sem projetos complexos. Planos em Reais (BRL) com nota fiscal brasileira.
                                </p>
                                
                                <a href="https://www.bitrix24.com.br/create.php?p=25860059" target="_blank" rel="noindex nofollow"
                                class="btn btn-outline-primary mt-3 rounded-pill fw-bold">
                                Testar Bitrix24 Grátis
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <section class="py-5 text-center position-relative" id="ultimato"
                    style="background: linear-gradient(180deg, #001C3E 0%, #002a5c 100%); border-y: 1px solid rgba(183, 149, 56, 0.3);">
                
                <div class="position-absolute top-0 start-50 translate-middle-x" 
                    style="width: 60%; height: 100%; background: radial-gradient(ellipse at top, rgba(183, 149, 56, 0.15) 0%, transparent 70%); pointer-events: none;"></div>

                <div class="container position-relative z-1 py-4">
                    <div class="row justify-content-center">
                        <div class="col-lg-9">
                            
                            <div class="d-inline-block mb-3">
                                <i class="bi bi-hourglass-split fs-1" style="color: #B79538;"></i>
                            </div>

                            <h2 class="display-5 fw-bold mb-4 text-white">
                                Chega de perder tempo com<br>
                                <span style="color: #B79538; border-bottom: 2px solid #B79538;">planilhas e improviso.</span>
                            </h2>
                            
                            <p class="lead mb-5 text-white-50" style="font-weight: 300;">
                                Sua empresa não precisa de um projeto gigante para se organizar.<br>
                                Escolha a solução mais simples para começar hoje.
                            </p>
                            
                            <div class="d-grid gap-3 d-sm-flex justify-content-sm-center align-items-center">
                                
                                <a href="https://kairosventures.bitrix24.com.br/~sN0I6" target="_blank" 
                                class="btn btn-lg px-5 py-3 fw-bold shadow-lg rounded-pill"
                                style="background-color: #B79538; color: #ffffff; border: none; letter-spacing: 0.5px;"
                                onmouseover="this.style.backgroundColor='#d4ac40'; this.style.transform='translateY(-2px)';"
                                onmouseout="this.style.backgroundColor='#B79538'; this.style.transform='translateY(0)';">
                                    <i class="bi bi-calendar-check-fill me-2"></i> Agendar Diagnóstico Técnico
                                </a>
                                
                                <a href="https://www.bitrix24.com.br/create.php?p=25860059" target="_blank" rel="noindex nofollow"
                                class="btn btn-outline-light btn-lg px-4 py-3 rounded-pill"
                                style="border-color: rgba(255,255,255,0.3);">
                                    <i class="bi bi-play-circle me-2"></i> Testar Bitrix24 Grátis
                                </a>
                            </div>
                            
                            <div class="mt-5 pt-4 border-top border-secondary border-opacity-25 d-inline-block px-5">
                                <p class="small text-white-50 mb-0">
                                    <i class="bi bi-lock-fill me-1" style="color: #B79538;"></i> 
                                    Seus dados estão protegidos sob governança da Talk Consulting.
                                </p>
                            </div>

                        </div>
                    </div>
                </div>
        </section>

        <section class="py-5 bg-white" id="faq">
            <div class="container">
                <h2 class="text-center fw-bold mb-5">Perguntas Frequentes</h2>
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="accordion" id="accordionFAQ">
                            
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                        <strong>Posso usar um sistema de vendas e OS sem emissão de nota fiscal?</strong>
                                    </button>
                                </h2>
                                <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#accordionFAQ">
                                    <div class="accordion-body">
                                        Sim. O controle interno de vendas, orçamentos, pedidos, OS e caixa gerencial é 100% válido para gestão da empresa. A emissão fiscal (NF-e/NFC-e/boletos) permanece no seu emissor gratuito ou com seu contador — mantendo o sistema leve e acessível. Caso no futuro sua empresa queira integrar emissão fiscal via API (como Focus NFe ou PlugNotas), isso pode ser acoplado sob demanda.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                        <strong>Qual a diferença entre um Microssistema sob Medida e o Bitrix24 Essencial?</strong>
                                    </button>
                                </h2>
                                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                                    <div class="accordion-body">
                                        O microssistema é feito para um controle interno específico (como OS, orçamentos, pedidos e caixa simples) no jeito exato que sua empresa trabalha. Já o Bitrix24 Essencial é a plataforma completa de CRM, funil de vendas e tarefas, implantada por nós de forma enxuta.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                        <strong>O Bitrix24 Essencial serve para equipes pequenas?</strong>
                                    </button>
                                </h2>
                                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                                    <div class="accordion-body">
                                        Sim. Ele é modular e atende desde pequenas equipes de 3 pessoas até operações maiores, mantendo a configuração enxuta no que realmente gera resultado no dia a dia.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                        <strong>Preciso pagar a licença do Bitrix24 em dólar?</strong>
                                    </button>
                                </h2>
                                <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                                    <div class="accordion-body">
                                        Não. Como Parceiro Oficial Bronze, a Kairós Ventures facilita planos em Reais (BRL) com nota fiscal brasileira, garantindo previsibilidade no caixa.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                        <strong>Como funciona o Diagnóstico Técnico?</strong>
                                    </button>
                                </h2>
                                <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                                    <div class="accordion-body">
                                        É uma conversa objetiva para entender seu processo atual (planilhas, cadernos, site ou CRM) e indicar a solução mais simples e rápida — seja um microssistema sob medida, um novo site com SEO local ou o Bitrix24 Essencial.
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>    

<?php endif; ?>
<?php include 'includes/footer.php'; ?>        
