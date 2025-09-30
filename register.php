<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<style>
    body{
        font-family: Arial, Helvetica, sans-serif;
        background: #f4f6f9;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }
    .card{
        width: 300px;
        background: #fff;
        padding: 25px;
        border-radius: 15px;
    }
    h2{
        text-align: center;
        margin-bottom: 20px;
        color: #333;
    }
    label{
        font-weight: bold;
        display: block;
        margin-bottom: 5px;
        margin-top: 10px;
        color: #555;
    }
    input{
        width: 280px;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
        margin-bottom: 10px;
        font-size: 15px;
    }
    button{
        width: 100%;
        padding: 10px;
        background: #10d43aff;
        border: none;
        border-radius: 5px;
        color: #fff;
        font-weight: bold;
        cursor: pointer;
        margin-top: 10px;
    }
    button:hover{
        background: #0056b3;
    }
    .link {
      text-align: center;
      margin-top: 15px;
      font-size: 14px;
    }
    .link a {
      color: #007bff;
      text-decoration: none;
    }
    .link a:hover {
      text-decoration: underline;
    }
    .alert {
      margin-top: 15px;
      padding: 10px;
      border-radius: 6px;
      font-size: 14px;
      text-align: center;
    }
</style>
<body>
    <div class="card">
        <h2>Register</h2>
        <form action="login.php" method="post">
            <label for="">Username</label>
            <input type="text" name="username">
            <label for="">Email</label>
            <input type="text" name="email">
            <label for="">Password</label>
            <input type="password" name="password">
            <button>Register</button>
        </form>
        <div class="link">
            Sudah punya akun? <a href="login.php">Login</a>
        </div>
    </div>
</body>
</html>