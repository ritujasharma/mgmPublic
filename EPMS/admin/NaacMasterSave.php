<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
$SnSrNo=GetSnSrNo($sel_session);

if($_REQUEST['spcl_value']=='Session')
{
    $ValidArray=['NMCode','NMDesc'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    include("NaacMasterTbl.php");
	exit();
}
if($_REQUEST['spcl_value']=='SaveNaac')
{
    $ValidArray=['sel_session','NMCode','NMDesc'];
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
        $chkDup=get_val("select NMId from NaacMaster where NMSnNo='$sel_session' and NMStat='1' limit 1","NMId");
        if($chkDup!='')
        {
            $ValidArray=['sel_session','NMCode','NMDesc'];
            foreach($ValidArray as $HtmlEle)
            {
                ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
            } 
            new_alert('fa fa-warning', 'WARNING', 'NAAC Session Already In Use...!', 'Red', 'close','','','','');
            include("NaacMasterTbl.php");
            exit();
        }
        else
        {
            $InserNacMaster="INSERT INTO `NaacMaster`(`NMId`, `NMSnNo`, `NMSnSrNo`, `NMCode`, `NMDesc`, `NMStat`, `EntryBy`, `EntryStat`, `EntryTime`) VALUES ('','$sel_session','$SnSrNo','$NMCode','$NMDesc','1','$login_id','E','$TimeStamp')";
            $ResInsert=fexecute($InserNacMaster);
            $ValidArray=['sel_session','NMCode','NMDesc'];
            foreach($ValidArray as $HtmlEle)
            {
                ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
            }
            if($ResInsert)
			{
                new_alert('fa fa-success', 'Success', 'NAAC Master Details Saved Successfully...!', 'Green', 'close','','','','');
                include("NaacMasterTbl.php");
				exit();
			}
            else
            {
				new_alert('fa fa-warning', 'WARNING', 'Unable To Save NAAC Master Details...!', 'Red', 'close','','','','');
				exit();
			}
        }
        
    }
}
elseif($_REQUEST['spcl_value']=='DltNaac')
{
    $del_id=$_REQUEST['del_id'];
    $SqlDelet="update NaacMaster set NMStat='0' where NMId='$del_id' limit 1";
    $ResDlt=fexecute($SqlDelet);
    $ValidArray=['NMCode','NMDesc'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    ?><script>$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("NaacMasterSave.php","#NaacFrm","#ShowTbl","",".body_overlay","SaveNaac");');
    </script><?
    if($ResDlt)
    {
        include("NaacMasterTbl.php");
        new_alert('fa fa-success', 'Success', 'NAAC Details Deleted Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else {
        
        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete NAAC Details...!', 'Red', 'close','','','','');
        exit();
    }
   
   
}
elseif($_REQUEST['spcl_value']=='EditNaac')
{
    $del_id=$_REQUEST['del_id'];
    $SqlEdit="select * from NaacMaster where NMId='$del_id' and NMStat='1'";
    $ResultEdit=fexecute($SqlEdit);
    $GetReuslt=farray_fetch($ResultEdit);
    extract($GetReuslt);
    $sel_session=$NMSnNo;
    $ValidArray=['sel_session','NMCode','NMDesc'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
    }

    ?>
	<script>$("#btn_save").val("Update");
    $('#btn_save').attr('onclick','return ajax_combo3("NaacMasterSave.php","#NaacFrm","#ShowTbl","",".body_overlay","update_Naac","<? echo $NMId; ?>");');</script><?
    include("NaacMasterTbl.php");
    exit();  
}
elseif($_REQUEST['spcl_value']=='update_Naac')
{
    $del_id=$_REQUEST['del_id'];
    $ValidArray=['sel_session','NMCode','NMDesc'];
    foreach($ValidArray as $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			include("NaacMasterTbl.php");
			exit();
        }
    }
  
    
        $UpdateSql="update NaacMaster set NMSnNo='$sel_session' , NMCode='$NMCode', NMDesc='$NMDesc' where NMId='$del_id' limit 1";
        $ResUpdate=fexecute($UpdateSql);
        $ValidArray=['sel_session','NMCode','NMDesc'];
        foreach($ValidArray as $HtmlEle)
        {
            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
        }
        ?><script>$("#btn_save").val("Save");
        $('#btn_save').attr('onclick','return ajax_combo3("NaacMasterSave.php","#NaacFrm","#ShowTbl","",".body_overlay","SaveNaac");');
        </script><?
        
        if($ResUpdate)
        {
            new_alert('fa fa-success', 'Success', 'NAAC Master Details Updated Successfully...!', 'Green', 'close','','','','');
            include("NaacMasterTbl.php");
            exit();
        }
        else
        {
            new_alert('fa fa-warning', 'WARNING', 'Unable To Update NAAC MAster Details...!', 'Red', 'close','','','','');
            exit();
        }
    
    
}
/* elseif($_REQUEST['spcl_value']=='ShowList')
{

    include("NaacMasterTbl.php");
    
} */

?>