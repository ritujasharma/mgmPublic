<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
$del_id=$_REQUEST['del_id'];


$ShowStudListFunc='ajax_combo3("BulkMarkSheetReportSave.php","#MarkStatement","#DivCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("BulkMarkSheetReportSave.php","#MarkStatement","#TdBranch","",".body_overlay","Course2")';
}

//$ShowStudListFunc='ajax_combo3("BulkMarkSheetReportSave.php","#MarkStatement","#TdBranch","",".body_overlay","Course2")';
if($_REQUEST['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("BulkMarkSheetReportSave.php","#MarkStatement","#TdFaculty","",".body_overlay","ExamName")',"","1");
    exit();
}

elseif($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("BulkMarkSheetReportSave.php","#MarkStatement","#TdCourse","",".body_overlay","Faculty")',"","","","1");
}

elseif($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc);
}


elseif($_REQUEST['spcl_value']=='Course2')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_branch","EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,$BranchCondition,'ajax_combo3("BulkMarkSheetReportSave.php","#MarkStatement","#TdExam","",".body_overlay","Branch")');
}
elseif($_REQUEST['spcl_value']=="Course1")
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_branch","EmId","sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    foreach($ArrBlank as $Element) { ?><script>$("#<?echo $Element;?>").val("");</script><?php }
    $SnSrNo=GetSnSrNo($sel_session);
    $GetRecentSnNo=get_val("SELECT SnNo from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnSrNo<='$SnSrNo' and EntryStat='1' order by id desc limit 1","SnNo");
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $Condition=" where CfFcId='$sel_faculty' and CgId In (SELECT CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$GetRecentSnNo' and EntryStat='1')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $Condition=" where CfFcId like '%|$sel_faculty|%' and CgId in (SELECT CfCgId from cocolleges where SnNo='$GetRecentSnNo' and CfIntkLvl='2' and CfCoId='$sel_course' and EntryStat='1')";
    }
    // ShowClgCode defined in shared_files.php 
    select_college("1","","","form-control input-sm chosen",$disabled,$Condition,"",'ajax_combo3("BulkMarkSheetReportSave.php","#MarkStatement","#TdBranch","",".body_overlay","Course2")','','1',$AllLabel,$ShowClgCode,"","");
}
elseif($_REQUEST['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("BulkMarkSheetReportSave.php","#MarkStatement","#StudentList","",".body_overlay","Exam")');
}

