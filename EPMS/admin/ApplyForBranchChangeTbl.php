<?
if(COURSE_CAPTION!='' and COURSE_CAPTION!='COURSE_CAPTION')
{
    $CourseMasterCaption=COURSE_CAPTION;
}
else 
{
    $CourseMasterCaption="Course";
}

$IcrCond='';
if($_SESSION['CgId'])
{
    $CgId=$_SESSION['CgId'];
    $IcrCond=" and CgId='$CgId'";
}

$SqlIcrRegnForms="select FormNo, StuId, Name, Father, CfLastName, Mother, CgId, CfCoId, EmId, RgNo from icrregnforms where RgNo='$LookForPRN' $IcrCond and CfCoId='$sel_course' limit 1";
$ResIcrRegnForms=fexecute($SqlIcrRegnForms);
$GetIcrRegnForms=farray_fetch($ResIcrRegnForms);
extract($GetIcrRegnForms);

if($RgNo==$LookForPRN)
{
    $CollegeName=GetMasterName("Colleges",$CgId);
    $CourseName=GetMasterName("Courses",$CfCoId);
    $BrId=GetMasterId("branch",$EmId);
    $BranchPatternName=get_val("select concat('Branch : ',branch_name,' - Pattern : ', pattern_name) as BrPatName from branch where CfBrId='$BrId'","BrPatName");

    $SqlExamForms="select AfId, EmId, PassFailStat from CtAdmsnForm where RgNo='$LookForPRN' and CfCoId='$sel_course'";
    $ResExamForms=fexecute($SqlExamForms);
    while($GetExamForms=farray_fetch($ResExamForms))
    {
        extract($GetExamForms);
        $ArrOfAppearAfId[]=$AfId;
        $ArrOfAppearEmId[]=$EmId;
        $ArrOfAppearResult[]=$PassFailStat;
        ?><script>$('#LookForPRN').prop('readonly',true);</script><?
        ?><script>$('#btn_save').attr('disabled',true);</script><?
    }

    if(in_array('0',$ArrOfAppearResult) and PARAM_CONFIG_MODE!='MGM')
    {
        ?><script>$('#LookForPRN').prop('readonly',false);</script><?
        ?><script>$('#btn_save').attr('disabled',false);</script><?
        new_alert('fa fa-warning', 'WARNING', 'Candidate Must Have Passed All Previous Examinations To Apply For Branch Change...!', 'Red', 'close','','',''); 
        exit();
    }
    elseif($BrId==$sel_branch)
    {
        ?><script>$('#LookForPRN').prop('readonly',false);</script><?
        ?><script>$('#btn_save').attr('disabled',false);</script><?
        new_alert('fa fa-warning', 'WARNING', 'Current Branch & Applying Branch Should Not Be Same...!', 'Red', 'close','','',''); 
        exit();
    }
}
else
{
    ?><script>$('#LookForPRN').prop('readonly',false);</script><?
    ?><script>$('#btn_save').attr('disabled',false);</script><?
    new_alert('fa fa-warning', 'WARNING', 'Invalid PR No. Entered...!', 'Red', 'close','','',''); 
    exit();
}
?>
<div id="abc">
    <table id="myTable" class="table table-hover">
        <thead>
            <tr>
                <th style="text-align:center;">Sr. No.</th>
                <th style="text-align:left;">Candidate Name</th>
                <th style="text-align:left;">Mother Name</th>
                <th style="text-align:left;">College Name</th>
                <th style="text-align:left;"><? echo $CourseMasterCaption; ?> Name</th>
                <th style="text-align:left;">Current Branch - Pattern</th>
                <th style="text-align:center">Action</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="text-align:center;"><?echo ++$SrNoCnt;?></td>
                <td style="text-align:left;"><?echo $Name." ".$Father." ".$CfLastName;?></td>
                <td style="text-align:left;"><?echo $Mother;?></td>
                <td style="text-align:left;"><?echo $CollegeName;?></td>
                <td style="text-align:left;"><?echo $CourseName;?></td>
                <td style="text-align:left;"><?echo $BranchPatternName;?></td>
                <td style="text-align:center;"><input type='button' name='ApplyForBranchChange' id="ApplyForBranchChange" class="btn btn-success btn-xs" value="Apply" onclick='ajax_combo3("ApplyForBranchChangeSave.php","#ApplyForBranchChange","#SaveMsg","",".body_overlay","ApplyForBranchChange")'></td>
            </tr>
        </tbody>
    </table>
</div>
<input type='hidden' name='BcReqCrntMaster' id='BcReqCrntMaster' value='<? echo "|".$sel_faculty."|".$CfCoId."|".$BrId."|".$CgId."|"; ?>'>
<input type='hidden' name='BcReqApldMaster' id='BcReqApldMaster' value='<? echo "|".$sel_faculty."|".$CfCoId."|".$sel_branch."|".$CgId."|"; ?>'>
<input type='hidden' name='BcReqFormNo' id='BcReqFormNo' value='<? echo $FormNo; ?>'>
<input type='hidden' name='BcReqStuId' id='BcReqStuId' value='<? echo $StuId; ?>'>
<input type='hidden' name='BcReqRgNo' id='BcReqRgNo' value='<? echo $RgNo; ?>'>
