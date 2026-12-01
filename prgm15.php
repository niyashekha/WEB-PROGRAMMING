
<?php
// Array to store Indian cricket players
$players = array(
    "Rohit Sharma",
    "Virat Kohli",
    "KL Rahul",
    "Shubman Gill",
    "Hardik Pandya",
    "Ravindra Jadeja",
    "Rishabh Pant",
    "Jasprit Bumrah",
    "Suryakumar Yadav",
    "Mohammed Shami"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Indian Cricket Players</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #edf1f5;
            padding: 20px;
        }

        h2 {
            text-align: center;
            color: green;
        }

        table {
            width: 60%;
            margin: auto;
            border-collapse: collapse;
            background-color: white;
        }

        th, td {
            border: 1px solid #999;
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: green;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #e7f3ec;
        }
    </style>
</head>
<body>
    <h2>Indian Cricket Players</h2>
    <table>
        <tr>
            <th>Sl. No.</th>
            <th>Player Name</th>
        </tr>
        <?php
        $i = 1;
        foreach ($players as $player) {
            echo "<tr>";
            echo "<td>" . $i . "</td>";
            echo "<td>" . $player . "</td>";
            echo "</tr>";

            $i++;
        }
        ?>
    </table>
</body>
</html>

