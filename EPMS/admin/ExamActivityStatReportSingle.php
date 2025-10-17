<?php 
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
extract($_POST);
$ArrStatusDesc = array('1'=>'Filled', '0'=>'Not Filled');
// echo "<pre>";  print_r($_POST); echo "</pre>"; 
$PipeValue = explode('|', $RequestId);
$WorkFlwId = $PipeValue[0];
$Status = $PipeValue[1];
$CollegeId = $PipeValue[2];
$ExamId = $PipeValue[3];
$BranchId = $PipeValue[4];
$CourseId = $PipeValue[5];

// Master Fetch
$FacultyName = GetMasterName('Faculty', $sel_faculty);
$CourseName = GetMasterName('Courses', $CourseId);
$BranchName = GetMasterName('branch', $BranchId);
$ExamName = GetMasterName('Exams', $ExamId);
$CollegeName = GetMasterName('Colleges', $CollegeId);
$Examination = GetExmName($ExmId);
$Session = GetSnName($sel_session);

if ($DetailInfoFor == 'AdmFormFilled' OR $DetailInfoFor == 'AllClg') 
{ $TitleMessage = 'Admission Form Filled'; }
elseif ($DetailInfoFor == 'AdmFormNotFilled' OR $DetailInfoFor == 'AllClg') 
{ $TitleMessage = 'Admission Form Not Filled'; }
elseif ($DetailInfoFor == 'ExamFormFilled') { $TitleMessage = 'Exam Form Filled'; }
elseif ($DetailInfoFor == 'ExamFormNotFilled') { $TitleMessage = 'Exam Form Not Filled'; }
elseif ($DetailInfoFor == 'ExamFormGenerated') { $TitleMessage = 'Exam Form Generated'; }
elseif ($DetailInfoFor == 'AdmFormApproved') { $TitleMessage = 'Admission Form Approved'; }

unset($ArrOfStuRgNo);
/*
---------------------------
    Total count conditions    
---------------------------
*/

if ($DetailInfoFor == 'ExamFormFees'){ $CgIdTblColName = 'EfCgId'; }
else{ $CgIdTblColName = 'CgId'; }

if ($DetailInfoFor == 'AllClg' OR $CollegeId == 'AllClg')
{
    $ArrMasterCgEmId = json_decode($ArrMasterCgEmId, true);
    foreach ($ArrMasterCgEmId as $IndexCgEmId => $ArrCombo) 
    {
        $SepratedVal = explode('_', $IndexCgEmId);
        $SingleCgId = $SepratedVal[0];$SingleEmId = $SepratedVal[1];
        if ($SingleEmId == $ExamId)
        { 
            $ArrAllClg[] = $SingleCgId; 
            $ClgCode = get_val("SELECT CgCode FROM Colleges WHERE CgId = $SingleCgId LIMIT 1","CgCode");
            $ArrAllClgName[$SingleCgId] = $ClgCode.' - '.GetMasterName('Colleges', $SingleCgId);
        }
    }
    $AllCgCondi = " AND ".$CgIdTblColName." IN ( '" . implode($ArrAllClg, "', '") . "' )";
}
else
{
    $AllCgCondi = " AND ".$CgIdTblColName." IN ( '".$CollegeId."' )";
}
/*
---------------------------
    Total count conditions    
---------------------------
*/

