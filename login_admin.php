<?php
session_start();
include("config.php");

if(isset($_POST['login'])){
    if($_POST['username']){
        $stmt = $conn->prepare("SELECT * FROM user WHERE username = :un AND password = :pa AND role = 'admin'");
        $stmt->execute([
            ':un' => trim($_POST['username']),
            ':pa' => trim($_POST['password'])
        ]);
        $row = $stmt->fetch();

        if($row){
            $_SESSION['id'] = $row['id'];
            $_SESSION['admin_user'] = $row['username'];
            $_SESSION['role'] = 'admin';
            header("Location:index_admin.php");
            exit();
        }
    }
        echo "<script>alert('ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง กรุณาตรวจสอบข้อมูลของคุณเเละลองใหม่อีกครั้ง');
        window.location='login_admin.php';
        </script>";
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login_admin</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body{
            background: #fff;
        }
        .card{
            background: #fff;
            box-shadow: #1a6b59;
            margin-top: 25%;
            padding: 35px 15px 15px 15px;
            height: 50vh;
        }
        .input-box{
            width: 100%;
            height: 35px;
            padding: 15px;
            margin-top: 15px;
        }
        .btn-anim{
            transition: transform 0.18s ease;
            background: 0.18s ease;
            box-shadow: 0.18s ease;
            background: #0dd397;
            width: 55px;
        }
        .btn-anim:hover{
            transform: translateY(-4px);
            color: #fff;
            box-shadow: #6dd8b4;
        }
        .btn-anim:active{
            transform: scale(0.97);
            background: #dddddd;
            box-shadow: 0 2px 4px #287061;
        }
    </style>
</head>
<body>
    <center>
    <div class="cotainer py-4" style="max-width: 30%">
        <div class="card">
            <h1 class="brand">WELCOME</h1>
            <form action="" method="POST">
                <div class="mb-4">
                    <label for="username" class="col-2 col-form-label"></label>
                    <div class="col-8">
                    <input type="text" class="input-box" name="username" placeholder="กรอกชื่อผู้ใช้" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="col-2 col-form-label"></label>
                    <div class="col-8">
                    <input type="text" class="input-box" name="password" placeholder="กรอกรหัสผ่าน" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="submit" class="col-2 col-form-label"></label>
                    <div class="col-8">
                    <input type="submit" name="login" class="btn-solid btn-anim" value="LOGIN">
                    <input type="reset" name="reset" class="btn-solid btn-anim" value="ยกเลิก">
                    </div>
                </div>
            </form>
        </div>
    </div></center>
    
</body>
</html>
