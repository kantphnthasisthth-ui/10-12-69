<?php include("config.php");

$sql = "SELECT username, point FROM user ORDER BY point DESC";
$res = $conn->query($sql);

$dataPoints = array();
while($arr = $res->fetch()){
	$dataPoints[] = array(
		"label" => $arr['$username'],
		"y" => (float)$arr['point']
	);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <style>
    
	    @media print{
		.no-print{
			display: none !important;
		}
	}
    </style>
</head>
<body>

<div class="container-fluid p-4">

    <div class="card bg-white shadow-sm rounded-4 p-4">
<script>
window.onload = function () {

var chart = new CanvasJS.Chart("chartContainer", {
	animationEnabled: true,
	theme: "light2", // "light1", "light2", "dark1", "dark2"
	title: {
		text: "GDP per Capita - 2016"
	},
	subtitles: [{
		text: "In USD",
		fontSize: 16
	}],
	axisY: {
		label: "$",
		
	},
	data: [{
		type: "column",
		yValueFormatString: "$#,##0.00",
		dataPoints: <?php echo json_encode($dataPoints, JSON_NUMERIC_CHECK);?>
	}]
});
chart.render();

}
</script>
</head>
<body>
	<div class="no-print">
		<button type="button" onclick="window.print()" style="cursor: pointer">Print</button>
	</div>
<div id="chartContainer" style="height: 370px; max-width: 920px; margin: 0px auto;"></div>
<script src="library/canvasjs.min.js"></script>
</body>
</html>
