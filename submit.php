<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Submitted Details</title>

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <style>
        body {
            background: #6a5acd;
            font-family: "Poppins", sans-serif;
            color: #fff;
            padding: 40px;
        }
        .box {
            width: 60%;
            margin: auto;
            background: #ffffff22;
            padding: 25px;
            border-radius: 15px;
            backdrop-filter: blur(10px);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        p {
            font-size: 18px;
            margin: 10px 0;
            background: #ffffff33;
            padding: 12px;
            border-radius: 10px;
        }
        span {
            font-weight: bold;
            color: yellow;
        }
    </style>
</head>

<body>

<div class="box">
    <h2><span class="material-icons">done_all</span> Submission Successful</h2>

    <p>Name: <span><?php echo $_POST["name"]; ?></span></p>
    <p>Email: <span><?php echo $_POST["email"]; ?></span></p>
    <p>Phone: <span><?php echo $_POST["phone"]; ?></span></p>
    <p>Gender: <span><?php echo $_POST["gender"]; ?></span></p>
    <p>Address: <span><?php echo $_POST["address"]; ?></span></p>
</div>

</body>
</html>
