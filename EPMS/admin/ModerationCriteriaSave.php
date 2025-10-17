<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];

if($SpclValue=="SaveCriteria")
{
    $ValidArray=['ModCriName', 'ModCriDesc', 'ModCriStat'];
    foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            $SaveDetails="False";
            exit();
        }
    }
    if($SaveDetails!="False")
    {
        $chkDup=get_val("select ModCriName from ModCriteriaMaster where ModCriName='$ModCriName' limit 1","ModCriName");
        if($chkDup!='')
        {
            $ArrBlank=['ModCriName'];
            foreach($ArrBlank as $Element)
            {
                ?><script>$("#<?echo $Element;?>").val("");</script><?
            }
            new_alert('fa fa-warning', 'WARNING', 'Criteria Name Already In Use...!', 'Red', 'close','','','','');
            exit();
        }
        else
        {
            $InsModCriteria="INSERT INTO `ModCriteriaMaster`(`ModCriName`, `ModCriDesc`, `ModCriStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$ModCriName', '$ModCriDesc', '$ModCriStat', 'E', '$login_id', '$TimeStamp')";
            $ResModCriteria=fexecute($InsModCriteria);
            $ValidArray=['ModCriName', 'ModCriDesc', 'ModCriStat'];
            foreach($ValidArray as $HtmlEle)
            {
                ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
            }
            ?><script>
            ajax_combo3("ModerationCriteriaSave.php","#ModCriForm","#ShowList","",".body_overlay","ShowCriteriaList");
           </script><?
           if($ResModCriteria)
           {
               new_alert('fa fa-success', 'Success', 'Criteria Details Saved successfully...!', 'Green', 'close','','','','');
               ?><script>
                ajax_combo3("ModerationCriteriaSave.php","#ModCriForm","#ShowList","",".body_overlay","ShowCriteriaList");
               </script><?
               exit();
           }
           else {
               new_alert('fa fa-warning', 'WARNING', 'Unable To Saved Criteria Details ...!', 'Red', 'close','','','','');
               exit();
           }
        }
    } 
}
elseif($SpclValue=="EditCriteria")
{
    $del_id=$_REQUEST['del_id'];
    $SqlEdit="select * from ModCriteriaMaster where ModCriId='$del_id'";
    $ResEdit=fexecute($SqlEdit);
    $GetRes=farray_fetch($ResEdit);
    extract($GetRes);

    $ValidArray=['ModCriName', 'ModCriDesc', 'ModCriStat'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
    }
    
    ?><script>$("#BtnSave").val("Update");
    $('#BtnSave').attr('onclick','return ajax_combo3("ModerationCriteriaSave.php","#ModCriForm","#SaveMessage","",".body_overlay","UpdateSchema","<? echo $ModCriId; ?>");');
    </script><?
    exit();
}
elseif($SpclValue=="UpdateSchema")
{
    $del_id=$_REQUEST['del_id'];
    $ValidArray=['ModCriName', 'ModCriDesc', 'ModCriStat'];
    foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }  
    $chkDup=get_val("select ModCriId from ModCriteriaMaster where ModCriId!='$del_id' and ModCriName='$ModCriName' limit 1","ModCriId");
    if($chkDup and $ModCriName!='')
    {
        $ValidArray=['ModCriName'];
        foreach($ValidArray as $HtmlEle)
        {
            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
            new_alert('fa fa-warning', 'WARNING', 'Criteria Name Already In Use...!', 'Red', 'close','','','','');
            exit();
        }
    }
    else
    {
        $UpdateCriteria="update ModCriteriaMaster set ModCriName='$ModCriName' , ModCriDesc='$ModCriDesc', ModCriStat='$ModCriStat', EntryStat='E', EntryBy='$login_id' ,EntryTime='$TimeStamp'  where ModCriId='$del_id' limit 1";
        $ResUpdate=fexecute($UpdateCriteria);
        $ValidArray=['ModCriName', 'ModCriDesc', 'ModCriStat'];
        foreach($ValidArray as $HtmlEle)
        {
            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
        }
        ?><script>$("#BtnSave").val("Save");
        $('#BtnSave').attr('onclick','return ajax_combo3("ModerationCriteriaSave.php","#ModCriForm","#SaveMessage","",".body_overlay","SaveCriteria");');
        </script><?
        if($ResUpdate)
        {
            new_alert('fa fa-success', 'Success', 'Criteria Details Updated successfully...!', 'Green', 'close','','','','');
            ?><script>
            ajax_combo3("ModerationCriteriaSave.php","#ModCriForm","#ShowList","",".body_overlay","ShowCriteriaList");
            </script><?
            exit();
        }
        else 
        {
            new_alert('fa fa-warning', 'WARNING', 'Unable To Update Criteria Details ...!', 'Red', 'close','','','','');
            exit();
        }
    }
}
elseif($SpclValue=="Deleteid")
{
    $del_id=$_REQUEST['del_id'];
    $SqlDlt="update ModCriteriaMaster set ModCriStat='0' where ModCriId='$del_id' limit 1";
   $ResDlt=fexecute($SqlDlt);
   $ValidArray=['ModCriName', 'ModCriDesc', 'ModCriStat'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    if($ResDlt)
    {
        ?><script>
        ajax_combo3("ModerationCriteriaSave.php","#ModCriForm","#ShowList","",".body_overlay","ShowCriteriaList");
        </script><?
        new_alert('fa fa-warning', 'WARNING', 'Criteria Details Deleted Successfully...!', 'Red', 'close','','','','');
        exit();
    }
    else {
        ?><script>
        ajax_combo3("ModerationCriteriaSave.php","#ModCriForm","#ShowList","",".body_overlay","ShowCriteriaList");
        </script><?
        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Criteria Details...!', 'Red', 'close','','','','');
        exit();
    }
   

}
elseif($SpclValue=="ShowCriteriaList")
{
    require("ModerationCriteriaTbl.php");
}
?>