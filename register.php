<?php
include("config.php");
if(isset($_POST['submit'])){
    $username = trim($_POST['username']);
    $fullname = trim($_POST['fullname']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    
    if($password !== $confirm_password){
        echo "<script>alert('รหัสผ่านไม่ตรงกันกรุณากรอกรหัสผ่านใหม่อีกครั้ง!!');
        window.history.back();
        </script>";
        exit();
    }

    $chk_user = $conn->prepare("SELECT * FROM user WHERE username = ?");
    $chk_user->execute([$username]);

    $chk_submit = $conn->prepare("SELECT * FROM submit_user WHERE username = ?");
    $chk_submit->execute([$username]);

    if($chk_user->fetch() || $chk_submit->fetch()){
        echo "ชื่อผู้ใช้นี้มีอยู่ในระบบเเล้ว กรุณาลองใหม่อีกครั้ง!!');
        window.history.back();
        </script>";
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO submit_user(username,fullname,password,email,phone,date)
                          VALUES(?, ?, ?, ?, ?, NOW())");
    $stmt->execute([$username,$fullname,$password,$email,$phone]);

    echo "<script>alert('บันทึกข้อมูลการสมัครสมาชิกสำเร็จ กรุณารอการอนุมัติจากผู้ดูเเลระบบ');
    window.location='login_user.php';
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
            margin-top: 15%;
            padding-top: 10px;
            height: 80vh;
        }
        .input-box{
            width: 100%;
            height: 35px;
            padding: 15px;
            margin-top: 15px;
            border-radius: 8px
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
                    <div class="col-10">
                    <input type="text" class="input-box" name="username" placeholder="กรอกชื่อผู้ใช้" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="fullname" class="col-2 col-form-label"></label>
                    <div class="col-10">
                    <input type="text" class="input-box" name="fullname" placeholder="ชื่อ-สกุล" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="col-2 col-form-label"></label>
                    <div class="col-10">
                    <input type="password" class="input-box" name="password" placeholder="กรอกรหัสผ่าน" 
                    pattern="(?=.*[A-Za-z])(?=.*\d)(?=.*[\W_].{8,}" title="รหัสผ่านต้องมีไม่ต่ำกว่า 8 ตัวอักษร ตัวเลข เเละอักขระพิเศษ" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="confirm_password" class="col-2 col-form-label"></label>
                    <div class="col-10">
                    <input type="password" class="input-box" name="confirm_password" placeholder="ยืนยันรหัสผ่าน" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="email" class="col-2 col-form-label"></label>
                    <div class="col-10">
                    <input type="text" class="input-box" name="email" placeholder="Email" required>
                    </div>
                </div>

                 <div class="mb-4">
                    <label for="phone" class="col-2 col-form-label"></label>
                    <div class="col-10">
                    <input type="text" class="input-box" name="phone" placeholder="เบอร์โทร" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="submit" class="col-2 col-form-label"></label>
                    <div class="col-8">
                    <input type="submit" name="submit" class="btn-solid btn-anim" value="ยืนยัน">
                    <a href="login_user.php" class="btn-solid btn-anim">ยกเลิก</a>
                    </div>
                </div>
            </form>
        </div>
    </div></center>
    
</body>
</html>
