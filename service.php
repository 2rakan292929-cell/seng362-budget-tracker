<?php
require 'db.php';
session_start();

function checkAuth() {
    if (!isset($_SESSION['uid'])) {
        header("Location: login.php");
        exit;
    }
    return (int)$_SESSION['uid'];
}

function loginUser($username, $password) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT id, password FROM users WHERE username = ? LIMIT 1");
    $stmt->execute([trim($username)]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['uid'] = (int)$user['id'];
        return true;
    }
    return false;
}

function getData($uid) {
    global $pdo;
    $stmtB = $pdo->prepare("SELECT budget FROM users WHERE id = ?");
    $stmtB->execute([$uid]);
    $b = (float)$stmtB->fetchColumn();

    $stmtE = $pdo->prepare("SELECT * FROM expenses WHERE user_id = ? ORDER BY id DESC");
    $stmtE->execute([$uid]);
    $rows = $stmtE->fetchAll(PDO::FETCH_ASSOC);

    $spent = array_sum(array_column($rows, 'amount'));
    return ['budget' => $b, 'spent' => $spent, 'left' => $b - $spent, 'rows' => $rows];
}

function addExp($uid, $t, $a, $d) {
    global $pdo;
    if (trim($t) === '' || $a <= 0 || empty($d)) return "Invalid input";
    $stmt = $pdo->prepare("INSERT INTO expenses (user_id, title, amount, exp_date) VALUES (?, ?, ?, ?)");
    $stmt->execute([$uid, trim($t), $a, $d]);
    return null;
}

function updExp($id, $uid, $t, $a, $d) {
    global $pdo;
    if (trim($t) === '' || $a <= 0 || empty($d)) return;
    $stmt = $pdo->prepare("UPDATE expenses SET title = ?, amount = ?, exp_date = ? WHERE id = ? AND user_id = ?");
    $stmt->execute([trim($t), $a, $d, $id, $uid]);
}

function delExp($id, $uid) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM expenses WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $uid]);
}