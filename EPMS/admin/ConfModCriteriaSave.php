<?php
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];
if($SpclValue=="ModType")
{
    ?><script>
    ajax_combo3("ConfModCriteriaSave.php","#Configmod","#ShowList","",".body_overlay","ShowTable");
   </script><?
}
elseif($SpclValue=="SaveConfig")
{
    $ValidArray=['ModCriId', 'ModFromValue', 'ModToValue'];
    foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            $SaveDetails="False";
            exit();
        }
    }
    $GetFromValue=get_val("select ModFromValue from ModCriteriaChild where  ModCriId='$ModCriId' and ModChildStat='1' limit 1","ModFromValue");
    $GetToValue=get_val("select ModToValue from ModCriteriaChild where  ModCriId='$ModCriId' and ModChildStat='1'  limit 1","ModToValue");
    $GetMinNumber=get_val("select MIN(ModFromValue) as minval from ModCriteriaChild where ModCriId='$ModCriId' and ModChildStat='1'","minval");
    $GetMaxNumber=get_val("select max(ModToValue) as maxval from ModCriteriaChild where ModCriId='$ModCriId' and ModChildStat='1'","maxval");
   
    /* $one=5.00;$two=10.00;
    $numbers = range($GetFromValue, $GetToValue);
    foreach ($numbers as $number) 
    {
        echo $number." \n";
    } */
    if($SaveDetails!="False")
    {
        $chkDupFrom=get_val("select ModFromValue from ModCriteriaChild where ModFromValue='$ModFromValue' limit 1","ModFromValue");
        $chkDupTo=get_val("select ModToValue from ModCriteriaChild where ModToValue='$ModToValue' limit 1","ModToValue");
        
        if($ModFromValue>=$ModToValue)
        {
            $ArrBlank=['ModFromValue'];
            foreach($ArrBlank as $Element)
            {
                ?><script>$("#<?echo $Element;?>").val("");</script><?
            }
            new_alert('fa fa-warning', 'WARNING', 'Criteria From Value Should be less than To Value...!', 'Red', 'close','','','','');
            exit();
        }
        elseif($chkDupFrom!='' or $chkDupTo!='')
        {
            $ArrBlank=['ModFromValue','ModToValue'];
            foreach($ArrBlank as $Element)
            {
                ?><script>$("#<?echo $Element;?>").val("");</script><?
            }
            new_alert('fa fa-warning', 'WARNING', 'Enter Valid Moderation Criteria...!', 'Red', 'close','','','','');
            exit();
        }
        elseif(($ModFromValue>=$GetMinNumber && $ModFromValue<=$GetMaxNumber) or ($ModToValue>=$GetMinNumber && $ModToValue<=$GetMaxNumber))
        {
            //echo "alraedi in between";
            $ArrBlank=['ModFromValue','ModToValue'];
            foreach($ArrBlank as $Element)
            {
                ?><script>$("#<?echo $Element;?>").val("");</script><?
            }

            new_alert('fa fa-warning', 'WARNING', 'Already Assigned...!', 'Red', 'close','','','','');
            exit();
        }
       /*  elseif($ModFromValue<=$GetToValue)
        {
            $ArrBlank=['ModFromValue'];
            foreach($ArrBlank as $Element)
            {
                ?><script>$("#<?echo $Element;?>").val("");</script><?
            }

            new_alert('fa fa-warning', 'WARNING', 'Enter Valid Moderation Criteriaaaaa...!', 'Red', 'close','','','','');
            exit();
        } */
        else
        {
           // echo "insert"; die();
            $InsertChild="INSERT INTO `ModCriteriaChild`(`ModCriId`, `ModFromValue`, `ModToValue`, `ModChildStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$ModCriId', '$ModFromValue', '$ModToValue', '1', 'E', '$login_id', '$TimeStamp')";
            $ResInsert=fexecute($InsertChild);
            $ValidArray=['ModFromValue', 'ModToValue'];
            foreach($ValidArray as $HtmlEle)
            {
                ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
            }
            ?><script>
            ajax_combo3("ConfModCriteriaSave.php","#Configmod","#ShowList","",".body_overlay","ShowTable");
           </script><?
           if($ResInsert)
           {
               new_alert('fa fa-success', 'Success', 'Criteria Details Saved successfully...!', 'Green', 'close','','','','');
               ?><script>
               ajax_combo3("ConfModCriteriaSave.php","#Configmod","#ShowList","",".body_overlay","ShowTable");
               </script><?
               exit();
           }
           else 
           {
               new_alert('fa fa-warning', 'WARNING', 'Unable To Saved Criteria Details ...!', 'Red', 'close','','','','');
               exit();
           }
        }
    }
}
elseif($SpclValue=="EditCriteria")
{
    $del_id=$_REQUEST['del_id'];
    $SqlEdit="select * from ModCriteriaChild where ModChildId='$del_id'";
    $ResEdit=fexecute($SqlEdit);
    $GetRes=farray_fetch($ResEdit);
    extract($GetRes);

    $ValidArray=['ModCriId', 'ModFromValue', 'ModToValue'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
    }
    
    ?><script>$("#BtnSave").val("Update");
    $('#BtnSave').attr('onclick','return ajax_combo3("ConfModCriteriaSave.php","#Configmod","#SaveMessage","",".body_overlay","UpdateCriteria","<? echo $ModChildId; ?>");');
    </script><?
    exit();
}
elseif($SpclValue=="UpdateCriteria")
{
    $del_id=$_REQUEST['del_id'];
    $ValidArray=['ModCriId', 'ModFromValue', 'ModToValue'];
    foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }
    $chkDupFrom=get_val("select ModChildId from ModCriteriaChild where ModFromValue='$ModFromValue' and ModChildId!='$del_id' limit 1","ModChildId");
    $chkDupTo=get_val("select ModChildId from ModCriteriaChild where ModToValue='$ModToValue' and ModChildId!='$del_id' limit 1","ModChildId");


    if($ModFromValue>=$ModToValue)
    {
        $ArrBlank=['ModFromValue','ModToValue'];
        foreach($ArrBlank as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");</script><?
        }
        new_alert('fa fa-warning', 'WARNING', 'Criteria From Value Should be less than To Value...!', 'Red', 'close','','','','');
        exit();
    }
    elseif($chkDupFrom!='' or $chkDupTo!='')
    {
        $ArrBlank=['ModFromValue','ModToValue'];
        foreach($ArrBlank as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");</script><?
        }
        new_alert('fa fa-warning', 'WARNING', 'Enter Valid Moderation Criteria(duplicate)...!', 'Red', 'close','','','','');
        exit();
    }
    else
    {
       // echo "update"; die();
        $UpdateCriteria="update ModCriteriaChild set ModCriId='$ModCriId' , ModFromValue='$ModFromValue', ModToValue='$ModToValue', EntryStat='E', EntryBy='$login_id' ,EntryTime='$TimeStamp'  where ModChildId='$del_id' limit 1";
        $ResUpdate=fexecute($UpdateCriteria);
        $ValidArray=['ModFromValue', 'ModToValue'];
        foreach($ValidArray as $HtmlEle)
        {
            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
        }
        ?><script>$("#BtnSave").val("Save");
        $('#BtnSave').attr('onclick','return ajax_combo3("ConfModCriteriaSave.php","#Configmod","#SaveMessage","",".body_overlay","SaveConfig");');
        </script><?
        if($ResUpdate)
        {
            new_alert('fa fa-success', 'Success', 'Criteria Details Updated successfully...!', 'Green', 'close','','','','');
            ?><script>
            ajax_combo3("ConfModCriteriaSave.php","#Configmod","#ShowList","",".body_overlay","ShowTable");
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
elseif($SpclValue=="DltChId")
{
    $DltCriChild="update ModCriteriaChild set ModChildStat='0' where ModChildId='$SpclId' limit 1";
    $ResDlt=fexecute($DltCriChild);
    $ValidArray=['ModFromValue', 'ModToValue'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    if($ResDlt)
    {
        ?><script>
        ajax_combo3("ConfModCriteriaSave.php","#Configmod","#ShowList","",".body_overlay","ShowTable");
        </script><?
        new_alert('fa fa-warning', 'WARNING', 'Criteria Details Deleted Successfully...!', 'Red', 'close','','','','');
        exit();
    }
    else {
        ?><script>
        ajax_combo3("ConfModCriteriaSave.php","#Configmod","#ShowList","",".body_overlay","ShowTable");
        </script><?
        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Criteria Details...!', 'Red', 'close','','','','');
        exit();
    }
}
elseif($SpclValue=="ShowTable")
{
    require("ConfModCriteriaTbl.php");
}
?>