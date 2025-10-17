<?php
ini_set ('max_execution_time', 1200000); 
$JqueryInclude='1';
require_once("../shared/shared_files.php");
extract($_POST);
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=SubjectWiseTeacherListAcademic.xls");  
header("Pragma: no-cache");  
header("Expires: 0");

if ($_SESSION['CgId']!='') 
{
	$sel_college=$_SESSION['CgId'];
}
$ArrSubId=array_filter(explode("|", $sel_subject));
$ArrCgId=array_filter(explode("|", $sel_college));
if($RepTyp=='1')
{
	// Subject Wise Teacher List...
	$ArrOne=$ArrSubId;
	$ArrTwo=$ArrCgId;
	$MainLabel="Subject Name";
	$SubLabel="College Name";
}
elseif($RepTyp=='2')
{
	// College Wise Teacher List...
	$ArrOne=$ArrCgId;
	$ArrTwo=$ArrSubId;
	$MainLabel="College Name";
	$SubLabel="Subject Name";
}
//$ArrCoLvl=array_filter(explode("|", $ArrCoLvl));
$ArrCoLvl=array_filter(explode("|", $sel_level));//7-7-2020
$CntCoLvl=sizeof($ArrCoLvl); // $ArrCoLvl
$CntCoLvlExp=$CntCoLvl*3;
unset($TempArrCoLvlId); unset($TempArrCoLvlId);
$SqlLevelName="select LevelName,LevelId from CtCourseLevel where LevelId in  ( '" . implode($ArrCoLvl, "', '") . "' )";
$ResLevel=fexecute($SqlLevelName);
while ($DataLevel=farray_fetch($ResLevel)) 
{
	$TempArrCoLvlName[]=$DataLevel['LevelName'];
	$TempArrCoLvlId[]=$DataLevel['LevelId'];
}

$SqlAcadCoId="select distinct(CfCoId) from CtAcadSub where Id in  ( '" . implode($ArrSubId, "', '") . "' )";
$ResAcad=fexecute($SqlAcadCoId);//unset($ArrCoIdN);
while ($AcadData=farray_fetch($ResAcad)) 
{
	$ArrCoIdN=$AcadData['CfCoId'];
	if (count($ArrSubId) > '1') 
	{
		$GetSubId="select distinct(CurrAcadTeachSub) from TeacherAcad where AcadCourse='$ArrCoIdN'";
		$ResSub=fexecute($GetSubId);//unset($ArrCurrAcadSub);
		while ($DataSub=farray_fetch($ResSub)) 
		{
			$ArrCurrAcadSub[]=$DataSub['CurrAcadTeachSub'];
		}
	}
	elseif($sel_subject!='')
	{
		$ArrCurrAcadSub=$ArrSubId;
	}
}

$ArrForCgId=array();
$ArrForCgName=array();
$ArrForSubId=array();
$ArrForSubName=array();

$SqlCtPostMaster="select PostName,PostId from CtPostMaster ";
$ResSqlCtPostMaster=fexecute($SqlCtPostMaster);
unset($ArrPostName); unset($ArrPostId);
while ($DataResSqlCtPostMaster=farray_fetch($ResSqlCtPostMaster)) 
{
	$ArrPostName[]=$DataResSqlCtPostMaster['PostName'];
	$ArrPostId[]=$DataResSqlCtPostMaster['PostId'];
}

//$AppointName=get_val("select AptName from CtAppointMaster where AptId='$AppointStat' limit 1","AptName");

$SqlCtAppointMaster="select AptName,AptId from CtAppointMaster";
$ResCtAppointMaster=fexecute($SqlCtAppointMaster);
unset($ArrAptName); unset($ArrAptId);
while ($DataResCtAppointMaster=farray_fetch($ResCtAppointMaster)) 
{
	$ArrAptName[]=$DataResCtAppointMaster['AptName'];
	$ArrAptId[]=$DataResCtAppointMaster['AptId'];
}

