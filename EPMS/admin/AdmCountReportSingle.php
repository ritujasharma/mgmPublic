<?php 
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
extract($_POST);

$SqlFlagOfColgApproval="SELECT WrkFlwPid,WrkFlwRole FROM CtWrkFlwProcess where WrkFlwId='2' ORDER BY WrkFlwOrder";
$ResFlagOfColgApproval=fexecute($SqlFlagOfColgApproval);
while($GetFlagOfColgApproval = farray_fetch($ResFlagOfColgApproval))
{
	extract($GetFlagOfColgApproval);
	$ArrOfWrkFlwPid[]=$WrkFlwPid;
	$ArrOfWrkFlwRole[]=$WrkFlwRole;
	?>
	<?php
}

$RoleMaster = "SELECT id,role_id FROM `RoleMaster` WHERE id IN ( '" . implode($ArrOfWrkFlwRole, "', '") . "' )";
$ResRoleMaster=fexecute($RoleMaster);
while($GetRoleMaster = farray_fetch($ResRoleMaster))
{
	extract($GetRoleMaster);
    $role_description = '';
    if ($role_id == 'R1') { $role_description = '<p class="text-info">Approved By College</p>'; }
    elseif ($role_id == 'R2') { $role_description = '<p class="text-dark">Approved By Faculty</p>'; }
    else{ $role_description=''; }
	$ArrRoleDesc[$id] = $role_description;
	?>
	<?php
}
$ArrRoleDesc[6] = '<p class="text-danger">Form Filled</p>';
$ArrRoleDesc[7] = '<p class="text-primary">Form Submitted</p>';
$ArrRoleDesc[A] = '<p class="text-success">Profile Approved</p>';

$PipeValue = explode('|', $RequestId);
$CollegeId = $PipeValue[0];
$ExamId = $PipeValue[1];
$BranchId = $PipeValue[2];
$CourseId = $PipeValue[3];

// Master Fetch
$FacultyName = GetMasterName('Faculty', $FacId);
$CourseName = GetMasterName('Courses', $CourseId);
$BranchName = GetMasterName('branch', $BranchId);
$ExamName = GetMasterName('Exams', $ExamId);
$CollegeName = GetMasterName('Colleges', $CollegeId);
$Examination = GetExmName($ExmId);
$Session = GetSnName($sel_session);

$SqlApproved = "";
if ($DetailInfoFor == 'StudentEnrolled') 
{ 
    $TitleMessage = 'Students Enrolled';
}
elseif ($DetailInfoFor == 'StudentApproved') 
{ 
    $TitleMessage = 'Students Approved'; 
    $SqlApproved = " AND p.EntryStat = 'A'";
}
elseif ($DetailInfoFor == 'StudentPaid') 
{ 
    $TitleMessage = 'Students Fees Paid';
    unset($ArrStudPaidFees);
    $StudPaidFeesSql = "SELECT PaymentAmnt, StuId AS PayStuId from PaymentResponse where Module='AF' and PaymentStat='1' and  SnNo='$sel_session' and CoId = $CourseId and EmId = $ExamId and CgId = $CollegeId";
    $ResPaidFeesSql=fexecute($StudPaidFeesSql);
    while($RowPaidFeesSql=farray_fetch($ResPaidFeesSql))
    {
        extract($RowPaidFeesSql);
        $ArrStudPaidFees[$PayStuId] = $PayStuId;
    }
    $PaymentCondi = " AND p.StuId IN ( '" . implode($ArrStudPaidFees, "', '") . "' )";
}
elseif ($DetailInfoFor == 'StudentUnPaid') 
{ 
    $TitleMessage = 'Students Fees Un-Paid';
    $UnPaidStuIds = $_POST['UnPaidStuArr'.$RequestId];
    $StudentIdArr = explode('|', base64_decode($UnPaidStuIds));
    $PaymentCondi = " AND p.StuId IN ( '" . implode($StudentIdArr, "', '") . "' )";
}

unset($ArrStudentAllDetail);
$SqlAcadDetail = "SELECT p.StuAppNo,p.EntryStat,p.StuId,acad.StuRgNo,acad.StuAcadFacId,acad.StuAcadCoId,acad.StuAcadBrId,acad.StuAcadEmId,acad.StuAcadCoLvl,acad.StuAcadCgId,p.StuFirstNameEng,p.StuMidNameEng,p.StuLastNameEng,addr.StuEmailId,addr.StuMobNo FROM TabStuAcademic AS acad JOIN TabStuPersonal AS p JOIN TabStuAddress AS addr ON p.StuId = acad.StuId AND p.StuId = addr.StuId WHERE p.StuSnNo='$sel_session' AND StuAcadFacId = '$FacId' AND StuAcadCoId = $CourseId AND StuAcadEmId= $ExamId AND StuAcadCgId = $CollegeId AND acad.StuStat='1' AND p.StuStat='1' $SqlApproved $PaymentCondi";
$ResAcadDetail=fexecute($SqlAcadDetail);
while($RowAcadDetail=farray_fetch($ResAcadDetail))
{
	extract($RowAcadDetail);
    $EntryStat = $ArrRoleDesc[$EntryStat];
    $StuFullName = $StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
    $ArrStudentAllDetail[$StuId] = array('StuFullName' => $StuFullName, 'Mobile' => $StuMobNo, 'EMail' => $StuEmailId, 'ClgName' => $CollegeName, 'StuRgNo' => $StuRgNo, 'EntryStat'=>$EntryStat, 'StuAppNo'=>$StuAppNo);
}
// print_r($ArrStudentAllDetail);
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<style type="text/css">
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
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
    a
    {
        text-decoration: none !important;
    }
    .text-center{ text-align: center; }
    .text-middle{ vertical-align: middle; }
    .font-red{ color: red; }
