<?php
// Ficheiro: search.php (PÚBLICO, na raiz)
// Proxy server-side para a OMDb API.
// A API key fica SÓ aqui no servidor — nunca é enviada ao navegador do utilizador.

header('Content-Type: application/json; charset=utf-8');

// Idealmente a key vem de uma variável de ambiente, nunca hardcoded num ficheiro público.
// Em produção: defina OMDB_API_KEY no servidor (ex: .env, painel de hosting, docker-compose).
$apiKey = getenv('OMDB_API_KEY') ?: '810062ad';

$termo = trim($_GET['q'] ?? '');

if ($termo === '') {
    echo json_encode(['Response' => 'False', 'Error' => 'Termo de busca vazio.']);
    exit;
}

// Limite simples de tamanho para evitar abuso do proxy
if (mb_strlen($termo) > 100) {
    $termo = mb_substr($termo, 0, 100);
}

$url = 'https://www.omdbapi.com/?apikey=' . urlencode($apiKey) . '&s=' . urlencode($termo);

$contexto = stream_context_create([
    'http' => [
        'timeout' => 6, // segundos — não deixa o utilizador à espera indefinidamente
        'ignore_errors' => true,
    ],
]);

$resposta = @file_get_contents($url, false, $contexto);

if ($resposta === false) {
    http_response_code(502);
    echo json_encode(['Response' => 'False', 'Error' => 'Falha ao contactar a OMDb.']);
    exit;
}

$dados = json_decode($resposta, true);

if (!is_array($dados)) {
    http_response_code(502);
    echo json_encode(['Response' => 'False', 'Error' => 'Resposta inválida da OMDb.']);
    exit;
}

// Repassa só o necessário para o front-end (não repassa a key nem metadados irrelevantes)
echo json_encode([
    'Response' => $dados['Response'] ?? 'False',
    'Search'   => $dados['Search'] ?? [],
    'Error'    => $dados['Error'] ?? null,
]);