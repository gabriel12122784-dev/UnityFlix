<?php
// Ficheiro: index.php (PÚBLICO, na raiz)
// Responsável por: Catálogo UnityFlix, Busca Real via OMDb API, Botões Dinâmicos e Paywall

include 'db_config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$view = $_GET['view'] ?? 'main';
$show_main_content = ($view === 'main');
$show_pay_content = ($view === 'pay');

$assinatura_ativa = !empty($_SESSION['assinatura_ativa']);

$fallback_img = 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=700&q=80';

$posters_reais = [
    'ultimato' => 'https://m.media-amazon.com/images/M/MV5BMTc5MDE2ODcwNV5BMl5BanBnXkFtZTgwMzI2NzQ2NzM@._V1_SX300.jpg',
    'guerra_infinita' => 'https://m.media-amazon.com/images/M/MV5BMjMxNjY2MDU1OV5BMl5BanBnXkFtZTgwNzY1MTUwNTM@._V1_SX300.jpg',
    'duna2' => 'https://m.media-amazon.com/images/M/MV5BNTc0YmQxMjEtODI5MC00NjFiLTlkMWUtOGQ5NjFmYWUyZGJhXkEyXkFqcGc@._V1_SX300.jpg',
];

$bases_filmes = [
    'Vingadores', 'Batman', 'Homem-Aranha', 'Missão Impossível', 'Velozes e Furiosos',
    'John Wick', 'Duna', 'Matrix', 'O Exterminador do Futuro', 'Alien',
    'Predador', 'Jurassic Park', 'Star Wars', 'Senhor dos Anéis', 'Harry Potter',
    'Mad Max', 'Top Gun', 'Gladiador', 'Tropa de Elite', 'Cidade de Deus',
    'Interestelar', 'A Origem', 'Blade Runner', 'Corra!', 'Oppenheimer',
    'Deadpool', 'Avatar', 'Clube da Luta', 'Pulp Fiction', 'Forrest Gump',
    'O Poderoso Chefão', 'Seven', 'Ilha do Medo', 'A Chegada', 'Ex Machina',
    'Onde os Fracos Não Têm Vez', 'No Limite do Amanhã', '1917', 'Dunkirk', 'Tenet'
];

$sufixos_filmes = [
    'Origem', 'Ascensão', 'Colapso', 'Resgate', 'Vingança', 'Legado',
    'Horizonte', 'Império', 'Protocolo', 'Sombra', 'Fúria', 'Eterno',
    'Zero', 'Final', 'Rebelião', 'Infinito', 'Alvo', 'Código'
];

$bases_series = [
    'Breaking Bad', 'Peaky Blinders', 'The Witcher', 'The Boys', 'La Casa de Papel',
    'Round 6', 'Dark', 'Vikings', 'Better Call Saul', 'Demolidor',
    'Stranger Things', 'The Last of Us', 'Reacher', 'Game of Thrones', 'House of the Dragon',
    'Sherlock', 'Black Mirror', 'Mr. Robot', 'Narcos', 'Ozark',
    'Loki', 'Andor', 'Fallout', 'Severance', 'Silo',
    'Dexter', 'Prison Break', 'Lost', 'Supernatural', 'The Walking Dead'
];

$em_alta_itens = [
    ['nome' => 'Vingadores: Ultimato', 'tipo' => 'Filme', 'ano' => '2019', 'img' => $posters_reais['ultimato']],
    ['nome' => 'Vingadores: Guerra Infinita', 'tipo' => 'Filme', 'ano' => '2018', 'img' => $posters_reais['guerra_infinita']],
    ['nome' => 'Duna: Parte 2', 'tipo' => 'Filme', 'ano' => '2024', 'img' => $posters_reais['duna2']],
    ['nome' => 'Doomsday', 'tipo' => 'Filme', 'ano' => '2026', 'img' => $fallback_img],
    ['nome' => 'Reacher (Rauls)', 'tipo' => 'Série', 'ano' => '2025', 'img' => $fallback_img],
];

