<?
ob_start(); 
require("../shared/shared_files.php");
if ($_SESSION['CgId']!='') 
{
	$sel_college=$_SESSION['CgId'];
}
$ArrSubId=array_filter(explode("|", $sel_subject));
$ArrCgId=array_filter(explode("|", $sel_college));
$Arrsel_dept=array_filter(explode("|", $sel_dept));
$Arrsel_sel_course=array_filter(explode("|", $sel_course));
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
$ArrCoLvl=array_filter(explode("|", $sel_level));
$CntCoLvl=sizeof($ArrCoLvl); // $ArrCoLvl

$Sqlcodes="select CdDesc,CdId from codes where CdType='CS'";
$Rescodes=fexecute($Sqlcodes);
unset($ArrCdDesc); unset($ArrCdId);
while ($DataRescodes=farray_fetch($Rescodes)) 
{
	$ArrCdDesc[]=$DataRescodes['CdDesc'];
	$ArrCdId[]=$DataRescodes['CdId'];
} 

unset($TempArrCoLvlId); unset($TempArrCoLvlId);
$SqlLevelName="select LevelName,LevelId from CtCourseLevel where LevelId in  ( '" . implode($ArrCoLvl, "', '") . "' )";
$ResLevel=fexecute($SqlLevelName);
while ($DataLevel=farray_fetch($ResLevel)) 
{
	$TempArrCoLvlName[]=$DataLevel['LevelName'];
	$TempArrCoLvlId[]=$DataLevel['LevelId'];
}
$ArrCurrAcadSub=$ArrSubId;

$ImplodeArrCgId="'".implode("','",$ArrCgId)."'";
$ImplodeArrSubId="'".implode("','",$ArrSubId)."'";
$ImplodeTempArrCoLvlId="'".implode("','",$TempArrCoLvlId)."'";
$ImplodeArrsel_sel_course="'".implode("','",$Arrsel_sel_course)."'";
$ImplodeArrsel_dept="'".implode("','",$Arrsel_dept)."'";

$SqlCollege="select CgName,CgId from Colleges where CgId in  ($ImplodeArrCgId)";
$ResultSqlCollege=fexecute($SqlCollege);
unset($ArrForCgName);
unset($ArrForCgId);
while($DataSqlCollege=farray_fetch($ResultSqlCollege))
{
	extract($DataSqlCollege);
	$ArrForCgId[]=$CgId;
	$ArrForCgName[]=$CgName;
}

$SqlCtAcadSub="select EsName,Id from CtAcadSub where Id in  ($ImplodeArrSubId)";
$ResultSqlCtAcadSub=fexecute($SqlCtAcadSub);
unset($ArrForSubName);
unset($ArrForSubId);
while($DataSqlCtAcadSub=farray_fetch($ResultSqlCtAcadSub))
{
	extract($DataSqlCtAcadSub);
	$ArrForSubId[]=$Id;
	$ArrForSubName[]=$EsName;
}

 $SqlCourses="select CoName,CoCode from Courses where EntryStat='1' ";
$ResultSqlCourses=fexecute($SqlCourses);
unset($ArrMasterCoName); unset($ArrMasterCoCode); 
while($RowResultSqlCourses=farray_fetch($ResultSqlCourses))
{
	$ArrMasterCoName[]=$RowResultSqlCourses['CoName'];
	$ArrMasterCoCode[]=$RowResultSqlCourses['CoCode'];
}

$ArrExpIsAppr=['1','3','4'];

echo $Sql="select t.TId, t.TeacherId, t.FullName, t.MiddleName, t.LastName, t.Mobile, t.EmailId, t.Dob, t.Category,t.CgId,a.CrntPost,a.AppointStat, a.ApprovStat, a.ApprovLetr, a.ApprovDate, a.PgApprov, a.RecogLetr, a.RecogDate,a.CurrAcadTeachSub from TeacherProfile as t join TeacherAcad as a  on a.TeacherId=t.TeacherId where t.CfFacId='$sel_faculty' and t.IsRelieved='0' and t.CgId in  ($ImplodeArrCgId) and a.CurrAcadTeachSub in ($ImplodeArrSubId)  and a.AppointDept in ($ImplodeArrsel_dept) and a.AcadCourse in ($ImplodeArrsel_sel_course)  and a.AcadDeptLvl in ($ImplodeTempArrCoLvlId) "; 
//echo $Sql2="select t.TId, t.TeacherId, t.FullName, t.MiddleName, t.LastName, t.Mobile, t.EmailId, t.Dob, t.Category,t.CgId,a.CrntPost,a.AppointStat, a.ApprovStat, a.ApprovLetr, a.ApprovDate, a.PgApprov, a.RecogLetr, a.RecogDate,a.CurrAcadTeachSub from TeacherProfile as t join TeacherAcad as a  on a.TeacherId=t.TeacherId where t.CfFacId='$sel_faculty' and t.IsRelieved='0' and t.CgId in  ( '" . implode($ArrCgId, "', '") . "' ) and a.CurrAcadTeachSub in ( '" . implode($ArrCurrAcadSub, "', '") . "' ) ";
$Result=fexecute($Sql);
echo $numrows=mysqli_num_rows($Result);

