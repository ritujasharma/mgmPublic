<?php 
require_once("../shared/shared_files.php");
require_once("../shared/pagination.class.php");
// Pagination Code
$perPage = new PerPage("50");
$paginationlink = "ExamFormAssignTbl.php?page=";
$formid='#ExamFormAssign';
$responseid='#StudentList';
$loaderclass='.body_overlay';
$page = 1;
if(!empty($_REQUEST["page"]))
{
    $page = $_REQUEST["page"];
}
$start = ($page-1)*$perPage->perpage;
if($start < 0) { $start = 0; }

$PagiCondi=" limit " . $start . "," . $perPage->perpage;
// Pagination Code

// User info array
$UserCondi = " and ( a.UsrRole='R1' or a.UsrRole='R77' ) and a.CgId='$sel_college'";
$SqlUserName = "SELECT concat(a.Fname,' ',a.Mname,' ',a.Lname) as UserFullName, a.Id as CtUserId FROM `CtUserInfo` as a inner join CtLogin as b on a.UsrName=b.uname where a.IsActive='1' $UserCondi";
$ResUserName=fexecute($SqlUserName);
while($GetUserName=farray_fetch($ResUserName))
{
    extract($GetUserName);
    $ArrUserName[$CtUserId] = $UserFullName;
}
// All Branch of selected course
// Get branches that is assigned to selected college
$BranchCondi=" and CfBrId In (select CfBrId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and CfCgId=$sel_college)";
$SqlBranchMaster="select CfCoId, CfBrId, branch_name, pattern_name from branch where CfCoId=$sel_course and EntryStat='1' $BranchCondi";
$ResBranchMaster=fexecute($SqlBranchMaster);
while($GetBranchMaster=farray_fetch($ResBranchMaster))
{
    extract($GetBranchMaster);
    $ArrOfBrId[]=$CfBrId;
    $ArrOfBrIdBrName[$CfBrId]=$branch_name;
}
//All exams if exam of selected course and branch
$SqlExamMasterPagi="select EmId, EmName, CfBrId, CfCoId from Exams where CfBrId IN ( '" . implode($ArrOfBrId, "', '") . "' ) and CfCoId = $sel_course and EntryStat='1' order by EmId, CfBrId";
$SqlExamMaster=$SqlExamMasterPagi.$PagiCondi;
$ResExamMaster=fexecute($SqlExamMaster);
while($GetExamMaster=farray_fetch($ResExamMaster))
{
    extract($GetExamMaster);
    $ArrOfEmId[]=$EmId;
    $ArrOfEmIdEmName[$EmId]=$EmName;
    $ArrOfEmIdBrName[$EmId]=$ArrOfBrIdBrName[$CfBrId];
    $ArrOfEmIdBrId[$EmId]=$CfBrId;
}
?>
<table class="table table-hover">
	<thead>
		<th class="text-center">Sr. No.</th>
		<th>Branch</th>
		<th>Exam</th>
		<th class="text-center">Assign
			<input type="button" style="width:100px;" id="SelectAll" value="Select All" class="btn btn-primary btn-xs" onclick="FuncSelectAll()" />
		</th>
		<th>Assigned To</th>
	</thead>
	<tbody>
		<?php
	    $ArrUserIdLogId=array_filter(explode("-",$UserId));
	    $CtUserInfoAutoId = $ArrUserIdLogId[0];
	    $UserLoginId = $ArrUserIdLogId[1];
		$SqlEFSelected = "SELECT EfaEmId FROM CtExamFormAssign WHERE EfaUserId = '$CtUserInfoAutoId' AND EfaLoginId = '$UserLoginId' AND EfaSnNo = '$sel_session' AND EfaExmId = '$ExmId' AND EfaCgId ='$sel_college' AND EfaStat = 1";
		$ResEFSelected=fexecute($SqlEFSelected);
        while($GetEFSelected=farray_fetch($ResEFSelected))
        {
            extract($GetEFSelected);
            $ArrOfEfaEmId[]=$EfaEmId;
        }
        $LockForOther = "SELECT EfaEmId, EfaUserId FROM CtExamFormAssign WHERE EfaSnNo = '$sel_session' AND EfaExmId = '$ExmId' AND EfaCgId ='$sel_college' AND EfaStat = 1";
		$ResLockForOther=fexecute($LockForOther);
        while($GetLockForOther=farray_fetch($ResLockForOther))
        {
            extract($GetLockForOther);
            $ArrLockForOther[]=$EfaEmId;
            $ArrUserIds[$EfaEmId] = $EfaUserId;
            $ArrOfUserNames[$EfaEmId]=$ArrUserName[$EfaUserId];
        }

		if ($page==1) {$cnt = 1;}else{$cnt=$start+1;}

		foreach ($ArrOfEmId as $EmIndex => $SingleEmId) 
		{
			$BranchId = $ArrOfEmIdBrId[$SingleEmId];
			$BranchName = $ArrOfEmIdEmName[$SingleEmId];
			$ExamName = $ArrOfEmIdBrName[$SingleEmId];
			?>
			<tr>
				<td class="text-center"><?php echo $cnt++; ?></td>
				<td><?php echo $ExamName; ?></td>
				<td><?php echo $BranchName; ?></td>
				<td class="text-center">
					<input type="checkbox" name="EmFormAssign[]" id="EmFormAssign_<?php echo $SingleEmId; ?>" value="<?php echo $SingleEmId; ?>">
					<input type="hidden" name="ArrEmIds[]" id="ArrEmIds_<?php echo $SingleEmId; ?>" value="<?php echo $SingleEmId; ?>">
					<input type="hidden" name="ArrBrIds[]" id="ArrBrIds_<?php echo $BranchId; ?>" value="<?php echo $BranchId; ?>">
				</td>
				<td>
					<?php 
					if ($ArrUserIds[$SingleEmId] != $CtUserInfoAutoId) 
					{
						echo $ArrOfUserNames[$SingleEmId];
					}
					?>
				</td>
			</tr>
			<?php
		}
		?>
	</tbody>
	<?php
	// For Pagination
	$Result=fexecute($SqlExamMasterPagi);
    $rowcount=mysqli_num_rows($Result);
	$perpageresult = $perPage->getAllPageLinks($rowcount,$paginationlink,$formid,$responseid,$loaderclass); ?>
	<!-- Hidden Field On front Page -->
	<script>   $("#rowcount").val('<? echo $rowcount; ?>');</script>
	<!-- For Pagination-->
</table>
<input type='hidden' name='page_href' id='page_href' value='<? echo $page; ?>'>
<div id="pagination"><? echo $perpageresult; ?></div>
<?php 
// Lock checkbox for other if already assigned
foreach ($ArrLockForOther as $LockIndex => $LockEmId) 
{
	?>
	<script>
		$("#EmFormAssign_<?php echo $LockEmId; ?>").prop('disabled', true);
	</script>
	<?php
}
// show checked for already assigned
foreach ($ArrOfEfaEmId as $Index => $Selected) 
{
	?>
	<script>
		$("#EmFormAssign_<?php echo $Selected; ?>").prop('checked', true);
		$("#EmFormAssign_<?php echo $Selected; ?>").prop('disabled', false);
	</script>
	<?php
}
?>
