<?php
$ShowHeader='1';
//$ShowFooter='1';
require_once("../shared/shared_files.php");
$SnSrNo=GetSnSrNo($sel_session);
?>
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
.tbl tr 
{
	text-align:center;
}
</style>
</head>
<body>
	<table class="table mytable table-hover table-bordered table-inverse tbl" style="margin-bottom:0px;">
		<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
		<th width="10%">Total Colleges</th>
		<th width="10%">Intake</th>
		<th width="15%">Admitted Student</th>
		<th width="15%">Boys Student</th>
		<th width="15%">Girls Student</th>
		</tr>
		<tr>
			
		<td><? 
		$sqlCocol="select CfCgId,Intake from cocolleges where SnNo='$sel_session' and $condiLevelId  And CfCoId='$SingleCourse' and CfCgId in (SELECT CgId FROM `Colleges` where CfCgAffTo='1' and CfCgAffStat='CA' and EntryStat='1') and EntryStat='1' group by CfCgId,CfCoId,SnNo  order by CfCgId asc";
		$Res=fexecute($sqlCocol);unset($ArrOfCfCgId);unset($ArrOfIntake);unset($ArrOfAdmited);unset($ArrOfBoys);unset($ArrOfGirls);
		while($dataCfCg=farray_fetch($Res))
		{
			extract($dataCfCg);
			$ArrOfCfCgId[]=$CfCgId;
			$ArrOfIntake[]=$Intake;
			$ArrOfAdmited[]=get_val("select count(*) as num from icrregnforms where CgId='$CfCgId' and CfCoId='$SingleCourse' and BatchNo='$sel_session' and EmId!='0'","num");
			$ArrOfBoys[]=get_val("select count(*) As TotBoys from icrregnforms where BatchNo='$sel_session' AND CfSnSrNo='$SnSrNo' AND CfFcId='$sel_faculty' AND CfCoId='$SingleCourse' AND Sex='M' and CgId='$CfCgId' ","TotBoys");
			$ArrOfGirls[]=get_val("select count(*) As num from icrregnforms where BatchNo='$sel_session' AND CfSnSrNo='$SnSrNo' AND CfFcId='$sel_faculty' AND CfCoId='$SingleCourse' AND Sex='F' and EmId!='0' and CgId='$CfCgId'","num");
		}
		
		echo $TotalCollege=sizeof($ArrOfCfCgId);?></td>
		<td><?
		
		echo $Sum=array_sum($ArrOfIntake);
		 ?></td>
		<td><? echo $AdmittedStud=array_sum($ArrOfAdmited);
		
		 ?></td>
		<td><? echo $TotalBoys=array_sum($ArrOfBoys); ?></td>
		<td><? echo $TotalGirls=array_sum($ArrOfGirls); ?></td>
		</tr>
	</table>
</body>
</html>