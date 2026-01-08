<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table,th,td
        {
            border:1px solid black;
            border-collapse: collapse;
       
        }
    </style>
</head>
<body>

   <table width="600" cellpadding="5"  border="0" cellspacing="5">
    <tr style="background-color:lightgrey;">
        <th>S.No</th>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Email</th>
        <th>Update</th>
        <th>Delete</th>
    </tr>
   
   <?php
   $i=1;
   foreach ($data as $row)
   {
    echo"<tr>";
    echo"<td>".$i."</td>";
    echo"<td>".$row->first_name."</td>";
    echo"<td>".$row->last_name."</td>";
    echo"<td>".$row->email."</td>"; 
     echo"<td>"."<a href='updatedata?id=".$row->id."'>Update</a>"."</td>";
     echo"<td>"."<a href='deletedata?id=".$row->id."'>Delete</a>"."</td>";
    echo"</tr>";
    $i++;
    
   }
   ?>
</table>
</form>
</body>
</html>