$acao_itens = [];
for ($i = 0; $i < 240; $i++) {
    $base = $bases_filmes[$i % count($bases_filmes)];
    $suf = $sufixos_filmes[intdiv($i, count($bases_filmes)) % count($sufixos_filmes)];
    $ano = (string)(2000 + ($i % 27));
    $acao_itens[] = [
        'nome' => $base . ': ' . $suf,
        'tipo' => 'Filme',
        'ano' => $ano,
        'img' => $fallback_img
    ];
}

$series_itens = [];
for ($i = 0; $i < 240; $i++) {
    $serie = $bases_series[$i % count($bases_series)];
    $temp = (intdiv($i, count($bases_series)) % 6) + 1;
    $ano = (string)(2012 + ($i % 15));
    $series_itens[] = [
        'nome' => $serie . ' — Temp. ' . $temp,
        'tipo' => 'Série',
        'ano' => $ano,
        'img' => $fallback_img
    ];
}

$ficcao_itens = [];
for ($i = 0; $i < 220; $i++) {
    $base = $bases_filmes[($i + 7) % count($bases_filmes)];
    $suf = $sufixos_filmes[(intdiv($i, count($bases_filmes)) + 3) % count($sufixos_filmes)];
    $ano = (string)(2004 + ($i % 23));
    $ficcao_itens[] = [
        'nome' => $base . ' — ' . $suf,
        'tipo' => ($i % 4 === 0) ? 'Série' : 'Filme',
        'ano' => $ano,
        'img' => $fallback_img
    ];
}

$catalogos = [
    'em-alta' => [
        'titulo' => 'Em Alta na UnityFlix',
        'itens' => $em_alta_itens
    ],
    'filmes-acao' => [
        'titulo' => 'Filmes de Ação & Adrenalina (' . count($acao_itens) . ')',
        'itens' => $acao_itens
    ],
    'series-famosas' => [
        'titulo' => 'Séries Mais Maratonadas (' . count($series_itens) . ')',
        'itens' => $series_itens
    ],
    'ficcao-suspense' => [
        'titulo' => 'Ficção Científica & Suspense (' . count($ficcao_itens) . ')',
        'itens' => $ficcao_itens
    ]
];

