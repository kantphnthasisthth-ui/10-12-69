<?php
include("config.php");
$id = $_GET['id'] ?? 0;
if (isset($_POST['edit_promo'])) {
    $title  = trim($_POST['title']);
    $detail = trim($_POST['detail']);
    $img    = basename($_FILES['img']['name']);

    if ($img != "") {
        move_uploaded_file($_FILES['img']['tmp_name'], "image/" . $img);

        $stmt = $conn->prepare("UPDATE promotion SET title = ?, detail = ?, img = ? WHERE id = ?");
        $stmt->execute([$title, $detail, $img, $id]);
    }else{
        $stmt = $conn->prepare("UPDATE promotion SET title = ?, detail = ? WHERE id = ?");
        $stmt->execute([$title, $detail, $id]);
    }

    echo "<script>
        alert('บันทึกการแก้ไขข้อมูลสำเร็จ!');
        window.location='edit_promotion.php';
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
            height: 55vh;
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
    <div class="cotainer py-4" style="max-width: 55%">
        <div class="card">
            <h1 class="brand fw-bold">WELCOME</h1>
            <?php
            $sql = "SELECT * FROM promotion WHERE id ='$id'";
            $res = $conn->query($sql);
            $arr = $res->fetch();
            ?>
            <form action="" method="POST" enctype="multipart/form-data">

            <div class="mb-4">
                    <label for="id" class="col-2 col-form-label"></label>
                    <div class="col-10">
                    <input type="text" class="form-control" name="id" placeholder="โปรโมชั่น" value="<?php echo $arr['id'];?>">
                    </div>
                </div>


                <div class="mb-4">
                    <label for="title" class="col-2 col-form-label"></label>
                    <div class="col-10">
                    <input type="text" class="form-control" name="title" placeholder="โปรโมชั่น" value="<?php echo $arr['title'];?>">
                    </div>
                </div>

                <div class="mb-4">
                    <label for="detail" class="col-2 col-form-label"></label>
                    <div class="col-10">
                    <input type="text" class="form-control" name="detail" placeholder="รายละเอียด" value="<img<?php echo $arr['detail'];?>">
                    </div>
                </div>

                
                <div class="mb-4">
                    <label for="img" class="col-2 col-form-label"></label>
                    <div class="col-10">
                    <input type="file" class="form-control" name="img" placeholder="รูปภาพ" value="<?php echo $arr['img'];?>">
                    </div>
                </div>


                <div class="mb-4">
                    <label for="submit" class="col-2 col-form-label"></label>
                    <div class="col-8">
                    <input type="submit" name="submit" class="btn-solid btn-anim" style="background: #13c4a6;" value="ยืนยัน">
                    <a href="add_promotion.php" class="btn-solid btn-anim" style="background: #e4e1e1;">ยกเลิก</a>
                    </div>
                </div>

            </form>
        </div>
    </div></center>
    
</body>
</html>