unset($ArrOfTId);unset($ArrOfTeacherId);unset($ArrOfCgId);unset($ArrOfCurrAcadTeachSub);unset($ArrOfFullName);unset($ArrOfMiddleName);unset($ArrOfLastName);unset($ArrOfMobile);unset($ArrOfEmailId);unset($ArrOfDob);unset($ArrOfCategory);unset($ArrOfCrntPost);unset($ArrOfAppointStat);unset($ArrOfApprovStat);unset($ArrOfApprovLetr);unset($ArrOfApprovDate);unset($ArrOfPgApprov);unset($ArrOfRecogLetr);unset($ArrOfRecogDate);unset($ArrDesignationId);unset($ArrDesignationLvl);unset($ArrDesignationDtOfJoin); unset($ArrQualification); unset($ArrQualificationLvl);unset($ArrTotalExperience); unset($ArrFromUgPg);

while($Row=farray_fetch($Result))
{
	extract($Row);
	$ArrOfTId[]=$TId;
	$ArrOfTeacherId[]=$TeacherId;
	$ArrOfCgId[]=$CgId;
	$ArrOfCurrAcadTeachSub[]=$CurrAcadTeachSub;
	$ArrOfFullName[]=$FullName;
	$ArrOfMiddleName[]=$MiddleName;
	$ArrOfLastName[]=$LastName;
	$ArrOfMobile[]=$Mobile;
	$ArrOfEmailId[]=$EmailId;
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
	$ArrOfAge[]=$Age;
	if(in_array($Category,$ArrCdId))
	{
		$CategoryName=$ArrCdDesc[array_search($Category,$ArrCdId)];
	}
	else
	{
		$CategoryName='NA';
	}
	$ArrOfCategoryName[]=$CategoryName;
	$ArrOfCrntPost[]=$CrntPost;
	$ArrOfAppointStat[]=$AppointStat; 
	if($ApprovStat==''){ $ApprovalName='NA'; }
	elseif($ApprovStat==1){ $ApprovalName="MUHS Approved"; }
	elseif($ApprovStat==3){ $ApprovalName="Deemed / University"; }
	elseif($ApprovStat==2){ $ApprovalName="NON MUHS"; }
	elseif($ApprovStat==0){ $ApprovalName="NOT Approved"; }
	elseif($ApprovStat==4){ $ApprovalName="Experience Validated"; }
	$ArrOfApprovStat[]=$ApprovalName;
	$ArrOfApprovLetr[]=$ApprovLetr;
	$ArrOfApprovDate[]=$ApprovDate;
	$ArrOfPgApprov[]=$PgApprov;
	$ArrOfRecogLetr[]=$RecogLetr;
	$ArrOfRecogDate[]=$RecogDate;
}

$ImplodeTeacherId="'".implode("','",$ArrOfTeacherId)."'";
$ImplodeArrCgId="'".implode("','",$ArrCgId)."'";
$SqlTeacherRsrch="select TeacherId,SUM(if(ResPubType = 'N', 1, 0)) AS Ncomments,SUM(if(ResPubType = 'I', 1, 0)) AS Icomments from TeacherRsrch where TeacherId in ($ImplodeTeacherId) and ResPubType in('N','I') group by TeacherId";
unset($ArrResearchPubliTeacherId);
unset($ArrResearchPubliNational);
unset($ArrResearchPubliIntNational);
$ResultSqlTeacherRsrch=fexecute($SqlTeacherRsrch);
while($RowResultTeacherRsrch=farray_fetch($ResultSqlTeacherRsrch))
{
	extract($RowResultTeacherRsrch);
	$ArrResearchPubliTeacherId[]=$TeacherId;
	$ArrResearchPubliNational[]=$Ncomments;
	$ArrResearchPubliIntNational[]=$Icomments;
} 

