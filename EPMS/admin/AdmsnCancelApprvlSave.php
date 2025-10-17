<?
session_start();
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
$sel_faculty=$_REQUEST['sel_faculty'];
$sel_college=$_REQUEST['sel_college'];
$BatchNo=$_REQUEST['BatchNo'];
$C=base64_encode($_REQUEST['ApproveStat']);

$UsrRoleId=$_SESSION['UsrRoleId'];
$UsrRoleAutoId=get_val("select id from RoleMaster where role_id='$UsrRoleId' and role_type='LOGIN' limit 1","id");
$CtWrkFlwId=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwRole='$UsrRoleAutoId' and WrkFlwId='5' limit 1","WrkFlwPId"); 
$CtWrkFlwStat=get_val("select WrkFlwStatus from CtWrkFlwProcess where WrkFlwRole='$UsrRoleAutoId' and WrkFlwId='5' limit 1","WrkFlwStatus"); 
if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...
}
$ShowStudListFunc='ajax_combo3("AdmsnCancelApprvlSave.php","#AdmsnAprFrm","#DivCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("AdmsnCancelApprvlSave.php","#AdmsnAprFrm","#DivBranch","",".body_overlay","Course2")';
}

?><script>$(".abc").hide();</script><?
if($_REQUEST['spcl_value']=='Session')
{
    $ValidArray=['sel_faculty','ApproveStat'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("AdmsnCancelApprvlSave.php","#AdmsnAprFrm","#DivAppr","",".body_overlay","Faculty")');
}

if($_REQUEST['spcl_value']=='Faculty')
{
    /* $ValidArray=['ApproveStat'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } */
    ?><label style="padding-left:0;" class="control-label" for="textinput">Approve Status</label><span style="color:red"> *</span><?
    $condition= " and `CdId` NOT IN (4)";
    SelectCodes($condition,"1","form-control input-sm","ApproveStat",'ajax_combo3("AdmsnCancelApprvlSave.php","#AdmsnAprFrm","#SaveMsg","",".body_overlay","");',$compl,"","StudAppr");
    //select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc);
}



if($_REQUEST['spcl_value']=='ShowStudList')
{	
    ?><script>$(".abc").show();</script><?
        $ValidArray=['ApproveStat'];
        foreach($ValidArray as $HtmlEle)
        {
            if($$HtmlEle=='')
            {
                new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
                exit();
            }
        } 
    include("AdmsnCancelApprvlTbl.php"); 
}

if($_REQUEST['spcl_value']=='ApproveReq')
{
    if($CtWrkFlwStat=='F')
    {
        $EntryStat= $CtWrkFlwId+1;
         $SqlUpdate="update AdmCancRequest set EntryStat='$EntryStat' , AdmCancReject='0' , AdmCancRmk=''  where AdmCancUniqId='$uniq_id' and AdmCancStat='1' limit 1"; 
    }
    else
    {
        $SqlUpdate="update AdmCancRequest set EntryStat='$CtWrkFlwStat' , AdmCancReject='0', AdmCancRmk='' where AdmCancUniqId='$uniq_id' and AdmCancStat='1' limit 1"; 
    }
    $ResUpdate=fexecute($SqlUpdate);
   // echo $X=base64_encode($_REQUEST['BatchNo']);
    $BtnSave1="AdmsnCancelApprvl.php?sel_session=$BatchNo&sel_faculty=$sel_faculty&C=$C";  
    if($ResUpdate)
    {
        if(STU_INTIMATE_ADM_CNCL=='True')
        {
            $TextMessage=rawurlencode("Dear Candidate, Your Request For Admission Cancellation has been Approved Successfully From : ". MSG_SENDER .".");

            $StuEMail = $EMail;
            $EMAIL_SENDER ='smb.exxon@gmail.com';
            $Subject='Admission Cancellation Request';

            $Message=
            "Dear Candidate,

            Greetings From ". UNIVERSITY_TITLE .".
            Your Request For Admission Cancellation has been Approved Successfully.

            From,
            ". EMAIL_SENDER .".";
            
            EMAIL_MSG($StuEMail,$EMAIL_SENDER,MSG_SENDER,$Subject,$Message,$Path,$FileName);
            TEXT_MSG($Mobile, $TextMessage);
        }

        new_alert('fa fa-success', 'Success', 'Admission Cancellation Request Approved Successfully...!', 'Green', 'close',$BtnSave1,'','','');
        exit();
    }
    else 
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Approved Admission Cancellation Request...!', 'Red', 'close',$BtnSave1,'','','');
        exit();
    }

}
elseif($_REQUEST['spcl_value']=='RejectReq')
{
    $del_id=$_REQUEST['del_id'];
    $ValidArray=['AdmCancRmk'];
    foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    } 
    $BtnSave1="AdmsnCancelApprvl.php?sel_session=$BatchNo&sel_faculty=$sel_faculty&C=$C"; 
    $UpdtReject="update AdmCancRequest set AdmCancRmk='$AdmCancRmk' , AdmCancReject='$CtWrkFlwId' where AdmCancId='$del_id' limit 1"; 
    $ResUpdateRej=fexecute($UpdtReject);
    if($ResUpdateRej)
    {
        new_alert('fa fa-success', 'Success', 'Request Rejected Successfully...!', 'Green', 'close',$BtnSave1,'','','');
        exit();
    }
    else 
    { 
        new_alert('fa fa-warning', 'WARNING', 'Unable To Reject Request...!', 'Red', 'close',$BtnSave1,'','','');
        exit();
    }
}
?>