$catalogos_json = json_encode(
    $catalogos,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE
);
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
            background: linear-gradient(to bottom, rgba(0,0,0,0.92) 0%, rgba(0,0,0,0) 100%);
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
            background: rgba(20, 20, 24, 0.9);
            border: 1px solid #3a3a44;
            color: #fff;
            padding: 8px 13px;
            border-radius: 6px;
            font-size: 13px;
            width: 210px;
            outline: none;
            transition: border-color 0.2s, width 0.25s, box-shadow 0.2s;
        }

        .search-input:focus {
            border-color: var(--accent);
            width: 250px;
            box-shadow: 0 0 0 3px rgba(229, 9, 20, 0.22);
        }

        .btn-assinar {
            background-color: var(--accent);
            color: #fff !important;
            padding: 8px 16px;
            border-radius: 6px;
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
            box-shadow: 0 0 18px rgba(229, 9, 20, 0.55);
        }

        .hero {
            position: relative;
            height: 72vh;
            min-height: 440px;
            background: linear-gradient(to right, rgba(9,9,11,0.96) 24%, rgba(9,9,11,0.35) 72%),
                        linear-gradient(to top, rgba(9,9,11,1) 0%, rgba(9,9,11,0) 45%),
                        url('https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
            display: flex;
            align-items: center;
            padding: 0 4%;
        }

        .hero-content {
            max-width: 580px;
            margin-top: 32px;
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
            transition: transform 0.2s ease, background-color 0.2s ease;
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
            padding: 16px 4% 64px;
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
            min-width: 220px;
            height: 150px;
            border-radius: 8px;
            background-color: var(--bg-card);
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

        .card img.card-poster {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .card-top-badge {
            position: absolute;
            top: 8px;
            left: 8px;
            background: rgba(0, 0, 0, 0.8);
            color: #fff;
            font-size: 11px;
            font-weight: 600;
            padding: 3px 7px;
            border-radius: 4px;
            z-index: 2;
        }

        .card-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.94) 18%, rgba(0,0,0,0.12) 75%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 12px;
            gap: 5px;
            z-index: 2;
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
            .search-input { width: 135px; }
            .search-input:focus { width: 160px; }
            .hero-title { font-size: 34px; }
            .card { min-width: 180px; height: 130px; }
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
            <input type="text" id="buscaCatalogo" class="search-input" placeholder="Buscar filme ou série...">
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
                <button class="btn-play" id="btnHeroPlay">▶ Assistir Agora</button>
                <button class="btn-list" id="btnHeroList">+ Minha Lista</button>
            </div>
        </div>
    </section>

    <main class="catalog-section" id="areaCatalogo">
        <div class="row-block" id="blocoApiResultados" style="display:none;">
            <div class="row-header">
                <h2 class="row-title" id="tituloApiResultados">Resultados da Busca</h2>
            </div>
            <div class="carousel" id="carouselApiResultados"></div>
        </div>

        <div class="empty-search" id="emptySearch">
            Nenhum título encontrado para essa busca no UnityFlix.
        </div>

        <?php foreach ($catalogos as $id => $secao): ?>
            <div class="row-block" data-secao="<?php echo htmlspecialchars($id, ENT_QUOTES, 'UTF-8'); ?>">
                <div class="row-header">
                    <h2 class="row-title" id="<?php echo htmlspecialchars($id, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($secao['titulo'], ENT_QUOTES, 'UTF-8'); ?></h2>
                </div>
                <div class="carousel">
                    <?php foreach ($secao['itens'] as $idx => $item): ?>
                        <?php
                        $nomeSafe = htmlspecialchars($item['nome'], ENT_QUOTES, 'UTF-8');
                        $tipoSafe = htmlspecialchars($item['tipo'], ENT_QUOTES, 'UTF-8');
                        $anoSafe = htmlspecialchars($item['ano'], ENT_QUOTES, 'UTF-8');
                        $imgSafe = htmlspecialchars($item['img'], ENT_QUOTES, 'UTF-8');
                        $fallbackSafe = htmlspecialchars($fallback_img, ENT_QUOTES, 'UTF-8');
                        $idxAttr = htmlspecialchars($id . ':' . $idx, ENT_QUOTES, 'UTF-8');
                        ?>
                        <div class="card" data-idx="<?php echo $idxAttr; ?>">
                            <img class="card-poster"
                                 src="<?php echo $imgSafe; ?>"
                                 alt="<?php echo $nomeSafe; ?>"
                                 loading="lazy"
                                 onerror="this.onerror=null;this.src='<?php echo $fallbackSafe; ?>';">
                            <span class="card-top-badge"><?php echo $tipoSafe; ?></span>
                            <div class="card-overlay">
                                <span class="card-sub"><?php echo $anoSafe; ?> • HD</span>
                                <div class="card-bottom">
                                    <span class="card-title"><?php echo $nomeSafe; ?></span>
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
    </main>

    <div class="modal-backdrop" id="paywallModal">
        <div class="modal-box">
            <h2>Assinatura Necessária</h2>
            <p id="modalText">Para assistir a este título, ative sua assinatura do UnityFlix.</p>
            <div class="modal-actions">
                <a href="index.php?view=pay" class="btn-assinar" style="padding:12px;">Assinar e Liberar Tudo</a>
                <button class="modal-close" id="btnFecharModal">Fechar</button>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const OMDB_API_KEY = '810062ad';
            const assinaturaAtiva = <?php echo $assinatura_ativa ? 'true' : 'false'; ?>;
            const fallbackImg = <?php echo json_encode($fallback_img, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>;
            const catalogosDados = <?php echo $catalogos_json; ?>;

            const navbar = document.getElementById('navbar');
            const modal = document.getElementById('paywallModal');
            const modalText = document.getElementById('modalText');
            const buscaInput = document.getElementById('buscaCatalogo');
            const btnHeroPlay = document.getElementById('btnHeroPlay');
            const btnHeroList = document.getElementById('btnHeroList');
            const btnFecharModal = document.getElementById('btnFecharModal');
            let debounceTimer = null;

            window.addEventListener('scroll', function () {
                if (window.scrollY > 40) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            });

            function tentarAssistir(titulo, tipo) {
                if (assinaturaAtiva) {
                    alert('A reproduzir ' + tipo + ': ' + titulo);
                } else {
                    modalText.textContent = 'O ' + String(tipo).toLowerCase() + ' "' + titulo + '" é exclusivo para assinantes do UnityFlix.';
                    modal.classList.add('open');
                }
            }

            function alternarLista(btn, titulo) {
                if (btn.textContent.indexOf('Guardado') !== -1) {
                    btn.textContent = '+ Minha Lista';
                } else {
                    btn.textContent = '✓ ' + titulo + ' Guardado';
                }
            }

            function fecharModal() {
                modal.classList.remove('open');
            }

            function normalizarTexto(texto) {
                return String(texto || '')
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

            function criarCardElement(item) {
                const card = document.createElement('div');
                card.className = 'card';
                card.addEventListener('click', function () {
                    tentarAssistir(item.nome, item.tipo);
                });

                const badgeLock = !assinaturaAtiva ? '<span class="card-lock">PRO</span>' : '';
                const imgSegura = item.img || fallbackImg;

                card.innerHTML =
                    '<img class="card-poster" src="' + escapaHtml(imgSegura) + '" alt="' + escapaHtml(item.nome) + '" loading="lazy">' +
                    '<span class="card-top-badge">' + escapaHtml(item.tipo) + '</span>' +
                    '<div class="card-overlay">' +
                        '<span class="card-sub">' + escapaHtml(item.ano) + ' • HD</span>' +
                        '<div class="card-bottom">' +
                            '<span class="card-title">' + escapaHtml(item.nome) + '</span>' +
                            badgeLock +
                        '</div>' +
                    '</div>';

                const imgEl = card.querySelector('img.card-poster');
                if (imgEl) {
                    imgEl.addEventListener('error', function () {
                        if (imgEl.src !== fallbackImg) {
                            imgEl.src = fallbackImg;
                        }
                    }, { once: true });
                }

                return card;
            }

            function coletarLocais(termoNorm) {
                const encontrados = [];
                const vistos = new Set();

                Object.keys(catalogosDados || {}).forEach(function (secKey) {
                    const itens = (catalogosDados[secKey] && catalogosDados[secKey].itens) || [];
                    itens.forEach(function (item) {
                        const nome = String(item.nome || '').trim();
                        const chave = normalizarTexto(nome);
                        if (!chave || vistos.has(chave)) return;
                        if (chave.indexOf(termoNorm) !== -1) {
                            vistos.add(chave);
                            encontrados.push({
                                nome: nome,
                                tipo: item.tipo || 'Filme',
                                ano: item.ano || 'HD',
                                img: item.img || fallbackImg
                            });
                        }
                    });
                });

                return encontrados;
            }

            async function buscarNaApi(termoOriginal, locais) {
                const termoNorm = normalizarTexto(termoOriginal);
                if (!termoNorm) return;

                const blocoApi = document.getElementById('blocoApiResultados');
                const carouselApi = document.getElementById('carouselApiResultados');
                const emptySearch = document.getElementById('emptySearch');
                const vistos = new Set(locais.map(function (x) { return normalizarTexto(x.nome); }));

                try {
                    const url = 'https://www.omdbapi.com/?apikey=' + encodeURIComponent(OMDB_API_KEY) + '&s=' + encodeURIComponent(termoOriginal);
                    const resp = await fetch(url);
                    const data = await resp.json();
                    const extras = [];

                    if (data && data.Response === 'True' && Array.isArray(data.Search)) {
                        for (let i = 0; i < data.Search.length; i++) {
                            const item = data.Search[i];
                            const nome = String(item.Title || '').trim();
                            const chave = normalizarTexto(nome);
                            if (!nome || vistos.has(chave)) continue;
                            vistos.add(chave);

                            const tipo = item.Type === 'series' ? 'Série' : 'Filme';
                            const ano = item.Year || 'HD';
                            const posterValido = item.Poster && item.Poster !== 'N/A' ? item.Poster : fallbackImg;

                            extras.push({
                                nome: nome,
                                tipo: tipo,
                                ano: ano,
                                img: posterValido
                            });
                        }
                    }

                    const todos = locais.concat(extras);
                    carouselApi.innerHTML = '';

                    if (todos.length === 0) {
                        blocoApi.style.display = 'none';
                        emptySearch.style.display = 'block';
                        return;
                    }

                    todos.forEach(function (item) {
                        carouselApi.appendChild(criarCardElement(item));
                    });
                    emptySearch.style.display = 'none';
                } catch (err) {
                    carouselApi.innerHTML = '';
                    if (locais.length > 0) {
                        locais.forEach(function (item) {
                            carouselApi.appendChild(criarCardElement(item));
                        });
                        emptySearch.style.display = 'none';
                    } else {
                        blocoApi.style.display = 'none';
                        emptySearch.style.display = 'block';
                    }
                }
            }

            function filtrarCatalogo() {
                if (!buscaInput) return;
                const termo = normalizarTexto(buscaInput.value);
                const blocos = document.querySelectorAll('.row-block[data-secao]');
                const blocoApi = document.getElementById('blocoApiResultados');
                const carouselApi = document.getElementById('carouselApiResultados');
                const tituloApi = document.getElementById('tituloApiResultados');
                const emptySearch = document.getElementById('emptySearch');

                clearTimeout(debounceTimer);

                if (!termo) {
                    blocos.forEach(function (bloco) {
                        bloco.style.display = '';
                    });
                    blocoApi.style.display = 'none';
                    carouselApi.innerHTML = '';
                    emptySearch.style.display = 'none';
                    return;
                }

                blocos.forEach(function (bloco) {
                    bloco.style.display = 'none';
                });
                blocoApi.style.display = '';
                tituloApi.textContent = 'Resultados para "' + buscaInput.value.trim() + '"';

                const locais = coletarLocais(termo);
                carouselApi.innerHTML = '';

                if (locais.length > 0) {
                    locais.forEach(function (item) {
                        carouselApi.appendChild(criarCardElement(item));
                    });
                    emptySearch.style.display = 'none';
                } else {
                    carouselApi.innerHTML = '<div style="color:#b3b3b3;font-size:14px;padding:10px 0;">A procurar "' + escapaHtml(buscaInput.value.trim()) + '" na OMDb...</div>';
                    emptySearch.style.display = 'none';
                }

                debounceTimer = setTimeout(function () {
                    buscarNaApi(buscaInput.value.trim(), locais);
                }, 350);
            }

            document.querySelectorAll('.card[data-idx]').forEach(function (card) {
                const partes = String(card.getAttribute('data-idx') || '').split(':');
                const sec = partes[0];
                const idx = Number(partes[1]);
                const item = catalogosDados[sec] && catalogosDados[sec].itens ? catalogosDados[sec].itens[idx] : null;
                if (item) {
                    card.addEventListener('click', function () {
                        tentarAssistir(item.nome, item.tipo);
                    });
                }
            });

            if (buscaInput) {
                buscaInput.addEventListener('input', filtrarCatalogo);
            }
            if (btnHeroPlay) {
                btnHeroPlay.addEventListener('click', function () {
                    tentarAssistir('Doomsday', 'Filme');
                });
            }
            if (btnHeroList) {
                btnHeroList.addEventListener('click', function () {
                    alternarLista(btnHeroList, 'Doomsday');
                });
            }
            if (btnFecharModal) {
                btnFecharModal.addEventListener('click', fecharModal);
            }
            if (modal) {
                modal.addEventListener('click', function (e) {
                    if (e.target === modal) fecharModal();
                });
            }
        })();
    </script>

<?php elseif ($show_pay_content): ?>
    <?php include 'pay.php'; ?>
<?php endif; ?>

</body>
</html>
