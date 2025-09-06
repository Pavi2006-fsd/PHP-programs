<!DOCTYPE html>
<html>
<head>
    <title>Number Operations</title>
    <style>
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            text-align: center;
        }
        th {
            color:blue;  
          background-color:lightpink;
          }
        td {
            color:red;
            background-color:lightyellow;         
        }
      </style>
<body>
<table style="width:100%">
  <tr>
    <th>Number</th>
    <th>Square</th>
    <th>Cube</th>
    <th>Square Root</th>
    <th>Cube Root</th> 
  </tr>
  
<?php 
    
    for($i=1; $i<=10;$i++)
        {
            $square=$i*$i;
            $cube=$i*$i*$i;
            $s_root=number_format(sqrt($i),3);
            $c_root=number_format(pow($i,1/3),3);
            echo "<tr>
           <td>$i</td>
           <td>$square</td>
           <td>$cube</td>
           <td>$s_root</td>
           <td>$c_root</td>
           </tr>";

        }
?>
</table>   
</body>
</html>

