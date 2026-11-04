<!DOCTYPE html>
<html>
<head>
 <title>Lecția 2 - Liste și Tabele</title>
 <style>
 table { border-collapse: collapse; }
 td, th { border: 1px solid black; padding: 5px; }
 </style>
</head>
<body>
 <?php
 // Array cu date
 $studenti = [
 ['nume' => 'Popescu Ion', 'nota' => 9],
 ['nume' => 'Ionescu Maria', 'nota' => 10],
 ['nume' => 'Georgescu Dan', 'nota' => 8]
 ];
 ?>
 <!-- Listă dinamică -->
 <h2>Listă studenți:</h2>
 <ul>
 <?php foreach($studenti as $student): ?>
 <li><?php echo $student['nume']; ?></li>
 <?php endforeach; ?>
 </ul>
 <!-- Tabel dinamic -->
 <h2>Tabel note:</h2>
 <table>
 <tr>
 <th>Nume</th>
 <th>Notă</th>
 </tr>
 <?php foreach($studenti as $student): ?>
 <tr>
 <td><?php echo $student['nume']; ?></td>
 <td><?php echo $student['nota']; ?></td>
 </tr>
 <?php endforeach; ?>
 </table>
</body>
</html>