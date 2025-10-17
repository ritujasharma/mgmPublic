<?
session_start();
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
require_once("../shared/shared_files.php");
extract($_POST);

if($_REQUEST['spcl_value']=='SaveRevalForm')
{
    if(sizeof($ClassImprove)>0)
    {
        $PipeEsId="|".implode("|",$ClassImprove)."|";
        $ResClassImp=ClassImprovRequest('1',$SnNo,$ExmId,$ExmSrNo,$CgId,$EmId,$RgNo,$PipeEsId,$login_id,$EntryFlag,$CurrentTime);
        if($ResClassImp)
        {
            new_alert('fa fa-check', 'SUCCESS', 'Request for Class Improvement Has Been Sent Successfully...!', 'Green', 'close','StudClassImpReq.php','','');
            exit();
        }
        else
        {
            new_alert('fa fa-warning', 'WARNING', 'Failed To Apply Request For Class Improvement...!', 'Red', 'close','StudClassImpReq.php','','');
            exit();
        }
    }
    else {
        $ResClassImp=ClassImprovRequest('0',$SnNo,$ExmId,$ExmSrNo,$CgId,$EmId,$RgNo,$PipeEsId,$login_id,$EntryFlag,$CurrentTime);
        if($ResClassImp)
        {
            new_alert('fa fa-check', 'SUCCESS', 'Request for Class Improvement Has Been Cancelled Successfully...!', 'Green', 'close','StudClassImpReq.php','','');
            exit();
        }
        else
        {
            new_alert('fa fa-warning', 'WARNING', 'Failed To Cancel Request For Class Improvement...!', 'Red', 'close','StudClassImpReq.php','','');
            exit();
        }
    }
}
?>