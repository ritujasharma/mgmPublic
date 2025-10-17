<?php 
// require_once("../shared/shared_files.php");
require_once ("../shared/config.php");
require_once ("../shared/funclib/func_fetch.php");
require_once ("../shared/funclib/func_alert.php");
require_once ("../shared/ParamConfig.php");
require_once ("../shared/CustomFunctions.php");
$SqlCat = "SELECT CatId, CatCode FROM `CtCatMaster` WHERE IsActive=1 ORDER BY CatSeq";
$ResCat = fexecute($SqlCat);
$TotalRow = fnum_rows($ResCat);
while($GetCat = farray_fetch($ResCat))
{
	extract($GetCat);
	$ArrCatCode[$CatId] = $CatCode;
}
$SqlColvl = "SELECT LevelName,LevelId FROM `CtCourseLevel` WHERE EntryStat='E'";
$ResColvl = fexecute($SqlColvl);
$TotalColvl = fnum_rows($ResColvl);
while($GetColvl = farray_fetch($ResColvl))
{
	extract($GetColvl);
	$ArrCoLvl[$LevelId] = $LevelName;
}
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=FeesUpdateReport.xls");  
header("Pragma: no-cache");  
header("Expires: 0");  

?>
<style type="text/css">
	table { font-size: 14px; }
	table tr td{ padding: 0px 5px; }
</style>
<table border="1" style="border-collapse: collapse;width: 100%">
	<thead>
		<th>Student name</th>
		<th>DOB</th>
		<th>Mobile</th>
		<th>Email</th>
		<th>Form Number</th>
		<th>Category</th>
		<th>College name</th>
		<th>Course name</th>
		<th>Course Code</th>
		<th>Course Year</th>
		<th>Course Type</th>
		<th>Branch name</th>
		<th>Fees head</th>
		<th>Amount</th>
	</thead>
<?php
$HeadName = get_val("SELECT HeadName FROM `ExamFeesHead` WHERE `HeadId`='40'","HeadName");
$SqlPaidStu = "SELECT StuAdmFeesId,StuAdmFeesHeadId,StuAdmFeesHeadAmt FROM `StuAdmFeesChild` WHERE `StuAdmFeesHeadId` LIKE '%40%' and StuAdmFeesHeadStat='1'";
$ResPaidStu = fexecute($SqlPaidStu);
$TotalData = fnum_rows($ResPaidStu);
while ($RowPaidStu = farray_fetch($ResPaidStu)) 
{
	extract($RowPaidStu);
	$FeesParent = "SELECT * FROM `StuAdmFeesParent` WHERE `StuAdmFeesId` = '$StuAdmFeesId'";
	$ResFeesParent = fexecute($FeesParent);
	while ($RowFeesParent = farray_fetch($ResFeesParent)) 
	{
		extract($RowFeesParent);
		// echo "<pre>";
		$ArrHead = array_filter(explode('|', $StuAdmFeesHeadId));
		$ArrHeadAmt = array_filter(explode('|', $StuAdmFeesHeadAmt));
		// print_r($ArrHead);
		if (in_array('40', $ArrHead))
		{
			$Key = array_search('40', $ArrHead);
			$Amount = $ArrHeadAmt[$Key];
			
			$PaidAmt = explode('*', $Amount);
			$PaidAmt = $PaidAmt[1];
		}
		$CourseName = GetMasterName("Courses",$StuAdmFeesCoId);
		$CollegeName = GetMasterName("Colleges",$StuAdmFeesCgId);
		$BranchId = GetMasterId("Courses",$StuAdmFeesCoId);
		$BranchName = GetMasterName("branch",$BranchId);
		$CourseCode = get_val("SELECT CoCode FROM Courses WHERE CfCoId='$StuAdmFeesCoId' LIMIT 1","CoCode");
		$CourseTyp = get_val("SELECT CfLevelId FROM Courses WHERE CfCoId='$StuAdmFeesCoId' LIMIT 1","CfLevelId");
		$SqlStuData = "SELECT p.StuFullNameEng,p.StuBirthDate,p.StuAppNo,p.StuSnNo,r.StuConstiCate,adr.StuMobNo,adr.StuEmailId FROM TabStuPersonal AS p JOIN TabStuReservation AS r JOIN TabStuAddress AS adr ON p.StuId=r.StuId AND p.StuId=adr.StuId WHERE p.StuId='$StuAdmFeesStuId' LIMIT 1";
		$ResStuData = fexecute($SqlStuData);
		while ($RowStuData = farray_fetch($ResStuData)) { extract($RowStuData); }
		$CourseYear = get_val("SELECT CoYearName FROM `CoursesYear` WHERE CoId='$StuAdmFeesCoId' AND CoYearSrNo='$StuSnNo'","CoYearName");
		?>
		<tr style="padding: 5px;">
			<td><?php echo $StuFullNameEng; ?></td>
			<td><?php echo $StuBirthDate; ?></td>
			<td><?php echo $StuMobNo; ?></td>
			<td><?php echo $StuEmailId; ?></td>
			<td><?php echo $StuAppNo; ?></td>
			<td><?php echo $ArrCatCode[$StuConstiCate]; ?></td>
			<td><?php echo $CollegeName; ?></td>
			<td><?php echo $CourseName; ?></td>
			<td><?php echo $CourseCode; ?></td>
			<td><?php echo $CourseYear; ?></td>
			<td><?php echo $ArrCoLvl[$CourseTyp]; ?></td>
			<td><?php echo $BranchName; ?></td>
			<td><?php echo $HeadName; ?></td>
			<td><?php echo $PaidAmt; ?></td>
		</tr>
		<?php
	}
}
?>
</table>