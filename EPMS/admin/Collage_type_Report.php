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
					<!-- <table class="table mytable table-hover table-bordered table-inverse tbl" style="margin-bottom:0px;">
					<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
					<th width="10%" style="text-align:left;">College Type</th>
					<th width="10%">Total Colleges</th>
					<th width="10%">Intake</th>
					<th width="10%">Admitted Student</th>
					<th width="10%">Boys Student</th>
					<th width="10%">Girls Student</th>
					
					</tr>
					<?	
					$SqlCfCgId="select CfCgId from cocolleges where SnNo='$sel_session' AND SnSrNo='$SnSrNo' AND $condiLevelId and  CfCoId='$SingleCourse'"; //2 1
					$ResultCfCgId=fexecute($SqlCfCgId);
					while ($GetCfCgId=farray_fetch($ResultCfCgId)) 
					{
						
						extract($GetCfCgId);
						/* echo "<br>". */ $SqlCgType="select CfCgType from Colleges where CgId='$CfCgId' AND CfFcId  LIKE '%$sel_faculty%'"; 
						$ResCgType=fexecute($SqlCgType);
						$data=farray_fetch($ResCgType);
						$CfCgType=$data['CfCgType'];
						$CoType=array_filter(explode("|",$CfCgType));
						$ImplodeCgType=implode(',',$CoType);
						
						$col_type=get_val("select CoType from CtCoType where CTypeId in ($ImplodeCgType)","CoType");

						//echo "<br>select CoType from CtCoType where CTypeId in ($ImplodeCgType)";

						$tot_clgtype=get_val("select count(*) as num from cocolleges where SnNo='$sel_session' And CfCoId='$SingleCourse' and CfLevelId in ( '" . implode($sel_level, "', '") . "' )  and CfCgId in (select CgId from Colleges where CfCgType Like '%$CfCgType%' and  CfFcId Like '%$sel_faculty%')","num");
						
						//echo "select count(*) as num from cocolleges where SnNo='$sel_session' And CfCoId='$SingleCourse' and CfLevelId in ( '" . implode($sel_level, "', '") . "' )  and CfCgId in (select CgId from Colleges where CfCgType Like '%$CfCgType%' and  CfFcId Like '%|$sel_faculty|%')";echo "<br>";
						
						$Admtd_student=get_val("select count(*) As num from icrregnforms where BatchNo='$sel_session' AND CfSnSrNo='$SnSrNo' AND CfFcId='$sel_faculty' AND CfCoId='$SingleCourse' and CgId in (select CgId from Colleges where CfCgType Like '%$CfCgType%' And CfFcId Like '%$sel_faculty%')","num");

						
						$totl_boys=get_val("select count(*) As num from icrregnforms where BatchNo='$sel_session' AND CfSnSrNo='$SnSrNo' AND CfFcId='$sel_faculty' AND CfCoId='$SingleCourse' AND Sex='M' and CgId in(select CgId from Colleges where CfCgType Like '%$CfCgType%' And CfFcId Like '%$sel_faculty%')","num");

						
						$totl_gls=get_val("select count(*) As num from icrregnforms where BatchNo='$sel_session' AND CfSnSrNo='$SnSrNo' AND CfFcId='$sel_faculty' AND CfCoId='$SingleCourse' AND Sex='F' AND CgId in(select CgId from Colleges where CfCgType Like '%$CfCgType%' And CfFcId Like '%$sel_faculty%')","num");

						 ?>
						 <tr>
						 <?if($col_type!=''){ ?>
						 <th style="text-align:left;"> <? echo $col_type;?></th>
						 <td> <?echo $tot_clgtype;?></td>
						 <td> <?echo $tot_intake=get_val("select sum(Intake) as Intake from cocolleges where SnNo='$sel_session' And CfCoId='$SingleCourse' and $condiLevelId and CfCgId='$CfCgId' ","Intake");?></td>
						 <td> <?echo  $Admtd_student;?></td>
						 <td> <?echo $totl_boys;?></td>
						  <td> <?echo $totl_gls;?></td>
						  <?} ?>
						 </tr>
						 <?
					}?>
				</table> -->
			<!-- 	////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
	
		<table class="table mytable table-hover table-bordered table-inverse tbl" style="margin-bottom:0px;">
		<tr>
		<th style="text-align:left;" width="10%">College Type</th>
		<th>Total Colleges </th>
		<th>Intake </th>
		<th>Admitted Students </th>
		<th>Boys Students </th>
		<th>Girls Students </th>
		</tr>
		<?
		foreach($ArrCTypeId as $Keyval=>$SingleCtType)
        {
			$CtTypeName=$ArrCoType[$Keyval];
			$ClgCount=get_val("select count(*) as clgcnt from Colleges where CgId in (select CfCgId from cocolleges where SnNo='$sel_session' and CfCoId='$SingleCourse' and $condiLevelId and EntryStat='1') and CfCgType='$SingleCtType' and CfCgAffTo='1' and CfCgAffStat='CA' limit 1","clgcnt");
			
			$sqlCocol="select distinct(CfCgId) as CgIdN,Intake as IntakeN from cocolleges where SnNo='$sel_session' and $condiLevelId  And CfCoId='$SingleCourse' and CfCgId in (SELECT CgId FROM `Colleges` where CfCgAffTo='1' and CfCgAffStat='CA' and CfCgType='$SingleCtType') and EntryStat='1'";
			$Res=fexecute($sqlCocol);unset($ArrOfCfCgId);unset($ArrOfIntake);
			while($dataCfCg=farray_fetch($Res))
			{
				extract($dataCfCg);
				$ArrOfCfCgId[]=$CgIdN;
				$ArrOfIntake[]=$IntakeN;

			}
			$ClgIntake=array_sum($ArrOfIntake);
			if($ClgIntake==''){$ClgIntake='0';}
			
			$AdmittedStud=get_val("select count(*) as AdmStud from icrregnforms where BatchNo='$sel_session'  and CfFcId='$sel_faculty' and CfCoId='$SingleCourse' and EmId!='0' and CgId in (select CgId from Colleges where CfCgType='$SingleCtType' and CfFcId= '$sel_faculty' and CfCgAffTo='1' and CfCgAffStat='CA') limit 1","AdmStud");

			$AdmittedBoys=get_val("select count(*) as AdmBoys from icrregnforms where BatchNo='$sel_session'  and CfFcId='$sel_faculty' and CfCoId='$SingleCourse' and Sex='M' and CgId in (select CgId from Colleges where CfCgType='$SingleCtType' and CfFcId= '$sel_faculty' and CfCgAffTo='1' and CfCgAffStat='CA') limit 1","AdmBoys");

			$AdmittedGirls=get_val("select count(*) as AdmGirls from icrregnforms where BatchNo='$sel_session'  and CfFcId='$sel_faculty' and CfCoId='$SingleCourse' and Sex='F' and CgId in (select CgId from Colleges where CfCgType='$SingleCtType' and CfFcId= '$sel_faculty' and CfCgAffTo='1' and CfCgAffStat='CA') limit 1","AdmGirls");

			
			?><tr>
				<td style="text-align: left;"><?echo $CtTypeName;?></td>
				<td ><?echo $ClgCount;?></td>
				<td ><?echo $ClgIntake;?></td>
				<td ><?echo $AdmittedStud;?></td>
				<td ><?echo $AdmittedBoys;?></td>
				<td ><?echo $AdmittedGirls;?></td>
			</tr><?
        }?>
		</table>
			
</body>
</html>