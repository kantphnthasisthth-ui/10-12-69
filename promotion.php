<?php
include("config.php");
$page = $_GET['page'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Promotion</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="bootstrap/css/simpleGridTemplate.css">

<style>
body{
  background: #00000000;
}

/* Container */
.container {
	width: 90%;
	margin-left: auto;
	margin-right: auto;
	background-color: #ffffff00;
  display: flex;
  justify-content: center;
}

.gallery {
	clear: both;
	width: 100%;
	background-color: #ffffff00;
	padding-bottom: 35px;
	padding-top: 0px;
	margin-top: -5px;
	margin-bottom: 0px;
}
.thumbnail {
	width: 23%;
	text-align: center;
	float: left;
	margin-top: 35px;
	background-color: #F8F8F8;
	padding-bottom: 20px;
	margin-left: 1%;
	margin-right: 1%;
	border-radius: 3px;
	padding-top: 20px;
	border-bottom: 4px solid #034228;
}
.gallery .thumbnail h4 {
	margin-top: 5px;
	margin-bottom: 5px;
	color: #004b2e;
	text-align: left;
	padding-left: 20px;
	padding-right: 20px;
}
.gallery .thumbnail p {
	margin: 0;
	color: #B3B3B3;
	text-align: left;
	padding-left: 20px;
}

.gallery .thumbnail .tag {
	color: #5D5E5D;
	padding-bottom: 4px;
	padding-top: 4px;
	text-align: left;
	padding-left: 20px;
	padding-right: 20px;
}



</style>
</head>
<body>
<div class="container"> 
  <div class="gallery">
 <?php
  $sql = "SELECT * FROM promotion";
  $res = $conn->query($sql);
  while($arr = $res->fetch()){
    ?>
    <div class="thumbnail"><img src="image/<?php echo htmlspecialchars($arr['img']);?>" alt="" width="350" class="cards"/>
      <h4><?php echo htmlspecialchars($arr['title']);?></h4>
      <p class="tag"><?php echo htmlspecialchars($arr['detail']);?></p>
    </div>
 <?php
  }
  ?>
   </div>
</div>
</body>
</html>
