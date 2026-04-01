<?php
require_once __DIR__ . '/../config/database.php';

function criarSlug($texto) {
    $slug = mb_strtolower($texto, 'UTF-8');
    $slug = preg_replace('/[áàãâä]/u', 'a', $slug);
    $slug = preg_replace('/[éèêë]/u', 'e', $slug);
    $slug = preg_replace('/[íìîï]/u', 'i', $slug);
    $slug = preg_replace('/[óòõôö]/u', 'o', $slug);
    $slug = preg_replace('/[úùûü]/u', 'u', $slug);
    $slug = preg_replace('/[ç]/u', 'c', $slug);
    $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);
    $slug = preg_replace('/[\s-]+/', '-', $slug);
    $slug = trim($slug, '-');
    return $slug;
}

function buscarNoticias($limite = 20, $offset = 0, $categoriaId = null, $busca = null) {
    global $pdo;

    $sql = "SELECT n.*, c.nome as categoria_nome, c.slug as categoria_slug, c.cor as categoria_cor,
            u.nome as autor_nome
            FROM noticias n
            LEFT JOIN categorias c ON n.categoria_id = c.id
            LEFT JOIN usuarios u ON n.autor_id = u.id
            WHERE n.status = 'publicado'";
    $params = [];

    if ($categoriaId) {
        $sql .= " AND n.categoria_id = ?";
        $params[] = $categoriaId;
    }

    if ($busca) {
        $sql .= " AND (n.titulo LIKE ? OR n.resumo LIKE ?)";
        $params[] = "%$busca%";
        $params[] = "%$busca%";
    }

    $sql .= " ORDER BY n.created_at DESC LIMIT " . (int)$limite . " OFFSET " . (int)$offset;

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function buscarNoticiasDestaque($limite = 4) {
    global $pdo;

    $stmt = $pdo->prepare("SELECT n.*, c.nome as categoria_nome, c.slug as categoria_slug, c.cor as categoria_cor,
            u.nome as autor_nome
            FROM noticias n
            LEFT JOIN categorias c ON n.categoria_id = c.id
            LEFT JOIN usuarios u ON n.autor_id = u.id
            WHERE n.status = 'publicado' AND n.destaque = 1
            ORDER BY n.created_at DESC LIMIT " . (int)$limite);
    $stmt->execute();
    return $stmt->fetchAll();
}

function buscarNoticiaPorSlug($slug) {
    global $pdo;

    $stmt = $pdo->prepare("SELECT n.*, c.nome as categoria_nome, c.slug as categoria_slug, c.cor as categoria_cor,
            u.nome as autor_nome
            FROM noticias n
            LEFT JOIN categorias c ON n.categoria_id = c.id
            LEFT JOIN usuarios u ON n.autor_id = u.id
            WHERE n.slug = ?");
    $stmt->execute([$slug]);
    return $stmt->fetch();
}

function incrementarVisualizacao($id) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE noticias SET visualizacoes = visualizacoes + 1 WHERE id = ?");
    $stmt->execute([$id]);
}

function buscarCategorias() {
    global $pdo;
    $stmt = $pdo->query("SELECT c.*, (SELECT COUNT(*) FROM noticias n WHERE n.categoria_id = c.id AND n.status = 'publicado') as total_noticias FROM categorias c ORDER BY c.nome");
    return $stmt->fetchAll();
}

function buscarCategoriaPorSlug($slug) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM categorias WHERE slug = ?");
    $stmt->execute([$slug]);
    return $stmt->fetch();
}

function contarNoticias($categoriaId = null) {
    global $pdo;
    $sql = "SELECT COUNT(*) FROM noticias WHERE status = 'publicado'";
    $params = [];
    if ($categoriaId) {
        $sql .= " AND categoria_id = ?";
        $params[] = $categoriaId;
    }
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchColumn();
}

function tempoRelativo($data) {
    $agora = new DateTime();
    $dataObj = new DateTime($data);
    $diff = $agora->diff($dataObj);

    if ($diff->y > 0) return $diff->y . ' ano' . ($diff->y > 1 ? 's' : '') . ' atrás';
    if ($diff->m > 0) return $diff->m . ' mês' . ($diff->m > 1 ? 'es' : '') . ' atrás';
    if ($diff->d > 0) return $diff->d . ' dia' . ($diff->d > 1 ? 's' : '') . ' atrás';
    if ($diff->h > 0) return $diff->h . ' hora' . ($diff->h > 1 ? 's' : '') . ' atrás';
    if ($diff->i > 0) return $diff->i . ' minuto' . ($diff->i > 1 ? 's' : '') . ' atrás';
    return 'agora';
}

function formatarData($data) {
    $meses = ['', 'jan', 'fev', 'mar', 'abr', 'mai', 'jun', 'jul', 'ago', 'set', 'out', 'nov', 'dez'];
    $d = new DateTime($data);
    return $d->format('d') . ' ' . $meses[(int)$d->format('m')] . ' ' . $d->format('Y');
}
