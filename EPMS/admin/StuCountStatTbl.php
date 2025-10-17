<?php
extract($_POST);extract($_GET);
if ($ReportType == 'excel') 
{
    $JqueryInclude='1';
    require_once("../shared/shared_files.php");
    header("Content-type: application/vnd.ms-excel; name='excel'");
    header("Content-type: application/x-msdownload");
    header("Content-Disposition: attachment; filename=StudentCount.xls");
    header("Pragma: no-cache");
    header("Expires: 0");
    $TblSty = 'border=1 width="100%" style="border-collapse: collapse;"';
}
elseif($ReportType == 'pdf')
{
    $JqueryInclude='1';
    require_once("../shared/shared_files.php");
    ob_start();
    date_default_timezone_set('Asia/Kolkata');
    $TimeStamp=date('d-m-Y h:i:s A');
    include('../MPDF/mpdf.php');
    $mpdf=new mPDF('win-1252','A4-L','','',15,15,50,10,10,5);
    $mpdf->SetDisplayMode('fullpage');
    $TblSty = 'border=1 width="100%" style="border-collapse: collapse;"';
}
else { $TblSty = 'class="table table-hover"'; }

$ArrFac = array_filter(explode('|',$sel_faculty));
// Course Array
unset($ArrCourse);
unset($ArrCourseId);
$SqlCourse = "SELECT CfCoId, CoName, CoCode, CfFcId FROM ".TABLE_COURSES." WHERE EntryStat='1' AND CoStat='1' AND CfFcId in ('" . implode($ArrFac, "', '") . "') order by CfFcId";
$ResCourse = fexecute($SqlCourse);
while ($GetCourse = farray_fetch($ResCourse))
{
	extract($GetCourse);
    $ArrCourse[$CfCoId] = $CfCoId;
    $ArrCourseId[$CfCoId] = array('CoId'=>$CfCoId, 'CoName'=>$CoName, 'CfFcId'=>$CfFcId, 'CoCode'=>$CoCode);
}
// Branch Array
unset($ArrCoBrId);
unset($ArrBranchId);
unset($ArrBrName);
$SqlBranch = "SELECT CfCoId, CfBrId, branch_name, branch_code, pattern_name FROM ".TABLE_BRANCH." WHERE EntryStat='1' AND CfCoId IN ( '" . implode($ArrCourse, "', '") . "' ) order by CfCoId";
$ResBranch = fexecute($SqlBranch);
while ($GetBranch = farray_fetch($ResBranch))
{
	extract($GetBranch);
	$ArrBranchId[] = $CfBrId;
	$ArrCoBrId[$CfCoId][] = $CfBrId;
    $ArrBrName[$CfBrId] = $branch_code." - ".$branch_name;
}

unset($ArrOfCoEmId);
unset($ArrOfEmBrCoWise);
unset($ArrEmName);
$SqlExamMaster="select EmId, EmName, CfBrId, CfCoId from Exams where CfBrId IN ( '" . implode($ArrBranchId, "', '") . "' ) and CfCoId IN ( '" . implode($ArrCourse, "', '") . "' ) and EntryStat='1' ORDER BY EmId";
//  order by CfCoId,CfBrId,EmId
$ResExamMaster=fexecute($SqlExamMaster);
while($GetExamMaster=farray_fetch($ResExamMaster))
{
    extract($GetExamMaster);
    $ArrOfCoEmId[$CfCoId][]=$EmId;
    $ArrOfEmBrCoWise[$CfCoId][$CfBrId][] = $EmId;
    $ArrEmName[$EmId] = $EmName;
}