unset($ArrLevelId);unset($ArrTeacherExpLvl);

	echo $SqlTeacherAcadDesig="select group_concat(DesigId) as DesigId,group_concat(DtOfJoin) as DtOfJoin,TeacherId,group_concat(LevelId) as LevelId from TeacherAcadDesig where TeacherId in ($ImplodeTeacherId) and  CgId in ( $ImplodeArrCgId) group by TeacherId order by Id desc";
	$ResultTeacherAcadDesig=fexecute($SqlTeacherAcadDesig);
	unset($ArrForTAcadDesigId); unset($ArrTeacherDtOfJoin);unset($ArrAcadDesigTeacherId); 
	unset($ArrTeacherLevelId);
	while($RowResultTeacherAcadDesig=farray_fetch($ResultTeacherAcadDesig))
	{
		$ArrForTAcadDesigId[]=$RowResultTeacherAcadDesig['DesigId'];
		$ArrTeacherDtOfJoin[]=$RowResultTeacherAcadDesig['DtOfJoin'];
		$ArrTeacherLevelId[]=$RowResultTeacherAcadDesig['LevelId'];
		$ArrAcadDesigTeacherId[]=$RowResultTeacherAcadDesig['TeacherId'];
	}

	
	$SqlTeacherTeacherQual="select group_concat(Qual) as Qual,group_concat(QualType) as QualType,TeacherId from TeacherQual where TeacherId in ($ImplodeTeacherId) and CfFcId='$sel_faculty' group by TeacherId order by Id desc";
	$ResultTeacherTeacherQual=fexecute($SqlTeacherTeacherQual);
	unset($ArrForTeacherQualQual);unset($ArrForTeacherQualTeacherId); unset($ArrForTeacherQualType);
	while($RowResultTeacherQual=farray_fetch($ResultTeacherTeacherQual))
	{
		$ArrForTeacherQualQual[]=$RowResultTeacherQual['Qual'];
		$ArrForTeacherQualTeacherId[]=$RowResultTeacherQual['TeacherId'];
		$ArrForTeacherQualType[]=$RowResultTeacherQual['QualType'];
	}


$ImplodeExpAppr='"'.implode('","',$ArrExpIsAppr).'"';
unset($TeacherWiseDesigId);
unset($TeacherWiseDtOfJoin);
unset($TeacherWiseExperience);
unset($TeacherWiseQual);

