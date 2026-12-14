<?php
// Fungsi bantu umum.

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function url(string $path = ""): string
{
    return (defined("BASE_URL") ? BASE_URL : "") . "/" . ltrim($path, "/");
}

function redirect(string $path): void
{
    header("Location: " . url($path));
    exit;
}

function set_flash(string $type, string $message): void
{
    $_SESSION["flash"] = ["type" => $type, "message" => $message];
}

function get_flash(): ?array
{
    if (!isset($_SESSION["flash"])) return null;
    $flash = $_SESSION["flash"];
    unset($_SESSION["flash"]);
    return $flash;
}
