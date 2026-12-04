<?php
$players = array(
    "Shubman Gill" => 45000000,
    "Jasprit Bumrah" => 65000000,
    "Suryakumar Yadav" => 35000000,
    "Ravindra Jadeja" => 55000000,
    "Sanju Samson" => 30000000
);
arsort($players);
?>
<html>
<body style="background:#E8F5E9;font-family:Arial;">
<h2 align="center">Indian Cricket Players Salary</h2>
<table border="1" cellpadding="10" align="center"
style="background:white;">
<tr>
<th>Sl no</th>
<th>Player Name</th>
<th>Salary (Rs.)</th>
</tr>
<?php
$i = 1;
foreach($players as $name => $salary)
{
?>
<tr>
<td><?php echo $i; ?></td>
<td><?php echo $name; ?></td>
<td><?php echo number_format($salary); ?></td>
</tr>
<?php
$i++;
}
?>
</table>
</body>
</html>