foreach($ArrOfTeacherId as $kk => $TId)
{
	unset($ArrOfTotExp);
	unset($AllLvlArrForExpDesig);
	unset($AllLvlArrForExpLvl);
	unset($AllLvlArrForExpTotal);
	unset($AllLvlArrForExpTID);
	unset($ArrLvlIdForIdDte);
	unset($AcadDesigDtOfJoin);
	unset($AcadDesigId);
	unset($ArrLvlIdForQual);
	unset($AcadTeacherQual);
	///Experience calculation
	echo "<br>".$SqlTeacherExp="select TeacherId,group_concat(ExpDesig) as Desigs,ExpLvl,group_concat(ExpTot) as Exps from TeacherExp where  TeacherId='$TId' and ExpIsAppr in ($ImplodeExpAppr) group by ExpLvl";
	$ResSqlTeacherExp=fexecute($SqlTeacherExp);
	while ($RowSqlTeacherExp=farray_fetch($ResSqlTeacherExp)) 
	{
		$AllLvlArrForExpDesig[]=$RowSqlTeacherExp['Desigs'];
		$AllLvlArrForExpLvl[]=$RowSqlTeacherExp['ExpLvl'];
		$AllLvlArrForExpTotal[]=$RowSqlTeacherExp['Exps'];
		$AllLvlArrForExpTID[]=$RowSqlTeacherExp['TeacherId'];
	}
	if(in_array($TId,$ArrAcadDesigTeacherId))
	{
		$ArrLvlIdForIdDte=explode(',',$ArrTeacherLevelId[array_search($TId,$ArrAcadDesigTeacherId)]);
		$AcadDesigDtOfJoin=explode(',',$ArrTeacherDtOfJoin[array_search($TId,$ArrAcadDesigTeacherId)]);
		$AcadDesigId=explode(',',$ArrForTAcadDesigId[array_search($TId,$ArrAcadDesigTeacherId)]);
	}

	if(in_array($TId,$ArrForTeacherQualTeacherId))
	{
		$ArrLvlIdForQual=explode(',',$ArrForTeacherQualType[array_search($TId,$ArrForTeacherQualTeacherId)]);
		$AcadTeacherQual=explode(',',$ArrForTeacherQualQual[array_search($TId,$ArrForTeacherQualTeacherId)]);	
	}
	
	$FromUgPg="";
	unset($ArrDesigId);
	unset($ArrDtOfJoin);
	unset($ArrTeacherQual);  
	foreach ($TempArrCoLvlId as $KCoLvl8 => $TCoLvl8)
	{
		//for designation and date of joining
		if(in_array($TCoLvl8,$ArrLvlIdForIdDte))
		{
			$ArrDtOfJoin[]=$AcadDesigDtOfJoin[array_search($TCoLvl8,$ArrLvlIdForIdDte)];
			$ArrDesigId[]=$AcadDesigId[array_search($TCoLvl8,$ArrLvlIdForIdDte)];
			
			
		}
		else 
		{
			$ArrDtOfJoin[]='NA';
			$ArrDesigId[]='NA';
		}
		//calculate exp required all department and data of joining
		unset($ArrDatetOfJoin);unset($ArrCrntDesig);
		foreach ($ArrLvlIdForIdDte as $key => $LvlIdForIdDte) 
		{
			if($LvlIdForIdDte==$TCoLvl8)
			{
				$ArrDatetOfJoin[]=$AcadDesigDtOfJoin[$key];
				$ArrCrntDesig[]=$AcadDesigId[$key];
			}
		}

		///for qualification
		if(in_array($TCoLvl8,$ArrLvlIdForQual))
		{
			$ArrTeacherQual[]=$AcadTeacherQual[array_search($TCoLvl8,$ArrLvlIdForQual)];
		}
		else 
		{
			$ArrTeacherQual[]='NA';
		}
		//for exp
		$TotExp='';
		if(!empty($AllLvlArrForExpDesig))
		{
			unset($ArrExpDesig);
			unset($ArrExpTotal);
			unset($ArrExpLvl);
				
			if(in_array($TCoLvl8,$AllLvlArrForExpLvl))
			{ 
				$ArrExpDesig=$AllLvlArrForExpDesig[array_search($TCoLvl8,$AllLvlArrForExpLvl)];
				$ArrExpTotal=explode(',',$AllLvlArrForExpTotal[array_search($TCoLvl8,$AllLvlArrForExpLvl)]);
				
			}
			$TotExp='';

			if($FromUgPg=='' or $FromUgPg=='0000-00-00')
			{
				$FromUgPg=$AcadDesigDtOfJoin[array_search($TCoLvl8,$ArrLvlIdForIdDte)];
			}
			unset($Arr_ExpTot); unset($ArrYrs); unset($ArrMnt); unset($ArrDay);
			if(!empty($ArrCrntDesig) and !empty($ArrDatetOfJoin))
			{
				foreach($ArrCrntDesig as $Key => $CurrDesigIdF)
				{
					$Date1=""; $Date2="";
					$Date1 = new DateTime($ArrDatetOfJoin[$Key]);
					$Date2 = $Date1->diff(new DateTime($CurrentDate));
					$ArrYrs[]=$Date2->y;
					$ArrMnt[]=$Date2->m;
					$ArrDay[]=$Date2->d;
				}
			}
			
			foreach($ArrExpTotal as $Kexp =>$ExpTot )
			{
				if($ExpTot!="")
				{
					$ExpTot=str_replace("^","",$ExpTot);
					$ExpTot=str_replace("-","|",$ExpTot);
					$Arr_ExpTot=(explode("|",$ExpTot));
					$ArrYrs[]=$Arr_ExpTot[0];
					$ArrMnt[]=$Arr_ExpTot[1];
					$ArrDay[]=$Arr_ExpTot[2];
				}
			}
			$TotYr=array_sum($ArrYrs);
			$TotMnt=array_sum($ArrMnt);
			$TotDay=array_sum($ArrDay);

			$Days=$TotDay%30;
			$RemDays=$TotDay-$Days;
			$ExtMnt=$RemDays/30;
			$TotMnt=$TotMnt+$ExtMnt;

			$Mnt=$TotMnt%12;
			$RemMnt=$TotMnt-$Mnt;
			$ExtYr=$RemMnt/12;
			$TotYr=$TotYr+$ExtYr;
			
			if($TotYr<10){ $TotYr="0".$TotYr; }
			if($Mnt<10){ $Mnt="0".$Mnt; }
			if($Days<10){ $Days="0".$Days; }
			$TotExp='';
			$TotExp=$TotYr." Y - ".$Mnt." M - ".$Days." D";
		}//if(!empty($AllLvlArrForExpDesig))
		else
		{
			$TotExp='00 Y - 00 M - 00 D';
		}
		$ArrOfTotExp[]=$TotExp;
	}//foreach ($TempArrCoLvlId as $KCoLvl8 => $TCoLvl8)
	if($FromUgPg=='' or $FromUgPg=='0000-00-00')
	{ 
		$FromUgPg='NA'; 
	}
	else
	{ 
		$FromUgPg=strtotime($FromUgPg); $FromUgPg=date("d-m-Y", $FromUgPg); 
	}
	$ArrFromUgPg[]=$FromUgPg;

	$TeacherWiseExperience[]=$ArrOfTotExp;
	$TeacherWiseDtOfJoin[]=$ArrDtOfJoin;
	$TeacherWiseDesigId[]=$ArrDesigId;
	$TeacherWiseQual[]=$ArrTeacherQual;
}//foreach($ArrOfTeacherId as $kk => $TId)

 

 if($RepTyp=='1')// Subject Wise Teacher List...
{
	$ArrOne=array_unique($ArrOfCurrAcadTeachSub);
	$ArrTwo=array_unique($ArrOfCgId);
}
elseif($RepTyp=='2')// College Wise Teacher List...
{
	$ArrOne=array_unique($ArrOfCgId);
	$ArrTwo=array_unique($ArrOfCurrAcadTeachSub);
}


