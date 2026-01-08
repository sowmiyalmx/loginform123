<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $i=1;
    foreach($data as $row)
    {
     ?>

    

<form method="post" >
    <table   cellpadding="5" cellspacing="5">
        <tr><td >First Name</td>
            
            <td width="329"><input type="text" name="first_name"  placeholder="Enter First Name" value="<?php echo $row->first_name; ?>"/>
            </td>

           
        </tr>
        <tr>
            <td>Last Name</td>
           <td>
             <input type="text" name="last_name"  placeholder="Enter Last Name"value="<?php echo $row->last_name; ?>"/></td>

        </tr>
    <tr>
        <td>Email</td>
        <td><input type="text" name="email"  placeholder="Enter Email" value="<?php echo $row->email; ?>"/></td>
    </tr>
    
    <tr>
        <td>
            <input type="submit" name="update" value="Update Data">
        </td>
</table>
</form>
<?php }
    ?>

</body>
</html>