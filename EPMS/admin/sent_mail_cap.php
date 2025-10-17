<?
require_once("../shared/config.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/table_config.php");
require_once("../shared/shared_files.php");
$id=$_GET['id'];
$sel_session=$_REQUEST['sel_session'];
$ExmId=$_REQUEST['ExmId'];
$t_email=get_val("select EmailID from " . TABLE_TPROFILE ." where TId='$id' limit 1","EmailID");
$t_name=get_val("select FullName from " . TABLE_TPROFILE ." where TId='$id' limit 1","FullName");
$RoleId=get_val("select RoleId from CtAssignRole where TeId='$id'","RoleId");
$role=get_val("select role_description from RoleMaster where role_type='CAP' and role_id='$RoleId' ","role_description");
$today_date=date("Y-m-d");
//$link="http://qipmp4efmj.muhs.edu.in/index.php";
$link="http://emuhs.muhsresult.in/index.php#";

$RecipientEmail=$t_email;
$Subject="Cap Custodian";
$Message=
"Dear ".$t_name.",<br>
   <pre> Your are appointed as ".$role." click on link ".$link." for your confirmation and Login Your Account and See the notification.

        From,
        ". EMAIL_SENDER .".";

    //Function To Send Email...
    EMAIL_MSG($RecipientEmail,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName);
   //if(EMAIL_MSG())
   {
        $sql="update CtAssignRole set SentDate='$today_date' where TeId='$id' ";
        $res=fexecute($sql);
        alert_sucess("assign_cap_role.php?sel_session=$sel_session&ExmId=$ExmId","Mail Send Successfully...!");
   }
?>