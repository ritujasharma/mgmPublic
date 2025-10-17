<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
$disabled1="disabled";
if($sel_faculty!="" and $m_sel_course!="") 
{
	$disabled1="";	
	$href="course_admission_pdf.php?sel_course=$m_sel_course&sel_faculty=$sel_faculty&sel_session=$m_sel_session";
	$target="_blank";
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
</head>
<body>
<form name="intake_report" id="intake_report" method="POST" autocomplete="off" action="">
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Coursewise Admission Report</strong></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			<? $width=99/5; $style="style='padding:0px 3px 0px 3px; border:0px;'"?>
			<div class="table-responsive">
				<table class="table table-responsive" border="0" width="100%" style="margin-bottom:0px;">
					<tr>
					<td width="<? echo $width; ?>%" <?echo $style;?>>
					<?select_session('1','1',"",'form-control input-sm','0','','');?>
					</td>
					<td width="<? echo $width; ?>%" <?echo $style;?>> 
					<? select_faculty("","1","","","form-control input-sm",$disabled); ?>
					</td>

					<td width="<? echo $width; ?>%" <?echo $style;?>>
					<? select_course("","1","0","","form-control input-sm",$disabled);?>
					</td>
					
					<td width="<? echo $width; ?>%" <?echo $style;?>>
						<div style="margin-top:22px;"> &nbsp;&nbsp;&nbsp;&nbsp;
							<a href="<?echo $href;?>" target="<?echo $target;?>"><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;font-size: 25px; margin-top:1%"></i></a>&nbsp;&nbsp;&nbsp;&nbsp;
							<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-bottom:3%" /></a>
						</div>
					</td>
				</tr>
			</table>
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
					<th width="07%" style="text-align:left;">Sr No.</th>
					<th width="10%" style="text-align:left;">College Code</th>
					<th width="40%" style="text-align:left;">College Name</th>
					<th width="10%" style="text-align:left;">Intake Capacity</th>
					<th width="15%" style="text-align:left;">No. of Admitted Students</th>
					</tr>
				</table>
				<div class="inner_table">
				<table class="table mytable table-hover table-bordered table-inverse">
				<?
				$SqlCollege="select CgName,CgId from Colleges where EntryStat='1' and CfCgAffTo='1' and CfCgAffStat='CA'";
				$ResSqlCollege=fexecute($SqlCollege); $ArrClgMaster=$ArrCgId=array();
				while ($DataCollege=farray_fetch($ResSqlCollege)) 
				{
					extract($DataCollege);
					$ArrClgMaster[$CgId]=$CgName;
					$ArrCgId[$CgId]=$CgId;
				}
				
				 $sql="select (CfCgId), CCgCode, CCoCode, CfCoId, Intake  from cocolleges where CfCoId='$m_sel_course' and SnNo='$sel_session' and EntryStat='1' and CfCgId IN ('" . implode($ArrCgId, "', '") . "')  group by CfCgId,CfCoId,SnNo  order by CfCgId asc";
				$res=fexecute($sql);
				$sr_no=1;
				while ($rows=farray_fetch($res)) 
				{
					$clg_code=$rows['CCgCode'];
					$clg_id=$rows['CfCgId'];
					$clg_name=$ArrClgMaster[$clg_id];
					$course_code=$rows['CCoCode'];
					$course_id=$rows['CfCoId'];
					$intake=$rows['Intake'];
					$std_cnt=get_val("select count(*) as num from icrregnforms where CgId='$clg_id' and CfCoId='$course_id' and BatchNo='$sel_session' and EmId!='0'","num");
				    ?>
							<tr>
							<td width="07%" style="padding-left:15px;"><?php echo $sr_no++; ?></td>
							<td width="10%" style="padding-left:10px;"><?php echo $clg_code; ?></td>
							<td width="40%" style="padding-left:10px;"><?php echo $clg_name; ?></td>
							<td width="10%" style="padding-left:30px;"><?php echo $intake; ?></td>
							<td width="15%" style="padding-left:65px;"><?php echo $std_cnt; ?></td>
						</tr><?		
				}?>
				</table>				
				</div>
			</div>
		</div>
	</div>
<?}?>
</form>
</body>
</html>