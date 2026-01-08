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

        .container {
            width: 100%;
            max-width: 380px;
        }

        .form-card {
            background: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }

        h1 {
            margin: 0 0 8px;
            text-align: center;
            font-size: 24px;
            color: #222;
        }

        .subtitle {
            text-align: center;
            font-size: 14px;
            color: #777;
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-size: 13px;
            color: #555;
            margin-bottom: 6px;
        }

        input[type="text"],
        input[type="email"],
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
        .sm{
            font-size: 25px;
        }
         .container {
        background: #ffffff;
        padding: 32px;
        border-radius: 8px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
         }
        
    </style>

</head>

<body>  
   
    <div><?php echo validation_errors(); ?>

    </div>
    
   
    <div class="container">
        <form  method="post" action="<?= base_url('user/submit') ?>" >
            <label for="username" class="sm">Username:</label><br>
            <input type="text" id="name" placeholder="Enter Name" name="name" ><br><br>
            <label for="email" class="sm">Email:</label><br>
            <input type="email" id="email" name="email" placeholder="Enter Mail" ><br><br>
            <label for="password" class="sm">Password:</label><br>
            <input type="password" id="pass" name="password" placeholder="Enter password" ><br><br>
            <input type="submit" value="Submit">
        </form>

    </div>
</body>
</html>