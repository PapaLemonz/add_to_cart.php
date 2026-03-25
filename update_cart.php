<?php
session_start();

// Validate inputs
$id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
$action = filter_input(INPUT_POST, 'action', FILTER_SANITIZE_SPECIAL_CHARS);

if (!$id || $id < 1 || !isset($_SESSION['cart'][$id])) {
    header("Location: index.php");
    exit;
}

// Whitelist allowed actions
$allowed_actions = ['increase', 'decrease', 'remove'];
if (!in_array($action, $allowed_actions, true)) {
    header("Location: index.php");
    exit;
}

switch ($action) {
    case 'increase':
        $_SESSION['cart'][$id]++;
        break;

    case 'decrease':
        $_SESSION['cart'][$id]--;
        if ($_SESSION['cart'][$id] <= 0) {
            unset($_SESSION['cart'][$id]);
        }
        break;

    case 'remove':
        unset($_SESSION['cart'][$id]);
        break;
}

header("Location: index.php");
exit;
