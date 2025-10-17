<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);

if($_REQUEST['spcl_value']=='Session')
{
    $ArrBlank=["AdmModeType","AdmModeLevel","AdmModeId","sel_faculty","sel_course"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	?><script type="text/javascript">$(".abc").hide(); $("#print").attr("disabled",true);ajax_combo3("EntExmFeeMasterSave.php","#PreAdmFeeConfig","#ShowList","",".body_overlay","ShowList") </script>  <?
   

}
elseif($_REQUEST['spcl_value']=='ActionType')
{
    $ArrBlank=["sel_session","AdmModeType","AdmModeLevel","AdmModeId","sel_faculty","sel_course"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	?><script type="text/javascript">$(".abc").hide(); $("#print").attr("disabled",true);ajax_combo3("EntExmFeeMasterSave.php","#PreAdmFeeConfig","#ShowList","",".body_overlay","ShowList") </script>  <?
    
    
    if($ActionTyp=='1')
    {
        ?><script>
        $('#sel_faculty').val("");$('#sel_course').val("");
        $('#TdFaculty').css("display","none");$('#TdCourse').css("display","none");
        </script><?
    }
    else
    {
        ?><script>
            $('#sel_faculty').val("");$('#sel_course').val("");
            $('#TdFaculty').css("display","block");$('#TdCourse').css("display","block");
        </script><?
    }
}
elseif($_REQUEST['spcl_value']=='FlushTextBoxes1')
{
    $ArrBlank=["AdmModeLevel","AdmModeId","sel_faculty","sel_course"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	?><script type="text/javascript">$(".abc").hide(); $("#print").attr("disabled",true);ajax_combo3("EntExmFeeMasterSave.php","#PreAdmFeeConfig","#ShowList","",".body_overlay","ShowList") </script>  <?
   
}
elseif($_REQUEST['spcl_value']=='ShowAdmModeTyp')
{
    $ArrBlank=["AdmModeId","sel_faculty","sel_course"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	?><script type="text/javascript">$(".abc").hide(); $("#print").attr("disabled",true);ajax_combo3("EntExmFeeMasterSave.php","#PreAdmFeeConfig","#ShowList","",".body_overlay","ShowList") </script>  <?
   
    if($ActionTyp=='2')
    {
        $OnclickForAdm='ajax_combo3("EntExmFeeMasterSave.php","#PreAdmFeeConfig","#Res","",".body_overlay","AdmModeChild")';
    }
    else{
        $OnclickForAdm='ajax_combo3("EntExmFeeMasterSave.php","#PreAdmFeeConfig","#ShowList","",".body_overlay","ShowList")';
    }
    SelectAdmModeType(" and AdmModeLevel='$AdmModeLevel' and AdmModeType='$AdmModeType' and AdmModeId in (SELECT CShAdmModeId FROM `CoSchedules` where CShSnNo='$sel_session' and CShStatus>='1') ",'1',"form-control input-sm",'AdmModeId',$OnclickForAdm,'1',"Admission Mode Child");
}
elseif($_REQUEST['spcl_value']=='AdmModeChild')
{
    $ArrBlank=["sel_course","sel_faculty"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script type="text/javascript">$(".abc").hide(); $("#print").attr("disabled",true);ajax_combo3("EntExmFeeMasterSave.php","#PreAdmFeeConfig","#ShowList","",".body_overlay","ShowList") </script>  <?
   
}
elseif($_REQUEST['spcl_value']=='Faculty')
{
     $ArrBlank=["sel_course"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	?><script type="text/javascript">$(".abc").hide(); $("#print").attr("disabled",true);ajax_combo3("EntExmFeeMasterSave.php","#PreAdmFeeConfig","#ShowList","",".body_overlay","ShowList") </script>  <?
   // 
    select_course(" and CfLevelId='$AdmModeLevel' and CoAdmMode like '%|$AdmModeType|%' and CfCoId in (SELECT `PrefAdmCoId` FROM `AdmModePref` WHERE `PrefSnNo`='$sel_session' AND `PrefAdmModeId`='$AdmModeId' AND `PrefAdmMode`='$AdmModeType' AND `PrefAdmStat`='1') ","1","0","","form-control input-sm",$disabled,'ajax_combo3("EntExmFeeMasterSave.php","#PreAdmFeeConfig","#ShowList","",".body_overlay","ShowList")',"","","","1",$IsAcad,$IsExam,$IsBoth,$IsLevel,$AllId,$AllLabel,$NoDept,$IsLabel,$selectAllActive,$multicheckbox); 
}
elseif($_REQUEST['spcl_value']=='ShowList')
{
    if(!empty($AdmModeId) and $ActionTyp=='1')
    {
        include 'EntExmFeeMasterTbl.php';
    }
    elseif(!empty($sel_course) and $ActionTyp=='2')
    {
        include 'EntExmFeeMasterTbl.php';
    }
}
elseif($_REQUEST['spcl_value']=='Btn_save')
{
    $ArrBlank=["sel_session","AdmModeType","AdmModeLevel","AdmModeId"];
    if($ActionTyp=='2')
    {
        array_push($ArrBlank,"sel_faculty","sel_course");
    }
    foreach($ArrBlank as $Element)
    {
       if(empty($$Element))
       {
            new_alert('fa fa-warning', 'WARNING', 'Please Select All Fields ...!', 'Red', 'close','','','','',$Element); exit();
       }
    }
    unset($ArrAmount1); unset($ArrAmount2);
    foreach($ArrCdId as $SingleCdId)
    {
        foreach($ArrCatId as $SingleCatId)
        {
            $Amount1PostVar='AMT1_'.$SingleCdId.'_'.$SingleCatId;
            $Amount2PostVar='AMT2_'.$SingleCdId.'_'.$SingleCatId;
            $ArrAmount1[]=$Amount1=$_POST[$Amount1PostVar];
            $ArrAmount2[]=$Amount2=$_POST[$Amount2PostVar];
        }
    }
    $ArrAmount1=array_filter($ArrAmount1);
    $ArrAmount2=array_filter($ArrAmount2);
    if(empty($ArrAmount1) and empty($ArrAmount2) and $mode=='fresh')
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select Atleast One Fees Configuration Details ...!', 'Red', 'close','','','','',$Element); exit();
    }
    $NotAcceptedValue=array('','0.00');
    if($ActionTyp=='2')
    {
        $UpdCondi=" and FeeConfCoId='$sel_course' " ;
        $FeeConfCoIdVal=$sel_course;
    }
    else{
        $UpdCondi=" and FeeConfCoId='0' " ;
        $FeeConfCoIdVal=0;
    }
  
    foreach($ArrCdId as $SingleCdId)
    {
        foreach($ArrCatId as $SingleCatId)
        {
            $Amount1PostVar='AMT1_'.$SingleCatId.'_'.$SingleCdId;
            $Amount2PostVar='AMT2_'.$SingleCatId.'_'.$SingleCdId;
            $Amount1=$_POST[$Amount1PostVar];
            $Amount2=$_POST[$Amount2PostVar];

            $HidAmount1=$_POST['HidAMT1_'.$SingleCatId.'_'.$SingleCdId];
            $HidAmount2=$_POST['HidAMT2_'.$SingleCatId.'_'.$SingleCdId];

            if(!empty($Amount1) or !empty($Amount2) or !empty($HidAmount2) or !empty($HidAmount1))
            {
                if($HidAmount1!=$Amount1 or $HidAmount2!=$Amount2)
                {
                   $UpdPreAdmFeeConfig="update PreAdmFeeConfig set FeeConfStat='0' where FeeConfSnNo='$sel_session' and FeeConfAdmModeId='$AdmModeId' and FeeConfDtType='$SingleCdId' and FeeConfFor='$SingleCatId' and FeeConfStat='1' $UpdCondi ";
                    $ResUpdPreAdmFeeConfig=fexecute($UpdPreAdmFeeConfig);
                   
                    if(!in_array($Amount1,$NotAcceptedValue) or !in_array($Amount2,$NotAcceptedValue))
                    {
                       $SqlPreAdmFeeConfig="INSERT INTO `PreAdmFeeConfig`(`FeeConfSnNo`, `FeeConfAdmModeId`, `FeeConfDtType`, `FeeConfFor`, `FeeConfAmount1`, `FeeConfAmount2`, `FeeConfStat`, `EntryStat`, `EntryBy`, `EntryTime`,`FeeConfCoId`) VALUES ('$sel_session','$AdmModeId','$SingleCdId','$SingleCatId','$Amount1','$Amount2','1','E','$login_id','$TimeStamp','$FeeConfCoIdVal')";
                        $ResPreAdmFeeConfig=fexecute($SqlPreAdmFeeConfig);
                    }
                }
              
            }
           
        }
    }
    ?><script>ajax_combo3("EntExmFeeMasterSave.php","#PreAdmFeeConfig","#ShowList","",".body_overlay","ShowList")</script><?
    if($ResUpdPreAdmFeeConfig and $ResPreAdmFeeConfig)
    {
        new_alert('fa fa-check', 'Success', ' Fees Configuration Details  Added Successfully...!', 'Green', 'close','','','','',''); exit(); 
    }
    elseif($ResUpdPreAdmFeeConfig and !$ResPreAdmFeeConfig)
    {
        new_alert('fa fa-check', 'Success', ' Fees Configuration Details Removed Successfully...!', 'Green', 'close','','','','',''); exit(); 
    }
    else {
        new_alert('fa fa-warning', 'WARNING', 'Something Went Wrong Please Try Again...!', 'Red', 'close','','','','',''); exit(); 
    }
    

}