<?php
ob_start();
ini_set('max_execution_time', 18000);
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,45,10,10,10);
$mpdf->SetDisplayMode('fullpage');
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center" colspan="3">
				<h2>'.UNIVERSITY_NAME_HALLTICKET.'</h2>
				<br>
				<h2>Student Data</h2>
			</td>
        </tr>
       
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
		<td width="33.33%" align="left" style="font-size:12px !important; border:0px;"></td>
        <td width="33.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
		<td width="33.33%" align="right" style="font-size:12px !important; border:0px;">Print Date:'.$TimeStamp.'</td>
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);
?>
<style type="text/css">
	table  th {
        text-align:left;
		padding-left:1%;
		font-size:12px;
		padding-top:5px;
		padding-bottom:5px;
    }
    table  td {
		text-align:left;
		padding-left:1%;
        font-size:12px;
		padding-top:5px;
		padding-bottom:5px;
    }
</style>
<table  id="myTable" border="1" class="table table-hover" style="margin-bottom:0px;width: 100%;border-collapse: collapse;">
	<thead>

	<tr>
		<th>Sr.No.</th>
		<th style="text-align: left;">First Name</th>
		<th style="text-align: left;">MiddleName</th>
		<th style="text-align: left;">LastName</th>
		<th>Admission Date </th>
		<th style="text-align: left;">EmailAddress</th>
		<th>Gender</th>
		<th style="text-align: left;">Address</th>
		<th>City</th>
		<th>PinCode</th>
		<th>State</th>
		<th>Mobile</th>
		<th style="text-align: left;">PRN</th>
		<th>BatchYear</th>
		<th style="text-align: left;">Stream</th>
		<th style="text-align: left;">College Code</th>
		<th style="text-align: left;">College Name</th>
		<th style="text-align: left;">CET Type</th>
		<th style="text-align: left;">Eligibility Granted Date</th>
		<th style="text-align: left;">Eligibility</th>
	</tr>
	</thead>
	<tbody>
		<?
		if ($sel_college=='') 
		{
			if ($sel_course=='All') 
		    {
		        $CondCourse="CfCoId in (select CfCoId from Courses where CfFcId='$sel_faculty' and CfLevelId='$sel_level' and IsExamDept='1' and EntryStat='1') and";
		    }
		    else
		    {
		        $CondCourse="CfCoId='$sel_course' and ";
		    }
			unset($CfCgId);
		    $sql_cg="select CfCgId from cocolleges where $CondCourse SnNo='$sel_session' and EntryStat='1'";
		    $res_sql=fexecute($sql_cg);
		    while ($row=farray_fetch($res_sql)) 
		    {
		        
		        $CfCgId[]=$row['CfCgId'];
		    }
		}
		elseif ($sel_college=='All') 
		{
			if ($sel_course=='All') 
		    {
		        $CondCourse="CfCoId in (select CfCoId from Courses where CfFcId='$sel_faculty' and CfLevelId='$sel_level' and IsExamDept='1' and EntryStat='1') and";
		    }
		    else
		    {
		        $CondCourse="CfCoId='$sel_course' and ";
		    }
			unset($CfCgId);
		    $sql_cg="select CfCgId from cocolleges where $CondCourse SnNo='$sel_session' and EntryStat='1'";
		    $res_sql=fexecute($sql_cg);
		    while ($row=farray_fetch($res_sql)) 
		    {
		        
		        $CfCgId[]=$row['CfCgId'];
		    }
		}
		else
		{
			$CfCgId[]=$sel_college;
		}
		if ($ToDate!='') 
		{
			$ToDateCond="and CfAdmiDate BETWEEN '$FromDate' AND '$ToDate' and CfAdmiDate!='0000-00-00'";
		}
		if ($sel_course=='All') 
	    {
	        $CondCourse="and CfCoId in (select CfCoId from Courses where CfFcId='$sel_faculty' and CfLevelId='$sel_level' and IsExamDept='1' and EntryStat='1')";
	    }
	    else
	    {
	        $CondCourse="and CfCoId='$sel_course'";
	    }
	    if ($EmId!='') 
	    {
	    	$EmIdCond="and EmId='$EmId'";
	    }
		$count=0;
		//$branch_name=get_val("SELECT branch_name FROM `branch` where CfBrId='$sel_branch' and EntryStat='1' limit 1","branch_name");
		$ArrForCgId=array();
		$ArrForCgName=array();
		$sql="select * from icrregnforms where CgId in ( '" . implode($CfCgId, "', '") . "' ) $CondCourse and CfFcId='$sel_faculty' $EmIdCond and BatchNo='$sel_session' $ToDateCond";
		$ResUp=fexecute($sql);
		while($DataRoll=farray_fetch($ResUp))
		{
			$count++;
			extract($DataRoll);
			
			$Gender=get_val("select CdDesc from codes where CdCode='$Sex' and CdType='SX' limit 1","CdDesc");
			$CfState=get_val("select StateName from CtState where StateId='$CfState' and EntryStat='E' limit 1","StateName");
			$SnYear=get_val("select SnYear from Sessions where SnSrNo='$CfSnSrNo' limit 1","SnYear");
			$CoName=get_val("select CoName from Courses where CfCoId='$CfCoId' and EntryStat='1' limit 1","CoName");
			if (in_array($CgId, $ArrForCgId)) 
			{
				$CgName=$ArrForCgName[array_search($CgId, $ArrForCgId)];
			}
			else
			{
				$CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
				$ArrForCgName[]=$CgName;
				$ArrForCgId[]=$CgId;
			}
			$CetType=get_val("select EntName from CtEntranceExm where EntId='$CfCetType' limit 1","EntName");
			if ($CfIsProv=='Y') 
			{
				$Eligibiltyname="Provisional";
			}
			elseif($CfIsProv=='N')
			{
				$Eligibiltyname="Granted";
			}
			elseif ($CfIsProv=='') 
			{
				$Eligibiltyname=" ";
			}
			$CfEligiDate1 = date('Y-m-d', $CfEligiDate);
			if ($CfEligiDate1=='0000-00-00' or $CfEligiDate1=='' or $CfEligiDate1=='1970-01-01') 
			{
				$CfEligiDate1="";
			}
			else{$CfEligiDate1;}
		?>
		<tr>
			<td align="center"><? echo $count; ?></td>
			<td style="text-align: left;"><? echo $Name; ?></td>
			<td style="text-align: left;"><? echo $Father; ?></td>
			<td style="text-align: left;"><? echo $FullName; ?></td>
			<td ><? echo date("d/m/Y", strtotime($CfAdmiDate)); ?></td>
			<td style="text-align: left;"><? echo $EMail; ?></td>
			<td ><? echo $Gender; ?></td>
			<td ><? echo $Addr1; ?></td>
			<td ><? echo $pin; ?></td>
			<td ><? echo $Addr3; ?></td>
			<td ><? echo $CfState; ?></td>
			<td ><? echo $Mobile; ?></td>
			<td style="text-align: left;"><? echo $RgNo; ?></td>
			<td ><? echo $SnYear; ?></td>
			<td style="text-align: left;"><? echo $CoName; ?></td>
			<td style="text-align: left;"><? echo $CgCode; ?></td>
			<td style="text-align: left;"><? echo $CgName; ?></td>
			<td style="text-align: left;"><? echo $CetType; ?></td>
			<td style="text-align: left;"><? echo $CfEligiDate1; ?></td>
			<td style="text-align: left;"><? echo $Eligibiltyname; ?></td>
		</tr>	
	<?	}if($count==0){?>
		<tr>
			<td colspan="17" style="color: red;text-align: center;"><p>No Record Found..!</p></td>
		</tr>
		<? }?>		
	</tbody>
</table>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>