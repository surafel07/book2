<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> the first php code</title>
    <style>
        form{
            width: 470px;
            border-radius:9px;
            height:580px;
            font-size:large;
            border:1px solid black;
            margin-left:500px;
            margin-top:60px;
            padding-left:90px;
        }
        input{
            margin-left:30px;
            border-radius:5px;
            margin-top:10px;

        }
        button{
            width:95%;
            background-color:blue;
            height:40px;
            border-radius:8px;
            padding-left:20px;
            font-size:large;
            font-weight:600px;
            margin-top:30px;
            margin-left:-30px;
        }
        P{
            margin-left:-70px;
        }
    </style>
</head>
<body>
     
    <form action="sign.php" method="post" enctype="multipart/form-data"><br><br>
        NAME:     <br><input type="text" name="name"> <br><br><br>
        FATHER NAME: <br> <input type="text" name="fathername"><br><br><br>
        EMAIL:   <br><input type="Email" name="email"> <br><br><br>
        PASSWORD:<br><input type="password" name="password"><br><br><br>
        PICTURE: <br> <input type="file" name="image"> <br>
        <button type="submite" name="submite"> Submite</button>
        <p>Have you account? <a href="login.php">click here</a></p>
    </form>
</body>
</html>