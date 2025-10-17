<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");

extract($_POST);
$del_id=$_REQUEST['del_id'];
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$uniq_id=$_SESSION['uniq_id'];

?><script>$(".abc").hide();</script><?

/*$QuerySub="select * from ExamForms where EfFormNo='$FormNo' and  EfRgId='$RgNo'";
$ResQ=fexecute($QuerySub);
unset($ArrEsId);
while ($SubData=farray_fetch($ResQ)) 
{
    extract($SubData);
    $ArrEsId = array_filter(explode("|",$EfAprEsId)); 
    $sel_branch=$EfStrId;
    $EmId=$EfEmId;
}*/

$GetFormNo = get_val("SELECT FormNo from `icrregnforms` WHERE  `StuId`='$StuId' and `RgNo`='$RgNo' and EmId='$EmId'  limit 1","FormNo");

$QuerySub="select * from ExamForms where EfFormNo='$GetFormNo' and  EfRgId='$RgNo' and EfEmId='$EmId'";
$ResQ=fexecute($QuerySub);
unset($ArrEsId);
$SubData=farray_fetch($ResQ);
extract($SubData);
$ArrEsId = array_filter(explode("|",$EfAprEsId));
$sel_branch = $EfStrId;
$EmId = $EfEmId;

if ($_REQUEST['spcl_value']=='GriHeadType') 
{
	?><script>$("#DivSubject").hide();</script><?
	?><script>$("#DivGrivType").hide();</script><?
	?><script>$("#DivGrivDesc").hide();</script><?

    $ArrBlank=["Gri_SHType","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	$CdSpFlag = get_val("select CdCode from codes where CdType='GR_HTYPE' and CdId='$Gri_HType' limit 1","CdCode");
	$condition = " and CdSpFlag='$CdSpFlag'";
	SelectCodes($condition,"1","form-control input-sm","Gri_SHType",'ajax_combo3("StuFeedBackFrmSave.php","#StuFeedBckFrm","#DivSubject","",".body_overlay","GriSubHeadType")',"1","Sub Type Of Feedback","GR_SHTYPE","","");
	$condition= '';
}
elseif($_REQUEST['spcl_value']=='GriSubHeadType') 
{   
	?><script>$("#DivSubject").hide();</script><?
	?><script>$("#DivGrivType").hide();</script><?
	?><script>$("#DivGrivDesc").hide();</script><?
    $ArrBlank=["sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if ($Gri_HType==3 and $Gri_SHType==5) 
    {
        ?><script>$("#DivSubject").show();</script><?
        $condition = " and EsId IN ( '" . implode($ArrEsId, "', '") . "' )";
        select_subject("1","1","","form-control input-sm","",$condition,'ajax_combo3("StuFeedBackFrmSave.php","#StuFeedBckFrm","#DivGrivType","",".body_overlay","Subject")',"");
        $condition='';
    }
    else 
    {
        ?>
        <script>
            ajax_combo3("StuFeedBackFrmSave.php","#StuFeedBckFrm","#ShowList","",".body_overlay","ShowGrivList");
        </script>
        <? 
    }
}
elseif ($_REQUEST['spcl_value']=='Subject') 
{
	?><script>$("#DivGrivType").hide();</script><?
	?><script>$("#DivGrivDesc").hide();</script><?
    ?><script>$("#DivSubject").show();</script><?
    $ArrBlank=["GId","TypeOfG","GQuery"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if ($Gri_SHType==5 and $sel_subject!='') 
    {
        ?><script>$("#DivGrivType").show();</script><?
        $TypeOfG = get_val("select TypeOfG from Grievance where RgNo='$RgNo' and EsId='$sel_subject' and EntryStat='1' limit 1","TypeOfG");
        ///echo $condi = " and CdId IN (".implode(',', $ArrTypeOfG).")";
        $condi = " and CdId ='$TypeOfG'";
        SelectCodes($condi,"1","form-control input-sm","TypeOfG",'ajax_combo3("StuFeedBackFrmSave.php","#StuFeedBckFrm","#DivGrivDesc","",".body_overlay","GrivType")',"1","Type Of Grievance ","G_TYPE","","");
    }
}
elseif($_REQUEST['spcl_value']=='GrivType')
{	
    if ($Gri_SHType==5 and $sel_subject!='') 
    {
        $SqlGrivence = "select * from Grievance where TypeOfG='$TypeOfG' and RgNo='$RgNo' and EsId='$sel_subject' and EntryStat='1'";
        $ResGrivence = fexecute($SqlGrivence);
        while($GetGrivence = farray_fetch($ResGrivence))
        {
            extract($GetGrivence);
            ?>
            <div class="col-md-2">
            	<label>Grivence No</label>
            	<input type="text"  class="form-control input-sm"  name="GId" id="GId" value="<?echo $GId;?>" readonly>
        	</div>
            <div class="col-md-2">
	            <label id="lblGQuery">Grivence Description</label>
	            <textarea   class="form-control input-sm"  name="GQuery"  id="GQuery" disabled="disabled"><?echo $GQuery;?></textarea>
	        </div>
            <?
        }
        if ($GId!='' and $GQuery!='') 
        {
	        ?><script>$("#DivSubject").show();</script><?
	        ?><script>$("#DivGrivType").show();</script><?
	        ?><script>$("#DivGrivDesc").show();</script><?
            ?>
            <script>
                ajax_combo3("StuFeedBackFrmSave.php","#StuFeedBckFrm","#ShowList","",".body_overlay","ShowGrivList");
            </script>
            <?
        }
        else
        {
            new_alert('fa fa-warning', 'WARNING', 'Grivence request is available...!', 'Red', 'close','','','','');
            exit();
        }
    }
}
elseif ($_REQUEST['spcl_value']=='ShowGrivList') 
{
    if($Gri_HType!='' and $Gri_SHType!='')
    {
        ?><script>$(".abc").show();</script><?
        require_once("StuFeedBackFrmTbl.php");
    }
}
elseif($_REQUEST['spcl_value']=='SaveFeedBackDetails') 
{
	$ValidArray=["Gri_HType", "Gri_SHType"];
    foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }
    foreach ($ArrFhId as $key1 => $SingleFhId) //array of FeedBackHeads
    {
        $RadioValue="radio_".$SingleFhId;
        if($$RadioValue=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$$RadioValue);
            ?>
            <script type="text/javascript">
                ajax_combo3("StuFeedBackFrmSave.php", "#StuFeedBckFrm","#ShowList","", ".body_overlay", "ShowGrivList");
            </script>
            <?
            exit();
        }
    }

    $FmId=get_val("select FmId from `CtFeedbackMaster` where GId='$GId' and SnNo='$SnNo' and ExmId='$ExmId' and CgId='$EfCgId' and EmId='$EmId' and StrId='$sel_branch' and EsId='$sel_subject' and StuId='$StuId' and RgNo='$RgNo' and FeedHeadTyp='$Gri_HType' and FeedSubHTyp='$Gri_SHType' and FeedMStat='1' and EntryStat='E' and EntryBy='$login_id' limit 1","FmId");
    if($FmId=="")
    {
        $InsFeedbackMaster="INSERT INTO `CtFeedbackMaster`(`GId`,`SnNo`, `ExmId`, `CgId`, `EmId`, `StrId`, `FacId`, `EsId`, `StuId`,`RgNo`,`FmDate`, `FeedHeadTyp`, `FeedSubHTyp`, `FeedMStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$GId','$SnNo', '$ExmId', '$EfCgId', '$EmId','$sel_branch', '$CfFcId','$sel_subject','$StuId','$RgNo','$CurrentTime','$Gri_HType','$Gri_SHType','1', 'E', '$login_id', '$CurrentTime')";
        $ResFeedbackMaster=fexecute($InsFeedbackMaster);
        $FmId=$conn->insert_id;
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Feedback form for this subject is already exist...!', 'Red', 'close','','','');
        ?>
        <script type="text/javascript">
            ajax_combo3("StuFeedBackFrmSave.php", "#StuFeedBckFrm","#ShowList","", ".body_overlay", "ShowGrivList");
        </script>
        <?
        exit();
    }

    foreach ($ArrFhId as $key1 => $SingleFhId) //array of FeedBackHeads
    {
    	$SingleFhId;
    	$ArrParticulars[$key1];
    	/*foreach($ArrCdId as $Key2 => $SingleFeedBackId) //array of FeedBackTypes
        {*/
            ///$RadioValue="radio_".$SingleFhId."_".$SingleFeedBackId;
            
            /*$OldRadioValue="Oldradio_".$SingleFhId;
            $OldReasonValue="OldFeedBackReason_".$SingleFhId;
            $OldFbPoint = $_REQUEST[$OldRadioValue];
            $OldFbReason = $_REQUEST[$OldReasonValue];
            $OldReasonValue="OldFeedBackReason_".$SingleFhId;
            $OldFbReason = $_REQUEST[$OldReasonValue];*/

            $ReasonValue="FeedBackReason_".$SingleFhId;
            $FbReason = $_REQUEST[$ReasonValue];

            $RadioValue="radio_".$SingleFhId;
            $FbPoint = $_REQUEST[$RadioValue];
	    	
            $FmchId=get_val("select FmchId from CtFeedbackMasterChild where FmId='$FmId' and FhId='$SingleFhId' and  GId='' and FbStat='1' and EntryStat='E' limit 1","FmchId");
            if($FmchId!='')
            {
                $UpdFeedbackMasterChild="UPDATE CtFeedbackMasterChild SET FbStat='0' WHERE FmchId='$FmchId' LIMIT 1";
                $ResUpdFeedbackMasterChild=fexecute($UpdFeedbackMasterChild);
            }
            if ($FbPoint!='') 
            {
                $InsFeedbackMasterChild="INSERT INTO `CtFeedbackMasterChild`(`FmId`, `FhId`,`GId`, `FbPoint`,`FbReason`, `FbStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$FmId', '$SingleFhId','$GId', '$FbPoint','$FbReason', '1', 'E', '$login_id', '$CurrentTime')";
            }
        
    	/*}*/
        $ResFeedbackMasterChild=fexecute($InsFeedbackMasterChild);
    }
    if($ResFeedbackMasterChild)
    {
    	?><script>$("#DivSubject").hide();</script><?
        ?><script>$("#DivGrivType").hide();</script><?
        ?><script>$("#DivGrivDesc").hide();</script><?
        /*$ArrBlank=["Gri_HType", "Gri_SHType","sel_subject","TypeOfG","GId","GQuery"];
        foreach($ArrBlank as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");</script><?
        }*/
        ?>
        <script>
            ajax_combo3("StuFeedBackFrmSave.php","#StuFeedBckFrm","#ShowList","",".body_overlay","ShowGrivList");
        </script>
        <?

        new_alert('fa fa-check', 'Success', 'Feedback Details Saved Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', 'Unable To Save Feedback Details...!', 'Red', 'close','','','','');
        exit();
    }
}
?>