</style>

</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-11">
                <h4>Statistics Detail</h4>
            </div>
            <div class="col-md-1">
                <input style="width:100%;" class="btn btn-danger btn-sm" type="button" value="Close" name="BtnBack" onclick="window.close();">
            </div>
        </div>
            <div class="panel panel-default">
            <div class="panel-body">
                <table class="table table-responsive">
                    <caption><?php echo $TitleMessage; ?></caption>
                    <thead>
                        <tr>
                            <th colspan="2">Academic Year: <?php echo $Session; ?></th>
                        </tr>
                        <tr>
                            <th>Faculty: <?php echo $FacultyName; ?></th>
                            <th>Course: <?php echo $CourseName; ?></th>
                        </tr>
                        <tr>
                            <th>Branch: <?php echo $BranchName; ?></th>
                            <th>Exam: <?php echo $ExamName; ?></th>
                        </tr>
                        <?php if ($CollegeId != 'AllClg') { ?>
                        <tr>
                            <th colspan="2">College: <?php echo $CollegeName; ?></th>
                        </tr>
                        <?php } ?>
                    </thead>
                </table>
                <table class="table table-responsive">
                    <thead>
                        <tr>
                            <th class="text-center">Sr. No.</th>
                            <?php if ($CollegeId == 'AllClg') { ?>
                            <th>College</th>
                            <?php } ?>
                            <th>Student Name</th>
                            <th>App No.</th>
                            <th class="text-center">PRN</th>
                            <th class="text-center">Number</th>
                            <th>Email</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $Iteration = 0;
                        foreach ($ArrStudentAllDetail as $IndexStuId => $ArrStuDetail) 
                        {
                            $StuFullName = $ArrStuDetail['StuFullName'];
                            $Mobile = $ArrStuDetail['Mobile'];
                            $EMail = $ArrStuDetail['EMail'];
                            $StuStatus = $ArrStuDetail['Status'];
                            $StuCollege = $ArrStuDetail['ClgName'];
                            $StuRgNo = $ArrStuDetail['StuRgNo'];
                            $EntryStat = $ArrStuDetail['EntryStat'];
                            $StuAppNo = $ArrStuDetail['StuAppNo'];
                            ?>
                            <tr>
                                <td class="text-center"><?php echo ++$Iteration; ?></td>
                                <?php if ($CollegeId == 'AllClg') { ?>
                                    <td><?php echo $StuCollege; ?></td>
                                <?php } ?>
                                <td><?php echo $StuFullName; ?></td>
                                <td>
                                    <a onclick='TrackStudent("AppNo","<?php echo base64_encode($StuRgNo); ?>");'>
								        <?php echo $StuAppNo;?>
                                    </a>
                                </td>
                                <td class="text-center">
                                    <a onclick='TrackStudent("TrackPrn","<?php echo base64_encode($StuRgNo); ?>");'>
								    <?php echo $StuRgNo;?>
                                    </a>
                                </td>
                                <td class="text-center">
                                    <a onclick='TrackStudent("GetReceiptM","<?php echo base64_encode($Mobile); ?>");'>
								        <?php echo $Mobile;?>
                                    </a>
                                </td>
                                <td>
                                    <a onclick='TrackStudent("GetReceiptE","<?php echo base64_encode($EMail); ?>");'>
								        <?php echo $EMail;?>
                                    </a>
                                </td>
                                <td><?php echo $EntryStat; ?></td>
                            </tr>
                            <?php
                        }
                        if ($Iteration == 0)
                        {
                            ?>
                            <tr>
                                <td class="text-center font-red" colspan="5">No Data Found...!</td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="row">
            <div class="form-group col-md-1">
                <input style="width:100%;" class="btn btn-danger btn-sm" type="button" value="Close" name="BtnBack" onclick="window.close();">
            </div>
        </div>
    </div>
<script>
function TrackStudent(MenuAction,SearchVal) 
{
    if(MenuAction == 'TrackPrn')
    {
        var PageUrl = "TrackPrnHistory.php?DataInfo="+SearchVal;
    }
    else if (MenuAction == 'GetReceiptM')
    {
        var PageUrl = "StuEnrollRptFeeRecipt.php?GetReceiptM="+SearchVal;
    }
    else if (MenuAction == 'GetReceiptE') 
    {
        var PageUrl = "StuEnrollRptFeeRecipt.php?GetReceiptE="+SearchVal;
    }
    else if (MenuAction == 'AppNo') 
    {
        var PageUrl = "RegFormByPRN.php?DataInfo="+SearchVal;
    }
    window.open(PageUrl);
}
</script>
</body>
</html>
