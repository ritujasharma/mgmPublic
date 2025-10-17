<?
session_start();
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
define('GUSER','smb.exxon@gmail.com'); // gmail username
define('GPWD', 'smbsupport'); // gmail password
define('HOST', 'smtp.gmail.com'); 
define('PORT', '465');
//echo $body=$_REQUEST['body']; //message body
     //email textbox
//echo $sub=$_REQUEST['sub'];  //sub textbox

$from_name="pooja supe";
$from="From:".GUSER;
require("../mail/class.phpmailer.php");
require_once("../shared/shared_files.php");

if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...
}

if($_REQUEST['spcl_value']=='TcLc_Type')
{
    $ArrBlank=["sel_session","sel_faculty","sel_course","sel_level","sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
if($_REQUEST['spcl_value']=='Session')
{
    $ArrBlank=["sel_faculty","sel_course","sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}

if($_REQUEST['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_course","sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}

if($_REQUEST['spcl_value']=='CoLevel')
{
	$ArrBlank=["sel_course","sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course("","1","","","form-control input-sm",$disabled,'ajax_combo3("TcLcPayApprovalSave.php","#TcLcPayApprv","#SaveMessage","",".body_overlay","Course");',"","","",$compl,$IsAcad,$IsExam,$IsBoth,"1",$AllId,$AllLabel,"1","1",$selectAllActive);
}

if($_REQUEST['spcl_value']=="Course")
{
    if($_SESSION['CgId']=='')
    {
        ?>
        <script>ajax_combo3("TcLcPayApprovalSave.php","#TcLcPayApprv","#DivCollege","",".body_overlay","ShowCollege");</script>
        <script>ajax_combo3("TcLcPayApprovalSave.php","#TcLcPayApprv","#ShowStudList","",".body_overlay","ShowStudList");</script>
        <?
    }
    elseif($_SESSION['CgId']!='')
    {
        ?><script>ajax_combo3("TcLcPayApprovalSave.php","#TcLcPayApprv","#ShowStudList","",".body_overlay","ShowStudList");</script><?
    }
}

if($_REQUEST['spcl_value']=="ShowCollege")
{
    $Condition=" where CfFcId like '%$sel_faculty%'";
    select_college("1","","","form-control input-sm chosen","",$Condition,"",'ajax_combo3("TcLcPayApprovalSave.php","#TcLcPayApprv","#ShowStudList","",".body_overlay","ShowStudList");',$compl,$AllId,$AllLabel,$IncludeCgCode,"","1");
    $Condition="";
}


if($_REQUEST['spcl_value']=="ApprvPayTcLc")
{
    foreach ($AllStudentList as $key => $StuId)
    {
        $PrevChkBxVal=$AllOldChkBx[$Key];
        $StuUniqId = $AllStudentUniqueId[$key];
        $TcLcGenStat = $ArrTcLcGenStat[$key];
       
       	if($TcLcGenStat!=1)
       	{
			if(in_array($StuId,$StuPayStat) and $PrevChkBxVal!='3')
	        {
	           $UpdSql = "UPDATE TcLcMaster set StuPayStat='3' , EntryBy='$login_id', EntryTime ='$TimeStamp' where StuUniqId ='$StuUniqId' and TcLcId ='$StuId' and TcLcStat='1' limit 1";
	            
	           $StuEMail = $EMail[$key];
	           $EMAIL_SENDER ='pooja.supe001@gmail.com';
	           $Subject='test';
	           $Message='hi';
	           EMAIL_MSG($StuEMail,$EMAIL_SENDER,MSG_SENDER,$Subject,$Message,$Path,$FileName);
	        }
	        elseif(!in_array($StuId,$StuPayStat) and $PrevChkBxVal!='2')
	        {
	            $UpdSql = "UPDATE TcLcMaster set StuPayStat='2', EntryBy='$login_id', EntryTime ='$TimeStamp' where StuUniqId ='$StuUniqId' and TcLcId ='$StuId' and TcLcStat='1' limit 1";
	        }
	        $ResSql=fexecute($UpdSql);
       	}
    }
    
    if ($ResSql) 
    {
        ?><script>ajax_combo3("TcLcPayApprovalSave.php","#TcLcPayApprv","#ShowStudList","",".body_overlay","ShowStudList");</script><?
        new_alert('fa fa-check', 'SUCCESS',' Payment Details Approved Successfully...!', 'green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Save Details...!', 'Red', 'close','','','');
        exit();
    }   
}
if($_REQUEST['spcl_value']=="ShowStudList")
{	
	if($sel_session!='' and $sel_faculty!='' and $sel_level!='' and $sel_course!='')
    {
        require("TcLcPayApprovalTbl.php");
    }
}
?>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
