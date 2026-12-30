<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo (stripos($titulo_pagina, 'Kairós Ventures') !== false) ? htmlspecialchars($titulo_pagina, ENT_QUOTES, 'UTF-8') : htmlspecialchars($titulo_pagina, ENT_QUOTES, 'UTF-8') . ' | Kairós Ventures'; ?></title>
        <meta name="description" content="<?php echo htmlspecialchars($descricao_pagina, ENT_QUOTES, 'UTF-8'); ?>">
        <link rel="canonical" href="<?php echo htmlspecialchars($canonical_url, ENT_QUOTES, 'UTF-8'); ?>">

        <meta name="keywords" content="
            São José do Rio Pardo, São João da Boa Vista, Mogi Guaçu, Poços de Caldas,
            Sistemas Web sob Medida, PHP MySQL, Controle de Vendas, Ordem de Serviço, OS,
            Sites Profissionais, SEO Local, Google, Bing, Parceiro Bitrix24, Bitrix24 Essencial,
            CRM para PMEs, Gestão de Tarefas, Organização Empresarial,
            Kairós Ventures, Talk Consulting
        ">
        <meta name="google-site-verification" content="6M_4yo_bAvdkOhqNZBV8IOTBl_BvTTd4Y66TvPkHiEA" />
        <meta name="msvalidate.01" content="9D3EF146BFE240E6AEA9ABA2BF7D8A59" />
        <meta name="author" content="Kairós Ventures & Talk Consulting">
        <meta name="robots" content="index, follow">

        <meta property="og:title" content="Kairós Ventures | Sistemas Web sob Medida, Sites e Bitrix24 Essencial">
        <meta property="og:description" content="<?php echo htmlspecialchars($descricao_pagina, ENT_QUOTES, 'UTF-8'); ?>">
        <meta property="og:image" content="https://kairosventures.com.br/logotipo/android-chrome-512x512.png">
        <meta property="og:url" content="<?php echo htmlspecialchars($canonical_url, ENT_QUOTES, 'UTF-8'); ?>">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
        
        
        <link rel="icon" href="/logotipo/favicon.ico" sizes="any">
        <link rel="apple-touch-icon" href="/logotipo/apple-touch-icon.png">
        <link rel="stylesheet" href="style.css">
        <script type="application/ld+json">
        {
        "@context": "https://schema.org",
        "@type": "Service",
        "serviceType": "Microssistemas Web sob Medida, Sites Profissionais e Bitrix24 Essencial",
        "provider": {
            "@type": "LocalBusiness",
            "name": "Kairós Ventures",
            "address": {
            "@type": "PostalAddress",
            "addressLocality": "São José do Rio Pardo",
            "addressRegion": "SP",
            "addressCountry": "BR"
            }
        },
        "areaServed": [
            "São José do Rio Pardo",
            "São João da Boa Vista",
            "Mogi Guaçu",
            "Poços de Caldas",
            "Brasil"
        ],
        "hasOfferCatalog": {
            "@type": "OfferCatalog",
            "name": "Soluções para PMEs",
            "itemListElement": [
                {
                    "@type": "Offer",
                    "itemOffered": {
                        "@type": "Service",
                        "name": "Microssistemas Web sob Medida (PHP/MySQL)"
                    }
                },
                {
                    "@type": "Offer",
                    "itemOffered": {
                        "@type": "Service",
                        "name": "Sites Profissionais & SEO Local"
                    }
                },
                {
                    "@type": "Offer",
                    "itemOffered": {
                        "@type": "Service",
                        "name": "Bitrix24 Essencial (Parceiro Oficial Bronze)"
                    }
                }
            ]
        },
        "description": "Mais de 40 anos de experiência em TI. Desenvolvimento de microssistemas web sob medida em PHP/MySQL (vendas, orçamentos e OS), sites profissionais com SEO local e implantação enxuta de Bitrix24 Essencial para pequenas e médias empresas."
        }
        </script>    
    </head>
    <body>

        <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow-sm" style="background-color: rgba(0, 28, 62, 0.95) !important;">
            <div class="container">
                
                <a class="navbar-brand fw-bold d-flex align-items-center" href="#home">
                    <img src="logotipo/logo.png" alt="Logo Kairós Ventures - Consultoria Bitrix24" height="40" class="me-2">
                </a>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Alternar navegação">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
                        
                        <li class="nav-item">
                            <a class="nav-link active text-nowrap" href="#home">Início</a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link text-nowrap" href="#solucoes">Soluções</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link text-nowrap" href="#sobre">Sobre</a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link text-nowrap" href="#insights">Insights</a>
                        </li>
                        
                        <li class="nav-item me-3">
                            <a class="nav-link text-nowrap" href="#faq">FAQ</a>
                        </li>
                        
                        <li class="nav-item mt-3 mt-lg-0 flex-shrink-0">
                            <a href="https://www.bitrix24.com.br/create.php?p=25860059" 
                            target="_blank" 
                            rel="noindex nofollow"
                            class="btn-nav-cta text-decoration-none text-nowrap flex-shrink-0">
                                <i class="bi bi-lightning-charge-fill"></i>
                                <span>Crie sua conta grátis</span>
                            </a>
                        </li>
                        
                    </ul>
                </div>
            </div>
        </nav>