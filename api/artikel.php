<?php
// Endpoint REST API artikel (Praktikum 12).
// GET (daftar / satu data), POST (tambah), PUT/PATCH (ubah), DELETE (hapus).
// Respons selalu JSON murni, terpisah dari template HTML.

session_start();

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

function respond(int $status, array $body): void
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE);
    exit;
}

// Endpoint tulis hanya untuk pengguna yang sudah login (401, bukan redirect HTML).
function requireAuth(): void
{
    if (!isset($_SESSION['user'])) {
        respond(401, ['success' => false, 'message' => 'Silakan login terlebih dahulu']);
    }
}

// Perlindungan CSRF: token di session harus sama dengan header X-CSRF-Token.
function requireCsrf(): void
{
    $token = $_SESSION['csrf_token'] ?? '';
    $sent  = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if ($token === '' || !hash_equals($token, $sent)) {
        respond(403, ['success' => false, 'message' => 'Token CSRF tidak valid']);
    }
}

function readJsonBody(): array
{
    $data = json_decode(file_get_contents('php://input'), true);
    if (!is_array($data)) {
        respond(400, ['success' => false, 'message' => 'Body harus berupa JSON yang valid']);
    }
    return $data;
}

function requireId(): int
{
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if (!$id || $id < 1) {
        respond(400, ['success' => false, 'message' => 'ID tidak valid']);
    }
    return $id;
}

// Mengambil judul/isi dari JSON; nilai non-string dianggap tidak dikirim (null).
function pick(array $in, string $key): ?string
{
    return (isset($in[$key]) && is_string($in[$key])) ? trim($in[$key]) : null;
}

function checkLength(string $judul): void
{
    if (mb_strlen($judul) > 200) {
        respond(400, ['success' => false, 'message' => 'Judul maksimal 200 karakter']);
    }
}

$method = $_SERVER['REQUEST_METHOD'];
$allowed = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'];

if (!in_array($method, $allowed, true)) {
    header('Allow: ' . implode(', ', $allowed));
    respond(405, ['success' => false, 'message' => 'Method tidak diizinkan']);
}

try {
    $db = new Database();

    /* ---------- GET: baca data ---------- */
    if ($method === 'GET') {
        if (isset($_GET['id'])) {
            $artikel = $db->getArticle(requireId());
            if (!$artikel) {
                respond(404, ['success' => false, 'message' => 'Artikel tidak ditemukan']);
            }
            respond(200, ['success' => true, 'data' => $artikel]);
        }
        respond(200, ['success' => true, 'data' => $db->getAllArticles()]);
    }

    /* ---------- Method tulis: wajib login + CSRF ---------- */
    requireAuth();
    requireCsrf();

    /* ---------- POST: tambah data ---------- */
    if ($method === 'POST') {
        $input = readJsonBody();
        $judul = pick($input, 'judul') ?? '';
        $isi   = pick($input, 'isi') ?? '';

        if ($judul === '' || $isi === '') {
            respond(400, ['success' => false, 'message' => 'Judul dan isi wajib diisi']);
        }
        checkLength($judul);

        $id = $db->createArticle($judul, $isi);
        respond(201, ['success' => true, 'message' => 'Artikel berhasil ditambahkan', 'id' => $id]);
    }

    /* ---------- PUT / PATCH: ubah data ---------- */
    if ($method === 'PUT' || $method === 'PATCH') {
        $id = requireId();
        $lama = $db->getArticle($id);
        if (!$lama) {
            respond(404, ['success' => false, 'message' => 'Artikel tidak ditemukan']);
        }

        $input = readJsonBody();
        $judul = pick($input, 'judul');
        $isi   = pick($input, 'isi');

        if ($method === 'PUT') {
            // PUT mengganti seluruh resource: judul dan isi wajib ada.
            if ($judul === null || $judul === '' || $isi === null || $isi === '') {
                respond(400, ['success' => false, 'message' => 'Judul dan isi wajib diisi']);
            }
        } else {
            // PATCH hanya mengubah field yang dikirim.
            if ($judul === null && $isi === null) {
                respond(400, ['success' => false, 'message' => 'Kirim minimal judul atau isi']);
            }
            if (($judul !== null && $judul === '') || ($isi !== null && $isi === '')) {
                respond(400, ['success' => false, 'message' => 'Judul dan isi tidak boleh kosong']);
            }
            $judul = $judul ?? $lama['judul'];
            $isi   = $isi ?? $lama['isi'];
        }
        checkLength($judul);

        $db->updateArticle($id, $judul, $isi);
        respond(200, ['success' => true, 'message' => 'Artikel berhasil diperbarui']);
    }

    /* ---------- DELETE: hapus data ---------- */
    if ($method === 'DELETE') {
        $id = requireId();
        if ($db->deleteArticle($id) < 1) {
            respond(404, ['success' => false, 'message' => 'Artikel tidak ditemukan']);
        }
        respond(200, ['success' => true, 'message' => 'Artikel berhasil dihapus']);
    }
} catch (Throwable $e) {
    // Detail error hanya ke log server, bukan ke client.
    error_log($e->getMessage());
    respond(500, ['success' => false, 'message' => 'Terjadi kesalahan pada server']);
}
