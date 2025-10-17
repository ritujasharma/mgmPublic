<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");

extract($_POST);
$del_id=$_REQUEST['del_id'];

?><script>$(".abc").hide();</script><?

if($_GET['spcl_value']=='MaxOrder')
{
    ?><script>$(".abc").hide();</script><?
	$GetMaxFhOrder=0;
	$GetMaxFhOrder=get_val("SELECT MAX(FhOrder) as count from CtFeedbackHeads where ParticularsStat='1' and EntryStat='E' limit 1","count");
	$FhOrder=$GetMaxFhOrder+1;
	?> 
		<label>Partculars Order<span style="color:red">*</span></label>
	    <input type="text" name="FhOrder" id="FhOrder" value="<?echo $FhOrder;?>" class="form-control input-sm" >
	<?
}
elseif($_GET['spcl_value']=='SaveFeedBackMaster')
{
	$ValidArray=['FhOrder','Particulars'];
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
        $SqlFeedBackHead="INSERT INTO `CtFeedbackHeads` (`FhOrder`, `Particulars`, `ParticularsStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$FhOrder', '$Particulars','1','E', '$login_id', '$TimeStamp')";
        $ResFeedBackHead=fexecute($SqlFeedBackHead);
        if($ResFeedBackHead)
        {
        	$ArrBlank=["Particulars"];
        	foreach ($ArrBlank as $Element) 
        	{
        		?><script>$("#<?echo $Element;?>").val("");</script><?
        	}
           	new_alert('fa fa-success', 'SUCCESS', 'Details Save Successfully...!', 'Green', 'close','','','','');
            ?>
            <script>
                ajax_combo3("FeedBackMasterSave.php","#FeedBackForm","#FeedBackMaster_List","",".body_overlay","ShowFeedBackMasterList");
            </script>
            <?
        }
        else
        {
            new_alert('fa fa-warning', 'WARNING', 'Unable To Save Details...!', 'Red', 'close','','','','');
			exit();
        }
        ?>
        <script type="text/javascript">
            ajax_combo3("FeedBackMasterSave.php","#FeedBackForm","#ParticularsOrderDiv","",".body_overlay","MaxOrder");
        </script>
        <?
    }
}
elseif($_GET['spcl_value']=='ShowFeedBackMasterList')
{
	require("FeedBackMasterTbl.php");
}
elseif($_GET['spcl_value']=='EditFeedBackMaster')
{
    $EditId = $del_id;
    $EditSql = "select * from CtFeedbackHeads where FhId='$EditId' and ParticularsStat='1' limit 1";
    $EditRes = fexecute($EditSql);
    $EditRow = farray_fetch($EditRes);
    extract($EditRow);
    $ArrHtmEle=['Particulars'];
    foreach($ArrHtmEle as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("<? echo $$Element; ?>");</script><?
    }
    ?>
    <script>
        $("#btn_save").val("Update");
        $('#btn_save').attr('onclick','return ajax_combo3("FeedBackMasterSave.php","#FeedBackForm","#FeedBackMaster_List","",".body_overlay","UpdateFeedBackMasterList","<? echo $FhId; ?>");');
        ajax_combo3("FeedBackMasterSave.php","#FeedBackForm","#FeedBackMaster_List","",".body_overlay","ShowFeedBackMasterList");
    </script>
    <?
    exit();  
}
elseif($_GET['spcl_value']=='UpdateFeedBackMasterList')
{
    $del_id=$_REQUEST['del_id'];
    $ValidArray=['Particulars'];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            ?>
                <script>
                    ajax_combo3("FeedBackMasterSave.php","#FeedBackForm","#FeedBackMaster_List","",".body_overlay","ShowFeedBackMasterList");
                </script>
            <?
            exit();
        }
    }
    $UpdSql="Update CtFeedbackHeads set Particulars='$Particulars' where FhId='$del_id' limit 1";
    $UpdRes = fexecute($UpdSql);
    $ArrBlank=["Particulars"];
    foreach ($ArrBlank as $Element) 
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?>
    <script>
        $("#btn_save").val("Save");
        $('#btn_save').attr('onclick','return ajax_combo3("FeedBackMasterSave.php","#FeedBackForm","#FeedBackMaster_List","",".body_overlay","SaveFeedBackMaster");');
        ajax_combo3("FeedBackMasterSave.php","#FeedBackForm","#ParticularsOrderDiv","",".body_overlay","MaxOrder");
        ajax_combo3("FeedBackMasterSave.php","#FeedBackForm","#FeedBackMaster_List","",".body_overlay","ShowFeedBackMasterList");
    </script>
    <?
    if($UpdRes)
    {
        new_alert('fa fa-success', 'Success', 'Details Updated Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Update Details...!', 'Red', 'close','','','','');
        exit();
    }
}
elseif($_GET['spcl_value']=='DelFeedBackMaster')
{
    $DelSql = "Update CtFeedbackHeads set ParticularsStat='0' where FhId='$del_id' limit 1"; 
    $DelRes = fexecute($DelSql);
    $ArrBlank=["Particulars"];
    foreach ($ArrBlank as $Element) 
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?>
    <script>
        ajax_combo3("FeedBackMasterSave.php","#FeedBackForm","#ParticularsOrderDiv","",".body_overlay","MaxOrder");
        ajax_combo3("FeedBackMasterSave.php","#FeedBackForm","#FeedBackMaster_List","",".body_overlay","ShowFeedBackMasterList");
       /* $("#btn_save").val("Save");
        $('#btn_save').attr('onclick','return ajax_combo3("FeedBackMasterSave.php","#FeedBackForm","#FeedBackMaster_List","",".body_overlay","SaveFeedBackMaster");');*/
    </script>
    <?
    if($DelRes)
    {
        new_alert('fa fa-success', 'Success', 'Details Deleted Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Details...!', 'Red', 'close','','','','');
        exit();
    }
}
elseif ($_REQUEST['spcl_value']=='GriHeadType') 
{

    $ArrBlank=["Gri_SHType"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $CdSpFlag = get_val("select CdCode from codes where CdType='GR_HTYPE' and CdId='$Gri_HType' limit 1","CdCode");
    $condition = " and CdSpFlag='$CdSpFlag'";
    SelectCodes($condition,"1","form-control input-sm","Gri_SHType",'ajax_combo3("FeedBackMasterSave.php","#FeedBackForm","#ParticularList","",".body_overlay","GriSubHeadType")',"1","Sub Type Of Feedback","GR_SHTYPE","","");
    $condition= '';
}
elseif($_REQUEST['spcl_value']=='GriSubHeadType') 
{   
   ?>
    <script>
        ajax_combo3("FeedBackMasterSave.php","#FeedBackForm","#ParticularList","",".body_overlay","ShowParticularList");
    </script>
    <? 
}
elseif($_GET['spcl_value']=='ShowParticularList')
{
    if ($Gri_SHType!='') 
    {
       require("FeedbackParticularList.php");
    }
}
elseif($_GET['spcl_value']=='AssignParticular')
{
    $ValidArray=['Gri_HType','Gri_SHType'];

    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        { 
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            ?>
                <script>
                    ajax_combo3("FeedBackMasterSave.php","#FeedBackForm","#ParticularList","",".body_overlay","ShowParticularList");
                </script>
            <?
            exit();
        }
    }

    $FHeadTyp = $Gri_HType;    
    $FSubHTyp = $Gri_SHType;   

    $GetFMasterId = get_val("SELECT count(FmId) as Cnt FROM `CtFeedbackMaster` where FeedHeadTyp='$FHeadTyp' and FeedSubHTyp ='$FSubHTyp' and FeedMStat='1' and EntryStat='E'","Cnt");
    if ($GetFMasterId>0) 
    {
        $GetMasterSql = "SELECT FmId FROM `CtFeedbackMaster` where FeedHeadTyp='$FHeadTyp' and FeedSubHTyp ='$FSubHTyp' and FeedMStat='1' and EntryStat='E'";
        $ResMasterSql = fexecute($GetMasterSql);
        unset($AllArrFhId);
        while($RowMasterSql = farray_fetch($ResMasterSql))
        {
            $FmId = $RowMasterSql['FmId'];
            $GetChildSql = "SELECT FhId from CtFeedbackMasterChild where FmId='$FmId' and FbStat='1' and EntryStat='E'";
            $ResChildSql = fexecute($GetChildSql);
            unset($ArrayFhId);
            while($RowChildSql = farray_fetch($ResChildSql))
            {
                $ArrayFhId[]=$RowChildSql['FhId'];
            }
            $AllArrFhId = array_merge($ArrayFhId);
            $ImplodeFhId = implode(',', $AllArrFhId);
        }
    }
    
    $GetPrevAssignCount = get_val("SELECT count(*) as cnt from CtAssignFeedbackHeads where FHeadTyp='$FHeadTyp' and FSubHTyp='$FSubHTyp' and AssFhStat='1' and EntryStat='E'","cnt");
    if ($GetPrevAssignCount>"0") 
    {
        if ($ImplodeFhId!="") 
        {
            $ExcludeFhId = " and FhId NOT IN ($ImplodeFhId)";
        }
        $DelAssignSql = "DELETE from CtAssignFeedbackHeads where FHeadTyp='$FHeadTyp' and FSubHTyp='$FSubHTyp' and AssFhStat='1' and EntryStat='E' $ExcludeFhId";
        $DelAssignRes = fexecute($DelAssignSql);
    }

    foreach ($ArrFhId as $key => $EachFhId) 
    {
        $AssignSql="INSERT into CtAssignFeedbackHeads ( `FhId`, `FHeadTyp`, `FSubHTyp`, `AssFhStat`, `EntryStat`, `EntryBy`, `EntryTime`) values ('$EachFhId','$FHeadTyp','$FSubHTyp','1','E', '$login_id', '$TimeStamp')";
        $AssignRes=fexecute($AssignSql);
    }
    if($AssignRes)
    {
        ?>
        <script>
            ajax_combo3("FeedBackMasterSave.php","#FeedBackForm","#ParticularList","",".body_overlay","ShowParticularList");
        </script>
        <?
        new_alert('fa fa-success', 'Success', 'Particulars Assigned To Feedback Heads Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else 
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Assign Particulars To Feedback Heads...!', 'Red', 'close','','','','');
        exit();
    }
}
?>
