<?
session_start();
require_once("../shared/shared_files.php");
extract($_POST);
$WrkFlwId='2';
$CgSnId = $_SESSION['CgId'];
$RoleId = $_SESSION['UsrRoleId'];
$LoginId = $_SESSION['login_id'];
$UsrRoleAutoId=get_val("select id from RoleMaster where role_id='$RoleId' and role_type='LOGIN' limit 1","id");
$WrkFlwPid=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwRole='$UsrRoleAutoId' limit 1","WrkFlwPId");

$SpclValue=$_REQUEST['spcl_value'];
$ShowStudListFunc='ajax_combo3("StuAdmRejectSave.php","#StuAdmCancel","#DivBranch","",".body_overlay","Course2")';
if($CgSnId!="")
{
    $ShowStudListFunc='ajax_combo3("StuAdmRejectSave.php","#StuAdmCancel","#DivBranch","",".body_overlay","Course2")';
}
?><script>$(".abc").hide();$("#Entpdf").hide();$("#btn_cancelAdm").prop('disabled', true);</script><?

if($SpclValue=="Session")
{
    $ValidArr = ["sel_faculty","sel_course", "sel_branch", "EmId",  "payTyp"];
    foreach($ValidArr as $Element) { ?><script>$("#<?echo $Element;?>").val("");</script><? }
}
elseif($SpclValue=="Faculty")
{
    $ArrBlank=["sel_course", "sel_branch", "EmId", "payTyp"];
    foreach($ArrBlank as $Element) { ?><script>$("#<?echo $Element;?>").val("");</script><? }

    select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc,'','','','1');
}
elseif($SpclValue=='Course1')
{
    $ArrBlank=["sel_branch", "EmId", "payTyp"];
    foreach($ArrBlank as $Element) { ?><script>$("#<?echo $Element;?>").val("");</script><? }
    
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("StuAdmRejectSave.php","#StuAdmCancel","#DivBranch","",".body_overlay","Course2")','1');
	exit();
}
elseif($SpclValue=='Course2')
{
    $ArrBlank=["sel_branch", "EmId", "payTyp"];
    foreach($ArrBlank as $Element) { ?><script>$("#<?echo $Element;?>").val("");</script><? }
    if($CgSnId!='')
    {
        $Condition=$Condition." and CfBrId in (select CfBrId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCgId='$CgSnId' and CfCoId='$sel_course')";
    }
    select_branch("1","0","","form-control input-sm",$disabled,$BranchCondition,'ajax_combo3("StuAdmRejectSave.php","#StuAdmCancel","#DivExam","",".body_overlay","Branch")');
    exit();
}
elseif ($SpclValue == 'Branch') 
{
	$ArrBlank=["EmId","payTyp"];
    foreach($ArrBlank as $Element) { ?><script>$("#<?echo $Element;?>").val("");</script><? }
	$Condition=$Condition." and (EmSrNo='1')";
    select_exam("1","","","form-control input-sm",$disabled,$Condition,'ajax_combo3("StuAdmRejectSave.php","#StuAdmCancel","#SaveMessage","",".body_overlay","Exam");',"","","1");
}
elseif($SpclValue=="feePayType")
{
    include("StuAdmRejectTbl.php");
    ?>
    <script>
    	$(".abc").show(); $("#Entpdf").show(); $("#btn_cancelAdm").prop('disabled', false);
    	$("#btn_cancelAdm").val('Un-approve Admission');
    </script>

    <?
    if ($payTyp == 0) { ?> <script> $("#btn_cancelAdm").val('Un-approve Admission'); </script> <? }
    else { ?> <script> $("#btn_cancelAdm").val('Cancel Admission'); </script> <? }
    if ($count == 0) 
    {
    	?><script>$(".abc").show(); $("#Entpdf").hide(); $("#btn_cancelAdm").prop('disabled', true);</script><?php
    }
}
elseif($SpclValue=="AdmCancel")
{	
	?><script>$(".abc").show(); $("#Entpdf").show(); $("#btn_cancelAdm").prop('disabled', false);</script><?
	// echo "<pre>";
	// print_r($_POST);


	// To empty Student Rg No if already created
		$ArrTabTable = ['TabStuPersonal','TabStuAddress','TabStuReservation','TabStuQualification','TabStuAcademic','TabStuBank','TabStuDocument','TabStuExpDetails','TabStuExtraInfo','TabStuGuardInfo','TabStuProfSign','TabStuPubDetails'];
	// To empty Student Rg No if already created
	foreach ($CancelAdm as $StuIndex => $SingStuId) 
	{
		if ($payTyp == 1)
		{
			$UpadteRejectStat = "UPDATE TabStuPersonal SET EntryStat='0', RejectStat='D', EntryBy='$LoginId' WHERE StuId='$SingStuId'";
			$ResUpadteRejectStat = fexecute($UpadteRejectStat);
			if ($ResUpadteRejectStat)
			{
				// Flush Rg/PRN number
				$StuRgNo = get_val("SELECT StuRgNo FROM TabStuPersonal WHERE StuId='$SingStuId' LIMIT 1","StuRgNo");
				if ($StuRgNo != '') 
				{
					foreach ($ArrTabTable as $TabIndex => $Table)
					{
						$UpdateTabTable = "UPDATE ". $Table ." SET StuRgNo='', StuStat=0 WHERE StuId='$SingStuId' LIMIT 1";
						$ResUpdateTabTable = fexecute($UpdateTabTable);
					}
					$UpdateIcr = "UPDATE icrregnforms SET RgNo = '' WHERE StuId='$SingStuId' LIMIT 1";
					$ResUpdateIcr = fexecute($UpdateIcr);

				}
				// Flush Rg/PRN number
			}
			$SuccessMessage = "Admission Canceled Successfully...!";
		}
		elseif ($payTyp == 0) 
		{
			$UpadteRejectStat = "UPDATE TabStuPersonal SET EntryRemark='Profile Unapproved', EntryStat=6, RejectStat=7, EntryBy='$LoginId' WHERE StuId='$SingStuId'";
			$ResUpadteRejectStat = fexecute($UpadteRejectStat);
			$SuccessMessage = "Admission Un-approved Successfully...!";
		}
	}
	if ($ResUpadteRejectStat OR $ResUpdateTabTable) 
	{
		new_alert('fa fa-check', 'Success', $SuccessMessage, 'Green', 'close','','','','');
	}
	else
	{
		new_alert('fa fa-warning', 'WARNING', 'Something Went Wromg...!', 'Red', 'close','','','','');
	}
	include("StuAdmRejectTbl.php");
	exit;
}
?>