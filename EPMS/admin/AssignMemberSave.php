<?
session_start();
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
$del_id=$_REQUEST['del_id'];
/*$ShowStudListFunc='ajax_combo3("AssignMemberSave.php","#AssignMember","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("AssignMemberSave.php","#AssignMember","#TdBranch","",".body_overlay","Course2")';
}*/

if($_REQUEST['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_print_blnk").prop("disabled",true);$("#btn_save").prop("disabled",true);</script><?
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_branch","EmId","MeetType","sel_dept","BosFacChId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AssignMemberSave.php","#AssignMember","#TdFaculty","",".body_overlay","ExamName")');
    exit();
}

if($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_print_blnk").prop("disabled",true);$("#btn_save").prop("disabled",true);</script><?
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","MeetType","sel_dept","BosFacChId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("AssignMemberSave.php","#AssignMember","#TdCourse","",".body_overlay","Faculty")');
}

if($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_print_blnk").prop("disabled",true);$("#btn_save").prop("disabled",true);</script><?
    $ArrBlank=["sel_course","sel_branch","EmId","MeetType","sel_dept","BosFacChId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("AssignMemberSave.php","#AssignMember","#TdBranch","",".body_overlay","Course2")');
}

if($_REQUEST['spcl_value']=='Course2')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_print_blnk").prop("disabled",true);$("#btn_save").prop("disabled",true);</script><?
    $ArrBlank=["sel_branch","EmId","MeetType","sel_dept","BosFacChId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $cond="and CfCoId='$sel_course'";
    select_branch("1","0","","form-control input-sm",$disabled,$cond,'ajax_combo3("AssignMemberSave.php","#AssignMember","#TdExam","",".body_overlay","Branch")');
}

if($_REQUEST['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_print_blnk").prop("disabled",true);$("#btn_save").prop("disabled",true);</script><?
    $ArrBlank=["EmId","MeetType","sel_dept","BosFacChId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AssignMemberSave.php","#AssignMember","#MeetTyp","",".body_overlay","MeetType")');
}
if ($_REQUEST['spcl_value']=='MeetType') 
{
	?><script>$(".abc").hide();</script><?
	$ArrBlank=["MeetType","sel_dept","BosFacChId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    SelectAuthMeetType(" and CdCode in('FA','FAA')",'1','','','form-control input-sm',$disabled,'MeetType','ajax_combo3("AssignMemberSave.php","#AssignMember","#dept","",".body_overlay","dept")',"1","Meeting Type");
    
}

if ($_REQUEST['spcl_value']=='dept') 
{
    ?>
    <script type="text/javascript">$("#btn_save").prop("disabled",false);$(".abc").hide();</script>
    <?
    $ArrBlank=["sel_dept","BosFacChId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
   select_dept($condition,"1","1",$size,"form-control input-sm",$disabled,'ajax_combo3("AssignMemberSave.php","#AssignMember","#ComTyp","",".body_overlay","ComtType")',$name,$value,"1");
}

if ($_REQUEST['spcl_value']=='ComtType') 
{
    ?>
    <script type="text/javascript">$("#btn_save").prop("disabled",false);$(".abc").hide();</script>
    <?
    $ArrBlank=["BosFacChId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
   SelectBosFac(" and SnNo='$sel_session' and BosFacTyp='$MeetType' and DeptId='$sel_dept'",'1','','','form-control input-sm',$disabled,'BosFacChId','ajax_combo3("AssignMemberSave.php","#AssignMember","#ShowRole","",".body_overlay","ShowRole")',"1","Committee Name");
}
if ($_REQUEST['spcl_value']=='SaveDetails') 
{
    $ValidArray=["sel_session","ExmId","sel_faculty","sel_course","sel_branch","EmId","MeetType","BosFacChId"];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
    $GetComId=get_val("select ComId from AddCommitteMem where SnNo='$sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EntryStat='1' and MeetType='$MeetType' and DeptId='$sel_dept' limit 1","ComId");
    if ($GetComId=='') 
    {
        $Insert="INSERT INTO `AddCommitteMem`(`SnNo`, `ExmId`, `FacId`, `CoId`, `BrId`, `EmId`,`MeetType`,`ComtiId`, `EntryStat`, `EntryBy`, `EntryTime`,`DeptId`) VALUES ('$sel_session','$ExmId','$sel_faculty','$sel_course','$sel_branch','$EmId','$MeetType','$BosFacChId','1','$login_id','$TimeStamp','$sel_dept')";
        $Res=fexecute($Insert);
        //$GetComId = $conn->insert_id;
    }
    
    if ($Res) 
    {
        ?>
        <script type="text/javascript">
        ajax_combo3("AssignMemberSave.php","#AssignMember","#ShowRole","",".body_overlay","ShowRole");</script>
        <?
        new_alert('fa fa-check', 'SUCCESS',' Deta Saved Successfully...!', 'green', 'close','','','');
        exit();
    }
    else
    {
        ?>
        <script type="text/javascript">
        ajax_combo3("AssignMemberSave.php","#AssignMember","#ShowRole","",".body_overlay","ShowRole");</script>
        <?
        new_alert('fa fa-warning', 'WARNING', 'Committee Already Exists ...!', 'Red', 'close','','','');
        exit();
    }

}
if ($_REQUEST['spcl_value']=='ShowRole') 
{
	if ($BosFacChId!='') 
	{
		?> <script type="text/javascript">$(".abc").show(); </script> <?
	    require_once("AssignMemberRole.php");
    }
}
if ($_REQUEST['spcl_value']=='TeacherId') 
{
	$ArrBlank=["sel_teacher","sel_role"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    //$TCond="where TeacherId in (select TeacherId from TeacherAcad where CurrAcadTeachSub in (select distinct(AcdSubId) from AcadExmSubAsgn where ExmSubId='$sel_subject' and AcadSubStat='1' and EntryStat='E'))";
    $TCond="limit 20"; //for demo purpose
    select_teacher("",$required,$size,"form-control input-sm chosen",$disabled,$TCond,'');
    ?>
        <script type="text/javascript">
        ajax_combo3("AssignMemberSave.php","#AssignMember","#MemberTList","",".body_overlay","ShowChild");</script>
    <?
}
if ($_REQUEST['spcl_value']=='BtnChild') 
{
	$ValidArray=["sel_subject","sel_teacher","sel_role"];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
        	?>
       		<script type="text/javascript">
        		ajax_combo3("AssignMemberSave.php","#AssignMember","#MemberTList","",".body_overlay","ShowChild");
        	</script>
        	<?
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }

    $ChildAutoId=get_val("SELECT ComId FROM `AddCommitteMem` WHERE EntryStat='1' and SnNo='$sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and MeetType='$MeetType' and  ComtiId='$BosFacChId' and DeptId='$sel_dept' limit 1","ComId");

    // check if selected teacher is already assigned role

    $TeachId = get_val("SELECT TeId from AddCommitteMemChild where ComId='$ChildAutoId' and SubId='$sel_subject' and EntryStat='1'","TeId");

    if ($TeachId == $sel_teacher) 
    {
        ?>
            <script type="text/javascript">
                ajax_combo3("AssignMemberSave.php","#AssignMember","#MemberTList","",".body_overlay","ShowChild");
            </script>
        <?
         new_alert('fa fa-warning', 'WARNING', 'Role Is Already Assigned..!', 'Red', 'close','','','');
            exit();

    }

    // exit;
    // check if selected teacher is already assigned role


	if ($ChildAutoId!='') 
	{
		$ChildIns="INSERT INTO `AddCommitteMemChild`(`ComId`, `SubId`, `TeId`, `RoleId`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$ChildAutoId','$sel_subject','$sel_teacher','$sel_role','1','$login_id','$TimeStamp')";
		$ChildRes=fexecute($ChildIns);
	}

	if($ChildRes) 
    {
        $ValidArray=["sel_teacher","sel_role"];
        foreach($ValidArray as $Element)
        {
            ?><script type="text/javascript">$("#<? echo $Element; ?>").val('').trigger('chosen:updated'); </script> <?
        }
        ?>
        <script type="text/javascript">
        ajax_combo3("AssignMemberSave.php","#AssignMember","#MemberTList","",".body_overlay","ShowChild");</script>
        <?

        new_alert('fa fa-check', 'SUCCESS',' Role Saved Successfully...!', 'green', 'close','','','');
        exit();
    }
    else
    {
        ?>
        <script type="text/javascript">
        ajax_combo3("AssignMemberSave.php","#AssignMember","#MemberTList","",".body_overlay","ShowChild");</script>
        <?
        new_alert('fa fa-warning', 'WARNING', 'Unable To Save Role...!', 'Red', 'close','','','');
        exit();
    }
}

if ($_REQUEST['spcl_value']=='ShowChild') 
{
	require_once("AssignMemberRoleList.php");
}
if ($_REQUEST['spcl_value']=='DeleteMember') 
{
	$AcmChId=$del_id;
	$Update="update AddCommitteMemChild set EntryStat='0' where AcmChId='$AcmChId' ";
	$ResUp=fexecute($Update);
	if ($ResUp) 
	{
		?>
        <script type="text/javascript">
        ajax_combo3("AssignMemberSave.php","#AssignMember","#MemberTList","",".body_overlay","ShowChild");</script>
        <?
        new_alert('fa fa-warning', 'WARNING', 'Role Deleted Successfully...!', 'Red', 'close','','','');
        exit();
	}
	else
	{
		?>
        <script type="text/javascript">
        ajax_combo3("AssignMemberSave.php","#AssignMember","#MemberTList","",".body_overlay","ShowChild");</script>
        <?
        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Role...!', 'Red', 'close','','','');
        exit();
	}
}
if ($_REQUEST['spcl_value']=='DelCommittee') 
{
	$ComId=$del_id;
	$Update="update AddCommitteMem set EntryStat='0' where ComId='$ComId' ";
	$ResUp=fexecute($Update);
	if ($ResUp) 
	{
		?>
        <script type="text/javascript">
        ajax_combo3("AssignMemberSave.php","#AssignMember","#ShowRole","",".body_overlay","ShowRole");</script>
        <?
        new_alert('fa fa-warning', 'WARNING', 'Committee Deleted Successfully...!', 'Red', 'close','','','');
        exit();
	}
	else
	{
		?>
        <script type="text/javascript">
        ajax_combo3("AssignMemberSave.php","#AssignMember","#ShowRole","",".body_overlay","ShowRole");</script>
        <?
        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Committee...!', 'Red', 'close','','','');
        exit();
	}
}
if ($_REQUEST['spcl_value']=='BtnMailSent') 
{
	$MasterAutoId=get_val("SELECT ComId FROM `AddCommitteMem` WHERE EntryStat='1' and SnNo='$sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and MeetType='$MeetType' and  ComtiId='$BosFacChId' and DeptId='$sel_dept' limit 1","ComId");
	$FetchChild="select * from AddCommitteMemChild where ComId='$MasterAutoId' and EntryStat='1'";
	$ResFetch=fexecute($FetchChild);
	while ($FethData=farray_fetch($ResFetch)) 
	{
		extract($FethData);
		$EmailId=get_val("select EmailId from TeacherProfile where TId='$TeId' ","EmailId");
		$RoleName=get_val("select role_description from RoleMaster where role_id='$RoleId' and role_type='PSC' limit 1","role_description");
		$SubName=get_val("select EsName from ExamSub where EsId='$SubId' and EsStrId='$sel_branch' and EsEmId='$EmId'","EsName");
		$ExmFullName=get_val("select ExmFullName from " . TABLE_DEFINE_EXM . " where ExmId='$ExmId' and SnNo='$sel_session' limit 1 ","ExmFullName");
		$Semeter=get_val("select EmName from Exams where CfBrId='$sel_branch' and EmId='$EmId' limit 1","EmName");

		$link="http://182.56.2.247/MUHS";

		$RecipientEmail=$EmailId;
		$Subject="Appointment For Examination";
		$Message=
		"Dear Sir / Madam ".$t_name.",<br>
		    <pre> I am pleased to inform you that the Board of examination has appointed you to ".$RoleName." in the Subject ".$SubName." at the ".$ExmFullName." ( ".$Semeter." ).</pre>

        From,<br>
        ". EMAIL_SENDER .".";
		//Function To Send Email...
		EMAIL_MSG($RecipientEmail,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName);

	}

	if ($ResFetch) 
	{
		?>
        <script type="text/javascript">
        ajax_combo3("AssignMemberSave.php","#AssignMember","#ShowRole","",".body_overlay","ShowRole");</script>
        <?
		new_alert('fa fa-check', 'SUCCESS',' Mail Send Successfully...!', 'green', 'close','','','');
        exit();
	}else
	{
		?>
        <script type="text/javascript">
        ajax_combo3("AssignMemberSave.php","#AssignMember","#ShowRole","",".body_overlay","ShowRole");</script>
        <?
        new_alert('fa fa-warning', 'WARNING', 'Unable To Send Mail...!', 'Red', 'close','','','');
        exit();
	}
}
?>
<script type="text/javascript">
    $(".chosen").chosen();
</script>