elseif ($_REQUEST['spcl_value'] == 'StuData')
{
    ?><script>$(".abc").show();$("#btn_print").prop("disabled",true);</script><?
    $ArrCompulsory = ['sel_session','ExmId','sel_faculty'];
    $ArrComMsg = ['Academic Session','Examination','Faculty'];
    foreach ($ArrCompulsory as $IndexEle => $EleName) 
    {
        if (empty($$EleName)) 
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter '.$ArrComMsg[$IndexEle].'...!', 'Red', 'close','','','',$EleName); exit();
        }
    }

    if ($sel_faculty != '') { $FacCondi = " AND CfFcId = '$sel_faculty'"; }
    if ($sel_course != '') { $CourseCondi = " AND CfCoId = '$sel_course'"; }
    $SqlCourseMaster="select CfCoId, CoName from Courses where EntryStat=1 $FacCondi $CourseCondi";
    $ResCourseMaster=fexecute($SqlCourseMaster);
    while($GetCourseMaster=farray_fetch($ResCourseMaster)){
        extract($GetCourseMaster);
        $ArrOfCourseMaster[$CfCoId]=array('CourseId'=>$CfCoId,'CourseName'=>$CoName);
        $ArrOfCourseId[]=$CfCoId;
    }

    // Branch Master
    if ($sel_branch != '') { $BranchCondi = " and CfBrId = $sel_branch"; }
    $SqlBranchMaster="select CfBrId, branch_name, pattern_name from branch where CfCoId IN ( '" . implode($ArrOfCourseId, "', '") . "' ) and EntryStat=1 $BranchCondi order by CfCoId";
    $ResBranchMaster=fexecute($SqlBranchMaster);
    while($GetBranchMaster=farray_fetch($ResBranchMaster)){
        extract($GetBranchMaster);
        $ArrOfBranchMaster[$CfBrId]=array('CfBrId'=>$CfBrId,'branch_name'=>$branch_name,'pattern_name'=>$pattern_name);
        $ArrOfBranchId[$CfBrId]=$CfBrId;
    }
    // Exam Master
    if($EmId!=''){ $ExamComboCondition=" and EmId='$EmId'"; }
    $SqlExamMaster="select EmId AS MastEmId, EmName, CfBrId, CfCoId from Exams where CfBrId IN ( '" . implode($ArrOfBranchId, "', '") . "' ) and CfCoId IN ( '" . implode($ArrOfCourseId, "', '") . "' ) and EntryStat='1' $ExamComboCondition order by CfBrId,CfCoId";
    $ResExamMaster=fexecute($SqlExamMaster);
    while($GetExamMaster=farray_fetch($ResExamMaster))
    {
        extract($GetExamMaster);
        $ArrOfEmIdEmName[$MastEmId]=$EmName;
        $ArrOfExamMast[$MastEmId] = array('courseid'=>$CfCoId,'branchid'=>$CfBrId,'examname'=>$EmName);
    }
    
    $SqlExmForm="select EfEmId from ExamForms where SnNo = '$sel_session' AND ExmId='$ExmId' and EfEmId In ( '" . implode($ArrAssClgId, "', '") . "' ) $ColgCondi  and EfStatus='E' ORDER BY EfRollNo";

    if ($sel_college != '') 
    {
        $sel_college = array_filter(explode('|', $sel_college));
        $ClgCondi = " AND CfCgId IN ( '" . implode($sel_college, "', '") . "' )";

        $GetAssignedClgData = "SELECT CfCgId AS CoClgCgId, CfBrId AS CoClgBrId from ". TABLE_COCOLLEGES ." where CfCoId IN ( '" . implode($ArrOfCourseId, "', '") . "' ) and SnNo='$sel_session' and EntryStat='1' $ClgCondi";
        $ResAssignedClgData=fexecute($GetAssignedClgData);
        while($GetAssignedClgData=farray_fetch($ResAssignedClgData))
        {
            extract($GetAssignedClgData);
            $ArrAssClgId[$CoClgCgId] = $CoClgCgId;
            $ArrAssClgBrId[] = $CoClgBrId;
        }
    }
    

    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $ColgCondi = " AND CfFcId='$sel_faculty' and CgId In ( '" . implode($ArrAssClgId, "', '") . "' )";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $ColgCondi = " AND CfFcId like '%|$sel_faculty|%' and CgId in ( '" . implode($ArrAssClgId, "', '") . "' )";
    }

    // echo "<pre>"; print_r($ArrAssClgData);
    // exit;


    $SqlClgMaster="select CgId, CgName, CgCode from Colleges where EntryStat=1 $ColgCondi";
    $ResClgMaster=fexecute($SqlClgMaster);
    while($GetClgMaster=farray_fetch($ResClgMaster))
    {
        extract($GetClgMaster);
        $ArrOfCgId[] = $CgId;
        $ArrOfClgMaster[$CgId]= array('CgName' => $CgCode." - ".$CgName, 'CgCode' => $CgCode);
    }
    $ArrOfCgId=array_filter($ArrOfCgId);

    ?>
    <table class="table table-hover">
        <thead>
            <th class="text-center">Sr. No.</th>
            <th>Course Name</th>
            <th>Branch Name</th>
            <th>Exam Name</th>
            <th class="text-center">Action</th>
        </thead>

        <tbody> 
            <?php
            $SrNo = 0;
            // foreach ($ArrOfCgId as $IndexClg => $SingleClg) 
            {
                ?>
                <!-- <tr><th colspan="4">College :- <?php echo $ArrOfClgMaster[$SingleClg]['CgName']; ?></th></tr> -->
                <?php
                foreach ($ArrOfExamMast as $IndexEmId => $SingleEmData) 
                {
                    if (!empty($sel_college)) 
                    {
                        if (!in_array($SingleEmData['branchid'], $ArrAssClgBrId)) 
                        {
                            continue;
                        }
                    }
                    $PassData = '';
                    $SingleCourseId = $SingleEmData['courseid'];
                    $SingleBranchId = $SingleEmData['branchid'];

                    $CoName = $ArrOfCourseMaster[$SingleCourseId]['CourseName'];
                    $BranchName = $ArrOfBranchMaster[$SingleBranchId]['branch_name'];
                    $ExamName = $SingleEmData['examname'];

                    $PassData = "|".$SingleCourseId."|".$SingleBranchId."|".$IndexEmId."|";
                    ?>
                    <tr>
                        <td class="text-center"><?php echo ++$SrNo; ?></td>
                        <td><?php echo $CoName; ?></td>
                        <td><?php echo $BranchName; ?></td>
                        <td><?php echo $ExamName; ?></td>
                        <td class="text-center">
                            <button class="Print" type="submit" name="Entpdf" id="Entpdf" onclick="return BulkPdfNew('<?php echo base64_encode($IndexEmId); ?>');">
                                <i class="fa fa-file-archive-o" aria-hidden="true"></i>
                                <input type="hidden" name="GetMS_<?php echo $IndexEmId; ?>" value="<?php echo $PassData; ?>">
                            </button>
                        </td>
                    </tr>
                    <?php
                }
            }
            ?>
        </tbody> 
    </table>
    <?php
}
?>
<script type="text/javascript">
    $(".chosen").chosen();
</script>