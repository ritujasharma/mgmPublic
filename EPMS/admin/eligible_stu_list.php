<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$disabled1="";
$href="elig_stu_list_pdf.php?sel_faculty=$sel_faculty&sel_course=$m_sel_course&sel_college=$sel_college&sel_session=$m_sel_session&sel_level=$sel_level";
$target="_blank";
extract($_POST);

if(!$_SESSION['CgCode'])
{ 
	$condiLevelId=" CfLevelId IN ( '" . implode($sel_level, "', '") . "' )";
	$ResId="#Fac"; $SplVal="Faculty";
	$CourseCondi="and  $condiLevelId and  CfCoId IN (select CfCoId from cocolleges where CfCgId in( '" . implode($Arrsel_college, "', '") . "' ) and $condiLevelId ) ";
}
else
{ 
	$ResId="#Lvl"; $SplVal="CoLVl";
	$CourseCondi="and CfLevelId='$sel_level' and CfCoId IN (select CfCoId from cocolleges where CCgCode='$CgCode')";
}

?>
<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" href="../css/font-awesome.min.css">
	<style type="text/css">
		.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th 
		{
			padding: 2px;
			font-size:12px!important;
			text-align:left;  
		}
		table tr td {
			border: 1px solid #eee;
			font-size:12px!important;
			text-align:left;
		}
		table.head tr td {
			background: #eee; color: Black;font-family:arial;
		}
		table tr th{background-color: #d8d6d4;}

		.btn-block 
		{
			display: block;
			width: 100%;
			padding-right: 0;
			padding-left: 0;
			padding: 2px 5px;
			font-size: 12px;
			line-height: 2;
		}
		.caret 
		{
			background: url(../img/carat.png) no-repeat  top right;
			border: 0;
			width: 12px;
			height: 12px;
			float: right;
			margin-top: 10px;
		}
		.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
		.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
		.totalCount{ padding: 5px; }
	</style>

	<!-- <script src="../js/choosen.js"></script> -->
	<link rel="stylesheet" href="../css/styles.css">
	<!-- <link rel="stylesheet" href="../css/multiselect.css" type="text/css">
	<script type="text/javascript" src="../js/multiselect.js"></script> -->
	<script type="text/javascript">
		// $(function() 
		// {
		// 	$('.multiselect-ui').multiselect({
		// 		includeSelectAllOption: true
		// 	});
		// });

		function ToPdf(Para)
		{
			document.getElementById("app_list").target = "_blank";
			document.app_list.action = "EligibleStudList.php?F="+Para;
			document.forms["app_list"].submit();
		}
	</script>
</head>
<body>
<div class="container-fluid">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form method="Post" name="app_list" id="app_list" >
<div class="panel panel-default">
<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>PRN Eligible Student List</strong></div>
<div class="panel-body" style="background-color:#eeeeee;">
	<div class="row">
		<div class="col-md-2"><?
			$onclick='ajax_combo3("stu_app_list_HlthSciSave.php","#app_list","'.$ResId.'","",".body_overlay","'.$SplVal.'")';
			select_session('1','1',"",'form-control input-sm','0','',$onclick,'1'); ?>
		</div><?
  
		if(!$_SESSION['CgCode'])
		{?>
			<div class="col-md-2" id="Fac"><?php 
			$onclickFac='ajax_combo3("stu_app_list_HlthSciSave.php","#app_list","#Lvl","",".body_overlay","CoLVl")';
			select_faculty("","1","1","","form-control input-sm","0",$onclickFac,$label,$name,$value,'1'); ?></div><? 
		}?>

		<div class="col-md-2" id="Lvl"><?php 
			$onclickLvl='ajax_combo3("stu_app_list_HlthSciSave.php","#app_list","#Cour","",".body_overlay","Colg")';
			select_level($condition,"1","1",$size,'multiselect-ui form-control input-sm','0',"Course Level","","",$onclickLvl,'1',$AllId,"1",$IsLabel,$IsEduDets);?>	
		</div><?

		if(!$_SESSION['CgCode'])
		{?>
			<div class="col-md-3" id="Clg" style="<? echo  $HideShowColgCombo; ?>"><?php 
				$onclickClg='ajax_combo3("stu_app_list_HlthSciSave.php","#app_list","Cou1","",".body_overlay","Colg")';
				$m_sel_course=explode('|', $sel_course);
				select_college("1","1","","form-control input-sm ","","where CgId IN ( select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId IN ( '" . implode($m_sel_course, "', '") . "' ) )","",$onclickClg,"1","1","College");?>
			</div><?
		}?>

		<div class="col-md-3" id="Cour"><?php 
			select_course($CourseCondi,"","1","","form-control input-sm ","",$onclickCou,"",$name,$value,'1',$IsAcad,$IsExam,$IsBoth,$IsLevel,'1',"Courses","","",$selectAllActive);
			?>
		</div>
		
		<div class="col-md-2" >
			<label>Date</label>
			<input type="date" name="ElgDt" id="ElgDt" class="form-control input-sm" >
		</div>
		<input type="hidden" name="PageType" value="Elg">
	
		<div class="col-md-1" style="margin-top:25px;">
			<input type="button" name="submit" id="submit" value="Show List" class="btn btn-primary btn-sm" onclick='ajax_combo3("stu_app_list_HlthSciSave.php","#app_list","#ShowList","",".body_overlay","ShowList")'  style="width:100%;">
		</div>
		<div class="col-md-2" style="margin-top:25px;">
			<input type="submit" name="Print" id="Print" value="Print Provisional & Granted List" class="btn btn-primary btn-sm" onclick="return ToPdf('');" formtarget="_blank" style="width:100%;">
		</div>
		<div class="col-md-2" style="margin-top:25px;">
			<input type="submit" name="Print" id="Print" value="Print Provisional List" class="btn btn-primary btn-sm" onclick="return ToPdf('<? echo base64_encode(Y);?>');" formtarget="_blank" style="width:100%;">
		</div>
		<div class="col-md-2" style="margin-top:25px;">
			<input type="submit" name="Print" id="Print" value="Print Granted List" class="btn btn-primary btn-sm" onclick="return ToPdf('<? echo base64_encode(N);?>');" formtarget="_blank" style="width:100%;">
		</div>
		<div class="col-md-2" style="margin-top:25px;">
			<input type="submit" name="excel" id="excel" value="Excel Provisional & Granted List" class="btn btn-primary btn-sm" onclick="return ToPdf('<? echo base64_encode(E);?>');" formtarget="_blank" style="width:100%;">
		</div>
	</div>
	
</div>
</div><div id="ShowList"></div>
</div>
</div>
</form>
</div>
</body>
<script type="text/javascript">
		$(".chosen").chosen();
</script>
</html>