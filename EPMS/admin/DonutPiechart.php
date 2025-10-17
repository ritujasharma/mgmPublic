<?
require_once("../shared/config.php");
require_once("../shared/shared_files.php"); 
$SqlHeadMenu="select menu_id, menu_caption from menu where is_heading=0 and menu_stat=1  order by heading_order";
$ResHeadMenu=fexecute($SqlHeadMenu);
while($GetHeadMenu=mysqli_fetch_array($ResHeadMenu))
{
    extract($GetHeadMenu);
    $ArrMenuCaption[]=$menu_caption;
    $ArrMenuId[]=$menu_id;
}

$CasteSql = "select * from CtCatMaster where PCatId='0' and IsActive='1'";
$ResCaste = fexecute($CasteSql);
while ($GetCaste=mysqli_fetch_array($ResCaste)) {
	extract($GetCaste);
	$ArrCasteId[]=$CatId;
	$ArrCasteName[]=$CatCode;
	//$SqlGetCaste = get_val("select count(*) as num from icrregnforms  where Caste='$CatId'","num");
	//echo $test = $SqlGetCaste . " - " . $CatCode ."<br>";
}
unset($ArrCasteIdCnt);
foreach($ArrCasteId as $Index => $SingleCasteId)
{
	$SqlGetCasteCount = get_val("select count(*) as num from icrregnforms  where Caste='$SingleCasteId'","num");
	$ArrCasteIdCnt[]=$SqlGetCasteCount;
	?>
	<!-- <input type="hidden" name="CasteCount[]" value="<? echo  $SqlGetCasteCount; ?>" > -->
	<?
}
$Count=sizeof($ArrCasteIdCnt);
foreach($ArrCasteName as $Index2 => $SingleCasteName){
	 echo $SqlCasteName =get_val("select CatCode from CtCatMaster where CatCode='$SingleCasteName'","CatCode"); 
	$ArrCastenameCnt[]=$SqlCasteName;
}
?>
<!doctype html>
<html>

<head>
	<title>Doughnut Chart</title>
	<script src="../../../dist/2.8.0/Chart.min.js" type="817b45f173c2eb666c514818-text/javascript"></script>
	<script src="../utils.js" type="817b45f173c2eb666c514818-text/javascript"></script>
	<script src="../DashJs/Charts.min.js"></script>
    <script src="../DashJs/utils.js"></script>
	<style>
	canvas {
		-moz-user-select: none;
		-webkit-user-select: none;
		-ms-user-select: none;
	}
	</style>
</head>

<body>
	<div id="canvas-holder" style="width:40%">
		<canvas id="chart-area"></canvas>
		<canvas id="myChart" width="400" height="400"></canvas>
	</div>
<!-- 	<button id="randomizeData">Randomize Data</button>
	<button id="addDataset">Add Dataset</button>
	<button id="removeDataset">Remove Dataset</button> -->
	<!-- <button id="addData">Add Data</button>
	<button id="removeData">Remove Data</button> -->
	<button id="changeCircleSize">Semi/Full Circle</button>
	<script type="text/javascript">
		var randomScalingFactor = function() {
			return Math.round(Math.random() * 100);
		};

		var config = {
			type: 'doughnut',
			data: {
				datasets: [{
					data: [
						<?for ($i=0; $i<$Count;$i++){ ?>

							<?echo $ArrCasteIdCnt[$i]; ?>,
						<? } ?>
					],
					backgroundColor: [
						"#53e2a0", "#dcddc1", "#af342d", "#54120e", "#ed9268", "#e5e1a5", "#7842a5" ,"#b5a7a1", "#ff021b", "#14e0e0","#d2f2f2"
						
					],
					label: 'Dataset 1'
				}],
				labels: [<? $Comma=",";
					for ($i=0; $i<$Count;$i++){
				 ?>
					'<?echo $ArrCastenameCnt[$i];?>',
				<?} ?>]
			},
			options: {
				responsive: true,
				legend: {
					position: 'top',
				},
				title: {
					display: true,
					text: 'Chart.js Doughnut Chart'
				},
				animation: {
					animateScale: true,
					animateRotate: true
				}
			}
		};

		window.onload = function() {
			var ctx = document.getElementById('chart-area').getContext('2d');
			window.myDoughnut = new Chart(ctx, config);
		};

	/*	document.getElementById('randomizeData').addEventListener('click', function() {
			config.data.datasets.forEach(function(dataset) {
				dataset.data = dataset.data.map(function() {
					return randomScalingFactor();
				});
			});

			window.myDoughnut.update();
		});*/

		//var colorNames = Object.keys(window.chartColors);
	/*	document.getElementById('addDataset').addEventListener('click', function() {
			var newDataset = {
				backgroundColor: [],
				data: [],
				label: 'New dataset ' + config.data.datasets.length,
			};

			for (var index = 0; index < config.data.labels.length; ++index) {
				newDataset.data.push(randomScalingFactor());

				var colorName = colorNames[index % colorNames.length];
				var newColor = window.chartColors[colorName];
				newDataset.backgroundColor.push(newColor);
			}

			config.data.datasets.push(newDataset);
			window.myDoughnut.update();
		});*/

	/*	document.getElementById('addData').addEventListener('click', function() {
			if (config.data.datasets.length > 0) {
				config.data.labels.push('data #' + config.data.labels.length);

				var colorName = colorNames[config.data.datasets[0].data.length % colorNames.length];
				var newColor = window.chartColors[colorName];

				config.data.datasets.forEach(function(dataset) {
					dataset.data.push(randomScalingFactor());
					dataset.backgroundColor.push(newColor);
				});

				window.myDoughnut.update();
			}
		});*/
