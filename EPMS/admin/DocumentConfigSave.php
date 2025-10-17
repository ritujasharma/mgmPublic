<link rel="stylesheet" href="../css/styles.css">

<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];
$TimeStamp=date('Y-m-d h:i:sa');
if($SpclValue=='ShowCondTbl')
{
    include 'DocumentConfigTbl.php';
}

elseif($SpclValue=='DefineDocSchema')
{
    $HtmlArray=['DcmSchName','DcmSchUpd'];
    $AlertArray=['Document Schema','Documents Upload Type'];
    foreach($HtmlArray as $Index => $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter '.$AlertArray[$Index].'...!', 'Red', 'close','','','',$HtmlEle);exit();
		}
    }
    
    $SqlDefineDocSch="INSERT INTO `DocConfigMaster`(`DcmSchName`, `DcmSchUpd`, `DcmStat`, `DcmBy`, `DcmTime`) VALUES ('$DcmSchName','$DcmSchUpd','1','$login_id','$TimeStamp')";
    $ResSqlDefineDocSch=fexecute($SqlDefineDocSch);
    if($ResSqlDefineDocSch)
    {
        $DocId = $conn->insert_id;
    }?>
    <script>
        $("#DocId").val("<? echo $DocId; ?>");
        $("#BtnSave").val("Update Document Schema");
        $("#BtnSaveHead").prop("disabled",false);
        $('#BtnSave').attr('onclick','return ajax_combo3("DocumentConfigSave.php","#DocConfig","#SaveMsg","",".body_overlay","UpdateDocSchema");');
	</script>
    <?
    if($ResSqlDefineDocSch)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Document Schema Defined Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Define Document Schema...!', 'Red', 'close','','','');
        exit();
    }
}
elseif($SpclValue=='UpdateDocSchema' and $DocId!='')
{
    $HtmlArray=['DcmSchName','DcmSchUpd'];
    $AlertArray=['Document Schema','Documents Upload Type'];
    foreach($HtmlArray as $Index => $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter '.$AlertArray[$Index].'...!', 'Red', 'close','','','',$HtmlEle);exit();
		}
    }

    $SqlUpdateDocSch="UPDATE `DocConfigMaster` SET `DcmSchName`='$DcmSchName',`DcmSchUpd`='$DcmSchUpd',`DcmStat`='1',`DcmBy`='$login_id',`DcmTime`='$TimeStamp' WHERE DcmId='$DocId'";
    $ResSqlUpdateDocSch=fexecute($SqlUpdateDocSch);
    if($ResSqlUpdateDocSch)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Document Schema Updated Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Update Document Schema...!', 'Red', 'close','','','');
        exit();
    }
}
elseif($SpclValue=='DeleteDocSchema')
{
    $DelId=$_REQUEST['del_id'];
    $SqlDelDocSchema="update DocConfigMaster set DcmStat='0' where DcmId='$DelId' limit 1";
    $ResSqlDelDocSchema=fexecute($SqlDelDocSchema);
    ?>
    <script>
	$("#DcmSchUpd").val("");
    $("#DcmSchName").val("");
    ajax_combo3("DocumentConfigSave.php","#DocConfig","#DocMAsterTbl","",".body_overlay","ShowDocSchMaster");
    </script>
    <?
    if($ResSqlDelDocSchema)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Document Schema Deleted Successfully...!', 'Green', 'close','','','');  exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Delete Document Schema Details...!', 'Red', 'close','','','');  exit();
    }
}
elseif($SpclValue=='ShowDocSchMaster')
{
    include 'DocumentConfigMasterTbl.php';
}
elseif($SpclValue=='DefineDocHead')
{
    
    // if(empty($ArrForChk))
    // {
    //     new_alert('fa fa-warning', 'WARNING', 'Please Select Atleast One Document...!', 'Red', 'close','','','');  exit();
    // }

    if($DocType=='OTH')
    {
       
        $DocumentChildrenArray=$LoopDocumentChildrenArray=array();
        $SqlReset="update DocConfigHead set EntryStat='0' where DmcDocTyp='$DocType' and DcmId='$DocId'";
        $ResReset=fexecute($SqlReset);
        foreach($ArrForChk as $ChkKey => $SelectedDocId)
        {
            if($Operator[$SelectedDocId]=='1')
            {
                 $OperatorName="and";
            }
            elseif($Operator[$SelectedDocId]=='2')
            {
                 $OperatorName="or";
            }
          
            unset($DocumentChildrenArray);
            $MasterCondi=array_filter(explode('|',$ArrForDocListExtra[$SelectedDocId]));
            foreach($MasterCondi as $MasterCondiValue)
            {
                $CheckboxName='ArrForApplyCondi_'.$MasterCondiValue.'_'.$SelectedDocId;
                $DocumentChildrenArray[]=  
                                array("Type"=>"Field",
                                "FieldName"=>$MasterCondiValue,
                                "FieldValue"=>$$CheckboxName,
                                "comparison"=> "In");
            }
         
            $DocumentWiseArray=array(
                "Type"=>$OperatorName,
                "DocId"=>$SelectedDocId,
                "DocType"=>$DocType,
                "IsComp"=>"1",
                "Children"=>array(
                                    array(
                                        "Type"=>$OperatorName,
                                        "Children"=>$DocumentChildrenArray
                                    )
                            )
            );
            $jSONDocumentWiseArray=json_encode($DocumentWiseArray);
            $SqlInsConfiHead="INSERT INTO `DocConfigHead` (`DcmDocId`,`DcmId`, `DcmDocCondi`, `DcmIsComp`, `Extra1`, `EntryStat`, `EntryBy`, `EntryTime`,`DmcDocTyp`) VALUES ('$SelectedDocId','$DocId','','','$jSONDocumentWiseArray','1','$login_id','$TimeStamp','$DocType')";
            $ResConfigHead=fexecute($SqlInsConfiHead);
        }
        ?><script>ajax_combo3("DocumentConfigSave.php","#DocConfig","#ViewHeads","",".body_overlay","ShowCondTbl");</script><?
        if($ResReset and $ResConfigHead)
        {
            
            new_alert('fa fa-check', 'SUCCESS', 'Document Head Condition Added Successfully...!', 'Green', 'close','','','');  exit();
        }
        elseif($ResReset)
        {
            new_alert('fa fa-check', 'SUCCESS', 'Document Head Condition Removed Successfully...!', 'Green', 'close','','','');  exit();
        }
        else
        {
            new_alert('fa fa-warning', 'WARNING', 'Something Went Wrong...!', 'Red', 'close','','','');  exit();
        }
    }
    else
    {
        foreach($ArrForChk as $ChkKey => $SelectedDocId)
        {
            $ComboName="ArrForApplyCondi_".$SelectedDocId;
            $ComplName="IsCompl_".$SelectedDocId;
            unset($ArrOfApplyCondi);
            unset($ArrOfApplyCompl);
            $ArrOfApplyCondi=$_REQUEST[$ComboName];
            $ArrOfApplyCompl=$_REQUEST[$ComplName];
            if(count(array_filter($ArrOfApplyCondi)) !=count(array_filter($ArrOfApplyCompl)))
            {
                new_alert('fa fa-warning', 'WARNING', 'Please Select Copmulsory Option For Selected Condition...!', 'Red', 'close','','','');  exit();
            }
        }
        $SqlReset="update DocConfigHead set EntryStat='0' where DmcDocTyp='$DocType' and DcmId='$DocId'";
        $ResReset=fexecute($SqlReset);
        foreach($ArrForChk as $ChkKey => $SelectedDocId)
        {
            $ComboName="ArrForApplyCondi_".$SelectedDocId;
            $ComplName="IsCompl_".$SelectedDocId;
            unset($ArrOfApplyCondi);
            unset($ArrOfApplyCompl);
            $ArrConDVal=array_unique($ArrConDVal);
            $ArrOfApplyCondi=$_REQUEST[$ComboName];
            $ArrOfApplyCompl=$_REQUEST[$ComplName];
            $DcmDocCondi="|".implode('|',$ArrOfApplyCondi)."|";
            $DcmIsComp="|".implode('|',$ArrOfApplyCompl)."|";
            $SqlInsConfiHead="INSERT INTO `DocConfigHead` (`DcmDocId`,`DcmId`, `DcmDocCondi`, `DcmIsComp`, `Extra1`, `EntryStat`, `EntryBy`, `EntryTime`,`DmcDocTyp`) VALUES ('$SelectedDocId','$DocId','$DcmDocCondi','$DcmIsComp','','1','$login_id','$TimeStamp','$DocType')";
            $ResConfigHead=fexecute($SqlInsConfiHead);
        }
        ?><script>ajax_combo3("DocumentConfigSave.php","#DocConfig","#ViewHeads","",".body_overlay","ShowCondTbl");</script><?
        if($ResReset and $ResConfigHead)
        {
            
            new_alert('fa fa-check', 'SUCCESS', 'Document Head Condition Added Successfully...!', 'Green', 'close','','','');  exit();
        }
        elseif($ResReset)
        {
            new_alert('fa fa-check', 'SUCCESS', 'Document Head Condition Removed Successfully...!', 'Green', 'close','','','');  exit();
        }
        else
        {
            new_alert('fa fa-warning', 'WARNING', 'Something Went Wrong...!', 'Red', 'close','','','');  exit();
        }
    }
   
}
?>