if ($DetailInfoFor == 'AdmFormApproved') 
{
    $SqlStudentStatusDetail="SELECT RgNo AS StudentPRN, EfApprovStat FROM CtAdmsnForm WHERE SnNo=$sel_session AND ExmId=$ExmId AND CfCoId=$CourseId AND CfBrId=$BranchId AND EmId=$ExamId $AllCgCondi AND EntryFlag='E'";
}
elseif($DetailInfoFor == 'ExamFormFees')
{
    if ($WorkFlwId == 1) { $TitleMessage = 'Exam Form Fees Paid'; $PayCondi = " AND EfPayStat IN ('E','S')"; }
    elseif ($WorkFlwId == -1){ $TitleMessage = 'Exam Form Fees Not Paid'; $PayCondi = " AND EfPayStat NOT IN ('E','S')"; }
    else{ $PayCondi = ""; }

    if ($Status == 1) { $TitleMessage = 'Result Proccessed'; $ResProCondi = " AND ResProStat=1"; }
    else{ $ResProCondi = ""; }

    $SqlStudentStatusDetail="SELECT EfRgId AS StudentPRN, ResProStat from ExamForms where SnNo=$sel_session AND ExmId=$ExmId AND EfStrId=$BranchId AND EfEmId=$ExamId $AllCgCondi AND EfStatus='E' $PayCondi $ResProCondi";
}
else
{
    if ($Status == 'All') { $StatusCondi = ''; }
    else{ $StatusCondi = " AND FormStat=$Status"; }

    $SqlStudentStatusDetail = "SELECT RgNo AS StudentPRN, FormStat FROM CtStuWrkFlwElgMaster WHERE ElgStat=1 and SnNo=$sel_session AND ExmId=$ExmId AND EmId=$ExamId $AllCgCondi AND WrkFlwId=$WorkFlwId $StatusCondi AND ElgStat=1 AND CgId!='0'";
}

$ResStudentStatusDetail = fexecute($SqlStudentStatusDetail);
while($GetStudentStatusDetail = farray_fetch($ResStudentStatusDetail))
{
    extract($GetStudentStatusDetail);
    if ($DetailInfoFor == 'AdmFormApproved')
    {
        if(strpos($EfApprovStat,"|".$ExmId."=>1|")!==false)
        {
            $ArrOfStuRgNo[]=$StudentPRN;
        }
    }
    else
    {
        $ArrOfStuRgNo[]=$StudentPRN;
        $StatusArr[$StudentPRN] = $ArrStatusDesc[$FormStat];
    }
} 

if(sizeof($ArrOfStuRgNo) > 0)
{
    unset($ArrStudentAllDetail);
    $SqlIcrRegnForms = "SELECT StuId, RgNo, CONCAT(Name,' ',Father,' ',CfLastName) AS StuFullName, Mobile, EMail,CgId FROM `icrregnforms` WHERE RgNo IN ( '" . implode($ArrOfStuRgNo, "', '") . "' )";
    $ResIcrRegnForms=fexecute($SqlIcrRegnForms);
    while($RowsIcrRegnForms=farray_fetch($ResIcrRegnForms))
    {
        extract($RowsIcrRegnForms);
        $StatOfStu = $StatusArr[$RgNo];
        $ArrStudentAllDetail[$RgNo] = array('StuFullName' => $StuFullName, 'Mobile' => $Mobile, 'EMail' => $EMail, 'Status' => $StatOfStu, 'ClgName' => $ArrAllClgName[$CgId]);
    }
}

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
                            <th>Academic Year: <?php echo $Session; ?></th>
                            <th>Examination: <?php echo $Examination; ?></th>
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
                            <th class="text-center">PRN</th>
                            <th class="text-center">Number</th>
                            <th>Email</th>
                            <?php if ($Status == 'All') { ?>
                            <th>Status</th>
                            <?php } ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $Iteration = 0;
                        foreach ($ArrStudentAllDetail as $IndexRg => $ArrStuDetail) 
                        {
                            $StuFullName = $ArrStuDetail['StuFullName'];
                            $Mobile = $ArrStuDetail['Mobile'];
                            $EMail = $ArrStuDetail['EMail'];
                            $StuStatus = $ArrStuDetail['Status'];
                            $StuCollege = $ArrStuDetail['ClgName'];
                            ?>
                            <tr>
                                <td class="text-center"><?php echo ++$Iteration; ?></td>
                                <?php if ($CollegeId == 'AllClg') { ?>
                                    <td><?php echo $StuCollege; ?></td>
                                <?php } ?>
                                <td><?php echo $StuFullName; ?></td>
                                <td class="text-center"><?php echo $IndexRg; ?></td>
                                <td class="text-center"><?php echo $Mobile; ?></td>
                                <td><?php echo $EMail; ?></td>
                                <?php if ($Status == 'All') { ?>
                                    <td><?php echo $StuStatus; ?></td>
                                <?php } ?>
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
</body>
</html>
