<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login page for user</title>
    <style>
        form{
            border:1px solid brown;
            margin-left:600px;
            width:300px;
            margin-top:200px;
            padding-left:40px;
            padding:10px;
            box-shadow:2px 3px 1px 2px gray;
           height:auto;
        }
        button{
            width: 30%;
            height:25px;
            margin-left:100px;
            background-color:blue;
            font-size:19px;

        }
        input{
            margin-top:20px;
            padding:2px;
            margin-left:30px;
        }
    </style>
</head>
<body>
    <form action="loginphp.php" method="post">
        EMAIL:   <br><input type="Email" name="email"> <br><br><br>
        PASSWORD:<br><input type="password" name="password"><br><br><br>
        <button type="submite" name="submite">login</button>
        </form>
</body>
</html>