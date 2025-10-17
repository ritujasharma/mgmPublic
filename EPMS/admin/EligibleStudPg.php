<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
extract($_POST);
if($sel_faculty!="" and $sel_college!="") 
{
	$disabled1="";
	$A=base64_encode($m_sel_course);
	$B=base64_encode($sel_faculty);
	$C=base64_encode($m_sel_session);
	$D=base64_encode($sel_college);
	$href="EligibleStudPgPdf.php?B=$B&C=$C&D=$D";
	$target="_blank";
	//$xml="AdmsnStatXml.php?A=$A&B=$B&C=$C";
}
?>
<head>
<style>
table thead tr {
    background-color:#d8d6d4;
}
table thead th {
    font-size:12px;
    padding:3px !important;
    padding-left:05px !important;
}
table tbody td {
    font-size:12px;
    padding:2px !important;
    padding-left:05px !important;
}
</style>
</head>
<div class="container-fluid">
<form method="Post" name="app_list">
	<div class="panel-heading col-md-12">
		<div class="col-md-2"><? select_session('1','1',$size,'form-control input-sm','0','',''); ?></div>
		<div class="col-md-2"><? select_faculty("","1","1","","form-control input-sm","");?></div>
		<div class="col-md-2"><? select_college("1","1","","form-control input-sm","","");?></div>
		<div class="col-md-2">
		<a href="<?echo $href;?>" target="<?echo $target;?>"><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;font-size: 25px; margin-top:12%"></i></a>&nbsp;&nbsp;&nbsp;&nbsp;
		<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-bottom:3%" /></a>
		</div>
	</div>
	<div class="col-md-12 table-responsive" style="padding:0px;">
	<div class="wrap">
	<?
	$SqlClg="select CfCoId,CoName from Courses where CfFcId='$sel_faculty' and CfCoId in (select CfCoId from cocolleges where SnNo='$sel_session' and CfCgId='$sel_college')";
	$ResClg=fexecute($SqlClg);
	while($FetchClg=farray_fetch($ResClg))
	{
		extract($FetchClg);
	?>
	
	<div class="col-md-12 col-md-offset-0 table-responsive" style="border:0px;">
	<div style="margin-top:10px;margin-bottom:10px;"><b>Course Name: <? echo $CoName; ?></b></div>
	<table id="myTable" class="table table-hover">
	<thead>
		<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
			<th width="02.1%" style="text-align:center">Sr. No.</th>
			<th width="02.1%" style="text-align:center">RgNo</th>
			<th width="04.2%">Name of the Student</th>
			<th width="04.1%">CET Type</th>
			<th width="03.5%">Admission Date</th>
			<th width="04%">Student Category</th>
			<th width="04%">Admitted Category</th>
			<th width="04%">Type of Quota</th>
			<th width="04%">Eligibility Granted Date</th>
		</tr>
	</thead>
	<?
	$SqlStud="select Name,Father,CfLastName,CfCetType,app_date,Caste,CfAdmiCate,CfQuotaId,CfEligiDate,RgNo from icrregnforms where BatchNo='$sel_session' and CfFcId='$sel_faculty' and CfCoId='$CfCoId' and CgId='$sel_college' and RgNo!='' and CfApprovStat='H'";
	$ResStud=fexecute($SqlStud);
	$i=1;
	while($FetchStud=farray_fetch($ResStud))
	{
		extract($FetchStud);
		$admi_date=substr($app_date,0,10);
		$admi_date = date("d-m-Y", strtotime($admi_date));
		$QuotaName=get_val("Select QuotaName from " . TABLE_QUOTA . " where QuotaId='$CfQuotaId'","QuotaName");
		$EntShName=get_val("select EntName from ". TABLE_EntranceExm ." where EntId='$CfCetType'","EntName");
		$StuCatName=get_val("select CatCode from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatId='$Caste'","CatCode");
		$AdmiCatName=get_val("select CatCode from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatId='$CfAdmiCate'","CatCode");
		$intake=get_val("select sum(Intake) as Intake from cocolleges where SnNo='$m_sel_session' And CfCoId='$CfCoId' And CfCgId='$sel_college'","Intake");
		$Admitd_stud=get_val("select count(*) As num from icrregnforms where BatchNo='$sel_session' AND CfFcId='$sel_faculty' AND CfCoId='$CfCoId' AND CgId='$sel_college' AND CfApprovStat='H'","num");
		$granted=get_val("select count(*) as num from icrregnforms  where BatchNo='$m_sel_session' and CfFcId='$sel_faculty' and CfCoId='$CfCoId' and CgId='$sel_college' and RgNo IS NOT NULL and CfApprovStat='H'","num");
		$pending=get_val("select count(*) as num from icrregnforms  where BatchNo='$m_sel_session' and CfFcId='$sel_faculty' and CfCoId='$CfCoId' and CgId='$sel_college' and CfApprovStat=''","num");
	?>	
		<tr>
			<td width="02%" style="text-align:center"><?php echo $i++;?></td>
			<td width="02%" style="text-align:center"><?php echo $RgNo;?></td>
			<td width="04%" style="padding-left:4px;"><?php echo $CfLastName.' '. $Name .' '.$Father; ?></td>
			<td width="04%" style="padding-left:4px;"><?php echo $EntShName; ?></td>
			<td width="04%" style="padding-left:4px;"><?php echo $admi_date; ?></td>
			<td width="04%" style="padding-left:4px;"><?php echo $StuCatName; ?></td>
			<td width="04%" style="padding-left:4px;"><?php echo $AdmiCatName; ?></td>
			<td width="04%" style="padding-left:4px;"><?php echo $QuotaName; ?></td>
			<td width="04%" style="padding-left:4px;"><?php echo $CfEligiDate; ?></td>
		</tr>
	<? } ?>
	</table>
	<table>
		<tr>
		<td><?echo"<b>Intake:</b> " .$intake;?></td>
		<td><? echo"<b>Admitted: </b>" .$Admitd_stud; ?></td>
		<td><? echo"<b>Vacant:</b>" .$vacant=($intake - $Admitd_stud);?></td>
		<td><? echo"<b>Granted:</b>" .$granted;?></td>
		<td><?echo"<b>Pending:</b>" .$pending;?></td>
		</tr>
	</table>
	</div>
	<? } ?>
	</div>
	</div>
	</form>
</div>