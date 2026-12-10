<?php
session_start();
include("config.php");

$id = $_SESSION['user_id'] ?? ($_GET['id'] ?? 0);

if (isset($_POST['edit'])) {
    $username = trim($_POST['username']);
    $fullname = trim($_POST['fullname']);
    $password = $_POST['password']; 
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);

    $chk = $conn->prepare("SELECT id FROM user WHERE username = ? AND id != ?");
    $chk->execute([$username, $id]);

    if ($chk->fetch()) {
        echo "<script>alert('ชื่อผู้ใช้งาน (Username) นี้มีคนใช้แล้ว กรุณาใช้ชื่ออื่น!'); window.history.back();</script>";
        exit();
    }

        $stmt = $conn->prepare("UPDATE user SET username = ?, fullname = ?, password = ?, email = ?, phone = ?, date = NOW() WHERE id = ?");
        $stmt->execute([$username, $fullname, $password, $email, $phone, $id]);

    echo "<script>alert('แก้ไขข้อมูลสำเร็จ!'); window.location='index_user.php';</script>";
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
        .brand{
            color: #1a6b59;
            font-size: 45px;
        }
        .card{
            background: #fff;
            box-shadow: #1a6b59;
            margin-top: 5%;
            padding: 35px 15px 15px 15px;
            height: 80vh;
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
            width: 70px;
            margin-right: 20px;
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
        .link_1{
            margin-right: 20px;
        }
         .link_2{
            margin-right: 25px;
        }
    </style>
</head>
<body>
    <center>
    <div class="cotainer py-4" style="max-width: 65%">
        <div class="card">
            <h1 class="brand fw-bold">WELCOME</h1>
            <?php
            $sql = "SELECT * FROM user WHERE id='$id'";
            $res = $conn->query($sql);
            $arr = $res->fetch();
            ?>
            <form action="" method="POST">
                <div class="mb-4">
                    <label for="id" class="col-2 col-form-label"></label>
                    <div class="col-10">
                    <input type="text" class="input-box" name="id" placeholder="กรอกชื่อผู้ใช้" value="<?php echo htmlspecialchars($arr['id']);?>">
                    </div>
                </div>

                <div class="mb-4">
                    <label for="username" class="col-2 col-form-label"></label>
                    <div class="col-10">
                    <input type="text" class="input-box" name="username" placeholder="กรอกชื่อผู้ใช้" value="<?php echo htmlspecialchars($arr['username']);?>">
                    </div>
                </div>

                <div class="mb-4">
                    <label for="fullname" class="col-2 col-form-label"></label>
                    <div class="col-10">
                    <input type="text" class="input-box" name="fullname" placeholder="ชื่อ-สกุล" value="<?php echo htmlspecialchars($arr['fullname']);?>">
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="col-2 col-form-label"></label>
                    <div class="col-10">
                    <input type="password" class="input-box" name="password" placeholder="กรอกรหัสผ่าน" value="<?php echo htmlspecialchars($arr['password']);?>">
                    </div>
                </div>

                <div class="mb-4">
                    <label for="confirm_password" class="col-2 col-form-label"></label>
                    <div class="col-10">
                    <input type="password" class="input-box" name="confirm_password" placeholder="กรอกรหัสผ่าน" value="<?php echo htmlspecialchars($arr['username']);?>">
                    </div>
                </div>

                <div class="mb-4">
                    <label for="email" class="col-2 col-form-label"></label>
                    <div class="col-10">
                    <input type="text" class="input-box" name="email" placeholder="กรอกรหัสผ่าน" value="<?php echo htmlspecialchars($arr['email']);?>">
                    </div>
                </div>

                <div class="mb-4">
                    <label for="phone" class="col-2 col-form-label"></label>
                    <div class="col-10">
                    <input type="text" class="input-box" name="phone" placeholder="กรอกรหัสผ่าน" value="<?php echo htmlspecialchars($arr['phone']);?>">
                    </div>
                </div>

                <div class="mb-4">
                    <label for="submit" class="col-2 col-form-label"></label>
                    <div class="col-8">
                    <input type="submit" name="edit" class="btn-solid btn-anim" style="background: #13c4a6;" value="ยืนยัน">
                    <input type="reset" name="reset" class="btn-solid btn-anim" style="background: #e4e1e1;" value="ยกเลิก">
                    </div>
                </div>

            </form>
        </div>
    </div></center>
    
</body>
</html>
