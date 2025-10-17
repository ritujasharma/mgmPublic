<?
require_once("../shared/shared_files.php");
extract($_POST);
$Id=$_REQUEST['Id'];
$role_id=$_SESSION['UsrRoleId'];
$TId= $_SESSION['TeacherId'];
if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }


if($_REQUEST['spcl_value']=='ShowTbl')
{
    ?><script>$(".abc").show();</script><?
    include("THRemApproveTbl.php");
}
if($_REQUEST['spcl_value']=='Div_response')
{
    
    ?><script>$("#BtnSave").val("Save");
    $('#BtnSave').attr('onclick','return ajax_combo3("THRemApproveSave.php","#THRemApprove","#DivResponse","",".body_overlay","SaveTHRemApprove");');
    </script><?
        exit();
}

if($_REQUEST['spcl_value']=='SaveTHRemApprove')
{
    $code=$_REQUEST['chk_approve_'.$Id];
	$Stu_Comments=get_val("select Stu_Comments from ".TABLE_THESIS_RESULTS." where Id='$Id'","Stu_Comments");
    //Below two line comment for research login setting for aproval//
	//if($role=='R2'){$WorkFlowId='2';}elseif($role=='R6'){$WorkFlowId='1';}if($role=='R6' and $Stu_Comments!='')
	//{$WorkFlowId="4";}
	if($role_id=='TH1'){$WorkFlowId='2';}elseif($role_id=='R2'){$WorkFlowId='1';}if($role_id=='R2' and $Stu_Comments!='')
	{$WorkFlowId="4";}
	$Stu_Comments=get_val("select Stu_Comments from ".TABLE_THESIS_RESULTS." where Id='$Id'","Stu_Comments");
	
    $SqlRemUpdate="Update ".TABLE_THESIS_RESULTS." set `App_Stat`='$code', `WorkFlowId`='$WorkFlowId' where Id='$Id' ";
	$ResSqlRemUpdate=fexecute($SqlRemUpdate);
	
	if($ResSqlRemUpdate && $code=='Y' )
	{
		//if($role_id=='R2'){$quer="THRemApprove.php?Rem1=$remstat";}elseif($role_id=='TH1'){"RemApprove.php?rem_stat=$rem_stat&view=view";}
		?>
        <script>
            ajax_combo3("THRemApproveSave.php","#THRemApprove","#StudentList","",".body_overlay","ShowTbl");
        </script>
        <?
    
		new_alert('fa fa-check', 'SUCCESS', 'Students Remarks approved  Successfully...!', 'Green', 'close');
		exit();
	}
    elseif($ResSqlRemUpdate && $code=='N' )
	{
		new_alert('fa fa-warning', 'WARNING', 'Students Remarks Unapproved  Successfully...!', 'Green', 'close','THRemApprove.php');
		exit();
		
	}
	
}
?>