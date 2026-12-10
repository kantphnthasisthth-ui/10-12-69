<?php
session_start();
include("config.php");

if(isset($_POST['reset_password'])){
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $new_pass = trim($_POST['new_password']);

    $stmt = $conn->prepare("SELECT * FROM user WHERE username = :un AND email = :em");
    $stmt->execute([
        ':un' => $username,
        ':em' => $email
    ]);
    $row = $stmt->fetch();

    if($row){
        $stmt_update = $conn->prepare("UPDATE user SET password = :pa AND id = :id");
        $stmt_update->execute([
            ':pa' => $new_pass,
            ':id' => $row['id']
        ]);

        if($row['role'] === 'admin'){
            echo "<script>alert('รีเซ็ตรหัสผ่านสำเร็จ!');
            window.location='login_admin.php';
            </script>";
        }else{
            echo "<script>alert('รีเซ็ตรหัสผ่านสำเร็จ!');
            window.location='login_user.php';
            </script>";
        }exit();
    }else{
        echo "<script>alert('รีเซ็ตรหัสผ่านสำเร็จ!');
            </script>";
    }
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
            margin-top: 30%;
            padding-top: 10px;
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
    <div class="cotainer py-4" style="max-width: 35%">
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
                    <label for="new_password" class="col-2 col-form-label"></label>
                    <div class="col-8">
                    <input type="password" class="input-box" name="new_password" placeholder="กรอกรหัสผ่าน" 
                    pattern="(?=.*[A-Za-z])(?=.*\d)(?=.*[\W_].{8,}" title="รหัสผ่านต้องมีไม่ต่ำกว่า 8 ตัวอักษร ตัวเลข เเละอักขระพิเศษ" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="email" class="col-2 col-form-label"></label>
                    <div class="col-8">
                    <input type="text" class="input-box" name="email" placeholder="อีเมล" required>
                    </div>
                </div>


                <div class="mb-4">
                    <label for="submit" class="col-2 col-form-label"></label>
                    <div class="col-8">
                    <input type="submit" name="reset_password" class="btn-solid btn-anim" value="ยืนยัน">
                    <a href="login_user.php" class="btn-solid btn-anim">ยกเลิก</a>
                    </div>
                </div>
            </form>
        </div>
    </div></center>
    
</body>
</html>