// College Array
$SqlClg = "SELECT CgId, CgName FROM ".TABLE_COLLEGE." WHERE EntryStat='1'";
$ResClg = fexecute($SqlClg);
while ($GetClg = farray_fetch($ResClg))
{
	extract($GetClg);
	$ArrCollege[$CgId] = $CgName;
}
//$StudentEnrolledCount = get_val("SELECT COUNT(StuId) AS EnrolledStu FROM `TabStuPersonal` WHERE StuStat = 1","EnrolledStu");
$AlignCenter = "text-align:center;";
$AlignLeft = "text-align:left;";
$AlignRight = "text-align:right;";
$AlignMiddle = "vertical-align: middle;";
$TempHideEm = 1;
?>
<table <?php echo $TblSty; ?>>
    <tbody>
    <?php
    $Count = 0;
    unset($ArrAllCourseCount);
    unset($ArrAllEnrolledCount);
    unset($ArrAllAFilledCount);
    unset($ArrAllEFilledCount);
    
    foreach ($ArrCoBrId as $IndexCoId => $BranchOfCourse) 
    {
        $CourseMast = $ArrCourseId[$IndexCoId];
        $StudentCount = '';
        $CoId = $CourseMast['CoId'];
        $CourseName = $CourseMast['CoCode'].' - '.$CourseMast['CoName'];
        $FacultyName = GetMasterName('Faculty',$CourseMast['CfFcId']);
        ?>
        
        <tr>
        <td style="<?php echo $AlignLeft; ?>" colspan="3">
            <h4><b>Faculty : <?php echo $FacultyName; ?></b> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
            <b>Course : <?php echo $CourseName; ?></b></h4>
        </td>
        </tr>
        <tr>
            <th style="<?php echo $AlignCenter; ?>" width="10%">Sr. No.</th>
            <th style="<?php echo $AlignLeft; ?>">Branch Code/Name</th>
            <?php if ($TempHideEm != 1) { ?>
            <th style="<?php echo $AlignLeft; ?>">Exam Name</th>
            <?php } ?>
            <?php
            if ($stuCntTyp == 'all') 
            {
                ?>
                <th style="<?php echo $AlignCenter; ?>">Enrolled Students Count</th>
                <th style="<?php echo $AlignCenter; ?>">Admission Form Filled Count</th>
                <th style="<?php echo $AlignCenter; ?>">Exam Form Filled Count</th>
                <?php
            }
            else 
            {
                ?>
                <th style="<?php echo $AlignCenter; ?>">Student Count</th>
                <?php
            }
            ?>
        </tr>
        <?php
        foreach ($BranchOfCourse as $BrIndex => $BranchId) 
        {
            $BranchName = $ArrBrName[$BranchId];

            // ExamWise Loop
            $ArrOfExamIds = $ArrOfEmBrCoWise[$CoId][$BranchId];
            // ExamWise Loop

            if ($stuCntTyp == 'EN' OR $stuCntTyp == 'all') 
            {
                if ($sel_session != '') 
                {
                    $GetStuSnWise = " AND StuId IN (SELECT StuId FROM `TabStuPersonal` WHERE `StuSnNo` = '$sel_session' AND `StuStat` = 1)";
                }
                $AllEnrolled = $StudentCount = get_val("SELECT COUNT(StuId) AS EnrolledStu FROM `TabStuAcademic` WHERE StuStat = 1 AND StuAcadCoId = '$CoId' AND StuAcadCoId != '' AND StuAcadBrId = '$BranchId' AND StuAcadBrId != '' $GetStuSnWise","EnrolledStu");
            }
            if ($stuCntTyp == 'AF' OR $stuCntTyp == 'all') 
            {
                if ($sel_session != '') 
                {
                    $GetStuSnWiseAF = " AND SnNo = '$sel_session'";
                }
                $AllAFilled = $StudentCount = get_val("SELECT COUNT(AfId) AS AFilled FROM `CtAdmsnForm` WHERE EntryFlag = 'E' AND CfCoId = '$CoId' AND CfBrId = '$BranchId' $GetStuSnWiseAF","AFilled");
            }
            if ($stuCntTyp == 'EF' OR $stuCntTyp == 'all') 
            {
                if ($sel_session != '') 
                {
                    $GetStuSnWiseEF = " AND SnNo = '$sel_session'";
                }
                // $AllBranchIdOfCourse = $ArrCoBrId[$CoId];
                $AllExamIdOfCourse = $ArrOfCoEmId[$CoId];
                // echo "<pre>"; print_r($AllBranchIdOfCourse); print_r($AllExamIdOfCourse); echo "</pre>";

                $AllEFilled = $StudentCount = get_val("SELECT COUNT(EfId) AS EFilled FROM `ExamForms` WHERE EntryFlag = 'E' AND EfStrId IN ( $BranchId ) AND EfEmId IN ( '" . implode($AllExamIdOfCourse, "', '") . "' ) $GetStuSnWiseEF","EFilled");
            }
            
            $ArrAllCourseCount[] = $StudentCount;
            $ArrAllEnrolledCount[] = $AllEnrolled;
            $ArrAllAFilledCount[] = $AllAFilled;
            $ArrAllEFilledCount[] = $AllEFilled;
            ?>
            <tr style="border-bottom: 1px solid #ddd;">
                <td style="<?php echo $AlignCenter; echo $AlignMiddle; ?>" width="10%"><?php echo ++$Count; ?></td>
                <td style="<?php echo $AlignLeft; echo $AlignMiddle; ?>"><?php echo $BranchName; ?></td>
                <?php if ($TempHideEm != 1) { ?>
                <td>
                    <!-- Exam Loop -->
                    <table <?php echo $TblSty; ?>>
                    <?php
                        $StudentCountEmWise = ''; 
                        foreach ($ArrOfExamIds as $IndexEm => $SingleEmId) 
                        {
                            if ($stuCntTyp == 'EN' OR $stuCntTyp == 'all') 
                            {
                                $StudentCountEmWise = get_val("SELECT COUNT(StuId) AS EnrolledStu FROM `TabStuAcademic` WHERE StuStat = 1 AND StuAcadCoId = '$CoId' AND StuAcadCoId != '' AND StuAcadBrId = '$BranchId' AND StuAcadBrId != '' AND StuAcadEmId = '$SingleEmId' AND StuAcadEmId != '' $GetStuSnWise","EnrolledStu");
                            }
                            if ($stuCntTyp == 'AF' OR $stuCntTyp == 'all') 
                            {
                                $StudentCountEmWise = get_val("SELECT COUNT(AfId) AS AFilled FROM `CtAdmsnForm` WHERE EntryFlag = 'E' AND CfCoId = '$CoId' AND CfBrId = '$BranchId' AND EmId = '$SingleEmId' $GetStuSnWiseAF","AFilled");
                            }
                            if ($stuCntTyp == 'EF' OR $stuCntTyp == 'all') 
                            {
                                $StudentCountEmWise = get_val("SELECT COUNT(EfId) AS EFilled FROM `ExamForms` WHERE EntryFlag = 'E' AND EfStrId IN ( $BranchId ) AND EfEmId IN ( $SingleEmId ) $GetStuSnWiseEF","EFilled");
                            }
                            $SingleEmName = $ArrEmName[$SingleEmId];
                            ?>
                            <tr>
                                <td width="50%"><?php echo $SingleEmName; ?></td>
                                <td width="50%" style="<?php echo $AlignCenter; ?>"><?php echo $StudentCountEmWise; ?></td>
                            </tr>
                            <?php
                        }
                    ?>
                    </table>
                    <!-- Exam Loop -->
                </td>
                <?php } ?>

                <?php
                if ($stuCntTyp == 'all') 
                {
                    ?>
                    <td style="<?php echo $AlignCenter; echo $AlignMiddle; ?>"><?php echo $AllEnrolled; ?></td>
                    <td style="<?php echo $AlignCenter; echo $AlignMiddle; ?>"><?php echo $AllAFilled; ?></td>
                    <td style="<?php echo $AlignCenter; echo $AlignMiddle; ?>"><?php echo $AllEFilled; ?></td>
                    <?php
                }
                else 
                {
                    ?>
                    <td style="<?php echo $AlignCenter; echo $AlignMiddle; ?>"><?php echo $StudentCount; ?></td>
                    <?php
                }
                ?>
            </tr>
            <?php
        }
       
    }
    ?>
    <tr>
    <?php if ($TempHideEm != 1) { $ColSpanTotal = 3; }else{ $ColSpanTotal = 2; } ?>
    <td colspan="<?php echo $ColSpanTotal; ?>" align="right"><b>Total : </b></td>
    <?php
    if ($stuCntTyp == 'all') 
    {
        ?>
        <td style="<?php echo $AlignCenter; ?>"><b><?php echo array_sum($ArrAllEnrolledCount); ?></b></td>
        <td style="<?php echo $AlignCenter; ?>"><b><?php echo array_sum($ArrAllAFilledCount); ?></b></td>
        <td style="<?php echo $AlignCenter; ?>"><b><?php echo array_sum($ArrAllEFilledCount); ?></b></td>
        <?php
    }
    else 
    {
        ?>
        <td style="<?php echo $AlignCenter; ?>"><b><?php echo array_sum($ArrAllCourseCount); ?></b></td>
        <?php
    }
    ?>
    </tr>
    </tbody>
</table>
<?php
