<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercise 1: Getting Started with PHP - Martin</title>
</head>
<body>
<p> <h3> PHP Output </h3> </p> 
<?php
    echo "<p>Hello, World! My name is David</p>";
?>
<p> <h3> PHP Variable </h3> </p> 
<?php 
$title = "PHP is interesting"; 
    echo "<h4> $title </h4>"; 
?> 
<p> <h3> Representing grades </h3> </p> 


<?php 
$g1 = 5; 
$g2 = 4;
$g3 = 5;
echo "
<table border 1>
     <tr>
        <th>S.n.</th>
        <th>Name</th>
        <th>Grade</th>
    </tr>
    <tr>
        <td>1</td>
        <td>John</td>
        <td> $g1 </td>
    </tr>
    <tr>
        <td>2</td>
        <td>Alice</td>
        <td> $g2 </td>
    </tr>
    <tr>
        <td>3</td>
        <td>Bob</td>
        <td> $g3 </td>
</table>"
?>

<img src="environment.png" alt="Dev environment" width="1000" height="1000"> 



</body>
</html>
