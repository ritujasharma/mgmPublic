<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");

$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
$m_sel_course = $_REQUEST['sel_course'];
$sel_rmkby = $_REQUEST['sel_rmkby'];
$sel_session = $_REQUEST['sel_session'];
$SnSrNo=GetSnSrNo($sel_session);
$CfLevelIdCondition="CfLevelId IN ( '" . implode($sel_level, "', '") . "' )";

if(!empty($_SESSION['CgCode']))
{
	$CgCode=$_SESSION['CgCode'];
	$sel_college=$_SESSION['CgId'];
	$Arrsel_college[]=$sel_college;
}
else
{
	$sel_college=$_REQUEST['sel_college'];
	$Arrsel_college=array_filter(explode('|',$sel_college));
}
$SelColgCondition="CfCgId IN ( '" . implode($Arrsel_college, "', '") . "' )";


if(empty($sel_college) and !empty($sel_session) and !empty($sel_level) and !empty($sel_faculty) )
{
	$SqlIntake = get_val("select sum(Intake) as num from cocolleges where SnNo='$sel_session' and $CfLevelIdCondition and CfCgId in (select distinct(CgId) from Colleges where CfFcId='$sel_faculty') and CfCoId in (select distinct(CfCoId) from Courses where CfFcId='$sel_faculty' and $CfLevelIdCondition and IsExamDept='1') and EntryStat='1'","num");

	$SqlAdmittedSeat = get_val("select count(*) as count from icrregnforms where CfSnSrNo='$SnSrNo' and CfFcId='$sel_faculty' and CgId in (select distinct(CgId) from Colleges where CfFcId='$sel_faculty') and CfCoId in (select distinct(CfCoId) from Courses where CfFcId='$sel_faculty' and $CfLevelIdCondition and IsExamDept='1')","count");

	$VacantSeat = $SqlIntake-$SqlAdmittedSeat;
}
?>
<head>
<link rel="stylesheet" href="../jquery_confirm/dist/jquery-confirm.min.css">
<script src="../jquery_confirm/dist/jquery-confirm.min.js"></script>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<script src="../DashJs/Charts.min.js"></script>
<script src="../DashJs/utils.js"></script>
<script type="text/javascript">
	function PrintExcel()
	{
		document.app_list.action="AddmissionCutoffxsl.php";
		return true;
	}
	function del_conf_stud(FormNo)
	{
	    $.confirm({
	        icon: 'fa fa-trash',
	        title: 'Delete',
	        content: 'Are You Sure?',
	        type: 'red',
	        typeAnimated: true,
	        buttons: {
	            yes: function () {
	              ajax_combo3("stud_reg_formAjax.php","#app_list","#res","",".body_overlay","GenrOTP",FormNo);
	               
	            },
	            cancel: function () {
	                
	            }
	        }
	    }); 
	}
	function savepdf()
	{
		var html_elements = ['sel_session','sel_faculty','sel_level[]'];
		var html_captions = ['Session','Faculty','Course Level'];
		for (var i = 0, len = html_elements.length; i < len; i++)
		{
			var html=html_elements[i];
			var spj=html_captions[i];
			var avg=document.getElementsByName(html)[0].value;
			if(avg=='')
			{
				alert("Please Select " + spj + "...!");
				document.getElementById(html).focus();
				return false;
			}	
		}
		document.app_list.action="Admission_cut_off_pdf.php";
		return true;
	}

	function saveExcel()
	{
		var html_elements = ['sel_session','sel_faculty','sel_level[]'];
		var html_captions = ['Session','Faculty','Course Level'];
		for (var i = 0, len = html_elements.length; i < len; i++)
		{
			var html=html_elements[i];
			var spj=html_captions[i];
			var avg=document.getElementsByName(html)[0].value;
			if(avg=='')
			{
				alert("Please Select " + spj + "...!");
				document.getElementById(html).focus();
				return false;
			}	
		}
		document.app_list.action="Admission_cut_off_excel.php";
		return true;
	}
	</script>
	<style type="text/css">
	.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
	    padding: 2px;
	}
	.wrap table {
	}
	table tr td {
	    border: 1px solid #eee;
		font-size:12px!important;
	}
	table.head tr td {
	    background: #eee;
	}
	.inner_table {
	    height: 440px;
	    overflow-y: auto;
	}
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 500%;display: none;}

	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
		canvas {
		-moz-user-select: none;
		-webkit-user-select: none;
		-ms-user-select: none;
	}
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
	
	</style>
	<link rel="stylesheet" href="../css/font-awesome.min.css">