//$CategoryName=get_val("select CdDesc from codes where CdType='CS' and CdId='$Category' limit 1","CdDesc");
$Sqlcodes="select CdDesc,CdId from codes where CdType='CS'";
$Rescodes=fexecute($Sqlcodes);
unset($ArrCdDesc); unset($ArrCdId);
while ($DataRescodes=farray_fetch($Rescodes)) 
{
	$ArrCdDesc[]=$DataRescodes['CdDesc'];
	$ArrCdId[]=$DataRescodes['CdId'];
}


$SqlCtDesigMaster="select DesName,DesId from CtDesigMaster";
$ResultCtDesigMaster=fexecute($SqlCtDesigMaster);
 unset($ArrMasterDesId); unset($ArrMasterDesName); 
while($RowResultCtDesigMaster=farray_fetch($ResultCtDesigMaster))
{
	$ArrMasterDesId[]=$RowResultCtDesigMaster['DesId'];
	$ArrMasterDesName[]=$RowResultCtDesigMaster['DesName'];
}

$ArrMaster1CoId=array_filter(explode("|", $sel_course));
$SqlCourses="select CoName,CoCode from Courses where EntryStat='1' ";
$ResultSqlCourses=fexecute($SqlCourses);
unset($ArrMasterCoName); unset($ArrMasterCoCode); 
while($RowResultSqlCourses=farray_fetch($ResultSqlCourses))
{
	$ArrMasterCoName[]=$RowResultSqlCourses['CoName'];
	$ArrMasterCoCode[]=$RowResultSqlCourses['CoCode'];
}

$AcadSesName=GetSnName($sel_session);
$FacName=GetMasterName('Faculty',$sel_faculty);
$CourseLevelName=GetMasterName('CtCourseLevel',$sel_level);
$CoName=GetMasterName('Courses',$sel_course);
$DeptName=GetMasterName('CtDeptMaster',$sel_dept);
?>
<table id="myTable" class="table table-hover abc" style="border:2px solid rgba(0,0,0,0.87)">
    <tr nowrap><th colspan="5" style="text-align:left">Academic Session : <? echo $AcadSesName; ?></th></tr>
    <tr nowrap><th colspan="5" style="text-align:left">Faculty : <? echo $FacName; ?></th></tr>
    <tr nowrap><th colspan="5" style="text-align:left">Course Level : <? echo $CourseLevelName; ?></th></tr>
    <tr nowrap><th colspan="5" style="text-align:left">Course : <? echo $CoName; ?></th></tr>
    <tr nowrap><th colspan="5" style="text-align:left">Department : <? echo $DeptName; ?></th></tr>
</table>
<br><br><br>

