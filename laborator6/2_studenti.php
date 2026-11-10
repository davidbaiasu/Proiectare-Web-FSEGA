<!DOCTYPE html>
<html>

<head>
    <title>Lecția 2 - Liste și Tabele</title>
    <style>
        table {
            border-collapse: collapse;
        }

        h2 {
            text-shadow: 1px 1px #9e8d8d;
            background-color: orange;
            width: 30%;
        }

        ul{
            list-style-type: "\1F642";
        }

        td,
        th {
            border: 1px solid black;
            padding: 5px;
        }
        th {
            background-color: lightblue;
        }
        td {
            background-color: #f2f3f5;
        }
    </style>
</head>

<body>
    <?php
        
        $studenti = [
            ['nume' => 'Popescu Ion', 'nota' => 9],
            ['nume' => 'Ionescu Maria', 'nota' => 10],
            ['nume' => 'Georgescu Dan', 'nota' => 8]
        ];

        function compareNotaStudent($a, $b){
            return (int)$b['nota'] <=> (int)$a['nota'];
        }

        if(isset($_POST['submit'])){
            usort($studenti, "compareNotaStudent");
        }

    ?>
    <h2>Listă studenți:</h2>
    <ul>
        <?php foreach ($studenti as $student): ?>
            <li><?php echo $student['nume']; ?></li>
        <?php endforeach; ?>
    </ul>
    <h2>Tabel note:</h2>
    <table>
        <tr>
            <th>Nume</th>
            <th>Notă</th>
        </tr>
        <?php foreach ($studenti as $student): ?>
            <tr>
                <td><?php echo $student['nume']; ?></td>
                <td><?php echo $student['nota']; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <form method="POST">
        <input type="submit" name="submit" value="Sorteaza">
    </form>
    
</body>

</html>