$SqlCtAppointMaster="select AptName,AptId from CtAppointMaster";
$ResCtAppointMaster=fexecute($SqlCtAppointMaster);
unset($ArrAptName); unset($ArrAptId);
while ($DataResCtAppointMaster=farray_fetch($ResCtAppointMaster)) 
{
	$ArrAptName[]=$DataResCtAppointMaster['AptName'];
	$ArrAptId[]=$DataResCtAppointMaster['AptId'];
}
 $SqlCtDesigMaster="select DesName,DesId from CtDesigMaster";
$ResultCtDesigMaster=fexecute($SqlCtDesigMaster);
 unset($ArrMasterDesId); unset($ArrMasterDesName); 
while($RowResultCtDesigMaster=farray_fetch($ResultCtDesigMaster))
{
	$ArrMasterDesId[]=$RowResultCtDesigMaster['DesId'];
	$ArrMasterDesName[]=$RowResultCtDesigMaster['DesName'];
}

$SqlCtPostMaster="select PostName,PostId from CtPostMaster";
$ResSqlCtPostMaster=fexecute($SqlCtPostMaster);
unset($ArrPostName); unset($ArrPostId);
while ($DataResSqlCtPostMaster=farray_fetch($ResSqlCtPostMaster)) 
{
	$ArrPostName[]=$DataResSqlCtPostMaster['PostName'];
	$ArrPostId[]=$DataResSqlCtPostMaster['PostId'];
}
?>
<div class="col-md-12 abc">
<?
	foreach ($ArrOne as $SingleCgId => $ArrOneValue) 
	{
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
			if (in_array($CgIdvalue, $ArrForCgId)) 
			{
				$SubName=$ArrForCgName[array_search($CgIdvalue, $ArrForCgId)];
			}
			
			if (in_array($Subvalue, $ArrForSubId)) 
			{
				$MainName=$ArrForSubName[array_search($Subvalue, $ArrForSubId)];
			}
			?>
			<div><p><b><? 
			if ($RepTyp=='1') // subject wise
			{
				$MainNameForSubjectNColg=$MainName;
				$SubMainNameForSubjectNColg= $SubName;
			}
			elseif($RepTyp=='2') //college wise
			{
				$MainNameForSubjectNColg=$SubName;
				$SubMainNameForSubjectNColg= $MainName;
			}
			?>
			
			<?
			
			if(in_array($CgIdvalue,$ArrOfCgId) and  in_array($Subvalue,$ArrOfCurrAcadTeachSub) )
			{?>
				<div><p><b><?echo $MainLabel." : ".$MainNameForSubjectNColg; ?></b></p></div>
				<div class="table-responsive">
					<table id="myTable" class="table table-hover">
					<thead>
					<tr>
						<th rowspan="2" style="text-align:center; vertical-align:middle;">Sr No.</th>
						<th rowspan="2" style="vertical-align:middle;"><? echo $SubLabel; ?></th>
						<th rowspan="2" style="vertical-align:middle;">Teacher Name</th>
						<th rowspan="2" style="vertical-align:middle;">Mobile</th>
						<th rowspan="2" style="vertical-align:middle;">Email</th>
						<th colspan="<? echo $CntCoLvl; ?>" style="text-align:center; vertical-align:middle;">Designation</th>
						<th rowspan="2" style="vertical-align:middle;">Additional Post Held</th>
						<th colspan="<? echo $CntCoLvl; ?>" style="text-align:center; vertical-align:middle;">Qualification</th>
						<th rowspan="2" style="vertical-align:middle;">Type Of Appointment</th>
						<th colspan="<? echo $CntCoLvl; ?>" style="text-align:center; vertical-align:middle;">Teaching Experience</th>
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
						<th rowspan="2" style="vertical-align:middle;">Age</th>
						<th rowspan="2" style="vertical-align:middle;">Category</th>
					</tr>
					<tr><? 	
						foreach($TempArrCoLvlName as $KCoLvl3 => $TCoLvl3) 
						{ ?>
							<th><? echo  $TCoLvl3;?></th><? 	
						}
						foreach($TempArrCoLvlName as $KCoLvl3 => $TCoLvl3) 
						{ ?>
							<th><? echo  $TCoLvl3;?></th><? 	
						}
						foreach($TempArrCoLvlName as $KCoLvl3 => $TCoLvl3) 
						{ ?>
							<th><? echo  $TCoLvl3;?></th><? 	
						}?>
						<th>National</th>
						<th>International</th>
					</tr>
					</thead>
					<tbody><?
						foreach ($ArrOfTeacherId as $Teacherkey => $TeacherId) 
						{
							$TeacherWiseCgId=$ArrOfCgId[$Teacherkey];
							$TeacherWiseSubId=$ArrOfCurrAcadTeachSub[$Teacherkey];
							if($CgIdvalue==$TeacherWiseCgId and $Subvalue==$TeacherWiseSubId)
							{
								$TeacherWiseCrntPost=$ArrOfCrntPost[$Teacherkey];
								$TeacherWiseAppointStat=$ArrOfAppointStat[$Teacherkey];
								$TeacherWiseTotExp=$TeacherWiseExperience[$Teacherkey];
								$TeacherWiseDesignationId=$TeacherWiseDesigId[$Teacherkey];
								$TeacherWiseDateOfJoin=$TeacherWiseDtOfJoin[$Teacherkey];
								$TeacherWiseQualification=$TeacherWiseQual[$Teacherkey];
								$TeacherWiseApprovStat=$ArrOfApprovStat[$Teacherkey];
								$TeacherWiseFromUgPg=$ArrFromUgPg[$Teacherkey];
								$TeacherWisePgApprov=$ArrOfPgApprov[$Teacherkey];
								if($TeacherWisePgApprov==''){ $PgApprovVal='NA'; }
								elseif($TeacherWisePgApprov==1){ $PgApprovVal="Yes"; }
								elseif($TeacherWisePgApprov==0){ $PgApprovVal="No"; }
								$TeacherWiseRecogLetr=$ArrOfRecogLetr[$Teacherkey];
								if($TeacherWiseRecogLetr==''){ $TeacherWiseRecogLetr='NA'; }
								$TeacherWiseRecogDate=$ArrOfRecogDate[$Teacherkey];
								if($TeacherWiseRecogDate=='' or $TeacherWiseRecogDate=='0000-00-00'){ $TeacherWiseRecogDate='NA'; }
								else{ $TeacherWiseRecogDate=strtotime($TeacherWiseRecogDate); $TeacherWiseRecogDate=date("d-m-Y", $TeacherWiseRecogDate); }
								
								if(in_array($TeacherWiseAppointStat,$ArrAptId))
								{
									$AppointName=$ArrAptName[array_search($TeacherWiseAppointStat,$ArrAptId)];		
								}
								if(in_array($TeacherWiseCrntPost,$ArrPostId))
								{
									$CrntPostName=$ArrPostName[array_search($TeacherWiseCrntPost,$ArrPostId)];		
								}
								if(in_array($TeacherId,$ArrResearchPubliTeacherId))
								{
									$IndexForResearchPubli=array_search($TeacherId,$ArrResearchPubliTeacherId);
									$TeacherWiseNationalPub=$ArrResearchPubliNational[$IndexForResearchPubli];
									$TeacherWiseInternationalPub=$ArrResearchPubliIntNational[$IndexForResearchPubli];
								} ?>
								<tr>
									<td style="text-align:center;"><? echo ++$Count; ?></td>
									<td><? echo $SubMainNameForSubjectNColg; ?></td>
									<td><? echo $ArrOfFullName[$Teacherkey]." ".$ArrOfMiddleName[$Teacherkey]." ".$ArrOfLastName[$Teacherkey]; ?></td>
									<td><? echo $ArrOfMobile[$Teacherkey]; ?></td>
									<td><? echo $ArrOfEmailId[$Teacherkey]; ?></td><?
									
									foreach ($TeacherWiseDesignationId as $KCoLvl6 => $DesignationId)
									{
										if(in_array($DesignationId,$ArrMasterDesId))
										{
											$DesigName=$ArrMasterDesName[array_search($DesignationId,$ArrMasterDesId)];
										}
										else{ $DesigName='NA'; }
										?>
										<td><? echo $DesigName; ?></td><?
									}?>
									<td><? echo $CrntPostName; ?></td><?

									foreach ($TeacherWiseQualification as $KCoLvl7 => $TQalId)
									{
										
										if(in_array($TQalId,$ArrMasterCoCode))
										{
											$QualName=$ArrMasterCoName[array_search($TQalId,$ArrMasterCoCode)];
										}
										else{ $QualName='NA'; }?>
										<td><? echo $QualName; ?></td><?
									}?>
									<td><? echo $AppointName; ?></td><?
									
									foreach ($TeacherWiseTotExp as $key => $TotExp) 
									{?>
										<td><? echo $TotExp; ?></td><?
									}?>
									
									<td><? echo $TeacherWiseApprovStat; ?></td>
									<td><? echo $TeacherWiseFromUgPg; ?></td><?
									
									unset($TeacherWiseDesigDtOfJoin);
									if(in_array($TeacherId,$AcadDesigLvlWiseTeacherId))
									{
										$TeacherWiseDesigDtOfJoin=$AcadDesigLvlWiseDtOfJoin[array_search($TeacherId,$AcadDesigLvlWiseTeacherId)];
									}
									
									$FromPg=$TeacherWiseDesigDtOfJoin[array_search('3',$ArrLevelId)];
							
									if($FromPg=='' or $FromPg=='0000-00-00'){ $FromPg='NA'; }
									else{ $FromPg=strtotime($FromPg); $FromPg=date("d-m-Y", $FromPg); }
									?>
									
									<td><? echo $ToUg; ?></td>
									<td><? echo $ApprovLetr; ?></td>
									<td><? echo $ArrOfApprovDate[$Teacherkey]; ?></td>
									<td><? echo $PgApprovVal; ?></td>
									<td><? echo $FromPg; ?></td>
									<td><? echo $ToPg; ?></td>
									<td><? echo $TeacherWiseRecogLetr; ?></td>
									<td><? echo $TeacherWiseRecogDate; ?></td>
									<td style="text-align:center;"><? echo $TeacherWiseNationalPub; ?></td>
									<td style="text-align:center;"><? echo $TeacherWiseInternationalPub; ?></td>
									<td style="text-align:center;"><? echo $ArrOfAge[$Teacherkey]; ?></td>
									<td><? echo $ArrOfCategoryName[$Teacherkey]; ?></td>
								</tr><?
							}//if($CgIdvalue==$TeacherWiseCgId and $Subvalue==$TeacherWiseSubId)
						}//foreach ($ArrOfTeacherId as $Teacherkey => $TeacherId) ?>
					</tbody>
					</table>
				</div>
			<?}
		}
	}
	
?>
</div>