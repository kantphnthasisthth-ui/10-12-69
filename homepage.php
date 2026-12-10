<?php include("config.php");?>
<?php $page = $_GET['page'] ?? '';?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body{
            background-image: url('image/img (28).jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-repeat: fixed;
            min-height: 100vh;
        }
        .navbar{
            width: 100%;
            height: 10vh;
            text-align: start;
            background: #00000000;
        }
        .brand{
            margin-left: 20px;
            position: start;
            color: #00000000;
        }
        .btn-anim{
            width: 75px;
            transition: transform 0.18s ease;
            background: 0.18s ease;
            box-shadow: 0.18s ease;
            color: #000000;
        }
        .btn-anim:hover{
            transform: translateY(-4px);
            box-shadow: 0 2px 4px #04bd66;
            color: #ffffff;
        }
        .btn-anim:active{
            transform: scale(0.97);
            color: #ffffff;
            box-shadow: #11a36b;
        }
        h2{
            font-size: 65px;
            margin-left: 45px;
            text-shadow: 0 2px 4px #000000;
        }
        .title{
            font-size: 55px;
            margin-left: 45px;
            text-shadow: 0 2px 4px #000000;
        }
        .card-box{
            color: #ffffff;
            font-size: 18px;
            text-shadow: 0 1px 2px #000000;
            background: #62636280;
            width: 25%;
            margin-top: 35px;
            padding: 10px;
            border-radius: 8px;
            margin-left: 45px;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1 class="brand fw-bold">ECO VALUE</h1>
        <div>
            <a href="homepage.php" class="btn-solid btn-anim" style="background: #02925b;">HOME</a>
            <a href="?page=promotion.php" class="btn-solid btn-anim" style="background: #32d182;">โปรโมชั่น</a>
            <a href="login_user.php" class="btn-solid btn-anim" style="background: #b8b7b7;">LOGIN</a>
        </div>
    </nav>

    <div class="container">
        <?php if($page == ''): ?>
            <h2 class="fw-bold" style="color: #fff;">WELCOME TO</h2>
            <p class="title fw-bold" style="color: #01aa5b;">ECO VALUE</p>
        <div class="card-box">
            <p class="text-card">"Welcome to ECO VALUE — a digital platform that connects communities and recycling businesses. 
                Bring your recyclables, earn points, and redeem eco-friendly rewards while building a cleaner, greener future."
               </p>
               <p class="text-card">(ยินดีต้อนรับสู่ ECO VALUE — แพลตฟอร์มดิจิทัลที่เชื่อมโยงชุมชนและธุรกิจรีไซเคิล นำวัสดุรีไซเคิลมาส่ง รับแต้มสะสม
                 และแลกของรางวัลรักษ์โลก เพื่อร่วมสร้างอนาคตที่สะอาดและยั่งยืน)</p>
        </div>
        <?php else: ?>
        <div>
            <iframe src="<?php echo htmlspecialchars($page); ?>" style="width: 100%; height: 90vh; display: block;"></iframe>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
