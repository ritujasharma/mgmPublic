<?php
ini_set ('max_execution_time', 1200000); 
$JqueryInclude='1';
require_once("../shared/shared_files.php");
extract($_POST);
$AcadSesName=GetSnName($sel_session);
$FacName=GetMasterName('Faculty',$sel_faculty);
$LevelName=GetMasterName('CtCourseLevel',$sel_level);
$CoName=GetMasterName('Courses',$sel_course);
$DeptName=GetMasterName('CtDeptMaster',$sel_dept);
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=Studentdata.xls");  
header("Pragma: no-cache");  
header("Expires: 0");

?>
<!-- <table id="myTable" class="table table-hover abc" style="border:2px solid rgba(0,0,0,0.87)">
    <tr nowrap><th colspan="5" style="text-align:left">Academic Session : <? echo $AcadSesName; ?></th></tr>
    <tr nowrap><th colspan="5" style="text-align:left">Faculty : <? echo $FacName; ?></th></tr>
    <tr nowrap><th colspan="5" style="text-align:left">Course Level : <? echo $LevelName; ?></th></tr>
    <tr nowrap><th colspan="5" style="text-align:left">Course : <? echo $CoName; ?></th></tr>
    <tr nowrap><th colspan="5" style="text-align:left">Department : <? echo $DeptName; ?></th></tr>
</table>
<br><br><br> -->

<table  id="myTable" class="table table-hover" border="1" style="margin-bottom:0px;width: 100%;">
	<thead>

	<tr>
		<th>Sr.No.</th>
		<th style="text-align: left;">PRN</th>
		<th style="text-align: left;">Name As per Last Qualifying Degree </th>
		<th style="text-align: left;">First Name</th>
		<th style="text-align: left;">MiddleName</th>
		<th style="text-align: left;">LastName</th>
		<th>Date of Admmission </th>
		<th>Gender</th>
		<th style="text-align: left;">Admitted Category </th>
		<th style="text-align: left;">Quota</th>
		<th style="text-align: center;">Cet Marks</th>
		<th style="text-align: left;">Eligibility Status </th>
		<th style="text-align: left;">College Code</th>
		<th style="text-align: left;">College Name</th>
		<th style="text-align: left;">Marathi Name </th>
		<th style="text-align: left;">Course Name</th>
	</tr>
	</thead>
	<tbody>
		<?
		$get_Quata_Type="select QuotaId,QuotaName from CtQuotaType where QuotaStat='1' and EntryStat='E'";
		$res_Quata_type=fexecute($get_Quata_Type);
		while($data_Quata=farray_fetch($res_Quata_type))
		{
			extract($data_Quata);
			$arrOfQutaType[$QuotaId]=$QuotaName;
		}
		$sql_CtCatMaster="select CatId, CatName from CtCatMaster where IsActive='1'";
		$res_CtCatMaster=fexecute($sql_CtCatMaster);
		while ($data_CtCatMaster=farray_fetch($res_CtCatMaster)) 
		{
			extract($data_CtCatMaster);
			$arrOfadmissionCat[$CatId]=$CatName;
		}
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
		$sql="select CgId,Sex,CfIsProv,RgNo,FullName,Name,Father,CfLastName,CfAdmiDate,CfAdmiCate,CfQuotaId,CfCetMk,CgCode,CfFnameMar,CfMnameMar,CfLnameMar,CfCoId from icrregnforms where CgId in ( '" . implode($CfCgId, "', '") . "' ) $CondCourse and CfFcId='$sel_faculty' $EmIdCond and BatchNo='$sel_session' $ToDateCond";
		$ResUp=fexecute($sql);
		while($DataRoll=farray_fetch($ResUp))
		{
			$count++;
			extract($DataRoll);
			
			$Gender=get_val("select CdDesc from codes where CdCode='$Sex' and CdType='SX' limit 1","CdDesc");
			// $CfState=get_val("select StateName from CtState where StateId='$CfState' and EntryStat='E' limit 1","StateName");
			// $SnYear=get_val("select SnYear from Sessions where SnSrNo='$CfSnSrNo' limit 1","SnYear");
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
			// $CfEligiDate1 = date('Y-m-d', $CfEligiDate);
			// if ($CfEligiDate1=='0000-00-00' or $CfEligiDate1=='' or $CfEligiDate1=='1970-01-01') 
			// {
			// 	$CfEligiDate1="";
			// }
			// else{$CfEligiDate1;}
		?>
		<tr>
			<td align="center"><? echo $count; ?></td>
			<td style="text-align: left;"><? echo $RgNo; ?></td>
			<td style="text-align: left;"><? echo $FullName; ?></td>
			<td style="text-align: left;"><? echo $Name; ?></td>
			<td style="text-align: left;"><? echo $Father; ?></td>
			<td style="text-align: left;"><? echo $CfLastName; ?></td>
			<td ><? echo date("d/m/Y", strtotime($CfAdmiDate)); ?></td>
			<td ><? echo $Gender; ?></td>
			<td><? echo $arrOfadmissionCat[$CfAdmiCate];?></td>
			<td><? echo $arrOfQutaType[$CfQuotaId];?></td>
			<td style="text-align: left;"><?echo $CfCetMk;?></td>
			<td style="text-align: left;"><? echo $Eligibiltyname; ?></td>
			<td style="text-align: left;"><? echo $CgCode; ?></td>
			<td style="text-align: left;"><? echo $CgName; ?></td>
			<td><?echo $CfFnameMar." ".$CfMnameMar." ".$CfLnameMar;?></td>
			<td style="text-align: left;"><?echo $CoName;?></td>
			
		</tr>	
	<?	}if($count==0){?>
		<tr>
			<td colspan="15" style="color: red;text-align: center;"><p>No Record Found..!</p></td>
		</tr>
		<? }?>		
	</tbody>
</table>
