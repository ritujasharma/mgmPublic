<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$disabled1="";
extract($_POST);
if(empty($_SESSION['CgCode']))
{
	$sel_college=$_REQUEST['sel_college'];
	$ResId="#Fac"; $SplVal="Faculty";
}
else
{
	$ResId="#Lvl"; $SplVal="CoLVl";
	$CgCode=$_SESSION['CgCode'];
	$sel_college=get_val("select CgId from Colleges where CgCode='$CgCode' limit 1","CgId");
}
$sel_sel_college=array_filter(explode('|', $sel_college));
$sel_coursearr=array_filter(explode('|', $sel_course));
$ImplodeColg="'".implode("','", $sel_sel_college)."'";

$cond=" (select distinct(CfCoId) from cocolleges where SnNo='$sel_session' and  CfLevelId='$sel_level' and CfCgId in ($ImplodeColg))";
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../css/font-awesome.min.css">
<style type="text/css">
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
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
</style>
</head>
<body>
<div class="container-fluid">
<form method="Post" name="app_list" id="app_list" >
<div class="panel-heading col-md-12">

	


	<div class="col-md-2"><? select_session('1','1',"",'form-control input-sm','0','',''); ?></div>
	<div class="col-md-2"><? select_faculty("","1","1","","form-control input-sm",""); ?></div>
	<div class="col-md-2"><? select_level($condition,"1","1",$size,'form-control input-sm','0',"Course Level",$name,$value,$onclick,$compl); ?>
	</div>
	<?
	if(empty($_SESSION['CgCode']))
	{?>
		<div class="col-md-2">
		<? select_college("1","1","","form-control input-sm chosen",$disabled," where CfFcId='$sel_faculty' and CgId in (select distinct CfCgId from cocolleges where SnNo='$sel_session' and CfLevelId='$sel_level')","","","","1","Colleges");
		
		?></div>
	<? }?>
	<div class="col-md-2">
		<? select_course(" and CfCoId in $cond","1","1","","form-control input-sm","",$onclick,$label,$name,$value,$compl,$IsAcad,$IsExam,$IsBoth,'1','1',"Courses");?>
	</div> 
	<div class="col-md-2" style="padding-top: 25px;">
		<a href="CutoffReportCoLvlWise.php?sel_session=<? echo $sel_session;?>&sel_faculty=<? echo $sel_faculty;?>" class="btn btn-primary btn-xs" target="_BLANK"> Course Level Report</a>
	</div>
</div>
<div class="panel-heading col-md-12">
	<?if($sel_session!="" and $sel_faculty!="" and $sel_level!="" and $sel_college!="" and $sel_course!="")
	{		
		foreach ($sel_sel_college as $key => $ColId) 
		{
			$CfCgType=get_val("select CfCgType from Colleges where CgId='$ColId' limit 1","CfCgType");
			$DateTySql="SELECT distinct `CutOffDateType` FROM `CtCutoffDate`  where SnNo='$m_sel_session' and LevelId='$sel_level'   order by CutOffDateType asc";
			$ResDateTySql = fexecute($DateTySql); //unset($CutOffDateType);unset($arrCuttoffDate);
			$CountRow = mysqli_num_rows($ResDateTySql); 
			$rowspan=$CountRow+3;
			//if($CountRow >0)
				{?>
			<table width="100%" class="table mytable table-hover table-bordered" style="margin-bottom: 20px !important;">
				<tr>
					<th colspan="<? echo $rowspan;?>">College Name : <? echo $CollegeName=get_val("SELECT CgName FROM `Colleges` where CgId='$ColId' limit 1","CgName");?></th>
				</tr>
				<tr>
					<th></th>
					<th>Cutoff Date Type</th>
					<? $ResDateTySql = fexecute($DateTySql); 
					while ($DataDateTySql=farray_fetch($ResDateTySql)) 
					{
						$CutOffDateType=$DataDateTySql['CutOffDateType'];
						$CutOffDateTypeName=get_val("SELECT CdDesc FROM `codes` where CdType='CtOfDt' and CdCode='$CutOffDateType' limit 1 ","CdDesc");?>
						<th style="text-align: center;"><? echo $CutOffDateTypeName;?></th><?
					}?>
					<th style="text-align: center;"></th>
				</tr>
				<tr>
					<th style="text-align: center;">Sr.No.</th>
					<th>Course</th>
					<?  $ResDateTySql = fexecute($DateTySql); 
					while ($DataDateTySql=farray_fetch($ResDateTySql)) 
					{
						$CutOffDateType=$DataDateTySql['CutOffDateType'];
						$sqlcuttoffdt="Select CutoffDate from CtCutoffDate where SnNo='$m_sel_session' and LevelId='$sel_level'  and CutOffDateType='$CutOffDateType' ORDER BY `Id`  asc limit 1";
           				$CutOffDate=get_val($sqlcuttoffdt,"CutoffDate");

					    $CutOffDateDb = date("Y-m-d", strtotime($CutOffDate));
					    $arrCuttoffDate[]=$CutOffDateDb;?>
						<th style="text-align: center;"><? echo $CutOffDate;?></th><?
					}?>
					<th style="text-align: center;">Total Students</th>
				</tr><?
				$k=1;
				foreach ($sel_coursearr as $key1 => $m_sel_course) 
				{ ?>
					<tr>
						<td style="text-align: center;"><? echo $k++;?></td>
						<td><? echo $CourseName=get_val("SELECT CoName FROM `Courses` where CfCoId='$m_sel_course' limit 1","CoName");?></td>
						<?
						$ResDateTySql = fexecute($DateTySql); unset($CutOffDateType);$i=0;
						while ($DataDateTySql=farray_fetch($ResDateTySql)) 
						{
							$CutOffDateType=$DataDateTySql['CutOffDateType'];
							$j=$i-1;
							if($j=='-1'){ $j=$i;}
							$date=$arrCuttoffDate[$i]." 86400:3600:60";
							$date1=$arrCuttoffDate[$j]." 86400:3600:60";
							
							if($i=='0')
							{
								$chkcondi="";
							}else{
								$chkcondi=" and app_date > '$date1'";
							}
							
							$StudCou=get_val("SELECT count(FormNo) as cou FROM `icrregnforms` where CgId='$ColId' $chkcondi  and app_date <= '$date' and CfFcId='$sel_faculty' and CfCoId='$m_sel_course' ","cou");?>
							<td style="text-align: center;"><? echo $StudCou;?></td>
							<?$i++;
						}
						$totalStudCou=get_val("SELECT count(FormNo) as total FROM `icrregnforms` where CgId='$ColId' and CfFcId='$sel_faculty' and CfCoId='$m_sel_course' ","total");?>
						<td style="text-align: center;"><? echo $totalStudCou;?></td>
					</tr>
					<?
				}?>

				
			</table><?}
		
		}
	}?>
</div>
</form>
</div>

</body>
</html>
