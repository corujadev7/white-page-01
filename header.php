<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - Connect & Cia Telefonia' : 'Connect & Cia Telefonia - Manutenção Especializada'; ?></title>
    <meta name="description" content="<?php echo isset($metaDescription) ? $metaDescription : 'A Connect & Cia é referência em manutenção de equipamentos de telefonia e comunicação no Espírito Santo. Atendimento técnico especializado para empresas.'; ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <div class="header-content">
                <a href="/" class="logo" aria-label="Connect & Cia Telefonia - Página inicial">
                    <span class="logo-icon">📞</span>
                    <span class="logo-text">Connect<span class="text-accent">&</span>Cia</span>
                </a>
                <nav class="main-nav" aria-label="Navegação principal">
                    <ul>
                        <li><a href="/">Home</a></li>
                        <li><a href="/sobre.php">Quem Somos</a></li>
                        <li><a href="/faq.php">FAQ</a></li>
                        <li><a href="/contato.php">Contato</a></li>
                    </ul>
                </nav>
                <button class="mobile-menu-toggle" aria-label="Abrir menu" onclick="document.querySelector('.main-nav').classList.toggle('active')">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </div>
    </header>
    <main>