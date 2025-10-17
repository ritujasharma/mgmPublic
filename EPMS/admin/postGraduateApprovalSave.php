<?php
require_once("../shared/shared_files.php");
extract($_POST);

if (isset($_SESSION['CgId'])) { $CgId = $_SESSION['CgId']; }
if (isset($_SESSION['CfFcId'])) { $CfFcId = $_SESSION['CfFcId']; }
if (isset($_SESSION['login_id'])) { $login_id = $_SESSION['login_id']; }

$ShowStudListFunc = 'ajax_combo3("postGraduateApprovalSave.php","#PostGraduateApprov","#TdCollege","",".body_overlay","Course1")';
if ($_SESSION['CgId'] != "") {
    $ShowStudListFunc = 'ajax_combo3("postGraduateApprovalSave.php","#PostGraduateApprov","#TdBranch","",".body_overlay","Course2")';
}

if ($_REQUEST['spcl_value'] == 'Session') {
    ?><script>$(".abc").hide();</script><?php
    $ArrBlank = ["ExmId", "sel_faculty", "sel_course", "sel_branch", "EmId", "sel_subject"];
    foreach ($ArrBlank as $Element) {
        ?><script>$("#<?php echo $Element; ?>").val("");</script><?php
    }
    select_exm_def("1", $required, $size, "form-control input-sm", $disabled, $condition, 'ajax_combo3("postGraduateApprovalSave.php","#PostGraduateApprov","#TdFaculty","",".body_overlay","ExamName")');
    exit();
}

if ($_REQUEST['spcl_value'] == 'ExamName') {
    ?><script>$(".abc").hide();</script><?php
    $ArrBlank = ["sel_faculty", "sel_course", "sel_branch", "EmId", "sel_subject"];
    foreach ($ArrBlank as $Element) {
        ?><script>$("#<?php echo $Element; ?>").val("");</script><?php
    }
    select_faculty("", "1", "", "", "form-control input-sm", $disabled, 'ajax_combo3("postGraduateApprovalSave.php","#PostGraduateApprov","#TdCourse","",".body_overlay","Faculty")');
}

if ($_REQUEST['spcl_value'] == 'Faculty') {
    ?><script>$(".abc").hide();</script><?php
    $ArrBlank = ["sel_course", "sel_branch", "EmId", "sel_subject"];
    foreach ($ArrBlank as $Element) {
        ?><script>$("#<?php echo $Element; ?>").val("");</script><?php
    }
    select_course("", "1", "0", "", "form-control input-sm", $disabled, $ShowStudListFunc);
}

