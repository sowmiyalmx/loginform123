<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
    * {
        box-sizing: border-box;
        font-family: "Segoe UI", Tahoma, sans-serif;
    }

    body {
        margin: 0;
        height: 100vh;
        background: #f4f6f8;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .page-wrapper {
        width: 100%;
        max-width: 400px;
        padding: 20px;
    }

    .card {
        background: #ffffff;
        padding: 32px;
        border-radius: 8px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }

    h1 {
        margin: 0;
        text-align: center;
        font-size: 22px;
        color: #222;
    }

    .subtitle {
        text-align: center;
        font-size: 14px;
        color: #777;
        margin: 8px 0 22px;
    }

    label {
        display: block;
        font-size: 13px;
        color: #555;
        margin-bottom: 6px;
    }

    input[type="password"] {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #dcdcdc;
        border-radius: 5px;
        font-size: 14px;
        margin-bottom: 16px;
    }

    input:focus {
        outline: none;
        border-color: #2f80ed;
        box-shadow: 0 0 0 2px rgba(47,128,237,0.15);
    }

    input[type="submit"] {
        width: 100%;
        padding: 11px;
        background: #2f80ed;
        color: #fff;
        border: none;
        border-radius: 5px;
        font-size: 15px;
        cursor: pointer;
        margin-top: 10px;
    }

    input[type="submit"]:hover {
        background: #256edc;
    }

    .errors {
        background: #fdecea;
        color: #b42318;
        padding: 10px;
        border-radius: 5px;
        font-size: 13px;
        margin-bottom: 15px;
    }
    #old_password,#new_password,#confirm_password{
        margin-bottom:20px;
        color:black;
        font-size:16px;
        padding-right: 40px;
    }
    .op,.np,.cp{
        font-size:18px;
        font-weight:bold;
    }
     body {
            margin: 0;
            height: 100vh;
            background: #f4f6f8;
            display: flex;
            align-items: center;
            justify-content: center;
        }
         .container {
        background: #ffffff;
        padding: 100px;
        border-radius: 8px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
         }
        
</style>

</head>
<body>
  <div><?php echo validation_errors() ?>
<?php if(isset($message))
{
    echo $message;
} 
?></div>
    <div class="container">
        <form  method="post" action="<?= base_url('user/update_password') ?>" >
            <label for="current_password" class="op">Old Password:</label><br>
            <input type="password" id="old_password" name="old_password" placeholder="Old  password" required><br><br>



            <label for="new_password" class="np"> Password:</label><br>
            <input type="password" id="new_password" placeholder="New Password" name="new_password" required><br><br>


            <label for="confirm_password" class="cp">Confirm Password:</label><br>
            <input type="password" id="confirm_password" placeholder="Confirm Password" name="confirm_password" required><br><br>

            <input type="submit" value="Change Password" >
        </form>
    </div>
    
</body>
</html>