/*
		document.getElementById('removeDataset').addEventListener('click', function() {
			config.data.datasets.splice(0, 1);
			window.myDoughnut.update();
		});*/

	/*	document.getElementById('removeData').addEventListener('click', function() {
			config.data.labels.splice(-1, 1); // remove the label first

			config.data.datasets.forEach(function(dataset) {
				dataset.data.pop();
				dataset.backgroundColor.pop();
			});

			window.myDoughnut.update();
		});*/

		document.getElementById('changeCircleSize').addEventListener('click', function() {
			if (window.myDoughnut.options.circumference === Math.PI) {
				window.myDoughnut.options.circumference = 2 * Math.PI;
				window.myDoughnut.options.rotation = -Math.PI / 2;
			} else {
				window.myDoughnut.options.circumference = Math.PI;
				window.myDoughnut.options.rotation = -Math.PI;
			}

			window.myDoughnut.update();
		});
	</script>
	<script type="text/javascript">
		var ctx = document.getElementById("myChart");
var myChart = new Chart(ctx, {
  type: 'bar',
  data: {
    labels: ["2015-01", "2015-02", "2015-03", "2015-04", "2015-05", "2015-06", "2015-07", "2015-08", "2015-09", "2015-10", "2015-11", "2015-12"],
    datasets: [{
      label: '# of Tomatoes',
      data: [12, 19, 3, 5, 2, 3, 20, 3, 5, 6, 2, 1],
      backgroundColor: [
        'rgba(255, 99, 132, 0.2)',
        'rgba(54, 162, 235, 0.2)',
        'rgba(255, 206, 86, 0.2)',
        'rgba(75, 192, 192, 0.2)',
        'rgba(153, 102, 255, 0.2)',
        'rgba(255, 159, 64, 0.2)',
        'rgba(255, 99, 132, 0.2)',
        'rgba(54, 162, 235, 0.2)',
        'rgba(255, 206, 86, 0.2)',
        'rgba(75, 192, 192, 0.2)',
        'rgba(153, 102, 255, 0.2)',
        'rgba(255, 159, 64, 0.2)'
      ],
      borderColor: [
        'rgba(255,99,132,1)',
        'rgba(54, 162, 235, 1)',
        'rgba(255, 206, 86, 1)',
        'rgba(75, 192, 192, 1)',
        'rgba(153, 102, 255, 1)',
        'rgba(255, 159, 64, 1)',
        'rgba(255,99,132,1)',
        'rgba(54, 162, 235, 1)',
        'rgba(255, 206, 86, 1)',
        'rgba(75, 192, 192, 1)',
        'rgba(153, 102, 255, 1)',
        'rgba(255, 159, 64, 1)'
      ],
      borderWidth: 1
    }]
  },
  options: {
    responsive: false,
    scales: {
      xAxes: [{
        ticks: {
          maxRotation: 90,
          minRotation: 80
        }
      }],
      yAxes: [{
        ticks: {
          beginAtZero: true
        }
      }]
    }
  }
});
	</script>
<script src="https://ajax.cloudflare.com/cdn-cgi/scripts/a2bd7673/cloudflare-static/rocket-loader.min.js" data-cf-settings="817b45f173c2eb666c514818-|49" defer=""></script></body>

</html>
