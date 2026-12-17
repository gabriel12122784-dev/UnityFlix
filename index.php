<?php
// Ficheiro: index.php (PÚBLICO, na raiz)
// Responsável por: Interface de Streaming UnityFlix e Roteamento para Pagamento

include 'db_config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$view = $_GET['view'] ?? 'main';
$show_main_content = ($view === 'main');
$show_pay_content = ($view === 'pay');

// Verifica se o usuário tem assinatura ativa na sessão
$assinatura_ativa = !empty($_SESSION['assinatura_ativa']);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $show_pay_content ? 'Assinatura UnityFlix' : 'UnityFlix — Streaming'; ?></title>
    <style>
        :root {
            --bg-dark: #0a0a0a;
            --bg-card: #161616;
            --accent: #e50914;
            --accent-hover: #ff1e29;
            --text-main: #ffffff;
            --text-muted: #b3b3b3;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-main);
            overflow-x: hidden;
        }

        /* --- NAVBAR --- */
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            padding: 18px 4%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            z-index: 1000;
            background: linear-gradient(to bottom, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0) 100%);
            transition: background 0.3s ease;
        }

        .navbar.scrolled {
            background: #0a0a0a;
            border-bottom: 1px solid #222;
        }

        .logo {
            font-size: 26px;
            font-weight: 900;
            color: var(--accent);
            letter-spacing: 1px;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .nav-links a {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 14px;
            transition: color 0.2s;
        }

        .nav-links a:hover {
            color: var(--text-main);
        }

        .btn-assinar {
            background-color: var(--accent);
            color: #fff !important;
            padding: 8px 18px;
            border-radius: 4px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: transform 0.2s, background-color 0.2s, box-shadow 0.2s;
        }

        .btn-assinar:hover {
            background-color: var(--accent-hover);
            transform: scale(1.05);
            box-shadow: 0 0 15px rgba(229, 9, 20, 0.5);
        }

        /* --- BANNER PRINCIPAL (HERO) --- */
        .hero {
            position: relative;
            height: 78vh;
            min-height: 480px;
            background: linear-gradient(to right, rgba(10,10,10,0.95) 20%, rgba(10,10,10,0.3) 70%),
                        linear-gradient(to top, rgba(10,10,10,1) 0%, rgba(10,10,10,0) 40%),
                        url('https://images.unsplash.com/photo-1536440136628-849c177e76a1?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
            display: flex;
            align-items: center;
            padding: 0 4%;
        }

        .hero-content {
            max-width: 560px;
            margin-top: 40px;
        }

        .hero-badge {
            display: inline-block;
            background: rgba(229, 9, 20, 0.2);
            color: #ff4d57;
            border: 1px solid rgba(229, 9, 20, 0.4);
            font-size: 12px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 4px;
            margin-bottom: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .hero-title {
            font-size: 48px;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 16px;
        }

        .hero-desc {
            font-size: 16px;
            color: var(--text-muted);
            line-height: 1.5;
            margin-bottom: 26px;
        }

        .hero-buttons {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .btn-play, .btn-list {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 26px;
            font-size: 16px;
            font-weight: 700;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            transition: transform 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-play {
            background-color: #ffffff;
            color: #000000;
        }

        .btn-play:hover {
            background-color: #e6e6e6;
            transform: scale(1.06);
        }

        .btn-list {
            background-color: rgba(109, 109, 110, 0.55);
            color: #ffffff;
            backdrop-filter: blur(6px);
        }

        .btn-list:hover {
            background-color: rgba(109, 109, 110, 0.8);
            transform: scale(1.06);
        }

        /* --- CATÁLOGO / CARROSSEL --- */
        .catalog-section {
            padding: 20px 4% 50px;
            position: relative;
            z-index: 2;
        }

        .row-title {
            font-size: 20px;
            font-weight: 700;
            margin: 28px 0 14px;
        }

        .carousel {
            display: flex;
            gap: 14px;
            overflow-x: auto;
            padding-bottom: 14px;
            scrollbar-width: none;
        }

        .carousel::-webkit-scrollbar {
            display: none;
        }

        .card {
            min-width: 220px;
            height: 130px;
            border-radius: 6px;
            background-color: var(--bg-card);
            background-size: cover;
            background-position: center;
            position: relative;
            cursor: pointer;
            overflow: hidden;
            transition: transform 0.28s ease, box-shadow 0.28s ease;
            flex-shrink: 0;
            border: 1px solid #222;
        }

        .card:hover {
            transform: scale(1.08);
            z-index: 10;
            box-shadow: 0 10px 25px rgba(0,0,0,0.8);
            border-color: var(--accent);
        }

        .card-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.9) 10%, rgba(0,0,0,0) 70%);
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            padding: 12px;
        }

        .card-title {
            font-size: 14px;
            font-weight: 600;
        }

        .card-lock {
            font-size: 11px;
            background: rgba(229, 9, 20, 0.9);
            padding: 2px 6px;
            border-radius: 3px;
            font-weight: 700;
        }

        /* --- MODAL DE ASSINATURA (PAYWALL) --- */
        .modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.85);
            z-index: 3000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-backdrop.open {
            display: flex;
        }

        .modal-box {
            background: #141414;
            border: 1px solid #333;
            border-radius: 10px;
            max-width: 420px;
            width: 100%;
            padding: 28px;
            text-align: center;
            box-shadow: 0 20px 50px rgba(0,0,0,0.9);
        }

        .modal-box h2 {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .modal-box p {
            color: var(--text-muted);
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 22px;
        }

        .modal-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .modal-close {
            background: transparent;
            color: var(--text-muted);
            border: 1px solid #333;
            padding: 10px;
            border-radius: 6px;
            cursor: pointer;
        }

        /* --- RESPONSIVO (CELULAR) --- */
        @media (max-width: 600px) {
            .hero-title { font-size: 32px; }
            .nav-links a:not(.btn-assinar) { display: none; }
            .card { min-width: 170px; height: 105px; }
        }
    </style>
</head>
<body>

<?php if ($show_main_content): ?>
    <header class="navbar" id="navbar">
        <a href="index.php" class="logo">UNITYFLIX</a>
        <nav class="nav-links">
            <a href="#em-alta">Em Alta</a>
            <a href="#lancamentos">Lançamentos</a>
            <a href="index.php?view=pay" class="btn-assinar">
                <?php echo $assinatura_ativa ? 'Minha Conta' : 'Assinar Agora'; ?>
            </a>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-content">
            <span class="hero-badge">Exclusivo UnityFlix</span>
            <h1 class="hero-title">Conteúdo Sem Limites</h1>
            <p class="hero-desc">
                Assista a séries, filmes e conteúdos exclusivos em alta definição onde e quando quiser. Assine agora e libere seu acesso imediato.
            </p>
            <div class="hero-buttons">
                <button class="btn-play" onclick="tentarAssistir('Destaque UnityFlix')">▶ Assistir</button>
                <button class="btn-list" onclick="this.textContent = this.textContent.includes('Salvo') ? '+ Minha Lista' : '✓ Salvo na Lista'">+ Minha Lista</button>
            </div>
        </div>
    </section>

    <main class="catalog-section">
        <h2 class="row-title" id="em-alta">Em Alta Agora</h2>
        <div class="carousel">
            <div class="card" style="background-image:url('https://images.unsplash.com/photo-1517604931442-7e0c8ed2963c?auto=format&fit=crop&w=600&q=80')" onclick="tentarAssistir('Noite de Estreia')">
                <div class="card-overlay">
                    <span class="card-title">Noite de Estreia</span>
                    <?php if (!$assinatura_ativa): ?><span class="card-lock">PRO</span><?php endif; ?>
                </div>
            </div>
            <div class="card" style="background-image:url('https://images.unsplash.com/photo-1485846234645-a62644f84728?auto=format&fit=crop&w=600&q=80')" onclick="tentarAssistir('Código Sombrio')">
                <div class="card-overlay">
                    <span class="card-title">Código Sombrio</span>
                    <?php if (!$assinatura_ativa): ?><span class="card-lock">PRO</span><?php endif; ?>
                </div>
            </div>
            <div class="card" style="background-image:url('https://images.unsplash.com/photo-1478720568477-152d9b164e26?auto=format&fit=crop&w=600&q=80')" onclick="tentarAssistir('Além do Horizonte')">
                <div class="card-overlay">
                    <span class="card-title">Além do Horizonte</span>
                    <?php if (!$assinatura_ativa): ?><span class="card-lock">PRO</span><?php endif; ?>
                </div>
            </div>
            <div class="card" style="background-image:url('https://images.unsplash.com/photo-1440404653325-ab127d49abc1?auto=format&fit=crop&w=600&q=80')" onclick="tentarAssistir('Zona Zero')">
                <div class="card-overlay">
                    <span class="card-title">Zona Zero</span>
                    <?php if (!$assinatura_ativa): ?><span class="card-lock">PRO</span><?php endif; ?>
                </div>
            </div>
        </div>

        <h2 class="row-title" id="lancamentos">Lançamentos da Semana</h2>
        <div class="carousel">
            <div class="card" style="background-image:url('https://images.unsplash.com/photo-1518676590629-3dcbd9c5a5c9?auto=format&fit=crop&w=600&q=80')" onclick="tentarAssistir('Operação Noturna')">
                <div class="card-overlay">
                    <span class="card-title">Operação Noturna</span>
                    <?php if (!$assinatura_ativa): ?><span class="card-lock">PRO</span><?php endif; ?>
                </div>
            </div>
            <div class="card" style="background-image:url('https://images.unsplash.com/photo-1505686994434-e3cc5abf1330?auto=format&fit=crop&w=600&q=80')" onclick="tentarAssistir('Sem Rastros')">
                <div class="card-overlay">
                    <span class="card-title">Sem Rastros</span>
                    <?php if (!$assinatura_ativa): ?><span class="card-lock">PRO</span><?php endif; ?>
                </div>
            </div>
            <div class="card" style="background-image:url('https://images.unsplash.com/photo-1542204165-65bf26472b9b?auto=format&fit=crop&w=600&q=80')" onclick="tentarAssistir('Último Ato')">
                <div class="card-overlay">
                    <span class="card-title">Último Ato</span>
                    <?php if (!$assinatura_ativa): ?><span class="card-lock">PRO</span><?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <!-- MODAL DE BLOQUEIO PARA NÃO ASSINANTES -->
    <div class="modal-backdrop" id="paywallModal">
        <div class="modal-box">
            <h2>Acesso Exclusivo</h2>
            <p id="modalText">Para assistir a este conteúdo, ative sua assinatura do UnityFlix.</p>
            <div class="modal-actions">
                <a href="index.php?view=pay" class="btn-assinar" style="padding:12px;">Assinar Agora e Liberar</a>
                <button class="modal-close" onclick="fecharModal()">Continuar navegando</button>
            </div>
        </div>
    </div>

    <script>
        const assinaturaAtiva = <?php echo $assinatura_ativa ? 'true' : 'false'; ?>;
        const navbar = document.getElementById('navbar');
        const modal = document.getElementById('paywallModal');
        const modalText = document.getElementById('modalText');

        window.addEventListener('scroll', () => {
            if (window.scrollY > 40) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        function tentarAssistir(titulo) {
            if (assinaturaAtiva) {
                alert('Iniciando player: ' + titulo);
                // No próximo passo vamos redirecionar para player.php
            } else {
                modalText.textContent = 'Para assistir a "' + titulo + '", ative sua assinatura do UnityFlix.';
                modal.classList.add('open');
            }
        }

        function fecharModal() {
            modal.classList.remove('open');
        }
    </script>

<?php elseif ($show_pay_content): ?>
    <?php include 'pay.php'; ?>
<?php endif; ?>

</body>
</html>
