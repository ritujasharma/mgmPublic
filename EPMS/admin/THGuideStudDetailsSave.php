<?
require_once("../shared/shared_files.php");
extract($_POST);
$ThesisId=$_REQUEST['ThesisId'];
if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }


if($_REQUEST['spcl_value']=='SaveTHGuideStudDetails')
{
    foreach ($ThesisId as $key => $value) 
	{
	    $code=$_POST['chk_approve_'.$value];
        if($code!='')
        {
                if($code=="N")
                {$condi=",`EntryStat`='0'";$con="`App_Stat`='Nil'";}
                elseif($code!="N")
                {$condi="";$con="`App_Stat`='G'";}
                $TeacherId=get_val("select TeacherId from ".TABLE_TPROFILE." where  LoginId='$login_id' ","TeacherId");
                $sqlupdi="UPDATE ".TABLE_THESIS." SET $con WHERE `StuId`='$value' ";
                $ressqlupdi=fexecute($sqlupdi);
                
                $sqlupd="UPDATE ".TABLE_GUIDE_DETAILS." SET `App_Stat`='$code' WHERE `ThesisId`='$value' and TeacherId='$TeacherId' and EntryStat='1'";
                $ressqlupd=fexecute($sqlupd);
        }
        $SuccessMessage="Students Details Saved  Successfully...!";
        $FailureMessage="Unable To Approve Students...!";
        $loc="THGuideStudDetails.php";
    }	
    if($ressqlupd)
	{
		?><script>
		ajax_combo3("THGuideStudDetailsSave.php","#THGuideStudDetails","#StudentList","",".body_overlay","ShowTHGuideStudDetails");
		</script><?
		new_alert('fa fa-check', 'Success', $SuccessMessage, 'Green', 'close',$loc);
		exit();
	}
	else
	{
		 new_alert('fa fa-warning', 'Warning', $FailureMessage, 'Red', 'close',$loc);
			exit();
	}		
				
}
?>