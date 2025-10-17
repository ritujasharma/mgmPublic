<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);

if($_REQUEST['spcl_value']=='Session')
{
	?><script type="text/javascript">
        $(".abc").hide();
    </script><?php
    $ArrBlank=["AdmModeType","AdmModeLevel","AdmModeId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
elseif($_REQUEST['spcl_value']=='FlushTextBoxes1')
{
	?><script type="text/javascript">
        $(".abc").hide();
    </script><?php
    $ArrBlank=["AdmModeLevel","AdmModeId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
elseif($_REQUEST['spcl_value']=='ShowAdmModeTyp')
{
	?><script type="text/javascript">
        $(".abc").hide();
        ajax_combo3("SessionCalendarForCetSave.php","#SessionCalemderForPreAdmMode","#ShowList","",".body_overlay","ShowList");
    </script><?php
    $ArrBlank=["AdmModeId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    SelectAdmModeType(" and AdmModeLevel='$AdmModeLevel' and AdmModeType='$AdmModeType' and AdmModeId in (SELECT CShAdmModeId FROM `CoSchedules` where CShSnNo='$sel_session' and CShStatus>='1') ",'1',"form-control input-sm",'AdmModeId','ajax_combo3("SessionCalendarForCetSave.php","#SessionCalemderForPreAdmMode","#ShowList","",".body_overlay","ShowList")','1',"Admission Mode Child");
}
elseif($_REQUEST['spcl_value']=='ShowList' and $AdmModeId!='')
{
    if(!empty($AdmModeId))
    {
        ?><script type="text/javascript">
        $(".abc").show();
        </script><?php
        include 'SessionCalendarForCetTbl.php';
    }   
}
elseif($_REQUEST['spcl_value']=='Btn_save')
{
    $ArrBlank=["sel_session","AdmModeType","AdmModeLevel","AdmModeId"];
    foreach($ArrBlank as $Element)
    {
       if(empty($$Element))
       {
            new_alert('fa fa-warning', 'WARNING', 'Please Select All Fields ...!', 'Red', 'close','','','','',$Element); exit();
       }
    }

    unset($ChkEndDt); unset($ChkEndDt);
    foreach($ArrPreAdmSnCalId as $KeyCalId => $SnCalId)
    {
        unset($PreadmStrDt); unset($PreadmEndDt);
        foreach($ArrCdId as $CdId)
        {
            $ChkStrtDt[]=$StartDate=$_REQUEST['StrtDt'.$SnCalId.'_'.$CdId];
            $ChkEndDt[]=$EndDate=$_REQUEST['EndDt'.$SnCalId.'_'.$CdId];

            if((empty($StartDate) and !empty($EndDate)) or (!empty($StartDate) and empty($EndDate)))
            {
                new_alert('fa fa-warning', 'WARNING', 'Please Select Start Date / End Date ...!', 'Red', 'close','','','','',$Element); exit();
            }
            if(strtotime($StartDate) > strtotime($EndDate) )
            {
                new_alert('fa fa-warning', 'WARNING', 'Start Date Should Not Be Greater Than End Date ...!', 'Red', 'close','','','','',$Element); exit();
            }
        }
    }
    $ChkStrtDt=array_filter($ChkStrtDt);
    $ChkEndDt=array_filter($ChkEndDt);
    if(empty($ChkStrtDt) and empty($ChkEndDt) and $mode=='fresh')
    {
       
        new_alert('fa fa-warning', 'WARNING', 'Please Select Atleast One Session Calender Details ...!', 'Red', 'close','','','','',$Element); exit();
    }
   
    foreach($ArrPreAdmSnCalId as $KeyCalId => $SnCalId)
    {
        foreach($ArrCdId as $CdId)
        {
            $StartDate=$_REQUEST['StrtDt'.$SnCalId.'_'.$CdId];
            $EndDate=$_REQUEST['EndDt'.$SnCalId.'_'.$CdId];
            $HiddStartDate=$_REQUEST['HidStrtDt'.$SnCalId.'_'.$CdId];
            $HiddEndDate=$_REQUEST['HiddEndDt'.$SnCalId.'_'.$CdId];

            if((!empty($StartDate) and !empty($EndDate)) or (!empty($HiddEndDate) and !empty($HiddStartDate)) )
            {
                if( ($StartDate !=$HiddStartDate) or ($EndDate !=$HiddEndDate))
                {
                    $UpdatePreAdmSnCalChild="update PreAdmSnCalChild set SnCalAdmStat='0' where SnCalAdmModeId='$AdmModeId' and SnCalForId='$SnCalId' and SnCalAdmStat='1' and SnCalDtType='$CdId' and SnCalSnNo='$sel_session' ";
                    $ResUpdatePreAdmSnCalChild=fexecute($UpdatePreAdmSnCalChild);
                    if(!empty($StartDate) and !empty($EndDate))
                    {
                        $SqlPreAdmSnCalChild="INSERT INTO `PreAdmSnCalChild`(`SnCalAdmModeId`, `SnCalForId`, `SnCalAdmFrmDt`, `SnCalAdmEndDt`, `SnCalAdmStat`, `EntryStat`, `EntryBy`, `EntryTime`,`SnCalDtType`,`SnCalSnNo`) VALUES ('$AdmModeId','$SnCalId','$StartDate','$EndDate','1','E','$login_id','$TimeStamp','$CdId','$sel_session')";
                        $ResPreAdmSnCalChild=fexecute($SqlPreAdmSnCalChild);
                    }
                }
            }
        }
    }
    ?><script>ajax_combo3("SessionCalendarForCetSave.php","#SessionCalemderForPreAdmMode","#ShowList","",".body_overlay","ShowList")</script><?
    if($ResUpdatePreAdmSnCalChild and $ResPreAdmSnCalChild)
    {
        new_alert('fa fa-check', 'Success', 'Session Calender Details  Added Successfully...!', 'Green', 'close','','','','',''); exit(); 
    }
    elseif($ResUpdatePreAdmSnCalChild and !$ResPreAdmSnCalChild)
    {
        new_alert('fa fa-check', 'Success', 'Session Calender Details Removed Successfully...!', 'Green', 'close','','','','',''); exit(); 
    }
    else {
        new_alert('fa fa-warning', 'WARNING', 'Something Went Wrong Please Try Again...!', 'Red', 'close','','','','',''); exit(); 
    }
    
}