<div class="col-md-12 abc" style="margin-bottom: 0px !important;">
		<div class="table-responsive">
			<table id="myTable" class="table table-hover" border="1">
			<?php $DisplaytableHeaders = 1;
				$myCounts=1;
				foreach ($ArrOne as $SingleCgId => $ArrOneValue) 
					{
						//foreach ($ArrCurrAcadSub as $Subkey => $Subvalue) 
						foreach ($ArrTwo as $Subkey => $ArrTwoValue) 
						{
							if ($RepTyp=='1') // subject wise
							{
								$CgIdvalue=$ArrTwoValue;
								$Subvalue=$ArrOneValue;

							}
							elseif($RepTyp=='2') //college wise
							{
								$CgIdvalue=$ArrOneValue;
								$Subvalue=$ArrTwoValue;

							}
							//$Sql="select TId, TeacherId, FullName, MiddleName, LastName, Mobile, EmailId, Dob, Category from TeacherProfile where CfFacId='$sel_faculty' and CgId='$CgIdvalue' and IsRelieved='0' and TeacherId in (select TeacherId from TeacherAcad where CurrAcadTeachSub='$Subvalue')";
							$Sql="select t.TId, t.TeacherId, t.FullName, t.MiddleName, t.LastName, t.Mobile, t.EmailId, t.Dob, t.Category,a.CrntPost,a.AppointStat, a.ApprovStat, a.ApprovLetr, a.ApprovDate, a.PgApprov, a.RecogLetr, a.RecogDate from TeacherProfile as t join TeacherAcad as a  on a.TeacherId=t.TeacherId where t.CfFacId='$sel_faculty' and t.CgId='$CgIdvalue' and t.IsRelieved='0' and a.CurrAcadTeachSub='$Subvalue'";
							$Result=fexecute($Sql);
							$Count=0;
							$cnt=fnum_rows($Result);
							if($cnt > 0)
							{
								if (in_array($CgIdvalue, $ArrForCgId)) 
								{
									$SubName=$ArrForCgName[array_search($CgIdvalue, $ArrForCgId)];
								}
								else
								{
									$SubName=get_val("select CgName from Colleges where CgId='$CgIdvalue' limit 1","CgName");
									$ArrForCgName[]=$SubName;
									$ArrForCgId[]=$CgIdvalue;

								}
								
								if (in_array($Subvalue, $ArrForSubId)) 
								{
									$MainName=$ArrForSubName[array_search($Subvalue, $ArrForSubId)];
								}
								else
								{
									$MainName=get_val("select EsName from CtAcadSub where Id='$Subvalue' limit 1","EsName");
									$ArrForSubName[]=$MainName;
									$ArrForSubId[]=$Subvalue;
								}	
								?>
								<div><p><b><?
								$DisplayName=false; 
								if ($RepTyp=='1') // subject wise
								{
									$MainNameForSubjectNColg=$MainName;
									$SubMainNameForSubjectNColg= $SubName;
									if($OldLabelName=='' or $OldLabelName!=$MainNameForSubjectNColg){
										$OldLabelName=$MainNameForSubjectNColg;
										$DisplayName=true;
									}
								}
								elseif($RepTyp=='2') //college wise
								{
									$MainNameForSubjectNColg=$SubName;
									$SubMainNameForSubjectNColg= $MainName;
									if($OldLabelName=='' or $OldLabelName!=$MainNameForSubjectNColg){
										$OldLabelName=$MainNameForSubjectNColg;
										$DisplayName=true;
									}
								}
								
					if($DisplaytableHeaders == 1){
						$DisplaytableHeaders++;
					?>
				<thead>
					<tr>
						<th rowspan="2" style="text-align:center; vertical-align:middle">Sr No.</th>
						<th rowspan="2" style="text-align:center; vertical-align:middle"><?php echo $MainLabel;?></th>
						<th rowspan="2" style="vertical-align:middle;"><? echo $SubLabel; ?></th>
						<th rowspan="2" style="vertical-align:middle;">Teacher Name</th>
						<th rowspan="2" style="vertical-align:middle;">Mobile</th>
						<th rowspan="2" style="vertical-align:middle;">Email</th>
						<th colspan="<? echo $CntCoLvl; ?>" style="text-align:center; vertical-align:middle;">Designation</th>
						<th rowspan="2" style="vertical-align:middle;">Additional Post Held</th>
						<th colspan="<? echo $CntCoLvl; ?>" style="text-align:center; vertical-align:middle;">Qualification</th>
						<th rowspan="2" style="vertical-align:middle;">Type Of Appointment</th>
						<th colspan="<? echo $CntCoLvlExp; ?>" style="text-align:center; vertical-align:middle;">Teaching Experience Approved</th>
						
						<th rowspan="2" style="vertical-align:middle;">Type Of Approval</th>
						<th rowspan="2" style="vertical-align:middle;">From</th>
						<th rowspan="2" style="vertical-align:middle;">To</th>
						<th rowspan="2" style="vertical-align:middle;">Letter No.</th>
						<th rowspan="2" style="vertical-align:middle;">Date</th>
						<th rowspan="2" style="vertical-align:middle;">PG Recognition</th>
						<th rowspan="2" style="vertical-align:middle;">From</th>
						<th rowspan="2" style="vertical-align:middle;">To</th>
						<th rowspan="2" style="vertical-align:middle;">Letter No.</th>
						<th rowspan="2" style="vertical-align:middle;">Date</th>
						<th colspan="<? echo "2"; ?>" style="text-align:center; vertical-align:middle;">Publications</th>
						<th rowspan="2" style="vertical-align:middle;">Aadhaar No</th>
						<th rowspan="2" style="vertical-align:middle;">Pan No</th>
						<th rowspan="2" style="vertical-align:middle;">Dob</th>
						<th rowspan="2" style="vertical-align:middle;">Age</th>
						<th rowspan="2" style="vertical-align:middle;">Category</th>
					</tr>
					<tr><? 	
						foreach($TempArrCoLvlName as $KCoLvl3 => $TCoLvl3) 
						{ ?>
							<th><? echo  $TCoLvl3;//$TempArrCoLvlName[$KCoLvl3]; ?></th><? 	
						}

						foreach($TempArrCoLvlName as $KCoLvl4 => $TCoLvl4) 
						{ ?>
							<th><? echo $TempArrCoLvlName[$KCoLvl4]; ?></th><?	
						}
						
						foreach($TempArrCoLvlName as $KCoLvl5 => $TCoLvl5) 
						{ ?>
							<th><? echo $TempArrCoLvlName[$KCoLvl5]; ?> Approved</th>
							<th><? echo $TempArrCoLvlName[$KCoLvl5]; ?> Not Approved</th>
							<th><? echo $TempArrCoLvlName[$KCoLvl5]; ?> Approved + Not Approved</th>
							<?	
						}
						?>
						<th>National</th>
						<th>International</th>
					</tr>
				</thead>
				<?php }?>
						<tbody><?

							//$Sql="select TId, TeacherId, FullName, MiddleName, LastName, Mobile, EmailId, Dob, Category from TeacherProfile where CfFacId='$sel_faculty' and CgId='$CgIdvalue' and IsRelieved='0' and TeacherId in (select TeacherId from TeacherAcad where CurrAcadTeachSub='$Subvalue')";


							$Sql="select t.TId, t.TeacherId, t.FullName, t.MiddleName, t.LastName, t.Mobile, t.EmailId, t.Dob,t.Aadhaar, t.Category,a.CrntPost,a.AppointStat, a.ApprovStat, a.ApprovLetr, a.ApprovDate, a.PgApprov, a.RecogLetr, a.RecogDate from TeacherProfile as t join TeacherAcad as a  on a.TeacherId=t.TeacherId where t.CfFacId='$sel_faculty' and t.CgId='$CgIdvalue' and t.IsRelieved='0' and a.CurrAcadTeachSub='$Subvalue'";
							$Result=fexecute($Sql);
							$Count=0;
							$CrntPost=''; $AppointStat=''; $ApprovStat=''; $ApprovLetr=''; $ApprovDate=''; $PgApprov=''; $RecogLetr=''; $RecogDate='';
							while($Row=farray_fetch($Result))
							{
								extract($Row);
								
								if($CrntPost=='')
								{ 
									$CrntPostName='Not Applicable'; 
								}
								else
								{ 
									$CrntPostName=$ArrPostName[array_search($CrntPost,$ArrPostId)];
								}
								if($AppointStat==''){ $AppointName='Not Applicable'; }
								else
								{
									$AppointName=$ArrAptName[array_search($AppointStat,$ArrAptId)];
								}
								if($ApprovStat==''){ $ApprovalName='Not Applicable'; }
								elseif($ApprovStat==1){ $ApprovalName="MUHS Approved"; }
								elseif($ApprovStat==3){ $ApprovalName="Deemed / University"; }
								elseif($ApprovStat==2){ $ApprovalName="NON MUHS"; }
								elseif($ApprovStat==0){ $ApprovalName="NOT Approved"; }
								elseif($ApprovStat==4){ $ApprovalName="Experience Validated"; }
								if($ApprovLetr==''){ $ApprovLetr='Not Applicable'; }
								if($ApprovDate=='' or $ApprovDate=='0000-00-00'){ $ApprovDate='Not Applicable'; }
								else{ $ApprovDate=strtotime($ApprovDate); $ApprovDate=date("d-m-Y", $ApprovDate); }
								if($PgApprov==''){ $PgApprovVal='Not Applicable'; }
								elseif($PgApprov==1){ $PgApprovVal="Yes"; }
								elseif($PgApprov==0){ $PgApprovVal="No"; }
								if($RecogLetr==''){ $RecogLetr='Not Applicable'; }
								if($RecogDate=='' or $RecogDate=='0000-00-00'){ $RecogDate='Not Applicable'; }
								else{ $RecogDate=strtotime($RecogDate); $RecogDate=date("d-m-Y", $RecogDate); }
								
								$NatPub=0;
								$InterPub=0;
								$SqlTeacherRsrch="select ResPubType from TeacherRsrch where TeacherId='$TeacherId' and ResPubType in('N','I')";
								$ResultSqlTeacherRsrch=fexecute($SqlTeacherRsrch);
								while($RowResultTeacherRsrch=farray_fetch($ResultSqlTeacherRsrch))
								{
									extract($RowResultTeacherRsrch);
									if($ResPubType=='N')
									{
										$NatPub++;
									}
									if($ResPubType=='I')
									{
										$InterPub++;
									}
								}

								$Age="";
								if($Dob!='0000-00-00' and $Dob!="") 
								{
									$dob = new DateTime($Dob);    
									//We need to compare the user's date of birth with today's date.
									$now = new DateTime();
									//Calculate the time difference between the two dates.
									$difference = $now->diff($dob);
									//Get the difference in years, as we are looking for the user's age.
									$Age = $difference->y;
								}
								if($Category==''){ $CategoryName='Not Applicable'; }
								else
								{  
									$CategoryName=$ArrCdDesc[array_search($Category,$ArrCdId)];
								}?>
								<tr >
									<td style="text-align:center;"><? echo $myCounts++; ?></td>
									<td><?echo $MainNameForSubjectNColg;?></td>
									<td><? echo $SubMainNameForSubjectNColg; ?></td>
									<td><? echo $FullName." ".$MiddleName." ".$LastName; ?></td>
									<td><? echo $Mobile; ?></td>
									<td><? echo $EmailId; ?></td>
								<?
								$SqlTeacherAcadDesig="select DesigId,LevelId,DtOfJoin from TeacherAcadDesig where TeacherId='$TeacherId' and CgId='$CgIdvalue' order by Id desc";

								$ResultTeacherAcadDesig=fexecute($SqlTeacherAcadDesig);
								unset($ArrForTAcadDesigId); unset($ArrLevelId);
								unset($ArrTeacherCrntDesig);
								unset($ArrTeacherDtOfJoin);
								unset($ArrTeacherExpLvl);
								while($RowResultTeacherAcadDesig=farray_fetch($ResultTeacherAcadDesig))
								{
									$ArrForTAcadDesigId[]=$RowResultTeacherAcadDesig['DesigId'];
									$ArrLevelId[]=$RowResultTeacherAcadDesig['LevelId'];

									$ArrTeacherCrntDesig[]=$RowResultTeacherAcadDesig['DesigId'];
									$ArrTeacherDtOfJoin[]=$RowResultTeacherAcadDesig['DtOfJoin'];
									$ArrTeacherExpLvl[]=$RowResultTeacherAcadDesig['LevelId'];
								}
								foreach ($TempArrCoLvlId as $KCoLvl6 => $TCoLvl6)
								{
									if(in_array($TCoLvl6,$ArrLevelId))
									{
										$DesignationId=$ArrForTAcadDesigId[array_search($TCoLvl6,$ArrLevelId)]; 
										if(in_array($DesignationId,$ArrMasterDesId))
										{
											$DesigName=$ArrMasterDesName[array_search($DesignationId,$ArrMasterDesId)];
										}
									}
									else
									{
										$DesigName='';
									}
									
									if($DesigName==''){ $DesigName='Not Applicable'; }?>
									<td><? echo $DesigName; ?></td><?
								}?>
								<td><? echo $CrntPostName; ?></td><?
								
								$SqlTeacherTeacherQual="select Qual,QualType from TeacherQual where TeacherId='$TeacherId' and CfFcId='$sel_faculty' order by Id desc";
								$ResultTeacherTeacherQual=fexecute($SqlTeacherTeacherQual);
								unset($ArrForTeacherQualQual);unset($ArrForTeacherQualType);
								while($RowResultTeacherQual=farray_fetch($ResultTeacherTeacherQual))
								{
									$ArrForTeacherQualQual[]=$RowResultTeacherQual['Qual'];
									$ArrForTeacherQualType[]=$RowResultTeacherQual['QualType'];
								}
								foreach ($TempArrCoLvlId as $KCoLvl7 => $TCoLvl7)
								{
									if(in_array($TCoLvl7,$ArrForTeacherQualType))
									{
										$TQalId=$ArrForTeacherQualQual[array_search($TCoLvl7,$ArrForTeacherQualType)];
										if(in_array($TQalId,$ArrMasterCoCode))
										{
											$QualName=$ArrMasterCoName[array_search($TQalId,$ArrMasterCoCode)];
										}
									}
									else
									{
										$QualName='';
									}
									if($QualName==''){ $QualName='Not Applicable'; }?>
									<td><? echo $QualName; ?></td><?
								}?>
								<td><? echo $AppointName; ?></td><?
								
								$ArrExpIsAppr=['1','3','4'];$ArrExpIsApprNotApr=['0'];$ArrExpIsApprAll=['1','3','4','0'];
								foreach ($TempArrCoLvlId as $KCoLvl8 => $TCoLvl8)
								{
									unset($ArrExpDesig);
									unset($ArrCrntDesig);
									unset($ArrDtOfJoin);
									unset($ArrExpLvl);
									
									$SqlTeacherExp="select distinct(ExpDesig) from TeacherExp where TeacherId='$TeacherId' and ExpLvl='$TCoLvl8' and ExpIsAppr in ( '" . implode($ArrExpIsAppr, "', '") . "' )";
									$ResSqlTeacherExp=fexecute($SqlTeacherExp);
									while ($RowSqlTeacherExp=farray_fetch($ResSqlTeacherExp)) 
									{
										$ArrExpDesig[]=$RowSqlTeacherExp['ExpDesig'];
									}

									if(in_array($TCoLvl8,$ArrTeacherExpLvl))
									{
										$IndexForTeacherAcadDesig=array_search($TCoLvl8,$ArrTeacherExpLvl);
										$ArrCrntDesig[]=$ArrTeacherCrntDesig[$IndexForTeacherAcadDesig];
										$ArrDtOfJoin[]=$ArrTeacherDtOfJoin[$IndexForTeacherAcadDesig];
										$ArrExpLvl[]=$ArrTeacherExpLvl[$IndexForTeacherAcadDesig];
									}
									
									$TotExp=CalculateExperience($TeacherId,$ArrExpLvl,$ArrExpDesig,$ArrExpIsAppr,$ArrCrntDesig,$ArrDtOfJoin);
									if($TotExp==''){ $TotExp='Not Applicable'; }?>
									<td><? echo $TotExp; ?></td>
									<?
									unset($ArrExpDesig1);
									unset($ArrCrntDesig1);
									unset($ArrDtOfJoin1);
									unset($ArrExpLvl1);
									
									$SqlTeacherExp="select distinct(ExpDesig),ExpLvl from TeacherExp where TeacherId='$TeacherId' and ExpLvl='$TCoLvl8' and ExpIsAppr in ( '" . implode($ArrExpIsApprNotApr, "', '") . "' )";
									$ResSqlTeacherExp=fexecute($SqlTeacherExp);
									while ($RowSqlTeacherExp=farray_fetch($ResSqlTeacherExp)) 
									{
										$ArrExpDesig1[]=$RowSqlTeacherExp['ExpDesig'];
										$ArrExpLvl1[]=$RowSqlTeacherExp['ExpLvl'];
									}
									$TotExpNotAproved=CalculateExperience($TeacherId,$ArrExpLvl1,$ArrExpDesig1,$ArrExpIsApprNotApr,$ArrCrntDesig1,$ArrDtOfJoin1);
									if($TotExpNotAproved==''){ $TotExpNotAproved='Not Applicable'; }
									?>
									<td><? echo $TotExpNotAproved; ?></td>
									<?
									unset($ArrExpDesigAll);
									unset($ArrCrntDesigAll);
									unset($ArrDtOfJoinAll);
									unset($ArrExpLvlAll);
									
									$SqlTeacherExpAll="select distinct(ExpDesig) from TeacherExp where TeacherId='$TeacherId' and ExpLvl='$TCoLvl8' and ExpIsAppr in ( '" . implode($ArrExpIsApprAll, "', '") . "' )";
									$ResSqlTeacherExpAll=fexecute($SqlTeacherExpAll);
									while ($RowSqlTeacherExpAll=farray_fetch($ResSqlTeacherExpAll)) 
									{
										$ArrExpDesigAll[]=$RowSqlTeacherExpAll['ExpDesig'];
									}

									if(in_array($TCoLvl8,$ArrTeacherExpLvl))
									{
										$IndexForTeacherAcadDesigAll=array_search($TCoLvl8,$ArrTeacherExpLvl);
										$ArrCrntDesigAll[]=$ArrTeacherCrntDesig[$IndexForTeacherAcadDesigAll];
										$ArrDtOfJoinAll[]=$ArrTeacherDtOfJoin[$IndexForTeacherAcadDesigAll];
										$ArrExpLvlAll[]=$ArrTeacherExpLvl[$IndexForTeacherAcadDesigAll];
									}
									
									$TotExpAll=CalculateExperience($TeacherId,$ArrExpLvlAll,$ArrExpDesigAll,$ArrExpIsApprAll,$ArrCrntDesigAll,$ArrDtOfJoinAll);
									if($TotExpAll==''){ $TotExpAll='Not Applicable'; }
									?>
									<td><? echo $TotExpAll;  ?></td>
									<?
								}
								?>
								<td><? echo $ApprovalName; ?></td><?

								$FromUgPg="";
								foreach ($TempArrCoLvlId as $KCoLvl9 => $TCoLvl9)
								{
									if($FromUgPg=='' or $FromUgPg=='0000-00-00')
									{
										if(in_array($TCoLvl9,$ArrTeacherExpLvl))
										{
											$FromUgPg=$ArrTeacherDtOfJoin[array_search($TCoLvl9,$ArrTeacherExpLvl)];
										}
									}
								}
								if($FromUgPg=='' or $FromUgPg=='0000-00-00'){ $FromUgPg='Not Applicable'; }
								else{ $FromUgPg=strtotime($FromUgPg); $FromUgPg=date("d-m-Y", $FromUgPg); }?>
								<td><? echo $FromUgPg; ?></td>
								<td><? echo $ToUg; ?></td>
								<td><? echo $ApprovLetr; ?></td>
								<td><? echo $ApprovDate; ?></td>
								<td><? echo $PgApprovVal; ?></td><?
								$FromPg=$ArrTeacherDtOfJoin[array_search('3',$ArrTeacherExpLvl)];
								
								if($FromPg=='' or $FromPg=='0000-00-00'){ $FromPg='Not Applicable'; }
								else{ $FromPg=strtotime($FromPg); $FromPg=date("d-m-Y", $FromPg); }?>
								<?$PanNo=get_val("select PanNo from TeacherBank where  TeacherId='$TeacherId' limit 1","PanNo");?>
								<td><? echo $FromPg; ?></td>
								<td><? echo $ToPg; ?></td>
								<td><? echo $RecogLetr; ?></td>
								<td><? echo $RecogDate; ?></td>
								<td style="text-align:center;"><? echo $NatPub; ?></td>
								<td style="text-align:center;"><? echo $InterPub; ?></td>
								<td style="text-align:center;"><? echo $Aadhaar; ?></td>
								<td style="text-align:center;"><? echo $PanNo; ?></td>
								<td style="text-align:center;"><? echo $Dob; ?></td>
								<td style="text-align:center;"><? echo $Age; ?></td>
								<td><? echo $CategoryName; ?></td>
							</tr><?
							}//while($Row=farray_fetch($Result))
							if($myCounts==0)
							{?>
								<tr>
									<td colspan="25" style="text-align:center; color:red;"><b>No Records Found For <? echo $SubName; ?></b></td>
								</tr><?
							}
							?>
						</tbody>
												<?
									}
								}
							}
						?>
					</table>
				
				</div>

</div>
