<?
require_once("../shared/shared_files.php");
session_start();
$login_id=$_SESSION['login_id'];
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
extract($_POST);
$SpclVal=$_GET['spcl_value'];
date_default_timezone_set('Asia/Kolkata');
$DefTime=date('Y-m-d h:i:sa');

if($SpclVal=='AdvertiseTable')
{
    require("ApprovAdvtListTbl.php");    
}

if($SpclVal=='NomineeRequest')
{
    $del_id=$_REQUEST['del_id'];
    $UpdCtAdvtMaster="update ". TABLE_ADVERTISE ." set ReqstStat='Y' where AdvtId='$del_id' limit 1";
    $ResCtAdvtMaster=fexecute($UpdCtAdvtMaster);
    if($ResCtAdvtMaster)
    {
        ?>
            <script>
                $('#RequestBtn<?echo $del_id;?>').val("Request Sent For VC Nominee");
                $('#RequestBtn<?echo $del_id;?>').attr('onclick','');
                $('#RequestBtn<?echo $del_id;?>').attr('class','btn btn-success btn-xs');
            </script>
        <?
        new_alert('fa fa-check', 'SUCCESS', 'Request For VC Nominee Sent Successfully...!', 'Green', 'close');
		exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', "Failed To Send Request For VC Nominee...!", 'Red', 'close');
		exit();
    }
}

if($SpclVal=='BtnSave')
{
    foreach($ArrAdvtId as $advtid)
    {
        $IntrvDt=$_REQUEST['Date'.$advtid];
        $UpdCtAdvtMaster1="update CtAdvtMaster set IntrvDt='$IntrvDt' where AdvtId='$advtid' limit 1";
        $UpdCtRecruitMaster="update CtRecruitMaster set IntrvDt='$IntrvDt' where AdvtId='$advtid'";
        if($IntrvDt=="")
        {
            $UpdCtAdvtMaster1="update CtAdvtMaster set IntrvDt=NULL where AdvtId='$advtid' limit 1";
            $UpdCtRecruitMaster="update CtRecruitMaster set IntrvDt=NULL where AdvtId='$advtid'";
        }

        $ResUpd=fexecute($UpdCtAdvtMaster1);
        $ResCtRecruitMaster=fexecute($UpdCtRecruitMaster);
    }

    if($ResUpd)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Interview Dates Assigned Successfully...!', 'Green', 'close');
		exit();
    }
}
?>