<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
$href="#";
$disabled1="disabled";

$CourseArr=explode('|', $m_sel_course);
$implosellevl="|".implode('|', $sel_level)."|";
if($sel_session!="" and $sel_faculty!="" and $m_sel_course!="") 
{
	$disabled1="";	
	$href="course_intake_pdf.php?AcadaminYear=$sel_session&sel_course=$m_sel_course&sel_faculty=$sel_faculty&sel_level=$implosellevl";
	$target="_blank";
}
$condiLevelId=" CfLevelId IN ( '" . implode($sel_level, "', '") . "' )";
?>

<!DOCTYPE html>
<html>
<head>
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:12px!important;
}
<!--.wrap table {
	width: 900px;
} -->
table tr td {
    border: 1px solid #eee;
	font-size:12px!important;
}
table.head tr td {
    background: #eee;
}
.inner_table {
    height: 350px;
    overflow-y: auto;
}
</style><script src="../js/choosen.js"></script>
<link rel="stylesheet" href="../css/styles.css">
</head>
<body>
<form name="intake_report" id="intake_report" method="POST" autocomplete="off" action="">
<div class="container-fluid">
<div class="panel panel-default">
<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Coursewise Intake Capacity Report</strong></div>
<div class="panel-body" style="background-color:#EEEEEE;padding-bottom: 0px;">
	<div class="col-md-2">
		<?select_session('1','1',"",'form-control input-sm','0','','');?>
	</div>
	<div class="col-md-2">
		<? select_faculty("","1","","","form-control input-sm",$disabled); ?>
	</div>
	<div class="col-md-2">
		<?  
		select_level($condition,"1","1",$size,'multiselect-ui form-control input-sm','0',"Course Level","","",$onclick,$compl,$AllId,"1",$IsLabel,$IsEduDets);?>
	</div>
	<div class="col-md-3">
		<? select_course(" and ".$condiLevelId." and CfCoId in (select CfCoId from ". TABLE_COCOLLEGES ." where SnNo='$sel_session' and CfLevelId in ( '" . implode($sel_level, "', '") . "' ) ) ","1","0","","form-control input-sm chosen",$disabled,$onclick,$label,$name,$value,$compl,$IsAcad,$IsExam,$IsBoth,"",'1',"Course");?>
	</div>
	<div class="col-md-1" style="padding-top: 27px;">
		<a href="<?echo $href;?>" target="<?echo $target;?>"><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;font-size: 25px;"></i></a>
	</div>
	<div class="col-md-1" style="padding-top: 27px;margin-bottom: 9px;">	
		<input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" onclick="window.location.href='univ_home.php'" />
	</div>
</div>
</div>
</div>
<? if($sel_faculty!="" and $m_sel_course!=""){?>
	<div class="col-md-10 col-md-offset-2">
		<div class="row">			
			<div class="wrap">
				<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
					<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
					<th width="07%" style="text-align:center;">Sr No.</th>
					<th width="10%" style="text-align:left;">College Code</th>
					<th width="58%" style="text-align:left;">College Name</th>
					<th width="12%" style="text-align:left;">Intake Capacity</th>
					<th width="13%" style="text-align:left;">College Type</th>
					</tr>
				</table>
				<div class="inner_table">
				<table class="table mytable table-hover table-bordered table-inverse">
				<?
					$query="SELECT * FROM `cocolleges` where CfCoId in ( '" . implode($CourseArr, "', '") . "' ) and SnNo='$sel_session' and $condiLevelId and EntryStat='1' and CfCgId in (SELECT CgId FROM `Colleges` where CfCgAffTo='1' and CfCgAffStat='CA')";
				   	$result = fexecute($query);
				   	$m_count=0;
					while($rows=farray_fetch($result))
						{
							$clg_code=$rows['CCgCode'];
							$clg_id=$rows['CfCgId'];
							$clg_name=get_val("select CgName from Colleges where CgId='$clg_id' limit 1","CgName");
							$course_code=$rows['CCoCode'];
							$course_id=$rows['CfCoId'];
							$course_name=get_val("select CoName from Courses where CfCoId='$course_id' limit 1","CoName");
							$intake=$rows['Intake'];
							$College_Type=get_val("select CfCgType from Colleges where CgId='$clg_id' limit 1","CfCgType");
							$CgType=get_val("SELECT `CoType` FROM `CtCoType` WHERE  CTypeId='$College_Type' limit 1","CoType");
							$m_count++; ?>
							<tr>
							<td width="07%" style="text-align: center;"><?php echo $m_count; ?></td>
							<td width="10%" style="padding-left:10px;"><?php echo $clg_code; ?></td>
							<td width="58%" style="padding-left:10px;"><?php echo $clg_name; ?></td>
							<td width="12%" style="padding-left:50px;"><?php echo $intake; ?></td>
							<td width="13%" style="text-align: left;padding-left: 10px;"><?php echo $CgType; ?></td>
						</tr>
							
				<?		}
				?>
				</table>				
				</div>
			</div>
		</div>
	</div>
<?}?>
</form>
<footer id="main">
<?include("../shared/footer.php");?>	
</footer>
</body>
</html><script type="text/javascript">
	$(".chosen").chosen();
</script>