<html>
<head>
    <title>Student Name Sorting</title>
    <style>
        body {
            font-family: Arial;
            background-color: lightgray;
        }
        h2 {
            color: blue;
        }
    </style>
</head>
<body>
<h2>Student Name Sorting Using PHP</h2>
<?php
$students = array("Rahul", "Anu", "John", "Meera", "Arun");
echo "Original Array:<br>";
print_r($students);
asort($students);
echo "<br><br>Ascending Order:<br>";
print_r($students);
arsort($students);
echo "<br><br>Descending Order:<br>";
print_r($students);
?>
</body>
</html>

