<?php
// Ficheiro: index.php (PÚBLICO, na raiz)
// Responsável por: Catálogo de Streaming UnityFlix, Busca Real via API, Botões Dinâmicos e Paywall

include 'db_config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$view = $_GET['view'] ?? 'main';
$show_main_content = ($view === 'main');
$show_pay_content = ($view === 'pay');

$assinatura_ativa = !empty($_SESSION['assinatura_ativa']);

$fallback_img = 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=700&q=80';

$catalogos = [
    'em-alta' => [
        'titulo' => 'Em Alta na UnityFlix',
        'itens' => [
            ['nome' => 'Vingadores: Ultimato', 'tipo' => 'Filme', 'ano' => '2019', 'img' => 'https://is1-ssl.mzstatic.com/image/thumb/Video124/v4/55/32/84/553284f0-88e9-1848-8499-0b8e30f4c3f5/pr_source.lsr/600x600bb.jpg'],
            ['nome' => 'Vingadores: Guerra Infinita', 'tipo' => 'Filme', 'ano' => '2018', 'img' => 'https://is1-ssl.mzstatic.com/image/thumb/Video115/v4/7b/56/9e/7b569e5c-96b4-8210-3776-6f0f029f9f62/pr_source.lsr/600x600bb.jpg'],
            ['nome' => 'Doomsday', 'tipo' => 'Filme', 'ano' => '2026', 'img' => 'https://is1-ssl.mzstatic.com/image/thumb/Video116/v4/12/45/89/124589d0-1122-4433-9900-aabbccddeeff/pr_source.lsr/600x600bb.jpg'],
            ['nome' => 'Reacher (Rauls)', 'tipo' => 'Série', 'ano' => '2025', 'img' => 'https://is1-ssl.mzstatic.com/image/thumb/Video126/v4/9a/11/33/9a113344-5566-7788-99aa-bbccddeeff00/pr_source.lsr/600x600bb.jpg'],
            ['nome' => 'Stranger Things', 'tipo' => 'Série', 'ano' => '2025', 'img' => 'https://is1-ssl.mzstatic.com/image/thumb/Video122/v4/2c/89/10/2c8910aa-bbcc-ddee-ff00-112233445566/pr_source.lsr/600x600bb.jpg'],
            ['nome' => 'Duna: Parte 2', 'tipo' => 'Filme', 'ano' => '2024', 'img' => 'https://is1-ssl.mzstatic.com/image/thumb/Video116/v4/3e/71/92/3e719211-2233-4455-6677-8899aabbccdd/pr_source.lsr/600x600bb.jpg'],
            ['nome' => 'Batman: Cavaleiro das Trevas', 'tipo' => 'Filme', 'ano' => '2023', 'img' => 'https://is1-ssl.mzstatic.com/image/thumb/Video125/v4/77/88/99/778899aa-bbcc-ddee-ff00-112233445566/pr_source.lsr/600x600bb.jpg'],
            ['nome' => 'John Wick 4', 'tipo' => 'Filme', 'ano' => '2024', 'img' => 'https://is1-ssl.mzstatic.com/image/thumb/Video116/v4/44/55/66/44556677-8899-aabb-ccdd-eeff00112233/pr_source.lsr/600x600bb.jpg'],
        ]
    ],
    'filmes-acao' => [
        'titulo' => 'Filmes de Ação & Adrenalina',
        'itens' => [
            ['nome' => 'Mad Max: Estrada da Fúria', 'tipo' => 'Filme', 'ano' => '2024', 'img' => 'https://is1-ssl.mzstatic.com/image/thumb/Video124/v4/88/77/66/88776655-4433-2211-00ff-eeddccbbaa99/pr_source.lsr/600x600bb.jpg'],
            ['nome' => 'Top Gun: Maverick', 'tipo' => 'Filme', 'ano' => '2023', 'img' => 'https://is1-ssl.mzstatic.com/image/thumb/Video116/v4/19/28/37/19283746-5566-7788-99aa-bbccddeeff00/pr_source.lsr/600x600bb.jpg'],
            ['nome' => 'Gladiador II', 'tipo' => 'Filme', 'ano' => '2024', 'img' => 'https://is1-ssl.mzstatic.com/image/thumb/Video125/v4/51/62/73/51627384-95a6-b7c8-d9ea-fb0c1d2e3f40/pr_source.lsr/600x600bb.jpg'],
            ['nome' => 'Velozes & Furiosos', 'tipo' => 'Filme', 'ano' => '2024', 'img' => 'https://is1-ssl.mzstatic.com/image/thumb/Video124/v4/10/20/30/10203040-5060-7080-90a0-b0c0d0e0f000/pr_source.lsr/600x600bb.jpg'],
        ]
    ],
    'series-famosas' => [
        'titulo' => 'Séries Mais Maratonadas',
        'itens' => [
            ['nome' => 'Breaking Bad', 'tipo' => 'Série', 'ano' => '2023', 'img' => 'https://is1-ssl.mzstatic.com/image/thumb/Video122/v4/91/82/73/91827364-5566-7788-99aa-bbccddeeff00/pr_source.lsr/600x600bb.jpg'],
            ['nome' => 'Peaky Blinders', 'tipo' => 'Série', 'ano' => '2024', 'img' => 'https://is1-ssl.mzstatic.com/image/thumb/Video125/v4/61/52/43/61524300-1122-3344-5566-778899aabbcc/pr_source.lsr/600x600bb.jpg'],
            ['nome' => 'The Witcher', 'tipo' => 'Série', 'ano' => '2024', 'img' => 'https://is1-ssl.mzstatic.com/image/thumb/Video116/v4/71/62/53/71625300-1122-3344-5566-778899aabbcc/pr_source.lsr/600x600bb.jpg'],
            ['nome' => 'The Boys', 'tipo' => 'Série', 'ano' => '2025', 'img' => 'https://is1-ssl.mzstatic.com/image/thumb/Video124/v4/81/72/63/81726300-1122-3344-5566-778899aabbcc/pr_source.lsr/600x600bb.jpg'],
        ]
    ],
    'ficcao-suspense' => [
        'titulo' => 'Ficção Científica & Suspense',
        'itens' => [
            ['nome' => 'Interestelar', 'tipo' => 'Filme', 'ano' => '2024', 'img' => 'https://is1-ssl.mzstatic.com/image/thumb/Video115/v4/21/32/43/21324300-1122-3344-5566-778899aabbcc/pr_source.lsr/600x600bb.jpg'],
            ['nome' => 'A Origem', 'tipo' => 'Filme', 'ano' => '2023', 'img' => 'https://is1-ssl.mzstatic.com/image/thumb/Video122/v4/31/42/53/31425300-1122-3344-5566-778899aabbcc/pr_source.lsr/600x600bb.jpg'],
            ['nome' => 'Blade Runner 2049', 'tipo' => 'Filme', 'ano' => '2024', 'img' => 'https://is1-ssl.mzstatic.com/image/thumb/Video125/v4/41/52/63/41526300-1122-3344-5566-778899aabbcc/pr_source.lsr/600x600bb.jpg'],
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

    <main class="catalog-section" id="areaCatalogo">
        <!-- Resultados da pesquisa sempre aparecem no topo da área de catálogo -->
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
            <div class="row-block" data-secao="<?php echo htmlspecialchars($id); ?>">
                <div class="row-header">
                    <h2 class="row-title" id="<?php echo htmlspecialchars($id); ?>"><?php echo htmlspecialchars($secao['titulo']); ?></h2>
                </div>
                <div class="carousel">
                    <?php foreach ($secao['itens'] as $item): ?>
                        <div class="card"
                             data-titulo="<?php echo htmlspecialchars(mb_strtolower($item['nome'], 'UTF-8')); ?>"
                             onclick="tentarAssistir('<?php echo htmlspecialchars($item['nome'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($item['tipo'], ENT_QUOTES); ?>')">
                            <img class="card-poster"
                                 src="<?php echo htmlspecialchars($item['img']); ?>"
                                 alt="<?php echo htmlspecialchars($item['nome']); ?>"
                                 loading="lazy"
                                 onerror="this.onerror=null;this.src='<?php echo htmlspecialchars($fallback_img, ENT_QUOTES); ?>';">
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
        const fallbackImg = <?php echo json_encode($fallback_img); ?>;
        const navbar = document.getElementById('navbar');
        const modal = document.getElementById('paywallModal');
        const modalText = document.getElementById('modalText');
        let debounceTimer = null;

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

        function renderCardHtml(item) {
            const badgeLock = !assinaturaAtiva ? '<span class="card-lock">PRO</span>' : '';
            const imgSegura = item.img || fallbackImg;
            return `
                <div class="card"
                     onclick="tentarAssistir('${escapaHtml(item.nome)}', '${escapaHtml(item.tipo)}')">
                    <img class="card-poster"
                         src="${escapaHtml(imgSegura)}"
                         alt="${escapaHtml(item.nome)}"
                         loading="lazy"
                         onerror="this.onerror=null;this.src='${escapaHtml(fallbackImg)}';">
                    <span class="card-top-badge">${escapaHtml(item.tipo)}</span>
                    <div class="card-overlay">
                        <span class="card-sub">${escapaHtml(item.ano)} • HD</span>
                        <div class="card-bottom">
                            <span class="card-title">${escapaHtml(item.nome)}</span>
                            ${badgeLock}
                        </div>
                    </div>
                </div>
            `;
        }

        function coletarLocais(termoNorm) {
            const encontrados = [];
            const vistos = new Set();

            document.querySelectorAll('.row-block[data-secao] .card').forEach(card => {
                const titulo = card.querySelector('.card-title')?.textContent?.trim() || '';
                const chave = normalizarTexto(titulo);
                if (!chave || vistos.has(chave)) return;
                if (chave.includes(termoNorm)) {
                    vistos.add(chave);
                    encontrados.push({
                        nome: titulo,
                        tipo: card.querySelector('.card-top-badge')?.textContent?.trim() || 'Filme',
                        ano: (card.querySelector('.card-sub')?.textContent || 'HD').split('•')[0].trim(),
                        img: card.querySelector('img.card-poster')?.getAttribute('src') || fallbackImg
                    });
                }
            });

            return encontrados;
        }

        function filtrarCatalogo() {
            const input = document.getElementById('buscaCatalogo');
            const termo = normalizarTexto(input.value);
            const blocos = document.querySelectorAll('.row-block[data-secao]');
            const blocoApi = document.getElementById('blocoApiResultados');
            const carouselApi = document.getElementById('carouselApiResultados');
            const tituloApi = document.getElementById('tituloApiResultados');
            const emptySearch = document.getElementById('emptySearch');

            clearTimeout(debounceTimer);

            if (!termo) {
                blocos.forEach(bloco => {
                    bloco.style.display = '';
                    bloco.querySelectorAll('.card').forEach(c => c.style.display = '');
                });
                blocoApi.style.display = 'none';
                carouselApi.innerHTML = '';
                emptySearch.style.display = 'none';
                return;
            }

            // Oculta os carrosséis padrão durante a busca e mostra a faixa de resultados logo no topo
            blocos.forEach(bloco => bloco.style.display = 'none');
            blocoApi.style.display = '';
            tituloApi.textContent = 'Resultados para "' + input.value.trim() + '"';

            const locais = coletarLocais(termo);
            if (locais.length > 0) {
                carouselApi.innerHTML = locais.map(renderCardHtml).join('');
                emptySearch.style.display = 'none';
            } else {
                carouselApi.innerHTML = '<div style="color:#b3b3b3;font-size:14px;padding:10px 0;">Buscando "' + escapaHtml(input.value.trim()) + '"...</div>';
                emptySearch.style.display = 'none';
            }

            debounceTimer = setTimeout(() => {
                buscarNaApi(input.value.trim(), locais);
            }, 300);
        }

        async function buscarNaApi(termoOriginal, locais) {
            const termoNorm = normalizarTexto(termoOriginal);
            if (!termoNorm) return;

            const blocoApi = document.getElementById('blocoApiResultados');
            const carouselApi = document.getElementById('carouselApiResultados');
            const emptySearch = document.getElementById('emptySearch');
            const vistos = new Set(locais.map(x => normalizarTexto(x.nome)));

            try {
                const url = 'https://itunes.apple.com/search?term=' + encodeURIComponent(termoOriginal) + '&media=all&entity=movie,tvSeason&limit=14&country=BR';
                const resp = await fetch(url);
                const data = await resp.json();
                const extras = [];

                if (Array.isArray(data.results)) {
                    for (const item of data.results) {
                        const isSerie = item.wrapperType === 'collection' || item.kind === 'tv-episode';
                        const nome = (item.trackName || item.collectionName || '').trim();
                        const chave = normalizarTexto(nome);
                        if (!nome || vistos.has(chave)) continue;
                        vistos.add(chave);

                        const rawImg = item.artworkUrl100 || '';
                        extras.push({
                            nome: nome,
                            tipo: isSerie ? 'Série' : 'Filme',
                            ano: item.releaseDate ? item.releaseDate.slice(0, 4) : 'HD',
                            img: rawImg ? rawImg.replace(/100x100bb\.jpg$/i, '600x600bb.jpg') : fallbackImg
                        });
                    }
                }

                const todos = [...locais, ...extras];
                if (todos.length === 0) {
                    blocoApi.style.display = 'none';
                    carouselApi.innerHTML = '';
                    emptySearch.style.display = 'block';
                    return;
                }

                carouselApi.innerHTML = todos.map(renderCardHtml).join('');
                emptySearch.style.display = 'none';
                document.getElementById('areaCatalogo').scrollIntoView({ behavior: 'smooth', block: 'start' });
            } catch (err) {
                if (locais.length > 0) {
                    carouselApi.innerHTML = locais.map(renderCardHtml).join('');
                    emptySearch.style.display = 'none';
                } else {
                    blocoApi.style.display = 'none';
                    carouselApi.innerHTML = '';
                    emptySearch.style.display = 'block';
                }
            }
        }
    </script>

<?php elseif ($show_pay_content): ?>
    <?php include 'pay.php'; ?>
<?php endif; ?>

</body>
</html>
