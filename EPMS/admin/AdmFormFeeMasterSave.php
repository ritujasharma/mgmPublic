<script>$(".abc").hide();</script>
<?
$ShowHeader='0';
$ShowFooter='0';
require_once("../shared/shared_files.php");
extract($_POST);
$LoginId=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];
$SnSrNo=GetSnSrNo($sel_session);
if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...
}

$SqlCetCourse="select distinct(CfCoId),CfBrId from cocolleges where CfCoId in (select CfCoId from Courses where CfFcId='$sel_faculty') and SnSrNo='$SnSrNo'";
$ResCourse=fexecute($SqlCetCourse);
while($GetCourset=farray_fetch($ResCourse))
{
    extract($GetCourset);
    $ArrCfCoId[]=$CfCoId;
    $ArrCfBrId[]=$CfBrId;
}
foreach($ArrCfCoId as $CfCoIdIndex => $SingleCourseId)
{
    $SingleBranchId=$ArrCfBrId[$CfCoIdIndex];
    $ArrOfCourseNames[]=get_val("select CoName from Courses where CfCoId='$SingleCourseId' limit 1","CoName");
    $ArrOfBranchNames[]=get_val("select branch_name from branch where CfBrId='$SingleBranchId' limit 1","branch_name");
    $ArrOfCourseBranch[]=$SingleCourseId."-".$SingleBranchId;
}
$ArrOfCoBrApplied=explode('-',$ApplyCourse);
$AppliedCourse=$ArrOfCoBrApplied[0];
$AppliedBranch=$ArrOfCoBrApplied[1];

$PipeClgStat="|".implode("|",$ClgStat)."|";

if($_REQUEST['spcl_value']=='td_faculty')
{
    $HtmlArray=['sel_faculty','ApplyCourse','ClgStat','CutOffDateType'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("AdmFormFeeMasterSave.php","#AdmFeesMaster","#td_CetType","",".body_overlay","Course")');
}
elseif($SpclValue=="Course")
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["ApplyCourse", "ClgStat","CutOffDateType"];
    if($_SESSION['CgId']=='')
    {
        array_push($ArrBlank,"sel_college");
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?>
        <label>Course</label>
        <select id="ApplyCourse" name="ApplyCourse" class="form-control input-sm" onchange='ajax_combo3("AdmFormFeeMasterSave.php","#AdmFeesMaster","#td_ClgStat","",".body_overlay","td_ClgStat");'>
            <option value="">Select</Option>
    <?
            foreach($ArrOfCourseBranch as $CoBrIndex => $CoBrId)
            {
    ?>
                <option value="<? echo $CoBrId; ?>"><? echo $ArrOfCourseNames[$CoBrIndex].' '.$ArrOfBranchNames[$CoBrIndex]; ?></Option>
    <?
            }
    ?>
        </select>
    <?
}elseif($_REQUEST['spcl_value']=='td_ClgStat')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["ClgStat","CutOffDateType"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?>
    <label>College Status</label>
    <select name="ClgStat[]" id="ClgStat" class="form-control input-sm" multiple="multiple" onchange='ajax_combo3("AdmFormFeeMasterSave.php","#AdmFeesMaster","#td_CutOff","",".body_overlay","td_CutOff");'>
    <? 
    $sql="select CdId, CdDesc from codes where CdType='ClgStat'";
    $result1 = $conn->query($sql);
    while($orow1 = $result1->fetch_assoc())
    {
        $a1 = $orow1['CdId'];
        $a2 = $orow1['CdDesc']; ?>
        <option <? if(in_array($a1,$ClgStat)){?> selected <?}?> value="<?=$a1;?>"><?=$a2;?></option>
    <? } 
    ?>
    <select><?
}
elseif($_REQUEST['spcl_value']=='td_CutOff')
{
    $HtmlArray=['CutOffDateType'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    SelectCtOfDtType('1',$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AdmFormFeeMasterSave.php","#AdmFeesMaster","#ShowStudList","",".body_overlay","ShowStudList")',"Cutoff Date Type",'CutOffDateType',$CutOffDateType);
}
elseif($_REQUEST['spcl_value']=='ShowStudList')
{
    ?><script>$(".abc").show();</script><?
    include("AdmFormFeeMasterTbl.php");
}
elseif($_REQUEST['spcl_value']=='SaveFees')
{
    $HtmlArray=['sel_session','sel_faculty','ApplyCourse','ClgStat','CutOffDateType'];
    foreach($HtmlArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            ?><script>$(".abc").show();</script><?
            exit();
        }
    }

    $SnSrNo=GetSnSrNo($sel_session);
    $SqlUpdateFeeMaster="update CtMeritFeeMaster set EntryStat='0' where SnNo='$sel_session' and MeritDtType='$CutOffDateType' and CgStat like '%$PipeClgStat%' and EntryStat='1'";
    $ResUpdateFeeMaster=fexecute($SqlUpdateFeeMaster);
   
    foreach($ArrCatId as $SingleCatIndex => $SingleCatId)
    {
        $CetStartDate=$StartDate[$SingleCatIndex];
        $CetEndDate=$EndDate[$SingleCatIndex];
        $CetFeeAmount=$Amount[$SingleCatIndex];
        if($CetStartDate!='' and $CetEndDate!='' and $CetFeeAmount!='')
        {
            $SqlCetExmFees="INSERT INTO `CtMeritFeeMaster`(`MeritFeesId`, `SnNo`, `SnSrNo`, `CfCoId`, `CfBrId`, `CgStat`, `MeritStuType`, `MeritDtType`, `MeritStartDate`, `MeritEndDate`, `MeritFeeAmount`, `EntryBy`, `EntryStat`, `EntryTime`) VALUES ('','$sel_session','$SnSrNo','$AppliedCourse','$AppliedBranch','$PipeClgStat','$SingleCatId','$CutOffDateType','$CetStartDate','$CetEndDate','$CetFeeAmount','$LoginId','1','$CurrentTime')";
            $ResCetExmFees=fexecute($SqlCetExmFees);
        }
    }
    
   /* $HtmlArray=['CutOffDateType'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }*/
    ?><script>$(".abc").hide();</script><?
    if($ResCetExmFees)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Admission Form Fees Details Saved Successfully...!', 'Green', 'close','','','');
        ?><script>ajax_combo3("AdmFormFeeMasterSave.php","#AdmFeesMaster","#ShowStudList","",".body_overlay","ShowStudList");
        </script><?
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','');
        ?><script>$(".abc").show();</script><?
        exit();
    }
}
?>