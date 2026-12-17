<?php
// Ficheiro: index.php (PÚBLICO, na raiz)
// Responsável por: Catálogo de Streaming UnityFlix, Busca na API, Botões Dinâmicos e Paywall

include 'db_config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$view = $_GET['view'] ?? 'main';
$show_main_content = ($view === 'main');
$show_pay_content = ($view === 'pay');

$assinatura_ativa = !empty($_SESSION['assinatura_ativa']);

$catalogos = [
    'em-alta' => [
        'titulo' => 'Em Alta na UnityFlix',
        'itens' => [
            ['nome' => 'Vingadores: Ultimato', 'tipo' => 'Filme', 'ano' => '2019', 'img' => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=700&q=80'],
            ['nome' => 'Vingadores: Guerra Infinita', 'tipo' => 'Filme', 'ano' => '2018', 'img' => 'https://images.unsplash.com/photo-1534447677768-be436bb09401?auto=format&fit=crop&w=700&q=80'],
            ['nome' => 'Doomsday', 'tipo' => 'Filme', 'ano' => '2026', 'img' => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=700&q=80'],
            ['nome' => 'Reacher (Rauls)', 'tipo' => 'Série', 'ano' => '2025', 'img' => 'https://images.unsplash.com/photo-1509347528160-9a9e33742cdb?auto=format&fit=crop&w=700&q=80'],
            ['nome' => 'Stranger Things', 'tipo' => 'Série', 'ano' => '2025', 'img' => 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?auto=format&fit=crop&w=700&q=80'],
            ['nome' => 'The Witcher', 'tipo' => 'Série', 'ano' => '2024', 'img' => 'https://images.unsplash.com/photo-1514539079130-25950c84af65?auto=format&fit=crop&w=700&q=80'],
            ['nome' => 'Duna: Parte 2', 'tipo' => 'Filme', 'ano' => '2024', 'img' => 'https://images.unsplash.com/photo-1446776811953-b23d57bd21aa?auto=format&fit=crop&w=700&q=80'],
            ['nome' => 'Batman: Cavaleiro das Trevas', 'tipo' => 'Filme', 'ano' => '2023', 'img' => 'https://images.unsplash.com/photo-1478720568477-152d9b164e26?auto=format&fit=crop&w=700&q=80'],
            ['nome' => 'Breaking Bad', 'tipo' => 'Série', 'ano' => '2023', 'img' => 'https://images.unsplash.com/photo-1485846234645-a62644f84728?auto=format&fit=crop&w=700&q=80'],
            ['nome' => 'John Wick 4', 'tipo' => 'Filme', 'ano' => '2024', 'img' => 'https://images.unsplash.com/photo-1542204165-65bf26472b9b?auto=format&fit=crop&w=700&q=80'],
        ]
    ],
    'filmes-acao' => [
        'titulo' => 'Filmes de Ação & Adrenalina',
        'itens' => [
            ['nome' => 'Mad Max: Estrada da Fúria', 'tipo' => 'Filme', 'ano' => '2024', 'img' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=700&q=80'],
            ['nome' => 'Missão: Impossível', 'tipo' => 'Filme', 'ano' => '2025', 'img' => 'https://images.unsplash.com/photo-1517604931442-7e0c8ed2963c?auto=format&fit=crop&w=700&q=80'],
            ['nome' => 'Gladiador II', 'tipo' => 'Filme', 'ano' => '2024', 'img' => 'https://images.unsplash.com/photo-1440404653325-ab127d49abc1?auto=format&fit=crop&w=700&q=80'],
            ['nome' => 'Resgate 2', 'tipo' => 'Filme', 'ano' => '2024', 'img' => 'https://images.unsplash.com/photo-1518676590629-3dcbd9c5a5c9?auto=format&fit=crop&w=700&q=80'],
            ['nome' => 'Top Gun: Maverick', 'tipo' => 'Filme', 'ano' => '2023', 'img' => 'https://images.unsplash.com/photo-1474302770737-173ee21bab63?auto=format&fit=crop&w=700&q=80'],
            ['nome' => 'Velozes & Furiosos', 'tipo' => 'Filme', 'ano' => '2024', 'img' => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=700&q=80'],
        ]
    ],
    'series-famosas' => [
        'titulo' => 'Séries Mais Maratonadas',
        'itens' => [
            ['nome' => 'Peaky Blinders', 'tipo' => 'Série', 'ano' => '2024', 'img' => 'https://images.unsplash.com/photo-1505686994434-e3cc5abf1330?auto=format&fit=crop&w=700&q=80'],
            ['nome' => 'La Casa de Papel', 'tipo' => 'Série', 'ano' => '2023', 'img' => 'https://images.unsplash.com/photo-1524985069026-dd778a71c7b4?auto=format&fit=crop&w=700&q=80'],
            ['nome' => 'Round 6', 'tipo' => 'Série', 'ano' => '2025', 'img' => 'https://images.unsplash.com/photo-1598899134739-24c46f58b8c0?auto=format&fit=crop&w=700&q=80'],
            ['nome' => 'The Boys', 'tipo' => 'Série', 'ano' => '2025', 'img' => 'https://images.unsplash.com/photo-1535016120720-40c646be5580?auto=format&fit=crop&w=700&q=80'],
            ['nome' => 'Dark', 'tipo' => 'Série', 'ano' => '2023', 'img' => 'https://images.unsplash.com/photo-1507676184212-d03ab07a01bf?auto=format&fit=crop&w=700&q=80'],
            ['nome' => 'Vikings', 'tipo' => 'Série', 'ano' => '2023', 'img' => 'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?auto=format&fit=crop&w=700&q=80'],
        ]
    ],
    'ficcao-suspense' => [
        'titulo' => 'Ficção Científica & Suspense',
        'itens' => [
            ['nome' => 'Interestelar', 'tipo' => 'Filme', 'ano' => '2024', 'img' => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=700&q=80'],
            ['nome' => 'A Origem', 'tipo' => 'Filme', 'ano' => '2023', 'img' => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=700&q=80'],
            ['nome' => 'Blade Runner 2049', 'tipo' => 'Filme', 'ano' => '2024', 'img' => 'https://images.unsplash.com/photo-1534447677768-be436bb09401?auto=format&fit=crop&w=700&q=80'],
            ['nome' => 'Corra!', 'tipo' => 'Filme', 'ano' => '2023', 'img' => 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=700&q=80'],
            ['nome' => 'Matrix Resurrections', 'tipo' => 'Filme', 'ano' => '2024', 'img' => 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?auto=format&fit=crop&w=700&q=80'],
        ]
    ]
];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $show_pay_content ? 'Assinatura UnityFlix' : 'UnityFlix — Filmes e Séries'; ?></title>
    <style>
        :root {
            --bg-dark: #09090b;
            --bg-card: #151518;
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

        html {
            scroll-behavior: smooth;
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-main);
            overflow-x: hidden;
        }

        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            padding: 16px 4%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            z-index: 1000;
            background: linear-gradient(to bottom, rgba(0,0,0,0.9) 0%, rgba(0,0,0,0) 100%);
            transition: background 0.3s ease;
        }

        .navbar.scrolled {
            background: #09090b;
            border-bottom: 1px solid #222;
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 24px;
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
            gap: 16px;
            align-items: center;
        }

        .nav-links a {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.2s;
            white-space: nowrap;
        }

        .nav-links a:hover {
            color: var(--text-main);
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .search-input {
            background: rgba(20, 20, 24, 0.85);
            border: 1px solid #333;
            color: #fff;
            padding: 7px 12px;
            border-radius: 5px;
            font-size: 13px;
            width: 190px;
            outline: none;
            transition: border-color 0.2s, width 0.25s;
        }

        .search-input:focus {
            border-color: var(--accent);
            width: 230px;
        }

        .btn-assinar {
            background-color: var(--accent);
            color: #fff !important;
            padding: 8px 16px;
            border-radius: 5px;
            font-weight: 700;
            font-size: 14px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            white-space: nowrap;
            transition: transform 0.2s, background-color 0.2s, box-shadow 0.2s;
        }

        .btn-assinar:hover {
            background-color: var(--accent-hover);
            transform: scale(1.05);
            box-shadow: 0 0 16px rgba(229, 9, 20, 0.55);
        }

        .hero {
            position: relative;
            height: 76vh;
            min-height: 470px;
            background: linear-gradient(to right, rgba(9,9,11,0.96) 22%, rgba(9,9,11,0.35) 70%),
                        linear-gradient(to top, rgba(9,9,11,1) 0%, rgba(9,9,11,0) 42%),
                        url('https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
            display: flex;
            align-items: center;
            padding: 0 4%;
        }

        .hero-content {
            max-width: 580px;
            margin-top: 36px;
        }

        .hero-badge {
            display: inline-block;
            background: rgba(229, 9, 20, 0.22);
            color: #ff525b;
            border: 1px solid rgba(229, 9, 20, 0.45);
            font-size: 12px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 4px;
            margin-bottom: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .hero-title {
            font-size: 50px;
            font-weight: 900;
            line-height: 1.08;
            margin-bottom: 14px;
        }

        .hero-desc {
            font-size: 16px;
            color: var(--text-muted);
            line-height: 1.5;
            margin-bottom: 24px;
        }

        .hero-buttons {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn-play, .btn-list {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            font-size: 15px;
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
            background-color: #e5e5e5;
            transform: scale(1.06);
        }

        .btn-list {
            background-color: rgba(120, 120, 130, 0.45);
            color: #ffffff;
        }

        .btn-list:hover {
            background-color: rgba(120, 120, 130, 0.72);
            transform: scale(1.06);
        }

        .catalog-section {
            padding: 10px 4% 60px;
            position: relative;
            z-index: 2;
        }

        .row-block {
            margin-bottom: 34px;
        }

        .row-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
        }

        .row-title {
            font-size: 20px;
            font-weight: 700;
        }

        .carousel {
            display: flex;
            gap: 14px;
            overflow-x: auto;
            padding: 8px 2px 16px;
            scrollbar-width: none;
        }

        .carousel::-webkit-scrollbar {
            display: none;
        }

        .card {
            min-width: 240px;
            height: 145px;
            border-radius: 8px;
            background-color: var(--bg-card);
            background-size: cover;
            background-position: center;
            position: relative;
            cursor: pointer;
            overflow: hidden;
            transition: transform 0.28s ease, box-shadow 0.28s ease, border-color 0.28s ease;
            flex-shrink: 0;
            border: 1px solid #242429;
        }

        .card:hover {
            transform: scale(1.07);
            z-index: 10;
            box-shadow: 0 12px 28px rgba(0,0,0,0.85);
            border-color: var(--accent);
        }

        .card-top-badge {
            position: absolute;
            top: 8px;
            left: 8px;
            background: rgba(0, 0, 0, 0.75);
            color: #e5e5e5;
            font-size: 11px;
            font-weight: 600;
            padding: 3px 7px;
            border-radius: 4px;
        }

        .card-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.92) 15%, rgba(0,0,0,0.15) 75%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 12px;
            gap: 6px;
        }

        .card-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .card-title {
            font-size: 14px;
            font-weight: 700;
            line-height: 1.2;
        }

        .card-lock {
            font-size: 11px;
            background: var(--accent);
            color: #fff;
            padding: 2px 6px;
            border-radius: 4px;
            font-weight: 800;
            flex-shrink: 0;
        }

        .card-sub {
            font-size: 11px;
            color: #cccccc;
        }

        .empty-search {
            display: none;
            text-align: center;
            padding: 40px 20px;
            color: var(--text-muted);
            font-size: 16px;
        }

        .modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.86);
            z-index: 3000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-backdrop.open {
            display: flex;
        }

        .modal-box {
            background: #141418;
            border: 1px solid #30303a;
            border-radius: 12px;
            max-width: 430px;
            width: 100%;
            padding: 28px;
            text-align: center;
            box-shadow: 0 24px 60px rgba(0,0,0,0.95);
        }

        .modal-box h2 {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .modal-box p {
            color: var(--text-muted);
            font-size: 14px;
            line-height: 1.55;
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

        @media (max-width: 768px) {
            .nav-links { display: none; }
            .search-input { width: 130px; }
            .search-input:focus { width: 155px; }
            .hero-title { font-size: 34px; }
            .card { min-width: 185px; height: 115px; }
        }
    </style>
</head>
<body>

<?php if ($show_main_content): ?>
    <header class="navbar" id="navbar">
        <div class="nav-left">
            <a href="index.php" class="logo">UNITYFLIX</a>
            <nav class="nav-links">
                <a href="#em-alta">Em Alta</a>
                <a href="#filmes-acao">Filmes de Ação</a>
                <a href="#series-famosas">Séries</a>
                <a href="#ficcao-suspense">Ficção & Suspense</a>
            </nav>
        </div>

        <div class="nav-right">
            <input type="text" id="buscaCatalogo" class="search-input" placeholder="Buscar filme ou série..." oninput="filtrarCatalogo()">
            <a href="index.php?view=pay" class="btn-assinar">
                <?php echo $assinatura_ativa ? 'Assinatura Ativa' : 'Assinar Agora'; ?>
            </a>
        </div>
    </header>

    <section class="hero">
        <div class="hero-content">
            <span class="hero-badge">Destaque da Semana</span>
            <h1 class="hero-title">Doomsday</h1>
            <p class="hero-desc">
                Uma ameaça global coloca o mundo no limite enquanto agentes entram em ação para evitar o colapso. Assine o UnityFlix e assista em alta definição.
            </p>
            <div class="hero-buttons">
                <button class="btn-play" onclick="tentarAssistir('Doomsday', 'Filme')">▶ Assistir Agora</button>
                <button class="btn-list" onclick="alternarLista(this, 'Doomsday')">+ Minha Lista</button>
            </div>
        </div>
    </section>

    <main class="catalog-section">
        <?php foreach ($catalogos as $id => $secao): ?>
            <div class="row-block" data-secao="<?php echo htmlspecialchars($id); ?>">
                <div class="row-header">
                    <h2 class="row-title" id="<?php echo htmlspecialchars($id); ?>"><?php echo htmlspecialchars($secao['titulo']); ?></h2>
                </div>
                <div class="carousel">
                    <?php foreach ($secao['itens'] as $item): ?>
                        <div class="card"
                             data-titulo="<?php echo htmlspecialchars(mb_strtolower($item['nome'], 'UTF-8')); ?>"
                             style="background-image:url('<?php echo htmlspecialchars($item['img']); ?>')"
                             onclick="tentarAssistir('<?php echo htmlspecialchars($item['nome'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($item['tipo'], ENT_QUOTES); ?>')">
                            <span class="card-top-badge"><?php echo htmlspecialchars($item['tipo']); ?></span>
                            <div class="card-overlay">
                                <span class="card-sub"><?php echo htmlspecialchars($item['ano']); ?> • HD</span>
                                <div class="card-bottom">
                                    <span class="card-title"><?php echo htmlspecialchars($item['nome']); ?></span>
                                    <?php if (!$assinatura_ativa): ?>
                                        <span class="card-lock">PRO</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>

        <div class="row-block" id="blocoApiResultados" style="display:none;">
            <div class="row-header">
                <h2 class="row-title" id="tituloApiResultados">Mais Títulos Encontrados</h2>
            </div>
            <div class="carousel" id="carouselApiResultados"></div>
        </div>

        <div class="empty-search" id="emptySearch">
            Nenhum título encontrado para essa busca no UnityFlix.
        </div>
    </main>

    <div class="modal-backdrop" id="paywallModal">
        <div class="modal-box">
            <h2>Assinatura Necessária</h2>
            <p id="modalText">Para assistir a este título, ative sua assinatura do UnityFlix.</p>
            <div class="modal-actions">
                <a href="index.php?view=pay" class="btn-assinar" style="padding:12px;">Assinar e Liberar Tudo</a>
                <button class="modal-close" onclick="fecharModal()">Fechar</button>
            </div>
        </div>
    </div>

    <script>
        const assinaturaAtiva = <?php echo $assinatura_ativa ? 'true' : 'false'; ?>;
        const navbar = document.getElementById('navbar');
        const modal = document.getElementById('paywallModal');
        const modalText = document.getElementById('modalText');
        let debounceTimer = null;
        let ultimoTermoBuscado = '';

        window.addEventListener('scroll', () => {
            if (window.scrollY > 40) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        function tentarAssistir(titulo, tipo) {
            if (assinaturaAtiva) {
                alert('Reproduzindo ' + tipo + ': ' + titulo);
            } else {
                modalText.textContent = 'O ' + tipo.toLowerCase() + ' "' + titulo + '" é exclusivo para assinantes do UnityFlix.';
                modal.classList.add('open');
            }
        }

        function alternarLista(btn, titulo) {
            if (btn.textContent.includes('Salvo')) {
                btn.textContent = '+ Minha Lista';
            } else {
                btn.textContent = '✓ ' + titulo + ' Salvo';
            }
        }

        function fecharModal() {
            modal.classList.remove('open');
        }

        function normalizarTexto(texto) {
            return (texto || '')
                .toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .trim();
        }

        function escapaHtml(str) {
            return String(str || '')
                .replace(/&/g, '&')
                .replace(/</g, '<')
                .replace(/>/g, '>')
                .replace(/"/g, '"')
                .replace(/'/g, ''');
        }

        function filtrarCatalogo() {
            const input = document.getElementById('buscaCatalogo');
            const termo = normalizarTexto(input.value);
            const blocos = document.querySelectorAll('.row-block[data-secao]');
            const blocoApi = document.getElementById('blocoApiResultados');
            const emptySearch = document.getElementById('emptySearch');
            let totalLocais = 0;

            blocos.forEach(bloco => {
                const cards = bloco.querySelectorAll('.card');
                let visiveisNoBloco = 0;

                cards.forEach(card => {
                    const titulo = normalizarTexto(card.getAttribute('data-titulo'));
                    if (!termo || titulo.includes(termo)) {
                        card.style.display = '';
                        visiveisNoBloco++;
                        totalLocais++;
                    } else {
                        card.style.display = 'none';
                    }
                });

                bloco.style.display = visiveisNoBloco > 0 ? '' : 'none';
            });

            clearTimeout(debounceTimer);

            if (!termo || termo.length < 2) {
                ultimoTermoBuscado = '';
                blocoApi.style.display = 'none';
                document.getElementById('carouselApiResultados').innerHTML = '';
                emptySearch.style.display = totalLocais === 0 ? 'block' : 'none';
                return;
            }

            emptySearch.style.display = 'none';
            debounceTimer = setTimeout(() => {
                buscarNaApi(input.value.trim(), totalLocais);
            }, 350);
        }

        async function buscarNaApi(termoOriginal, totalLocais) {
            const termoNorm = normalizarTexto(termoOriginal);
            if (!termoNorm || termoNorm === ultimoTermoBuscado) return;
            ultimoTermoBuscado = termoNorm;

            const blocoApi = document.getElementById('blocoApiResultados');
            const carouselApi = document.getElementById('carouselApiResultados');
            const emptySearch = document.getElementById('emptySearch');

            blocoApi.style.display = '';
            carouselApi.innerHTML = '<div style="color:#b3b3b3;font-size:14px;padding:10px 0;">Buscando "' + escapaHtml(termoOriginal) + '"...</div>';

            try {
                const url = 'https://itunes.apple.com/search?term=' + encodeURIComponent(termoOriginal) + '&media=movie&entity=movie&limit=12&country=BR';
                const resp = await fetch(url);
                const data = await resp.json();
                const resultados = Array.isArray(data.results) ? data.results : [];

                if (resultados.length === 0) {
                    blocoApi.style.display = 'none';
                    carouselApi.innerHTML = '';
                    emptySearch.style.display = totalLocais === 0 ? 'block' : 'none';
                    return;
                }

                carouselApi.innerHTML = resultados.map(item => {
                    const nome = item.trackName || 'Título';
                    const ano = item.releaseDate ? item.releaseDate.slice(0, 4) : 'HD';
                    const rawImg = item.artworkUrl100 || '';
                    const img = rawImg ? rawImg.replace('100x100bb', '600x600bb') : 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=700&q=80';
                    const badgeLock = !assinaturaAtiva ? '<span class="card-lock">PRO</span>' : '';

                    return `
                        <div class="card"
                             style="background-image:url('${escapaHtml(img)}')"
                             onclick="tentarAssistir('${escapaHtml(nome)}', 'Filme')">
                            <span class="card-top-badge">Filme</span>
                            <div class="card-overlay">
                                <span class="card-sub">${escapaHtml(ano)} • HD</span>
                                <div class="card-bottom">
                                    <span class="card-title">${escapaHtml(nome)}</span>
                                    ${badgeLock}
                                </div>
                            </div>
                        </div>
                    `;
                }).join('');

                emptySearch.style.display = 'none';
            } catch (err) {
                blocoApi.style.display = 'none';
                emptySearch.style.display = totalLocais === 0 ? 'block' : 'none';
            }
        }
    </script>

<?php elseif ($show_pay_content): ?>
    <?php include 'pay.php'; ?>
<?php endif; ?>

</body>
</html>
