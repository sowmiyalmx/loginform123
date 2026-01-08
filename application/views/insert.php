<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<form method="post" action="<?=base_url('crud/savedata')?>">
    <table   cellpadding="5" cellspacing="5">
        <tr><td >First Name</td>
            
            <td width="329"><input type="text" name="first_name" placeholder="Enter First Name">
            </td>

           
        </tr>
        <tr>
            <td>Last Name</td>
           <td>
             <input type="text" name="last_name" placeholder="Enter Last Name"></td>

        </tr>
    <tr>
        <td>Email</td>
        <td><input type="text" name="email" placeholder="Enter Email"></td>
    </tr>
    
   <tr>
    <td> <input type="submit" name="save" value="Save Data"></td>
   </tr>
</table>
</form>
</body>
</html>