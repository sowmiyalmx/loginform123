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
    }p{
        margin: 0 0 8px;
        text-align: center;
        font-size: 14px;
        color: black
    }

    body {
        margin: 0;
        height: 100vh;
        background: #f4f6f8;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    form {
        width: 100%;
        max-width: 400px;
    }

    .container {
        background: #ffffff;
        padding: 32px;
        border-radius: 8px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }

    h1 {
        margin: 0;
        text-align: center;
        font-size: 24px;
        color: #222;
    }

    .container p {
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
    }

    input:focus {
        outline: none;
        border-color: #2f80ed;
        box-shadow: 0 0 0 2px rgba(47,128,237,0.15);
    }

    .registerbtn {
        width: 100%;
        padding: 11px;
        background: #2f80ed;
        color: #fff;
        border: none;
        border-radius: 5px;
        font-size: 15px;
        cursor: pointer;
        margin-top: 15px;
    }

    .registerbtn:hover {
        background: #256edc;
    }

    .signin-link {
        text-align: center;
        font-size: 13px;
        margin-top: 18px;
        color: #666;
    }

    .signin-link a {
        color: #2f80ed;
        text-decoration: none;
    }

    .signin-link a:hover {
        text-decoration: underline;
    }
    .ab{
        color:black;
        font-size:20px;

    }
</style>

</head>
<body>
    <form  method="post" action="<?=base_url('user/register')?>">
        <div class="container">
            <h1>Register</h1>
            <p>Please fill this form to create an account</p>
           <br>
        <div>
            <label for="name" class="ab">Name : </label>
        <input type="text" placeholder="Enter Name" name="name" placeholder="Enter name" id="name" required>
        </div><br>
        <div>
        <label for="email" class="ab">Email : </label>
        <input type="email" placeholder="Enter Email" name="email" id="email" required>
        </div><br>
        <div>
        <label for="password" class="ab">Password : </label>  
        <input type="password" placeholder="Enter Password" name="password" id="password" required>
        </div><br>
       <br>
        <button type="submit" class="registerbtn">Register</button>
        

        </div>
        <div>
            <p>Already have an account? <a href='user/signup'>Sign in</a>.</p>
        </div>
    </form>
</body>
</html>