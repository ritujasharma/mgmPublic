<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
$disabled1="disabled";
if($sel_faculty!="") 
{
	$disabled1="";	
	$href="course_admission_pdf.php?sel_faculty=$sel_faculty&sel_session=$m_sel_session";
	$target="_blank";
	$href2="CourseAddRptExcel.php?sel_faculty=$sel_faculty&sel_session=$m_sel_session";
	$target2="_blank";
}
?>

<!DOCTYPE html>
<html>
<head>
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:12px!important;
}
<!-- .wrap table {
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
</style>
<script>
	function PrintExcel()
{
    document.intake_report.action="AdmStudCatewiseXsl.php";
    return true;
}

/* function DistrictWise()
{
	document.getElementById("intake_report").target = "_blank";
    document.intake_report.action="DistrictWiseCount.php";
    document.intake_report.submit();
} */
</script>
</head>
<body>
<form name="intake_report" id="intake_report" method="POST" autocomplete="off" action="">
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
			<strong>Coursewise Admission Report</strong>
			&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
		<?
			if($sel_session!='')
			{
				$TotCount=get_val("SELECT COUNT(a.StuId) as Count FROM `TabStuPersonal` as a inner join `TabStuAcademic` as b on a.StuUniqId=b.StuUniqId WHERE a.StuSnNo='$sel_session' and b.StuAcadCoId!='0' and b.StuAcadCgId!='0' and b.StuAcadBrId!='0'  and b.StuAcadEmId!='0' AND a.StuStat='1' AND b.StuStat='1'","Count");
				
				//echo "SELECT COUNT(a.StuId) as Count FROM `TabStuPersonal` as a inner join `TabStuAcademic` as b on a.StuUniqId=b.StuUniqId WHERE a.StuSnNo='$sel_session' and b.StuAcadCoId!='0' and b.StuAcadCgId!='0' and b.StuAcadBrId!='0'  and b.StuAcadEmId!='0' AND a.StuStat='1' AND b.StuStat='1'";
				//$TotCount=get_val("select count(AfId) as AdmitCnt from CtAdmsnForm where SnNo='$sel_session' limit 1","AdmitCnt");
				
		?>
				<span style="color:green;"><b>Total Count: </b></span><? echo $TotCount; ?>
		<?
			}
		?>
		</div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			<? $width=99/5; $style="style='padding:0px 3px 0px 3px; border:0px;'"?>
			<div class="table-responsive">
				<table class="table table-responsive" border="0" width="100%" style="margin-bottom:0px;">
					<tr>
						<td width="10%" <?echo $style;?>>
						<?select_session('1','1',"",'form-control input-sm','0','','');?>
						</td>
						<td width="10%" <?echo $style;?>> 
						<? select_faculty("","1","","","form-control input-sm",$disabled); ?>
						</td>

						<td width="<? echo $width; ?>%" <?echo $style;?>>
							<div style="margin-top:22px;"> &nbsp;&nbsp;&nbsp;&nbsp;
						<!--		<a href="<?//echo $href;?>" target="<?//echo $target;?>" class="btn btn-primary btn-sm" <?// echo $disabled1;?>>Genrate Report</a> -->
								<a href="<?echo $href;?>" target="<?echo $target;?>"><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;font-size: 25px; margin-top:1%"></i></a>&nbsp;&nbsp;&nbsp;&nbsp;
								<a href="<?echo $href2;?>" target="<?echo $target2;?>"><i class="fa fa-file-excel-o" aria-hidden="true" style="color:green;font-size: 25px; margin-top:1%"></i></a>
								&nbsp;&nbsp;&nbsp;&nbsp;
							
									<input class="btn btn-primary btn-sm" type="submit" name="btn_save" value="Export To Excel" style="margin-bottom:3%" onclick='return PrintExcel()'>

									<!-- <input class="btn btn-primary btn-sm" type="submit" name="btn_save" value="Disrtic Wise Report" style="margin-bottom:3%" onclick='return DistrictWise()'> -->
							
								&nbsp;&nbsp;&nbsp;&nbsp;
								<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-bottom:3%" /></a>
							</div>
						</td>	
					<?
						if($sel_faculty!='')
						{
					?>
						<td width="<? echo $width; ?>%" <?echo $style;?>>
							<div style="margin-top:25px;font-size: 18px;"> &nbsp;&nbsp;&nbsp;&nbsp;
								<?
									$FacCount=get_val("SELECT COUNT(a.StuId) as Count FROM `TabStuPersonal` as a inner join `TabStuAcademic` as b on a.StuUniqId=b.StuUniqId where a.StuSnNo='$sel_session' and b.StuAcadFacId='$sel_faculty' and b.StuAcadCoId!='0' and b.StuAcadCgId!='0' and b.StuAcadBrId!='0' and b.StuAcadEmId!='0' and  a.StuStat='1' AND b.StuStat='1'","Count");
								?>
								<span style="color:green;"><b>Faculty Wise Count: </b></span><? echo $FacCount; ?>
							</div>
						</td>
					<?
						}
					?>
					</tr>
			</table>
		</div>
		</div>
	</div>
</div>
<? if($sel_faculty!=""){?>
	<div class="col-md-12">
		<div class="row">			
			<div class="">
				<div class="inner_table">
				<table class="table mytable table-hover table-bordered table-inverse">
					<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
					<th style="text-align:left;">Sr No.</th>
					<th style="text-align:left;">College Code</th>
					<th style="text-align:left;">College Name</th>
					<th style="text-align:left;">Course Name</th>
					<th style="text-align:left;">Intake Capacity</th>
					<th style="text-align:left;">No. of Admitted Students</th>
					</tr>
				<?
				//$sql="select * from cocolleges where CfCoId in (select CfCoId from Courses where CfFcId='$sel_faculty' and EntryStat='1') and SnNo='$sel_session' order by CfCoId asc";
				$sql="select distinct(a.CgCoBrKey), a.CCgCode, a.CfCgId, a.CfBrId, a.CfIntkLvl, a.CCoCode, a.CfCoId, a.Intake from cocolleges as a inner join Courses as b where a.CfCoId=b.CfCoId and b.CfFcId='$sel_faculty' and b.EntryStat='1'";
				$res=fexecute($sql);
				$sr_no=1;
				while ($rows=farray_fetch($res)) 
				{
					$clg_code=$rows['CCgCode'];
					$clg_id=$rows['CfCgId'];
					$CfBrId=$rows['CfBrId'];
					$CfIntkLvl=$rows['CfIntkLvl'];
					$clg_name=get_val("select CgName from Colleges where CgId='$clg_id'","CgName");
					$course_code=$rows['CCoCode'];
					$course_id=$rows['CfCoId'];
					$ArrCfCoId[]=$course_id;
					$course_name=get_val("select CoName from Courses where CfCoId='$course_id'","CoName");
					$intake=$rows['Intake'];
					
					//$StuIntake=get_val("SELECT COUNT(StuId) as Count FROM `TabStuPersonal` WHERE StuSnNo='$sel_session' AND StuStat='1' and StuUniqId IN (SELECT StuUniqId FROM `TabStuAcademic` WHERE StuAcadFacId='$sel_faculty' AND StuAcadCoId='$course_id' AND StuAcadBrId='$CfBrId' AND StuAcadCgId='$clg_id')","Count");
					
					$StudIntake=get_val("SELECT COUNT(a.StuId) as IntakeCnt FROM `TabStuPersonal` as a inner join `TabStuAcademic` as b on a.StuUniqId=b.StuUniqId where a.StuSnNo='$sel_session' and b.StuAcadFacId='$sel_faculty' and b.StuAcadCoId='$course_id' and b.StuAcadCgId='$clg_id' and b.StuAcadBrId!='0' and b.StuAcadEmId!='0' and  a.StuStat='1' AND b.StuStat='1'","IntakeCnt");
					
					
					
				    ?>
						<tr>
							<td style="padding-left:15px;"><?php echo $sr_no++; ?></td>
							<td style="padding-left:10px;"><?php echo $clg_code; ?></td>
							<td style="padding-left:10px;"><?php echo $clg_name; ?></td>
							<td style="padding-left:10px;"><?php echo $course_name ; ?></td>
							<td style="padding-left:30px;"><?php echo $intake; ?></td>
							<td style="padding-left:65px;"><?php echo $StudIntake; ?></td>
						</tr>
							
<?
				}
?>
				</table>				
				</div>
			</div>
		</div>
	</div>
<?}?>
</form>
</body>
</html>