</head>
<body>
<?if($sel_college != ""){ ?><div class="loader"></div><? } ?>
<form method="Post" name="app_list" id="app_list">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
<div class="panel panel-default" style=" margin-bottom: 0px;">
<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Admission Cutoff Report</strong></div>
<div class="panel-body" style="background-color:#eeeeee;">
	<div class="row" style="padding-bottom:10px;">

		<div class="col-md-2"><?php select_session('1','1',$size,'form-control input-sm','0','',''); ?></div>
	
		<div class="col-md-2 form-group sel_lvl">
			<? select_faculty("","1","1","","form-control input-sm",$disabled,'');?>
		</div>
		<div class="col-md-2 form-group ">
			<?select_level($condition,"1","1",$size,'multiselect-ui form-control input-sm','0',"Course Level","","",$onclickLvl,$compl,$AllId,"1",$IsLabel,$IsEduDets);?>
		</div>
	
		<?if(empty($_SESSION['CgCode']))
		{?>
			<div class="col-md-4 form-group ">
			<? select_college("1","1","","form-control input-sm chosen",$disabled," where CfFcId='$sel_faculty' and CgId in (select distinct CfCgId from cocolleges where SnNo='$sel_session' and EntryStat='1' and CfLevelId IN ( '" . implode($sel_level, "', '") . "' )  )","",$onclickClg,"","1","College");?>
			</div><?
		}?>

		<div class="col-md-2" style="padding-top: 22px;">
			<input type="submit" name="print" id="btn_print" value="Pdf11" class="btn btn-primary btn-sm" formtarget="_blank" onclick="return savepdf();" >
			<input type="submit" name="printExcel" id="btn_print" value="Excel" class="btn btn-primary btn-sm" formtarget="_blank" onclick="return saveExcel();" >
			<?if($sel_session!="" and $sel_faculty!="" and $sel_level != ""){?>	
			<!-- <button class="btn btn-primary" type="submit" onclick="return PrintExcel();" formtarget="_blank"><i class="fa fa-file-excel-o"></i></button> -->	<?} ?>
		</div>
		<input type="hidden" name="CutOffDate" value="<? echo $CutOffDate;?>">
	
		<div id="res"></div>
	</div>
</div>
</div><?
unset($OverAllSumIntake);
unset($Overcount_stud);
unset($Overseats);

if($m_sel_session!="" and $sel_level!="" and $sel_college != "")
{
	$branch_name=get_val("select branch_name from ". TABLE_BRANCH ." where CfBrId='$sel_branch' and CfCoId='$m_sel_course' limit 1","branch_name");	
	foreach ($Arrsel_college as $keyCg => $CgId) 
	{
		$sql_Colleges="select CgCode,CgName from Colleges where CgId='$CgId' limit 1";
		$ResCollege=fexecute($sql_Colleges);
		$DataClg=farray_fetch($ResCollege);
		$CgCode=$DataClg['CgCode'];
		$CgName=$DataClg['CgName'];
		?>
		<div style="margin-top: 16px;"><h4><? echo $CgCode.'-'.$CgName;?></h4></div><?
		$SqlCourse="select distinct(CfCoId) from cocolleges where SnNo='$sel_session' and CfCgId='$CgId' and EntryStat='1' and $CfLevelIdCondition";
		$ResCourse=fexecute($SqlCourse);
		while($DataCourse=farray_fetch($ResCourse))
		{
			$m_sel_course=$DataCourse['CfCoId'];
			include 'Admission_cut_off_report_tbl.php';echo "<br>";
		}flush();ob_flush();echo "<br>";?>
		<?
	}
	
	?>
	<div><?
		$SumOverAllSumIntake=array_sum($OverAllSumIntake);
		$SumOvercount_stud=array_sum($Overcount_stud);
		$SumOverseats=array_sum($Overseats);
		echo "<b><font color='".$color ."' size='". $FontSize ."' > &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Total seats =  ". $SumOverAllSumIntake ."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Admitted Seats =  ". $SumOvercount_stud ."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;    Vacant Seats =  ".$SumOverseats."</font></B>";?>
	</div><br><br><br><?
}

if(empty($sel_college) and !empty($sel_session) and !empty($sel_level) and !empty($sel_faculty))
{
	echo "<b><font color='".$color ."' size='". $FontSize ."' > &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Total seats =  ". $SqlIntake ."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Admitted Seats =  ". $SqlAdmittedSeat ."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;    Vacant Seats =  ".$VacantSeat ."</font></B>";	?> 	
	<div id="canvas-holder" style="width:40%">
		<canvas id="chart-area"></canvas>
		<button id="changeCircleSize" class="btn btn-primary btn-sm">Semi/Full Circle</button>
	</div><?
}
?>

<script type="text/javascript">
	var config = {
		type: 'doughnut',
		data: {
			datasets: [{
				data: [
					<?echo $SqlIntake; ?>,
					<?echo $SqlAdmittedSeat; ?>,
					<?echo $VacantSeat; ?>
				],
				backgroundColor: [
					"#53e2a0", "#57c7d4", "#f1536e"
					
				],
				label: 'Dataset 1'
			}],
			labels: [
				'Total seats',
				'Admitted Seats',
				'Vacaunt Seats'
			]
		},
		options: {
			responsive: true,
			legend: {
				position: 'top',
			},
			title: {
				display: true,
				text: ''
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
	var colorNames = Object.keys(window.chartColors);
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
<script src="https://ajax.cloudflare.com/cdn-cgi/scripts/a2bd7673/cloudflare-static/rocket-loader.min.js" data-cf-settings="817b45f173c2eb666c514818-|49" defer=""></script>
</form>
</div>
</div>
</body>
<?php require_once ("../shared/footer.php"); ?>
<script type="text/javascript">
$(".chosen").chosen();
</script>