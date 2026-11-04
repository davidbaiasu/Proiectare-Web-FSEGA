<?php
session_start();
// Inițializare array sarcini
if(!isset($_SESSION['tasks'])) {
 $_SESSION['tasks'] = [];
}
// Adăugare sarcină nouă
if(isset($_POST['add_task'])) {
 $task = trim($_POST['task']);
 if(!empty($task)) {
 $_SESSION['tasks'][] = [
 'text' => $task,
 'completed' => false
 ];
 }
}
// Ștergere sarcină
if(isset($_GET['delete'])) {
 unset($_SESSION['tasks'][$_GET['delete']]);
 $_SESSION['tasks'] = array_values($_SESSION['tasks']);
}
// Marcare ca terminat
if(isset($_GET['complete'])) {
 $_SESSION['tasks'][$_GET['complete']]['completed'] = true;
}
?>
<!DOCTYPE html>
<html>
<head>
 <title>Listă de Sarcini</title>
 <style>
 .completed { text-decoration: line-through; color: gray; }
 .task { margin: 10px 0; }
 </style>
</head>
<body>
 <h1>Listă de Sarcini</h1>
 <form method="post">
 <input type="text" name="task" placeholder="Adaugă o sarcină nouă">
 <button type="submit" name="add_task">Adaugă</button>
 </form>
 <h2>Sarcini:</h2>
 <?php foreach($_SESSION['tasks'] as $index => $task): ?>
 <div class="task <?php echo $task['completed'] ? 'completed' : ''; ?>">
 <?php echo htmlspecialchars($task['text']); ?>
 <?php if(!$task['completed']): ?>
 <a href="?complete=<?php echo $index; ?>">[Completat]</a>
 <?php endif; ?>
 <a href="?delete=<?php echo $index; ?>">[Șterge]</a>
 </div>
 <?php endforeach; ?>
</body>
</html>