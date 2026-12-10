<?php

include("config.php");

$id = $_GET['id'] ?? 0;

if(isset($_POST['edit'])){
    $username = trim($_POST['username']);
    $fullname = trim($_POST['fullname']);
    $password = trim($_POST['password']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    
    $chk_user = $conn->prepare("SELECT * FROM user WHERE username = ? AND id != ?");
    $chk_user->execute([$username, $id]);

    $chk_submit = $conn->prepare("SELECT * FROM submit_user WHERE username = ?");
    $chk_submit->execute([$username]);

    if($chk_user->fetch() || $chk_submit->fetch()){
        echo "ชื่อผู้ใช้นี้มีอยู่ในระบบเเล้ว กรุณาลองใหม่อีกครั้ง!!');
        window.history.back();
        </script>";
        exit();
    }

    $stmt = $conn->prepare("UPDATE user SET username = ?, fullname = ?, password = ?, email = ?, phone = ?, date = NOW() WHERE id = ?");                    
    $stmt->execute([$username, $fullname, $password, $email, $phone, $id]);

    echo "<script>alert('บันทึกข้อมูลการสมัครสมาชิกสำเร็จ กรุณารอการอนุมัติจากผู้ดูเเลระบบ');
    window.location='add_user.php';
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
        
        body{
            background: #fff;
        }
        .brand{
            color: #1a6b59;
            font-size: 45px;
        }
        .btn-anim{
            transition: transform 0.18s ease;
            background: 0.18s ease;
            box-shadow: 0.18s ease;
            width: 80px;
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
    <div class="container-fluid p-4">
        <div class="card">
            <h1 class="brand fw-bold">Edit_user_admin</h1>
            <?php
            $sql = "SELECT * FROM user WHERE id='$id'";
            $res = $conn->query($sql);
            $arr = $res->fetch();
            ?>

            <form action="" method="POST">

                <div class="mb-4">
                    <label for="id" class="col-form-label"></label>
                    <div class="mb-3">
                    <input type="text" class="form-control" name="id" placeholder="กรอกชื่อผู้ใช้" value="<?php echo $arr['id'];?>">
                    </div>
                </div>

                <div class="mb-4">
                    <label for="username" class="col-form-label"></label>
                    <div class="mb-3">
                    <input type="text" class="form-control" name="username" placeholder="กรอกชื่อผู้ใช้" value="<?php echo $arr['username'];?>">
                    </div>
                </div>


                <div class="mb-4">
                    <label for="fullname" class="col-form-label"></label>
                    <div class="mb-3">
                    <input type="text" class="form-control" name="fullname" placeholder="ชื่อ-สกุล" value="<?php echo $arr['fullname'];?>">
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="col-form-label"></label>
                    <div class="mb-3">
                    <input type="password" class="form-control" name="password" placeholder="กรอกรหัสผ่าน" value="<?php echo $arr['password'];?>">
                    </div>
                </div>


                <div class="mb-4">
                    <label for="email" class="col-form-label"></label>
                    <div class="mb-3">
                    <input type="text" class="form-control" name="email" placeholder="อีเมล" value="<?php echo $arr['email'];?>">
                    </div>
                </div>

                <div class="mb-4">
                    <label for="phone" class="col-form-label"></label>
                    <div class="mb-3">
                    <input type="text" class="form-control" name="phone" placeholder="เบอร์โทร" value="<?php echo $arr['phone'];?>">
                    </div>
                </div>

                <div class="mb-4">
                    <label for="submit" class="col-form-label"></label>
                    <div class="mb-3">
                    <input type="submit" name="edit" class="btn-solid btn-anim" style="background: #13c4a6;" value="ยืนยัน">
                    <input type="reset" name="reset" class="btn-solid btn-anim" style="background: #e4e1e1;" value="ยกเลิก">
                    </div>
                </div>
            </form>
            <hr>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>ชื่อ-สกุล</th>
                        <th>รหัสผ่าน</th>
                        <th>Email</th>
                        <th>เบอร์โทร</th>
                        <th>Point</th>
                        <th>Date</th>
                        <th>Manage</th>
                    </tr>
                </thead>
                <?php
                $sql = "SELECT * FROM user";
                $res = $conn->query($sql);
                while($arr = $res->fetch()){
                    ?>
                <tbody>
                    <tr>
                        <td><?php echo $arr['id'];?></td>
                        <td><?php echo $arr['username'];?></td>
                        <td><?php echo $arr['fullname'];?></td>
                        <td><?php echo $arr['password'];?></td>
                        <td><?php echo $arr['email'];?></td>
                        <td><?php echo $arr['phone'];?></td>
                        <td><?php echo $arr['point'];?></td>
                        <td><?php echo $arr['date'];?></td>
                        <td><a href="delete_user.php?id=<?php echo $arr['id'];?>" 
                        class="btn-solid btn-sm  theme-danger" onclick="return confirm('คุณแน่ใจว่าต้องการลบข้อมูลผู้ใช้รายนี้หรือไม่!');"?>Delete</a>
                        <a href="edit_user.php?id=<?php echo $arr['id'];?>"
                        class="btn-solid btn-sm theme-warning">Edit</a></td>
                    </tr>
                </tbody>
                <?php
                }
                ?>
            </table>
        </div>
    </div></center>
    
</body>
</html>
