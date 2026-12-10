<?php
include("config.php");

if (isset($_POST['submit'])) {
    $title  = trim($_POST['title']);
    $detail = trim($_POST['detail']);
    $img    = basename($_FILES['img']['name']);

    if (!empty($img)) {
        move_uploaded_file($_FILES['img']['tmp_name'], "image/" . $img);
    }

    $stmt = $conn->prepare("INSERT INTO promotion (title, detail, img) VALUES (?, ?, ?)");
    $stmt->execute([$title, $detail, $img]);

    echo "<script>
        alert('บันทึกข้อมูลสำเร็จ!');
        window.location='add_promotion.php';
    </script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>add_promotion</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <style>
       
        body{
            background: #fff;
        }
        .brand{
            color: #1a6b59;
            font-size: 45px;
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
    <div class="container-fluid p-4">
        <div class="card shadow rounded-4 p-4">
            
            <h2>PROMOTION</h2>
            <hr>
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="mb-4">
                    <label for="title" class="col-form-label"></label>
                    <div class="mb-3">
                    <input type="text" class="form-control" name="title" placeholder="โปรโมชั่น" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="detail" class="col-form-label"></label>
                    <div class="mb-3">
                    <input type="text" class="form-control" name="detail" placeholder="รายละเอียด" required>
                    </div>
                </div>

                
                <div class="mb-4">
                    <label for="img" class="col-form-label"></label>
                    <div class="mb-3">
                    <input type="file" class="form-control" name="img" placeholder="รายละเอียด" required>
                    </div>
                </div>


                <div class="mb-4">
                    <label for="submit" class="col-form-label"></label>
                    <div class="mb-3">
                    <input type="submit" name="submit" class="btn-solid btn-anim" style="background: #13c4a6;" value="ยืนยัน">
                    <input type="reset" name="reset" class="btn-solid btn-anim" style="background: #e4e1e1;" value="ยกเลิก">
                    </div>
                </div>

            </form>
            <hr>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>โปรโมชั่น</th>
                        <th>รายละเอียด</th>
                        <th>รูปภาพ</th>
                        <th>Manage</th>
                    </tr>
                </thead>
                <?php
                $sql = "SELECT * FROM promotion";
                $res = $conn->query($sql);
                while($arr = $res->fetch()){
                    ?>
                <tbody>
                    <tr>
                        <td><?php echo $arr['id'];?></td>
                        <td><?php echo $arr['title'];?></td>
                        <td><?php echo $arr['detail'];?></td>
                        <td><img src="image/<?php echo $arr['img'];?>" alt="" width="70" class="roundedd"/></td>
                        <td><a href="delete_promotionr.php?id=<?php echo $arr['id'];?>" 
                        class="btn-solid btn-sm  theme-danger" onclick="return confirm('คุณแน่ใจว่าต้องการลบข้อมูลผู้ใช้รายนี้หรือไม่!');"?>Delete</a>
                        <a href="edit_promotion.php?id=<?php echo $arr['id'];?>"
                        class="btn-solid btn-sm theme-warning">Edit</a></td>
                    </tr>
                </tbody>
                <?php
                }
                ?>
            </table>
        </div>
    </div>
    
</body>
</html>
