<?php
if (isset($_POST['login'])) {
    $sid = trim($_POST['sesiune'] ?? '');
    if ($sid !== '' && preg_match('/^[A-Za-z0-9,-]{1,128}$/', $sid)) {
        session_id($sid);
    }
}

session_start();

if (isset($_POST['login'])) {
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

if (isset($_POST['logout'])) {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

if (!isset($_SESSION['tasks'])) {
    $_SESSION['tasks'] = [];
}

$changed = false;

if (isset($_GET['add_task'])) {
    $task = trim($_GET['task'] ?? '');
    if ($task !== '') {
        $_SESSION['tasks'][] = ['text' => $task, 'completed' => false];
    }
    $changed = true;
}

if (isset($_GET['delete'])) {
    $i = (int)$_GET['delete'];
    if (isset($_SESSION['tasks'][$i])) {
        unset($_SESSION['tasks'][$i]);
        $_SESSION['tasks'] = array_values($_SESSION['tasks']);
    }
    $changed = true;
}

if (isset($_GET['complete'])) {
    $i = (int)$_GET['complete'];
    if (isset($_SESSION['tasks'][$i])) {
        $_SESSION['tasks'][$i]['completed'] = true;
    }
    $changed = true;
}

if ($changed) {
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Listă de Sarcini</title>
    <style>
        .completed { text-decoration: line-through; color: gray; }
        .task { margin: 10px 0; }
    </style>
</head>
<body>
    <p>ID-ul sesiunii curente este: <strong><?= htmlspecialchars(session_id()) ?></strong></p>

    <h1>Listă de Sarcini</h1>
    <form method="get">
        <input type="text" name="task" placeholder="Adaugă o sarcină nouă">
        <button type="submit" name="add_task" value="1">Adaugă</button>
    </form>

    <h2>Sarcini:</h2>
    <?php foreach ($_SESSION['tasks'] as $index => $task): ?>
        <div class="task <?= $task['completed'] ? 'completed' : '' ?>">
            <?= htmlspecialchars($task['text']) ?>
            <?php if (!$task['completed']): ?>
                <a href="?complete=<?= $index ?>">[Completat]</a>
            <?php endif; ?>
            <a href="?delete=<?= $index ?>">[Șterge]</a>
        </div>
    <?php endforeach; ?>

    <form method="post">
        <label>Introduceți id sesiune <input type="text" name="sesiune"></label>
        <input type="submit" name="login" value="Login">
        <input type="submit" name="logout" value="Logout">
    </form>
</body>
</html>