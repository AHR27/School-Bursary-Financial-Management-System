<?php
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function verify_csrf(): void
{
    $submitted = $_POST['_csrf'] ?? '';
    $known = $_SESSION['_csrf'] ?? '';
    if (!is_string($submitted) || !is_string($known) ||
        $known === '' || !hash_equals($known, $submitted)) {
        http_response_code(419);
        exit('Your form session expired. Please go back and try again.');
    }
}

function flash(string $type, string $message): void
{
    $_SESSION['_flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    $message = $_SESSION['_flash'] ?? null;
    unset($_SESSION['_flash']);
    return $message;
}

function money(float|string|null $amount): string
{
    return 'JMD $' . number_format((float)$amount, 2);
}

function require_post(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Method not allowed.');
    }
}


/** Save safe form fields so they can be restored after validation errors. */
function remember_input(array $values): void
{
    unset($values['_csrf'], $values['password'], $values['password_confirmation'], $values['action'], $values['id']);
    $_SESSION['_old_input'] = $values;
}

/** Read and clear the previously submitted form values. */
function old_input(): array
{
    $values = $_SESSION['_old_input'] ?? [];
    unset($_SESSION['_old_input']);
    return is_array($values) ? $values : [];
}
