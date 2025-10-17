<?
ob_start();
$ArrExpIsAppr=['1','3','4'];
require("../shared/shared_files.php");
if ($_SESSION['CgId']!='') 
{
	$sel_college=$_SESSION['CgId'];
}

$ArrCgId=array_filter(explode("|", $sel_college));
$ArrSubId=array_filter(explode("|", $sel_subject));

unset($TempArrCoLvlId); unset($TempArrCoLvlId);
$SqlLevelName="select LevelName,LevelId from CtCourseLevel ";
$ResLevel=fexecute($SqlLevelName);
while ($DataLevel=farray_fetch($ResLevel)) 
{
	$TempArrCoLvlName[]=$DataLevel['LevelName'];
	$TempArrCoLvlId[]=$DataLevel['LevelId'];
}
?>
	<table border='1' style='border-collapse: collapse;'>
	<thead>
		<tr>
			<th nowrap>Sr. No.</th>
			<th nowrap>Name of Teacher</th>
			<th nowrap>Mobile No.</th>
			<th nowrap>Email Id</th>
			<th nowrap>DOB</th>
			<th nowrap>Category</th>
			<th nowrap>College Name</th>
			<th nowrap>Current Post</th>
			<th nowrap>Appointment Stat</th>
			<th nowrap>Approval Status</th>
			<th nowrap>Designation</th>
			<th nowrap>Experience</th>
			<th nowrap >International</th>
			<th nowrap >National</th>
		</tr>
		
	</thead>
	<?
	$SqlTQuery="select t.TId, t.TeacherId, t.FullName, t.MiddleName, t.LastName, t.Mobile, t.EmailId, t.Dob, t.Category,t.CgId,a.CrntPost,a.AppointStat, a.ApprovStat, a.ApprovLetr, a.ApprovDate, a.PgApprov, a.RecogLetr, a.RecogDate,a.CurrAcadTeachSub from TeacherProfile as t join TeacherAcad as a on a.TeacherId=t.TeacherId where t.CfFacId='$sel_faculty' and t.CgId in  ( '" . implode($ArrCgId, "', '") . "' )  and a.CurrAcadTeachSub in ( '" . implode($ArrSubId, "', '") . "' ) and t.IsRelieved='0' order by t.CgId";
	$ResTQuery=fexecute($SqlTQuery);
	while($GetTQuery=farray_fetch($ResTQuery))
	{
		extract($GetTQuery);
		unset($ArrOfTotExp);
		$SqlTeacherAcadDesig="select DesigId,LevelId,DtOfJoin from TeacherAcadDesig where TeacherId='$TeacherId' and CgId='$CgId' and LevelId in  ( '" . implode($TempArrCoLvlId, "', '") . "' ) order by Id desc";
		$ResultTeacherAcadDesig=fexecute($SqlTeacherAcadDesig);
		unset($ArrForTAcadDesigId); unset($ArrLevelId);unset($ArrTeacherDtOfJoin); unset($ArrTeacherCrntDesig);unset($ArrTeacherExpLvl);
		while($RowResultTeacherAcadDesig=farray_fetch($ResultTeacherAcadDesig))
		{
			$ArrForTAcadDesigId[]=$RowResultTeacherAcadDesig['DesigId'];
			$ArrLevelId[]=$RowResultTeacherAcadDesig['LevelId'];
			$ArrTeacherDtOfJoin[]=$RowResultTeacherAcadDesig['DtOfJoin'];
			$ArrTeacherExpLvl[]=$RowResultTeacherAcadDesig['LevelId'];
		}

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
			if(in_array($TCoLvl8,$ArrLevelId))
			{
				$IndexForTeacherAcadDesig=array_search($TCoLvl8,$ArrLevelId);
				$ArrCrntDesig[]=$ArrForTAcadDesigId[$IndexForTeacherAcadDesig];
				$ArrDtOfJoin[]=$ArrTeacherDtOfJoin[$IndexForTeacherAcadDesig];
				$ArrExpLvl[]=$ArrLevelId[$IndexForTeacherAcadDesig];
				$TotExp=CalculateExperience($TeacherId,$ArrExpLvl,$ArrExpDesig,$ArrExpIsAppr,$ArrCrntDesig,$ArrDtOfJoin);
			}
			else{
				$TotExp='00 Y - 00 M - 00 D';
			}
			$ArrOfTotExp[]=$TotExp;
		}

		$SqlTeacherTeacherQual="select Qual,QualType from TeacherQual where TeacherId='$TeacherId' and CfFcId='$sel_faculty' and QualType in  ( '" . implode($ArrCoLvl, "', '") . "' ) order by Id desc";
		$ResultTeacherTeacherQual=fexecute($SqlTeacherTeacherQual);
		unset($ArrForTeacherQualQual);unset($ArrForTeacherQualType);
		while($RowResultTeacherQual=farray_fetch($ResultTeacherTeacherQual))
		{
			$ArrForTeacherQualQual[]=$RowResultTeacherQual['Qual'];
			$ArrForTeacherQualType[]=$RowResultTeacherQual['QualType'];
		}
		$ArrQualification[]=$ArrForTeacherQualQual;
		$ArrQualificationLvl[]=$ArrForTeacherQualType;
		$NatPub=0;$InterPub=0;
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
		

		?><tr>
			<td nowrap><? echo ++$Counter;  ?></td>
			<td nowrap><? echo $FullName." ".$MiddleName." ".$LastName;  ?></td>
			<td nowrap><? echo $Mobile;  ?></td>
			<td nowrap><? echo $EmailId;  ?></td>
			<td nowrap><? echo $Dob;  ?></td>
			<td nowrap><? echo $Category;  ?></td>
			<td nowrap><? echo $CgId;  ?></td>
			<td nowrap><? echo $CrntPost;  ?></td>
			<td nowrap><? echo $AppointStat;  ?></td>
			<td nowrap><? echo $ApprovStat;  ?></td>
			<td nowrap><? print_r($ArrForTAcadDesigId); print_r($ArrLevelId); ?></td>
			<td nowrap><? print_r($ArrOfTotExp);  ?></td>
			<td nowrap><?echo $InterPub;  ?></td>
			<td nowrap><? echo $NatPub;  ?></td>
		</tr><?
	}
?>
	</table>
