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
/* .wrap table {
	width: 900px;
}*/ 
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
	<?//echo "<br>select count(*) as num from cocolleges where SnNo='$sel_session' And CfCoId='$SingleCourse' and CfCgId in (select CgId from icrregnforms where BatchNo='$sel_session' and CfCoId='$SingleCourse' and CfDomicile='OMS') and $condiLevelId";?>
	
					<table class="table mytable table-hover table-bordered table-inverse tbl" style="margin-bottom:0px;">
					<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
					<th width="10%" style="text-align:left;">Parameter</th>
					<th width="10%">Total Colleges</th>
					<th width="10%">Admitted Student</th>
					</tr>
					<tr>
					<th style="text-align:left;">Other than Maharashtra Student(OMS)</th>
					<td><? echo $tot_oms=get_val("select count(*) as num from cocolleges where SnNo='$sel_session' And CfCoId='$SingleCourse' and CfCgId in (select CgId from icrregnforms where BatchNo='$sel_session' and CfCoId='$SingleCourse' and CfDomicile='OMS') and $condiLevelId","num"); ?></td>
					
					<td><?echo $Admtd_studentOms=get_val("select count(*) As StuCnt from icrregnforms where BatchNo='$sel_session' AND CfSnSrNo='$SnSrNo' AND CfFcId='$sel_faculty' AND CfCoId='$SingleCourse' AND CfDomicile='OMS'","StuCnt"); ?></td>
					</tr>
					
					<tr>
					<th style="text-align:left;">Non-Resident of Indian Student(NRI)</th>
					<td><? echo $tot_NonRes=get_val("select count(*) as Count from cocolleges where SnNo='$sel_session' And CfCoId='$SingleCourse' and CfCgId in (select CgId from icrregnforms where BatchNo='$m_sel_session' and CfCoId='$SingleCourse' and Nation='O') and $condiLevelId","Count");  ?></td>
					<td><?echo $Admtd_studentNon=get_val("select count(*) As StuCntNon from icrregnforms where BatchNo='$sel_session' AND CfSnSrNo='$SnSrNo' AND CfFcId='$sel_faculty' AND CfCoId='$SingleCourse' AND Nation='O'","StuCntNon"); ?></td>
					</tr>
				</table>
</body>
</html>