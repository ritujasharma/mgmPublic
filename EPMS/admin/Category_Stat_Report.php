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
.tbl tr th 
{
text-align:center;
}
.tbl tr td 
{
text-align:center;
}
</style>
</head>
<body>
		<table class="table table-responsive mytable table-hover table-bordered table-inverse tbl" style="margin-bottom:0px; ">
					<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
					<th width="10%" style="text-align:left;">Category</th>
					<th width="10%">Total</th>
					<th width="10%">Girls</th>
					<th width="10%">PWD Total</th>
					<th width="10%">PWD Girls</th>
					<th width="10%">Boys</th>
					</tr>
					<?
			
					 $sql2="select DISTINCT (Caste) from icrregnforms where BatchNo='$sel_session' and CfSnSrNo='$SnSrNo' and CfFcId='$sel_faculty' and CfCoId='$SingleCourse'";
					$result2=fexecute($sql2);
					while ($rows=farray_fetch($result2)) 
					{
						extract($rows);

						$categoty=get_val("select CatCode from CtCatMaster where CatId='$Caste' and PCatId='0' and IsActive='1'","CatCode");
						
						$tot_caste=get_val("select count(*) as num from icrregnforms where BatchNo='$sel_session' and CfSnSrNo='$SnSrNo' and CfFcId='$sel_faculty' and CfCoId='$SingleCourse' and Caste='$Caste'","num");
						
						$tot_girls=get_val("select count(Sex) as num from icrregnforms where BatchNo='$sel_session' and CfSnSrNo='$SnSrNo' and CfFcId='$sel_faculty' and CfCoId='$SingleCourse'and Sex='F' and Caste='$Caste'","num");
						
						$tot_pwd=get_val("select count(PhyHand) as num from icrregnforms where BatchNo='$sel_session' and CfSnSrNo='$SnSrNo' and CfFcId='$sel_faculty' and CfCoId='$SingleCourse' and PhyHand='y'","num");
						
						$tot_pwdgls=get_val("select count(*) as num from icrregnforms where BatchNo='$sel_session' and CfSnSrNo='$SnSrNo' and CfFcId='$sel_faculty' and CfCoId='$SingleCourse' and PhyHand='y' and Sex='F'","num");

						$tot_boys=get_val("select count(Sex) as numboys from icrregnforms where BatchNo='$sel_session' and CfSnSrNo='$SnSrNo' and CfFcId='$sel_faculty' and CfCoId='$SingleCourse'and Sex='M' and Caste='$Caste'","numboys");
					
					?>
					
					<tr>
					<?if($categoty!=''){ ?>
					<th style="text-align:left;"><?echo $categoty;?></th>
					<td><?echo $tot_caste;?></td>
					<td><?echo $tot_girls;?></td>
					<td><?echo $tot_pwd;?></td>
					<td><?echo $tot_pwdgls;?></td>
					<td><?echo $tot_boys;?></td>
					<? } ?>
					</tr>
					<?}?>
			</table>
</body>
</html>