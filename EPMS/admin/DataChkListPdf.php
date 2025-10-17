<?php
ob_start();
session_start();

if($_REQUEST['Mode']=='Excel')
{
	header("Content-type: application/octet-stream");  
    header("Content-Disposition: attachment; filename=DataCheckList.xls");  
    header("Pragma: no-cache");  
    header("Expires: 0");  
}
elseif($_REQUEST['Mode']=='Pdf')
{
	include('../MPDF/mpdf.php');
	$mpdf=new mPDF('win-1252','LEGAL-L','','',5,1,40,15,5,6);
	$mpdf->SetDisplayMode('fullpage');
}

require_once("../shared/shared_files.php");
extract($_POST);
$ArrColg=explode("|",$sel_college);
$ArrCourse=explode("|",$sel_course);
$ImplodeClg="'".implode("','",$ArrColg)."'";
$ImplodeCourse="'".implode("','",$ArrCourse)."'";
if($_SESSION['CgId']!='')
{
	$sel_college=$_SESSION['CgId'];
	$CgName=$_SESSION['CgName'];
}
$CgName=$_SESSION['CgName'];

$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty' limit 1","FcDesc");
$clg_name=get_val("select concat(CgCode,'-',CgName) as clg from Colleges where CgId='$sel_college' limit 1","clg");
$course_name=get_val("select CoName from Courses where CfCoId='$m_sel_course' limit 1","CoName");
$session_year=get_val("select SnYear from Sessions where SnNo='$m_sel_session' limit 1","SnYear");
date_default_timezone_set("Asia/Kolkata"); 
$date=date("d-m-y h:i:s A");


$header='
<table width="100%">
	<tr>
		<td width="10%">
				<img src="../shared/images/logo.png" height="75" width="100" class="img" class="img-responsive">
		</td>
		<td align="left" colspan="0" width="90%">
				<div style="padding-bottom:05px !important;font-size:21px;font-family: mangal;">महाराष्ट्र आरोग्य विज्ञान विद्यापीठ, नाशिक</div>
				<div style="padding-bottom:05px !important;font-size:18x;">MAHARASHTRA UNIVERSITY OF HEALTH SCIENCES, NASHIK</div>
				<div style="padding-bottom:05px !important;font-size:13px;font-family: mangal;">दिंडोरी रोड,म्हसरूळ, नाशिक ४२२००४</div>
				<div style="padding-top:05px !important;font-size:12px;">Dindori Road, Mhasrul, Nashik - 422004</div>
				<div style="padding-top:05px !important;font-size:12px;"><b>Data List / Check List</b></div>
		</td>
	</tr>
</table>';
$footer = '<table width="100%" style="border:0px !important;margin-top:15%;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px !important; border:0px !important;">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px !important; border:0px !important;"></td></tr></table>';

if($_REQUEST['Mode']=='Pdf')
{
	$mpdf->SetHTMLHeader($header);
	$mpdf->SetHTMLFooter($footer);
}

//Quota
$SqlCtQuotaType="SELECT QuotaName,QuotaId FROM `CtQuotaType`"; 
$ResCtQuotaType=fexecute($SqlCtQuotaType);unset($ArrQuotaName);unset($ArrQuotaId);
while($DataCtQuotaType=farray_fetch($ResCtQuotaType)) 
{  
	$ArrQuotaName[]=$DataCtQuotaType['QuotaName']; $ArrQuotaId[]=$DataCtQuotaType['QuotaId'];
}


$SqlCtCatMaster="SELECT CatId,CatName FROM `CtCatMaster`";
$ResCtCatMaster=fexecute($SqlCtCatMaster);unset($ArrCatId);unset($ArrCatName);
while($DataCtCatMaster=farray_fetch($ResCtCatMaster)) 
{  
	$ArrCatId[]=$DataCtCatMaster['CatId']; $ArrCatName[]=$DataCtCatMaster['CatName'];
}

$SqlEntran="select EntId,EntName from ". TABLE_EntranceExm ."";
$ResSqlEntran=fexecute($SqlEntran);unset($ArrEntId);unset($ArrEntName);
while($DataEntran=farray_fetch($ResSqlEntran)) 
{  
	$ArrEntId[]=$DataEntran['EntId']; $ArrEntName[]=$DataEntran['EntName'];
}

$SqlColleges="select CgId,CgName from Colleges where CgId in ($ImplodeClg) ";
$ResColleges=fexecute($SqlColleges);unset($ArrCgId);unset($ArrCgName);
while($DataColleges=farray_fetch($ResColleges)) 
{  
	$ArrCgId[]=$DataColleges['CgId']; $ArrCgName[]=$DataColleges['CgName'];
}

$SqlCourses="select CfCoId,CoName from Courses where CfCoId in ($ImplodeCourse) ";
$ResCourses=fexecute($SqlCourses);unset($ArrCfCoId);unset($ArrCoName);
while($DataCourses=farray_fetch($ResCourses)) 
{  
	$ArrCfCoId[]=$DataCourses['CfCoId']; $ArrCoName[]=$DataCourses['CoName'];
}

