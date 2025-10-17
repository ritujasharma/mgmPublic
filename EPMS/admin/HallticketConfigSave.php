<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
$MsHeadName=str_replace("'","`",$MsHeadName); 
//$ArrShoeTypSeq=array("","NO","EC","SN","AM","SC","SEXMDTNTYM","SSUPSIGN","SEXEMPTED","SDATE","STIME","SEXMDTNTYMWITHEX");

if($_REQUEST['spcl_value']=='DefineHallticket')
{
    $HtmlArray=['HallticketName','HallticketOrient'];
    $AlertArray=['Hallticket Name','Hallticket Orientation'];
    foreach($HtmlArray as $Index => $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter '.$AlertArray[$Index].'...!', 'Red', 'close','','','',$HtmlEle);
			exit();
		}
	}
	
    if(!empty($HallticketShowTyp)){ $ImplodeHtShowTyp='|'.implode('|',$HallticketShowTyp).'|'; }
   
	unset($Label);unset($ShoSeq);unset($Labelseq);unset($ShoSeqseq);
	foreach($ArrShowTyp as $key =>$All)
	{
		if(in_array($All,$HallticketShowTyp))
		{
            $Label[]=$LabeForShowTyp[$key];
            $ShoSeq[]=$LabeForShowSeq[$key];
        }
        if(in_array($All,$ArrShoeTypSeq) and in_array($All,$HallticketShowTyp))
		{
            $Labelseq[]=$LabeForShowTyp[$key];
            $ShoSeqseq[]=$LabeForShowSeq[$key];
        }
    }
    if(count($Labelseq) !=count(array_unique($ShoSeqseq)))
    {
        new_alert('fa fa-warning', 'WARNING', 'Duplicate Sequence No Found...!', 'Red', 'close','','',''); exit();
    }
	if(!empty($ShoSeq)){ $ImplodeLabelSeq='|'.implode('|',$ShoSeq).'|'; }
	if(!empty($Label)){ $ImplodeLabel='|'.implode('|',$Label).'|'; }
    $HallticketAbbr = mysqli_real_escape_string($conn, $HallticketAbbr);
	 $SqlDefineHallTicket="INSERT INTO `HallticketMaster`(`HallticketName`, `HallticketOrient`, `HallticketRmk`, `HallticketAbbr`, `HallticketShowTyp`, `HallticketShowTypLabel`, `HallticketTitle`, `HallticketStat`, `HallticketBy`, `HallticketTime`,`HallticketHeadSeq`) VALUES ('$HallticketName','$HallticketOrient','','$HallticketAbbr','$ImplodeHtShowTyp','$ImplodeLabel','$HallticketTitle','1','$login_id','$TimeStamp','$ImplodeLabelSeq')";
    $ResDefineHallTicket=fexecute($SqlDefineHallTicket);
    if($ResDefineHallTicket)
    {
        $HallticketId = $conn->insert_id;
    }
    ?>
	<script>
	$("#HallticketId").val("<? echo $HallticketId; ?>");
	$("#BtnSave").val("Update Hallticket");
	$("#BtnSaveHead").prop("disabled",false);
	$('#BtnSave').attr('onclick','return ajax_combo3("HallticketConfigSave.php","#HallTicket","#SaveMsg","",".body_overlay","UpdateHallTicket");');
	</script>
    <?
    if($ResDefineHallTicket)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Hallticket Configuration Parameters Saved Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Define HallticketId...!', 'Red', 'close','','','');
        exit();
    }
}
elseif($_REQUEST['spcl_value']=='UpdateHallTicket' and $HallticketId!='')
{
    $HtmlArray=['HallticketName','HallticketOrient'];
    $AlertArray=['HallTicket Name','HallTicket Orientation'];
    foreach($HtmlArray as $Index => $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter '.$AlertArray[$Index].'...!', 'Red', 'close','','','',$HtmlEle);
			exit();
		}
    }
    
	if(!empty($HallticketShowTyp)){ $ImplodeHtShowTyp='|'.implode('|',$HallticketShowTyp).'|'; }
	unset($Label);unset($ShoSeq);unset($Labelseq);unset($ShoSeqseq);
	
	foreach($ArrShowTyp as $key =>$All)
	{
		if(in_array($All,$HallticketShowTyp))
		{
            $Label[]=$LabeForShowTyp[$key];
            $ShoSeq[]=$LabeForShowSeq[$key];
        }
        if(in_array($All,$ArrShoeTypSeq) and in_array($All,$HallticketShowTyp))
		{
            $Labelseq[]=$LabeForShowTyp[$key];
            $ShoSeqseq[]=$LabeForShowSeq[$key];
        }
	}
    if(count($Labelseq) !=count(array_unique($ShoSeqseq)))
    {
        new_alert('fa fa-warning', 'WARNING', 'Duplicate Sequence No Found...!', 'Red', 'close','','',''); exit();
    }
	
    if(!empty($Label)){ $ImplodeLabel='|'.implode('|',$Label).'|'; }
    if(!empty($ShoSeq)){  $ImplodeLabelSeq='|'.implode('|',$ShoSeq).'|'; }
    $HallticketAbbr = mysqli_real_escape_string($conn, $HallticketAbbr);
    $SqlUpdateMarkSheet="update `HallticketMaster` set HallticketName='$HallticketName', HallticketOrient='$HallticketOrient', HallticketRmk='', HallticketStat='1',HallticketBy='$login_id', HallticketTime='$TimeStamp',HallticketShowTyp='$ImplodeHtShowTyp' ,HallticketAbbr='$HallticketAbbr',HallticketTitle='$HallticketTitle',HallticketShowTypLabel='$ImplodeLabel',HallticketHeadSeq='$ImplodeLabelSeq' where HallticketId='$HallticketId'";
	
    $ResUpdateMarkSheet=fexecute($SqlUpdateMarkSheet);
    if($ResUpdateMarkSheet)
    {
        new_alert('fa fa-check', 'SUCCESS', 'HallTicket Definition Updated Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Update Definition HallTicket...!', 'Red', 'close','','','');
        exit();
    }
}

elseif($_REQUEST['spcl_value']=='DeleteHallTicket')
{
    $DelId=$_REQUEST['del_id'];
    $SqlDelMarkSheet="update HallticketMaster set HallticketStat='0' where HallticketId='$DelId' limit 1";
    $ResDelMarkSheet=fexecute($SqlDelMarkSheet);
    ?><script>ajax_combo3("HallticketConfigSave.php","#HallTicket","#FeesMasterTbl","",".body_overlay","ShowHTMaster",<? echo $MarkSheetId; ?>);</script><?
    if($ResDelMarkSheet)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Hallticket Details Deleted Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Delete Hallticket Details...!', 'Red', 'close','','','');
        exit();
    }
}
elseif($_REQUEST['spcl_value']=='ShowHTMaster')
{
    include("HallticketMasterTbl.php");
}


?>