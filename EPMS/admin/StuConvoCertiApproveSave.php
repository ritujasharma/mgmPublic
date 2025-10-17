<?php 
session_start();
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$CurrentTime=date('Y-m-d h:i:sa');
$CurrentDate=date('Y-m-d');
$loginId = $_SESSION['login_id'];
$SpclValue=$_REQUEST['spcl_value'];
$del_id=$_REQUEST['del_id'];
$StuType = 'standalone';
$StuType = CONVO_CERTI;
$CertId = get_val("SELECT CdId FROM codes WHERE CdType='CERT_MAST' AND CdCode='CONC' LIMIT 1","CdId");

if ($SpclValue == 'ShowApplication')
{
	if ($StuType != 'standalone') 
	{
		if ($sel_session == '' and $ExmId == '') 
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select Academic Year/Examination...!', 'Red', 'close','','','','');
			exit;
		}
	}
	require_once('StuConvoCertiApproveTbl.php');
}
elseif ($SpclValue == 'ApproveApplication') 
{
	// echo "<pre>";
	// print_r($_POST);
	if (empty($Approve)) 
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Select Students To Approve...!', 'Red', 'close','','','','');
		exit;
	}
	foreach ($Approve as $Index => $CertAutoId)
	{
		$SingleStuJson = $CertInfo[$Index];
		$JsonDecode = json_decode($SingleStuJson,true);
        if ($JsonDecode != '') 
        {
        	$JsonDecode['DateApproved'] = $CurrentTime;
        	$StudInfoJson=json_encode($JsonDecode);
        }

		$UpdateCertForm = "UPDATE CertForms SET EntryStatus = '1', EntryFlag = 'A', CertInfo = '$StudInfoJson' WHERE id = '$CertAutoId' LIMIT 1";
		$ResUpdateCertForm = fexecute($UpdateCertForm);
	}
	$Message = "Students Approved Successfully...!";
	if ($ResUpdateCertForm) 
	{
		new_alert('fa fa-check', 'SUCCESS', $Message, 'Green', 'close');
	}
	?>
	<script type="text/javascript">
	ajax_combo3("StuConvoCertiApproveSave.php","#ConvoApplication","#ShowTbl","",".body_overlay","ShowApplication","<?php echo $CertId; ?>");
	</script>
	<?
	exit;
}
if($_GET['spcl_value']=='Session')
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["ExmId", "sel_faculty", "sel_course", "sel_branch", "EmId","sel_subject"];
    if($_SESSION['CgId']=='') { array_push($ArrBlank,"sel_college"); }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("StuConvoCertiApproveSave.php","#ConvoApplication","#DivFaculty","",".body_overlay","Examination")',"","1");
}
elseif($_GET['spcl_value']=='Examination')
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_faculty", "sel_course", "sel_branch", "EmId","sel_subject"];
    if($_SESSION['CgId']=='') { array_push($ArrBlank,"sel_college"); }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("StuConvoCertiApproveSave.php","#ConvoApplication","#DivCourse","",".body_overlay","Faculty")',"","","","0");
}
elseif($_GET['spcl_value']=='Faculty')
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_course", "sel_branch", "EmId","sel_subject"];
    if($_SESSION['CgId']=='') { array_push($ArrBlank,"sel_college"); }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if($_SESSION['CgId']=='') 
    { 
    	select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("StuConvoCertiApproveSave.php","#ConvoApplication","#DivCollege","",".body_overlay","Course")',"","","","1");
	}
	else
	{
		select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("StuConvoCertiApproveSave.php","#ConvoApplication","#DivBranch","",".body_overlay","College")',"","","","1");
	}
}
elseif($_GET['spcl_value']=='Course')
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_branch", "EmId","sel_subject"];
    if($_SESSION['CgId']=='') { array_push($ArrBlank,"sel_college"); }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }

    select_college("1","","","form-control input-sm chosen",$disabled,$condition,"",'ajax_combo3("StuConvoCertiApproveSave.php","#ConvoApplication","#DivBranch","",".body_overlay","College")');
    ?>
    <!-- If faculty login then after course selection show that course branch only -->
    <script type="text/javascript">ajax_combo3("StuConvoCertiApproveSave.php","#ConvoApplication","#DivBranch","",".body_overlay","College")</script>
    <?
}
elseif($_GET['spcl_value']=='College')	
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_branch", "EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","","0","form-control input-sm",$disabled,"",'ajax_combo3("StuConvoCertiApproveSave.php","#ConvoApplication","#DivExam","",".body_overlay","Branch")',"","");
}
?>
<script type="text/javascript">
    $(".chosen").chosen();
   /*  $( ".modal-backdrop fade in" ).remove(); */
</script>