//Assign doc code
$ChkCourseCondi=get_val("SELECT count(Id) as num  FROM ".TABLE_AsignDoc." where LevelId='0' and SnNo='$sel_session' and CoId='$sel_course' limit 1","num");
if($ChkCourseCondi=='0')
{
	$condi="LevelId in ( '" . implode($sel_level, "', '") . "' ) and SnNo='$sel_session' and CoId='0' and a.IsReport!='0'  order by a.Reportorder asc ";
 	$sqlAssi="SELECT distinct DocId,IsCompl FROM ".TABLE_AsignDoc." as a where $condi";
}
else
{
	$condi="LevelId='0' and SnNo='$sel_session' and CoId='$sel_course' and a.IsReport!='0'   order by a.Reportorder asc";
	$sqlAssi="SELECT distinct DocId,IsCompl,IsReport,Reportorder FROM ".TABLE_AsignDoc."  as a where $condi";	
}
	$resAssi=fexecute($sqlAssi);unset($ArrDocId);unset($ArrIsCompl);
	while($Assi=farray_fetch($resAssi)) 
	{  
		$ArrDocId[]=$Assi['DocId']; $ArrIsCompl[]=$Assi['IsCompl'];
		$ArrForReportorder[$Assi['DocId']]=$Assi['Reportorder'];
	}
	$ImpDocId="'".implode("','", $ArrDocId)."'";

	//$SqlDocList="select DocId,DocName,DocShName, Reportorder from CtListDoc where DocId in ($ImpDocId) and IsReport='1' order by Reportorder";
	
	$SqlDocList="select m.DocId,DocName,DocShName from CtListDoc as m join  ".TABLE_AsignDoc." as a on m.DocId=a.DocId where m.DocId in ($ImpDocId)  and $condi ";
	$ResDocList=fexecute($SqlDocList);unset($ArrayDocId);unset($ArrayDocName);unset($ArrayReportorder);
	while($GetDocList=farray_fetch($ResDocList))
	{
		extract($GetDocList);
		$ArrayDocId[]=$DocId;
		$DocShName=$DocShName;
		if(!empty($DocShName))
		{
			$ArrayDocName[]=$DocShName;
			//$ArrayReportorder[]=$Reportorder;
			$ArrayReportorder[]=$ArrForReportorder[$DocId];
		}
		else
		{
			$ArrayDocName[]=$DocName;
			//$ArrayReportorder[]=$Reportorder;
			$ArrayReportorder[]=$ArrForReportorder[$DocId];
		}
	}
	$m_count=0;
	

