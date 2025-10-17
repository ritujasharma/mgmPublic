<script>$("#abc").hide();</script>
<?
$ShowHeader='0';
$ShowFooter='0';
require_once("../shared/shared_files.php");
extract($_POST);
$LoginId=$_SESSION['login_id'];

if($_REQUEST['spcl_value']=='td_faculty')
{
    $HtmlArray=['sel_faculty','ApplyCourse','CapRound'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("CetPrefAllotSave.php","#CetPrefAllot","#td_Course","",".body_overlay","td_Course")','','','','1');
}
elseif($_REQUEST['spcl_value']=='td_Course')
{
    $HtmlArray=['CapRound'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    $SqlPrefCoBranch="select CfCoId, CfBrId, EntId, ParentEntId from CtEntranceExm where CfCoId in(select CfCoId from Courses where CoAdmMode='3' and CfFcId='$sel_faculty') ";
    $ResPrefCoBranch=fexecute($SqlPrefCoBranch);
    while($GetPrefCoBranch=farray_fetch($ResPrefCoBranch))
    {
        extract($GetPrefCoBranch);
        $ArrOfCfCoId[]=$CfCoId;
        $ArrOfCfBrId[]=$CfBrId;
        if($ParentEntId=='0')
        {
            $ArrOfEntId[]=$EntId;
        }
        elseif($ParentEntId!='0') 
        {
            $ArrOfEntId[]=$ParentEntId;
        }
    }

    foreach($ArrOfCfCoId as $CfCoIdIndex => $SingleCourseId)
    {
        $SingleBranchId=$ArrOfCfBrId[$CfCoIdIndex];
        $SingleEntExmId=$ArrOfEntId[$CfCoIdIndex];
        $ArrOfCourseNames[]=get_val("select CoName from Courses where CfCoId='$SingleCourseId' limit 1","CoName");
        $ArrOfBranchNames[]=get_val("select branch_name from branch where CfBrId='$SingleBranchId' limit 1","branch_name");
        $ArrOfCourseBranch[]=$SingleCourseId."-".$SingleBranchId."-".$SingleEntExmId;
    }
    ?>
    <label>Select Course<font color='red'>*</font></label>
    <select id="ApplyCourse" name="ApplyCourse" class="form-control input-sm" onchange='ajax_combo3("CetPreferenceFormSave.php","#CetPrefForm","#TdDistrict","",".body_overlay","TdDistrict");'>
        <option value="">Select</Option>
        <? foreach($ArrOfCourseBranch as $CoBrIndex => $CoBrId){ ?>
        <option value="<? echo $CoBrId; ?>"><? echo $ArrOfCourseNames[$CoBrIndex].' '.$ArrOfBranchNames[$CoBrIndex]; ?></Option>
        <? } ?>
    </select>
    <?
}
elseif($_REQUEST['spcl_value']=='AllotPref')
{
    $ValidArray=['sel_session','sel_faculty','ApplyCourse','CapRound'];
	foreach($ValidArray as $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			include("UnivBoardMasterTbl.php");
			exit();
		}
    }
    include("CetPrefAllotLogic.php");
    new_alert('fa fa-check', 'Success', "Prefernece Allotment Done Successfully...!", 'Green', 'close','','','','');
    exit();

}
?>