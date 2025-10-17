<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];

if($_GET['spcl_value']=='Exam')
{
	$ValidArray=['ExmId','sel_faculty','sel_course'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
	select_exm_def("1",0,"","form-control input-sm",$disabled," where ExmStat='1' and SnNo='$sel_session'",
        'ajax_combo3("RevaluationFeesSave.php","#RvalNClsImpv","#Faculty","",".body_overlay","Faculty")');
}

elseif($_GET['spcl_value']=='Faculty')
{
    $ValidArray=['sel_faculty','sel_course'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("RevaluationFeesSave.php","#RvalNClsImpv","#TdCourse","",".body_overlay","Course")');
}
elseif($_GET['spcl_value']=='Course')
{
	$ValidArray=['sel_course'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("RevaluationFeesSave.php","#RvalNClsImpv","#ShowList","",".body_overlay","ShowList")');
}

elseif($_GET['spcl_value']=='ShowList')
{
    include 'RevaluationFeesTbl.php';
}

elseif($_GET['spcl_value']=='Btn_save')
{
	
    $HtmlArray=['sel_session','ExmId','sel_faculty','sel_course'];
    foreach($HtmlArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }
    $SnSrNo=GetSnSrNo($sel_session);
    $ExmSrNo=GetExmSrNo($ExmId);
    $UpdRevalFeesMaster="update RevalFeesMaster set EntryStat='0' where SnNo='$sel_session' and SnSrNo='$SnSrNo' and ExmId='$ExmId' and EntryStat='1'";
    $ResUpdateFeeMaster=fexecute($UpdRevalFeesMaster);
    foreach ($ArrEmId as $key => $EmId) 
    {
        foreach ($HiddenCdId as $CdIdkey => $CdId) 
        {
            $textname="TextFess_".$EmId."_".$CdId;
            $TextFees=$_REQUEST[$textname];
            if(!empty($TextFees))
            {
                $sqlRevalFeesMaster="INSERT INTO `RevalFeesMaster`(`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `EmId`, `RevalFeeType`, `RevalFees`, `EntryBy`, `EntryTime`, `EntryStat`) VALUES ('$sel_session','$SnSrNo','$ExmId','$ExmSrNo','$EmId','$CdId','$TextFees','$login_id','$TimeStamp','1')";
                $ressqlRevalFeesMaster=fexecute($sqlRevalFeesMaster);
            }
        }
    }
    if($ressqlRevalFeesMaster and $ResUpdateFeeMaster)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Revaluation Fees Details Saved Successfully...!', 'Green', 'close','','','');
        include 'RevaluationFeesTbl.php';
        exit();
    }
    elseif($ResUpdateFeeMaster)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Revaluation Fees Details Removed Successfully...!', 'Green', 'close','','','');
        include 'RevaluationFeesTbl.php';
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed to Saved Revaluation Fees Details...!', 'Red', 'close','','','');
        include 'RevaluationFeesTbl.php';
        exit();
    }
}