if($sel_session!="" and $sel_faculty!="" and $sel_level!="" and $sel_college!="" and $sel_course!="")
{
	foreach($ArrColg as $Index1 => $SingleCollege)
	{
		$ClgNameIndex=array_search($SingleCollege,$ArrCgId);
		$ClgName=$ArrCgName[$ClgNameIndex];
		

		foreach($ArrCourse as $Index2 => $SingleCourse)
		{
			$CheckData=get_val("select id from cocolleges where SnNo='$sel_session' and CfCgId='$SingleCollege' and CfCoId='$SingleCourse' limit 1","id");
			if($CheckData!='')
			{
				echo "<font color='Orange'><b>College Name: </b>" .$ClgName ."</b></font><br>";
				$CoNameIndex=array_search($SingleCourse,$ArrCfCoId);
				$CoName=$ArrCoName[$CoNameIndex];
				echo "<font color='green'><b>Course Name: </b>" .$CoName ."</b></font>";?>
				<table width="100%">
					<tr><?
						$intake=get_val("select sum(Intake) as Intake from cocolleges where SnNo='$sel_session' And CfCoId='$SingleCourse' And CfCgId='$SingleCollege' and CfLevelId in ( '" . implode($sel_level, "', '") . "' ) and EntryStat='1'","Intake");
						$Admitd_stud=get_val("select count(FormNo) As num from icrregnforms where BatchNo='$sel_session' AND CfCoId='$SingleCourse' AND CgId='$SingleCollege'","num"); ?>
						<td style="font-size: 10px;color: green;" ><?echo"<b>Intake:</b> " .$intake;?></td>
						<td style="font-size: 10px;color: green;" ><? echo"<b>Admitted: </b>" .$Admitd_stud; ?></td>
						<td style="font-size: 10px;color: green;" ><? echo"<b>Vacant:</b>" .$vacant=($intake - $Admitd_stud);?></td>
					</tr>
				</table>
				<table width="100%" border="1" style=" border-collapse: collapse;font-size:12px;">
					<thead>
					<tr>
						<th rowspan="2">Sr.No.</th>
						<th rowspan="2">Name of the Student as per Last Qualifying Degree</th>
					<?
							$ArrPG=array('3','4');
							$CoLvl=get_val("select CfLevelId from Courses where CfCoId='$SingleCourse' limit 1","CfLevelId");
							if(in_array($CoLvl, $ArrPG))
							{?>
								<th rowspan="2">Graduated from MUHS</th><?
							}?>
						<th rowspan="2">Gender</th>
						<th rowspan="2">NEET Marks</th>
						<th rowspan="2">Fees</th>
						<th rowspan="2">PCB Marks</th>
						<th rowspan="2">Quota</th>
						<th rowspan="2">Date of Admission</th>
						<th rowspan="2">Student Category</th>
						<th rowspan="2">Admitted under Category</th>
						<th rowspan="2">CET Type</th>
						
						<?
							foreach($ArrayDocId as $Index => $DocIds) 
							{
								$DocNames=$ArrayDocName[$Index];?>
								<th style="font-size: 10px;"><? echo $DocNames;?></th><? 
							}?>
						<th>Other if any</th>
						<th rowspan="2">Remark</th>
					</tr>
					<tr style="background-color: #d8d6d4;"><?
						foreach($ArrayDocId as $Index2 => $DocIds) 
						{ 
							$Reportorder=$ArrayReportorder[$Index2];?>
							<th style="font-size: 10px;"> <? echo "(". $Reportorder.")";?></th>
							<?  $x= $Reportorder+1; 
						} ?>
						<th  style="font-size: 10px;"><?echo "(". $x.")"; ?></th>
					</tr>
					</thead><?
					$SqlGetStud="select FormNo, uniq_id, RgNo, Name, Father, CfLastName, Mobile, IsMuhsStud, CfOrgDonate, Sex,uniq_id,BirthDate, Caste, CfAdmiCate, CfCetType, CfCetMk, CfPcbMk, CfRegElgFee, app_date, CfQuotaId, CfState, CfIsProv,Branch, CfCastVal, CfCrmLayr, CfCastCert, CfAdmiDate from icrregnforms where CgId='$SingleCollege' and CfCoId='$SingleCourse' and BatchNo='$sel_session' ORDER BY `icrregnforms`.`CfLastName` ASC";
					$ResGetStud=fexecute($SqlGetStud);
					$notfound = mysqli_num_rows($ResGetStud);
					if($notfound==0)
					{
						echo "</table><font color='red'><center>Students are not Admitted...!</center></font><br>";
					}
					else 
					{
						while ($GetStud = farray_fetch($ResGetStud)) 
						{
							extract($GetStud);
								
							$QuotaKey=array_search($CfQuotaId,$ArrQuotaId);
							$QuotaName=$ArrQuotaName[$QuotaKey];
							$CfAdmiDate = date("d-m-y", strtotime($CfAdmiDate));
							$CasteKey=array_search($Caste,$ArrCatId);
							$CasteName=$ArrCatName[$CasteKey];
							$AdmCasteKey=array_search($CfAdmiCate,$ArrCatId);
							$AdmiCatName=$ArrCatName[$AdmCasteKey];
							$EntraKey=array_search($CfCetType,$ArrEntId);
							$CfCetTypeName=$ArrEntName[$EntraKey];
							if($IsMuhsStud=='0' or $IsMuhsStud==''){ $IsMuhsStud='N'; }else{ $IsMuhsStud='Y'; }
							if($CfOrgDonate=='0'){ $CfOrgDonate='N'; }else{ $CfOrgDonate='Y'; }
							if($Sex=='M'){ $Sex='Male'; }elseif($Sex=='F'){ $Sex='Female'; }?>
							<tr>
								<td><?echo ++$m_count; ?></td>
								<td align="left"><?echo $CfLastName." ".$Name." ".$Father; ?></td>
								<?
								if(in_array($CoLvl, $ArrPG))
								{
									?><td><?echo $IsMuhsStud; ?></td><?
								}?>
								<td><?echo $Sex;?></td>
								<td><?echo $CfCetMk;?></td>
								<td><?echo $CfRegElgFee;?></td>
								<td><?echo $CfPcbMk;?></td>
								<td><?echo $QuotaName; ?></td>
								<td><?echo $CfAdmiDate; ?></td>
								<td><?echo $CasteName; ?></td>
								<td><?echo $AdmiCatName; ?></td>
								<td><?echo $CfCetTypeName; ?></td>
								
								<?php
								foreach ($ArrayDocId as $Index2 => $DocId2) 
								{
								?>
									<td style="font-size: 22px;"><?echo $ChkUplodStatus;?></td>
								<? 
								} ?>
								<td></td>
								<td></td>
							</tr><?
							} 
						}?>
				</table><?
			}
		}
	}
}

if($_REQUEST['Mode']=='Pdf')
{
	$html = ob_get_contents();
	ob_end_clean();
	ob_end_flush();
	$mpdf->WriteHTML($html);
	$mpdf->Output(); 
	exit;
}
?>