if ($_REQUEST['spcl_value'] == 'Course1') {
    ?><script>$(".abc").hide();</script><?php
    $ArrBlank = ["sel_college", "sel_branch", "EmId", "sel_subject"];
    foreach ($ArrBlank as $Element) {
        ?><script>$("#<?php echo $Element; ?>").val("");</script><?php
    }

    if (COLLEGE_MASTER_MODE == 'HELATH_SCIENCE') {
        $condition = " where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    } elseif (COLLEGE_MASTER_MODE == 'TECHNICAL') {
        $condition = " where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    select_college("1", "", "", "form-control input-sm chosen", $disabled, " $condition ", '', 'ajax_combo3("postGraduateApprovalSave.php","#PostGraduateApprov","#TdBranch","",".body_overlay","Course2")');
    ?>
    <script type="text/javascript">
        $(".chosen").chosen();
    </script>
    <?php
}

if ($_REQUEST['spcl_value'] == 'Course2') {
    ?><script>$(".abc").hide();</script><?php
    $ArrBlank = ["sel_branch", "EmId", "sel_subject"];
    foreach ($ArrBlank as $Element) {
        ?><script>$("#<?php echo $Element; ?>").val("");</script><?php
    }
    select_branch("1", "0", "", "form-control input-sm", $disabled, '', 'ajax_combo3("postGraduateApprovalSave.php","#PostGraduateApprov","#TdExam","",".body_overlay","Branch")');
}

if ($_REQUEST['spcl_value'] == 'Branch') {
    ?><script>$(".abc").hide();</script><?php
    $ArrBlank = ["EmId", "sel_subject"];
    foreach ($ArrBlank as $Element) {
        ?><script>$("#<?php echo $Element; ?>").val("");</script><?php
    }
    select_exam("1", "0", "", "form-control input-sm", $disabled, '', 'ajax_combo3("postGraduateApprovalSave.php","#PostGraduateApprov","#StudentList","",".body_overlay","StuData")');
}

if ($_REQUEST['spcl_value'] == 'StuData') {
    ?><script>$(".abc").show();</script><?php
    include("postGraduateApprovalTbl.php");
}

if ($_REQUEST['spcl_value'] == 'SaveHallTkt') {
    // if (SESSION_CALENDAR == "True") {
        $SnDtType = DataEntryStat($ExmId, $EmId, "16", $CurrentDate, $ExtraParam, 1, "Postgraduate Approval Date Is Closed...!");
        if ($SnDtType == "") {
            new_alert('fa fa-warning', 'WARNING', 'Postgraduate Approval Date Is Closed...!', 'Red', 'close');
            exit();
        }
    // }
    $ExmSrNo = GetExmSrNo($ExmId);
    $CondId = '15'; // Condition Id For Post Graduate Approval Students...
    $WrkFlwId = GetWrkFlwId($ExmSrNo, $EmId, $CondId); // To Get Workflow Id Where Approval Condition Is Assigned...
    $GetWrkFlwStatus = CheckWrkFlwStat($ExmId, $EmId, $WrkFlwId); // To Check Whether Workflow Is Executed Atleast Once...
    // Process each student
    $ApprovStud = isset($_POST['ApprovStud']) ? $_POST['ApprovStud'] : array();
    $ResearchCourse = isset($_POST['ResearchCourse']) ? $_POST['ResearchCourse'] : array();
    foreach ($AllStudData as $Key => $SingleStud) {
        $ExmFrmGnAfIdSql = "select AfId from CtStuWrkFlwElgMaster where EmId='$EmId' and WrkFlwId=3 and CgId='$sel_college' and ElgStat='1' and ExmId='$ExmId'";
        $ExmFrmGnAfIdRes = fexecute($ExmFrmGnAfIdSql);
        while($ExmFrmGnAfIdData = farray_fetch($ExmFrmGnAfIdRes)){
            $afIdArray[] = $ExmFrmGnAfIdData['AfId'];
        }
        
        // Determine the current status of checkboxes for the student
        $ApprovStudStatus = (isset($ApprovStud[$SingleStud]) || (in_array($SingleStud, $afIdArray))) ? 1 : 0;
        $ResearchCourseStatus = (isset($ResearchCourse[$SingleStud]) || (in_array($SingleStud, $afIdArray))) ? 1 : 0;
        
        // Create JSON object for storage
        $PstGrdtStatData = json_encode([
            'Presentation' => $ApprovStudStatus,
            'ResearchCourse' => $ResearchCourseStatus
        ]);

        $SqlApprovHallTkt = "UPDATE CtAdmsnForm SET PstGrdtStat='$PstGrdtStatData' WHERE AfId='$SingleStud' LIMIT 1";
        $ResApprovHallTkt = fexecute($SqlApprovHallTkt);

        // Handle additional logic if required
        if ($GetWrkFlwStatus != '') {
            $RgNo = $AllStudRgId[$Key];
            ChngMarksTrack($ExmId, $EmId, $RgNo, $login_id, $CurrentTime, $WrkFlwId, $CondId);
        }
    }
    ///
    // if ($ResApprovHallTkt1 || $ResApprovHallTkt2) {
    if ($ResApprovHallTkt) {
        ?>
        <script>
            ajax_combo3("postGraduateApprovalSave.php","#PostGraduateApprov","#StudentList","",".body_overlay","StuData");
        </script>
        <?php
        new_alert('fa fa-check', 'SUCCESS', 'Post Graduate Status Approved Successfully...!', 'Green', 'close', '', '', '');
        exit();
    } else {
        ?>
        <script>
            ajax_combo3("postGraduateApprovalSave.php","#PostGraduateApprov","#StudentList","",".body_overlay","StuData");
        </script>
        <?php
        new_alert('fa fa-warning', 'WARNING', 'Failed To Approve Post Graduate Status...!', 'Red', 'close', '', '', '');
        exit();
    }
}
?>
