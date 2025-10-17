<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
$MsHeadName=str_replace("'","`",$MsHeadName); 
$del_id=$_REQUEST['del_id'];
if($mode=='COPY'){ $FormId="#MarkSheetMaster";} else{ $FormId="#MarksStatement"; }
if($_REQUEST['spcl_value']=='ShowMarkType')
{
    if($del_id!='1')
    {
        $ValidArray=['ExmId','sel_faculty','sel_course','sel_branch','EmId','MarkSheetName','MarkSheetOrient','MarkSheetRmk','MarksheetShowTyp','ShowCandiName','ShowStatmentNO','ShowResDeclDt','MarkSheetTitle','MarkSheetFontSize','MarkSheetAbbr'];
        foreach($ValidArray as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");</script><?
        }
    }
    $HideShowArr=array('td_session','td_esession','td_faculty','td_course','TdExam','TdBranch');
    if($MarksheetType=='2')
    {
        foreach($HideShowArr as $HideShowArrElement)
        {
            ?><script>$("#<?echo $HideShowArrElement;?>").show(); </script><?
        }
    }
    else
    {
        foreach($HideShowArr as $HideShowArrElement)
        {
            ?><script>$("#<?echo $HideShowArrElement;?>").hide();</script><?
        }
    }
   
}
elseif($_REQUEST['spcl_value']=='ShowExamination')
{
    
    if($del_id!='1')
    {
        $ValidArray=['ExmId','sel_faculty','sel_course','sel_branch','EmId','MarkSheetName','MarkSheetOrient','MarkSheetRmk','MarksheetShowTyp','ShowCandiName','ShowStatmentNO','ShowResDeclDt','MarkSheetTitle','MarkSheetFontSize','MarkSheetAbbr'];
        foreach($ValidArray as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");</script>
            <?
        }
    }
    
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("MarkSheetConfigSave.php","'.$FormId.'","#td_faculty","",".body_overlay","cts_esession")','','1');
}
elseif($_GET['spcl_value']=='cts_esession')
{
    $ValidArray=['sel_faculty','sel_course','EmId','sel_branch','MarkSheetName','MarkSheetOrient','MarkSheetRmk','MarksheetShowTyp','ShowCandiName','ShowStatmentNO','ShowResDeclDt','MarkSheetTitle','MarkSheetFontSize','MarkSheetAbbr'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("MarkSheetConfigSave.php","'.$FormId.'","#td_course","",".body_overlay","cts_faculty")',$label,$name,$value,'1');
}
elseif($_GET['spcl_value']=='cts_faculty')
{
    if($del_id!='undefined')
    { 
        $condi="and  CfFcId='$del_id'";
    }
    else
    {
        $ValidArray=['sel_course','EmId','sel_branch','MarkSheetName','MarkSheetOrient','MarkSheetRmk','MarksheetShowTyp','ShowCandiName','ShowStatmentNO','ShowResDeclDt','MarkSheetTitle','MarkSheetFontSize','MarkSheetAbbr'];
        foreach($ValidArray as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val(""); </script><?
        }
    }
    
    select_course("$condi","1","0","","form-control input-sm chosen",$disabled,'ajax_combo3("MarkSheetConfigSave.php","'.$FormId.'","#TdBranch","",".body_overlay","cts_course")',$label,$name,$value,'1');
}
elseif($_GET['spcl_value']=='cts_course')
{
    if($del_id!='undefined')
    {   
        $condi="and CfCoId='$del_id'";
    }
    else
    {
        $ValidArray=['sel_branch','EmId','MarkSheetName','MarkSheetOrient','MarkSheetRmk','MarksheetShowTyp','ShowCandiName','ShowStatmentNO','ShowResDeclDt','MarkSheetTitle','MarkSheetFontSize','MarkSheetAbbr'];
        foreach($ValidArray as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val(""); </script><?
        }
    }
    if($_SESSION['CgId']!='')
    {
        $Condition=$Condition." and CfBrId in (select CfBrId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCgId='$sel_college' and CfCoId='$sel_course' and EntryStat='1' )";
    }
   select_branch("1","","","form-control input-sm",$disabled,$condi.' '.$Condition,'ajax_combo3("MarkSheetConfigSave.php","'.$FormId.'","#TdExam","",".body_overlay","Branch");',"",'1',"1","");
}
elseif($_GET['spcl_value']=='Branch')
{
    if($del_id!='undefined')
    {   
        $condi="and CfCoId='$del_id'";
    }
    else
    {
        $ValidArray=['EmId','MarkSheetName','MarkSheetOrient','MarkSheetRmk','MarksheetShowTyp','ShowCandiName','ShowStatmentNO','ShowResDeclDt','MarkSheetTitle','MarkSheetFontSize','MarkSheetAbbr'];
        foreach($ValidArray as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val(""); </script><?
        }
    }
   select_exam("1","0","","form-control input-sm",$disabled,$condi,'ajax_combo3("MarkSheetConfigSave.php","'.$FormId.'","#SaveMsg","",".body_overlay","FlushData")',$label,$value,$IsLabel,'1');
}
elseif($_GET['spcl_value']=='FlushData')
{
    $ValidArray=['MarkSheetName','MarkSheetOrient','MarkSheetRmk','MarksheetShowTyp','ShowCandiName','ShowStatmentNO','ShowResDeclDt','MarkSheetTitle','MarkSheetFontSize','MarkSheetAbbr'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val(""); </script><?
    }
}
elseif($_REQUEST['spcl_value']=='DefineMarksheet')
{
    $HtmlArray=['MarksheetType','MarkSheetName','MarkSheetOrient'];
    $AlertArray=['Marksheet Type','Marksheet Name','Marksheet Orientation'];
    if($MarksheetType=='2')
    {
        array_push($HtmlArray,'MarksheetType','sel_session','ExmId','sel_faculty','sel_course','sel_branch','EmId');
        array_push($AlertArray,'Marksheet Type','Session','Examination','Faculty','Course','Branch','Exam');
    }
    foreach($HtmlArray as $Index => $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter '.$AlertArray[$Index].'...!', 'Red', 'close','','','',$HtmlEle);exit();
		}
    }
    array_push($MarksheetShowTyp,$ShowCandiName,$ShowStatmentNO,$ShowResDeclDt);
    if(!empty($MarksheetShowTyp)){ $ImpMarksheetShowTyp='|'.implode('|',$MarksheetShowTyp).'|'; }

    unset($JsonArrOfMarkSheetShowValue);
    $Querycodes="SELECT CdCode,CdId,CdSpFlag FROM `codes` WHERE CdType='MKS_CONFIG' ";
    $ResQueryCode=fexecute($Querycodes);
    $JsonArrOfMarkSheetShowValue['MarksheetType']=$MarksheetType;
    while($CodeData=farray_fetch($ResQueryCode))
    {
        extract($CodeData);
        $CdCodeVal=$$CdCode;
        if(empty($CdCodeVal))
        {
            $CdCodeVal=get_val("SELECT CdId  FROM `codes` WHERE `CdType`='$CdCode' and CdSpFlag='D' limit 1","CdId");
        }
        $JsonArrOfMarkSheetShowValue[$CdCode]=$CdCodeVal;
        
    }
    $JsonArrOfMarkSheetShowValue['MarksContentSize']=$MarksContentFontSize;
    foreach($ArrForMarDet as $MdtIndex => $MarDet)
    {
        $JsonArrOfMarkSheetShowValue[$MdtIndex]=$$MdtIndex;
    }
    foreach($Order as $OrderKey=>$OrderSeq)
    {
        $JsonArrOfMarkSheetShowValue[$OrderKey]=$OrderSeq;
        $JsonArrOfMarkSheetShowValue['FontSize'.$OrderKey]=$ConfigTypFontSize[$OrderKey];
    }
    $JsonArrOfMarkSheetShowValue['FontSizefooter']=$ConfigTypFontSize[footer];
    // mamta
    $JsonArrOfMarkSheetShowValue['MarksContHeight']=$MarksContHeight;
    $JsonArrOfMarkSheetShowValue['MarksTblBorder']=$MarksTblBorder;
    $JsonArrOfMarkSheetShowValue['HeadContLcUc']=$HeadContLcUc;
    $JsonArrOfMarkSheetShowValue['MarksPattern']=$MarksPattern;

    $DuplicateAssignment=get_val("select Id from AssignMarkSheet where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EntryStat='1' limit 1","Id");
    if(!empty($DuplicateAssignment) and $MarksheetType=='2')
    {
        new_alert('fa fa-warning', 'WARNING', 'Marksheet Configuration Is Already Defined For This Exam...!', 'Red', 'close','','','');exit();
    }
    $TrackJsonArrOfMarkSheetShowValue=$JsonArrOfMarkSheetShowValue;
    $JsonArrOfMarkSheetShowValue=json_encode($JsonArrOfMarkSheetShowValue);
    
    $SqlDefineMarkSheet="INSERT INTO `MarkSheetMaster`(`MarkSheetId`, `MarkSheetName`, `MarkSheetOrient`, `MarkSheetRmk`, `MarkSheetStat`, `MarkSheetBy`, `MarkSheetTime`,`MarkSheetAbbr`,`MarkSheetShowTyp`,`MarkSheetTitle`,`MarkSheetFontSize`,`MarkSheetShowValue`) values ('', '$MarkSheetName', '$MarkSheetOrient', '$MarkSheetRmk', '1', '$login_id', '$TimeStamp','$MarkSheetAbbr','$ImpMarksheetShowTyp','$MarkSheetTitle','$MarkSheetFontSize','$JsonArrOfMarkSheetShowValue')";
    $ResDefineMarkSheet=fexecute($SqlDefineMarkSheet);
    if($ResDefineMarkSheet)
    {
        $MarkSheetId = $conn->insert_id;
    }
    $TrackString=array("Table"=>"MarkSheetMaster","MarkSheetId"=>$MarkSheetId,"MarkSheetTime"=>$TimeStamp,"MarkSheetShowValue"=>$TrackJsonArrOfMarkSheetShowValue,"MarkSheetShowTyp"=>$ImpMarksheetShowTyp,"MarkSheetTitle"=>$MarkSheetTitle,"MarkSheetName"=>$MarkSheetName,"MarkSheetAbbr"=>"$MarkSheetAbbr","MarkSheetBy"=>$login_id,"Page"=>"MarkSheetConfigSave.php");
	
    $JsonTrackString=json_encode($TrackString);
    change_log($login_id,$JsonTrackString,"MARKSHEET","ADD_MARK_CONFIG");
    
    if($MarksheetType=='2')
    {
        $SnSrNo=GetSnSrNo($sel_session);
        $ExmSrNo=GetExmSrNo($ExmId);
        
        $SqlMarkSheetAsgn="insert into AssignMarkSheet (`Id`, `SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `EmId`, `MarkSheetId`, `EntryStat`, `EntryBy`, `EntryTime`) value ('', '$sel_session', '$SnSrNo', '$ExmId', '$ExmSrNo', '$EmId', '$MarkSheetId', '1', '$login_id', '$CurrentTime')";
        $ResMarkSheetAsgn=fexecute($SqlMarkSheetAsgn);

        $TrackString=array("Table"=>"AssignMarkSheet","MarkSheetId"=>$MarkSheetId,"MarkSheetTime"=>$CurrentTime,"SnNo"=>$sel_session,"ExmId"=>$ExmId,"EmId"=>$EmId,"MarkSheetBy"=>$login_id,"Page"=>"MarkSheetConfigSave.php");
	
        $JsonTrackString=json_encode($TrackString);
        change_log($login_id,$JsonTrackString,"MARKSHEET","ADD_ASSIGN_MARK_CONFIG");
        $ValidArray=['sel_session','ExmId','sel_faculty','sel_course','EmId','sel_branch','MarksheetType'];
        foreach($ValidArray as $Element)
        {
            ?><script>	
                $('#<?echo $Element;?>').css('pointer-events','none');$('#<?echo $Element;?>').css('background-color','#eee');
            </script><?
        }
    }
    ?>
	<script>
        $("#MarkSheetId").val("<? echo $MarkSheetId; ?>");
        $("#BtnSave").val("Update Marksheet");
        $("#BtnSaveHead").prop("disabled",false);
        $('#BtnSave').attr('onclick','return ajax_combo3("MarkSheetConfigSave.php","#MarksStatement","#SaveMsg","",".body_overlay","UpdateMarksheet");');
        ajax_combo3("MarkSheetConfigSave.php","#MarksStatement","#SaveMsg","",".body_overlay","AddOrUpdateHeaderConfig");
	</script>
    <?
    if(empty($HeaderRowNo) and empty($HeaderColum) )
    {
        if($ResDefineMarkSheet )
        { ?>
            <script>  $('#DivMarkSchema').show();  $('#DivCopyMarkSchema').show();</script><?
            new_alert('fa fa-check', 'SUCCESS', 'Marksheet Defined Successfully...!', 'Green', 'close','','',''); exit();
        }
        else
        {
            new_alert('fa fa-warning', 'WARNING', 'Failed To Define Marksheet...!', 'Red', 'close','','',''); exit();
        }
    }
}
elseif($_REQUEST['spcl_value']=='CopyMarksheetSchema')
{ 
    $MarkSheetShowValue=get_val("select MarkSheetShowValue from MarkSheetMaster where MarkSheetStat='1' and MarkSheetId='$del_id' limit 1","MarkSheetShowValue");
    $JsonArrOfMarkSheetShowValue=json_decode($MarkSheetShowValue);
    $MarksheetType=$JsonArrOfMarkSheetShowValue->MarksheetType;
    if(empty($MarksheetType)){ $MarksheetType='1';}
   ?>
    <input type="hidden" name="mode" id="mode" value="COPY">

    <div class="form-group col-md-4">
        <label>Marksheet Type <font color='red'>*</font></label>
        <?php  $sql="select CdId,CdDesc from codes where CdType='MARKSTYP' order by CdSeq";
        sel_property("MarksheetType",$sql,"CdId","CdDesc",$MarksheetType,'1','1',$size,"form-control input-sm",$disabled,'ajax_combo3("MarkSheetConfigSave.php","#MarkSheetMaster","#ShowMsg","",".body_overlay","ShowMarkType")',$AllId,$AllLabel,$multicheckbox,$selectAllActive);?>
        <script> 
        ajax_combo3("MarkSheetConfigSave.php","#MarkSheetMaster","#ShowMsg","",".body_overlay","ShowMarkType"); </script>
    </div>
    <div class="col-md-4 form-group" id="td_session" > <?
        select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("MarkSheetConfigSave.php","#MarkSheetMaster","#td_esession","",".body_overlay","ShowExamination")','1'); ?>
    </div>
    <div class="col-md-4 form-group" id="td_esession">
        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("MarkSheetConfigSave.php","#MarkSheetMaster","#td_faculty","",".body_overlay","cts_esession")','','1'); ?>
    </div> 
    <div class="form-group col-md-4" id="td_faculty">
        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("MarkSheetConfigSave.php","#MarkSheetMaster","#td_course","",".body_overlay","cts_faculty")',$label,$name,$value,'1'); ?>
    </div>
    <div class="form-group col-md-4" id="td_course">
        <? select_course("","1","0","","form-control input-sm chosen",$disabled,'ajax_combo3("MarkSheetConfigSave.php","#MarkSheetMaster","#WrkFlwStage","",".body_overlay","cts_course")',$label,$name,$value,'1'); ?>
    </div>
    <div class="form-group col-md-4" id="TdBranch">
        <? select_branch("1","","","form-control input-sm",$disabled,$Condition,'ajax_combo3("MarkSheetConfigSave.php","#MarkSheetMaster","#TdExam","",".body_overlay","Branch");',"",'1',"1",""); ?>
    </div> 
    <div class="form-group col-md-4" id="TdExam">
        <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ApprovMarkStatementSave.php","#MarkSheetMaster","#StudentList","",".body_overlay","StuData")',$label,$value,$IsLabel,'1'); ?>
    </div>
    <div class="form-group col-md-5" >
        <label>Marksheet Name <font color='red'>*</font></label> 
        <input type="text" id="CopyMarkSheetName" name="CopyMarkSheetName" class="form-control input-sm" value=""> 
    </div>
    <div class="form-group col-md-12" >
        <input type="button"  class="btn btn-primary btn-sm" type="button" name="BtnSave" id="BtnSave" value="Copy Marksheet Schema" onclick='ajax_combo3("MarkSheetConfigSave.php","#MarkSheetMaster","#ShowMsg","",".body_overlay","CopyMarksheetSchemaSave","<? echo $del_id;?>")'>
        <a onclick="window.location.href='MarkSheetMaster.php'"><p class="btn btn-danger btn-sm" aria-hidden="true" style="color:white;">Cancel</p></a>
    </div>
    <script>$('#MarksheetType').css('pointer-events','none');  $('#MarksheetType').css('background-color','#eeee');   </script> <?
}
elseif($_REQUEST['spcl_value']=='CopyMarksheetSchemaSave')
{
    if(empty($CopyMarkSheetName))
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Enter Marksheet Name...!', 'Red', 'close','','','','CopyMarkSheetName','CopyMarkSheetName');exit();
    }
    $DupliMarkSheetName=get_val("SELECT MarkSheetName FROM `MarkSheetMaster` where  MarkSheetStat='1' and MarkSheetName='$CopyMarkSheetName' limit 1","MarkSheetName");
    if(!empty($DupliMarkSheetName))
    {
        new_alert('fa fa-warning', 'WARNING', 'Duplicate Marksheet Name Found...!', 'Red', 'close','','','','CopyMarkSheetName','CopyMarkSheetName');exit();
    }
    $SqlMarkSheetMaster="SELECT * FROM `MarkSheetMaster` where MarkSheetId='$del_id' and MarkSheetStat='1' limit 1";
    $ResMarkSheetMaster=fexecute($SqlMarkSheetMaster);
    $GetMarkSheetMaster=farray_fetch($ResMarkSheetMaster);
    extract($GetMarkSheetMaster);

    $JsonArrOfMarkSheetShowValue=json_decode($MarkSheetShowValue);
    $MarksheetType=$JsonArrOfMarkSheetShowValue->MarksheetType;
    if(empty($MarksheetType)){ $MarksheetType='1';}

    if($MarksheetType=='2')
    {
        $ValidArray=['sel_session','ExmId','sel_faculty','sel_course','EmId','sel_branch'];
        foreach($ValidArray as $Element)
        {
            if(empty($$Element))
            {
                new_alert('fa fa-warning', 'WARNING', 'Please Select All Fields...!', 'Red', 'close','','','',$Element,$Element);exit();
            }
        }
        $DuplicateAssignment=get_val("select Id from AssignMarkSheet where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EntryStat='1' limit 1","Id");
        if(!empty($DuplicateAssignment) and $MarksheetType=='2')
        {
            new_alert('fa fa-warning', 'WARNING', 'Marksheet Configuration Is Already Defined For This Exam...!', 'Red', 'close','','','');exit();
        }
    }
   
    $MarkSheetHeader = mysqli_real_escape_string($conn, $MarkSheetHeader);
    $SqlDefineMarkSheet="INSERT INTO `MarkSheetMaster`(`MarkSheetId`, `MarkSheetName`, `MarkSheetOrient`, `MarkSheetRmk`, `MarkSheetStat`, `MarkSheetBy`, `MarkSheetTime`,`MarkSheetAbbr`,`MarkSheetShowTyp`,`MarkSheetTitle`,`MarkSheetFontSize`,`MarkSheetShowValue`,`MarkSheetHeader`) values ('', '$CopyMarkSheetName', '$MarkSheetOrient', '$MarkSheetRmk', '1', '$login_id', '$TimeStamp','$MarkSheetAbbr','$MarkSheetShowTyp','$MarkSheetTitle','$MarkSheetFontSize','$MarkSheetShowValue','$MarkSheetHeader')";
     $ResDefineMarkSheet=fexecute($SqlDefineMarkSheet);
    if($ResDefineMarkSheet)
    {
        $NewMarkSheetId = $conn->insert_id;
    }
    $TrackForMarkSheetShowValue=json_decode($MarkSheetShowValue,true);
    $TrackForMarkSheetShowTyp=json_decode($MarkSheetShowTyp,true);
    $TrackString=array("Table"=>"MarkSheetMaster","MarkSheetId"=>$NewMarkSheetId,"CopyMarkSheetId"=>$del_id,"MarkSheetTime"=>$TimeStamp,"MarkSheetShowValue"=>$TrackForMarkSheetShowValue,"MarkSheetShowTyp"=>$TrackForMarkSheetShowTyp,"MarkSheetTitle"=>$MarkSheetTitle,"MarkSheetName"=>$CopyMarkSheetName,"MarkSheetAbbr"=>"$MarkSheetAbbr","MarkSheetBy"=>$login_id,"Page"=>"MarkSheetConfigSave.php");

    $JsonTrackString=json_encode($TrackString);
    change_log($login_id,$JsonTrackString,"MARKSHEET","COPY_MARK_CONFIG");
   
    if($MarksheetType=='2')
    {
        $SnSrNo=GetSnSrNo($sel_session);
        $ExmSrNo=GetExmSrNo($ExmId);
        
        $SqlMarkSheetAsgn="insert into AssignMarkSheet (`Id`, `SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `EmId`, `MarkSheetId`, `EntryStat`, `EntryBy`, `EntryTime`) value ('', '$sel_session', '$SnSrNo', '$ExmId', '$ExmSrNo', '$EmId', '$NewMarkSheetId', '1', '$login_id', '$CurrentTime')";
        $ResMarkSheetAsgn=fexecute($SqlMarkSheetAsgn);

        $TrackString=array("Table"=>"AssignMarkSheet","MarkSheetId"=>$NewMarkSheetId,"MarkSheetTime"=>$CurrentTime,"SnNo"=>$SnNo,"ExmId"=>$ExmId,"EmId"=>$EmId,"MarkSheetBy"=>$login_id,"Page"=>"MarkSheetConfigSave.php");
        $JsonTrackString=json_encode($TrackString);
        change_log($login_id,$JsonTrackString,"MARKSHEET","COPY_ASSIGN_MARK_CONFIG");
    }

    $SqlMarkSheetHead="SELECT * FROM `MarkSheetHead` where MarkSheetId='$del_id' and MsHeadStat='1'"; 
    $ResSqlMarkSheetHead=fexecute($SqlMarkSheetHead);
    while($GetMarkSheetHead=farray_fetch($ResSqlMarkSheetHead))
    {
        extract($GetMarkSheetHead);
        $SqlInsertHeads="insert into `MarkSheetHead` (`MsHeadId`, `MarkSheetId`, `MsHeadName`, `MsHeadCode`, `MsHeadGroup`, `MsHeadBy`, `MsHeadTime`, `MsHeadStat`,`MsGroupName`,`MsOrder`,`MsShowType`,`MsSeqNo`,`MsAlign`,`MsWidth`,`MsSummation`,`MsHeight`,`MsHeadActive`,`MsApplyFor`,`MsHeadExtra`) VALUES ('', '$NewMarkSheetId', '$MsHeadName', '$MsHeadCode', '$MsHeadGroup', '$login_id', '$TimeStamp', '1','$MsGroupName','$MsOrder','$MsShowType','$MsSeqNo','$MsAlign','$MsWidth','$MsSummation','$MsHeight','$MsHeadActive','$MsApplyFor','$MsHeadExtra')"; 
        $ResInsertHeads=fexecute($SqlInsertHeads);
        
    }
    $TrackString=array("Table"=>"MarkSheetHead","MarkSheetId"=>$NewMarkSheetId,"MarkSheetTime"=>$CurrentTime,"MarkSheetBy"=>$login_id,"Page"=>"MarkSheetConfigSave.php");
    $JsonTrackString=json_encode($TrackString);
    change_log($login_id,$JsonTrackString,"MARKSHEET","COPY_MARK_HEAD");
    ?><script>  $('#myModal_<? echo $del_id; ?>').modal('hide'); </script> <?
    if($ResDefineMarkSheet or $ResInsertHeads)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Marksheet Schema Copied Successfully...!', 'Green', 'close','','','MarkSheetMaster.php',$focus,$empty,'1');
        ?><script>window.location.href='MarkSheetMaster.php';</script> <?exit();
    }
    else 
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Copy Marksheet Schema...!', 'Red', 'close','','','');exit(); 
    }
}
elseif($_REQUEST['spcl_value']=='UpdateMarksheet' and $MarkSheetId!='')
{
    
    $HtmlArray=['MarkSheetName','MarkSheetOrient'];
    $AlertArray=['Marksheet Name','Marksheet Orientation'];
    foreach($HtmlArray as $Index => $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter '.$AlertArray[$Index].'...!', 'Red', 'close','','','',$HtmlEle);exit();
		}
    }
    if(empty($MarksheetShowTyp))
    {
        $MarksheetShowTyp=array();
    }
    if(!empty($ShowCandiName)) {   array_push($MarksheetShowTyp,$ShowCandiName); }
    if(!empty($ShowStatmentNO)) {   array_push($MarksheetShowTyp,$ShowStatmentNO); }
    if(!empty($ShowResDeclDt)) {   array_push($MarksheetShowTyp,$ShowResDeclDt); }
    
    if(!empty($MarksheetShowTyp)){ $ImpMarksheetShowTyp='|'.implode('|',$MarksheetShowTyp).'|'; }

    unset($JsonArrOfMarkSheetShowValue);
    $Querycodes="SELECT CdCode,CdId FROM `codes` WHERE CdType='MKS_CONFIG' ";
    $ResQueryCode=fexecute($Querycodes);
    $JsonArrOfMarkSheetShowValue['MarksheetType']=$MarksheetType;
    
    while($CodeData=farray_fetch($ResQueryCode))
    {
        extract($CodeData);
        $CdCodeVal=$$CdCode;
        if(empty($CdCodeVal))
        {
            $CdCodeVal=get_val("SELECT CdId  FROM `codes` WHERE `CdType`='$CdCode' and CdSpFlag='D' limit 1","CdId");
        }

        $JsonArrOfMarkSheetShowValue[$CdCode]=$CdCodeVal;
    }
    foreach($ArrForMarDet as $MdtIndex => $MarDet)
    {
        $JsonArrOfMarkSheetShowValue[$MdtIndex]=$$MdtIndex;
    }
   
    $JsonArrOfMarkSheetShowValue['MarksContentSize']=$MarksContentFontSize;

    foreach($Order as $OrderKey=>$OrderSeq)
    {
        $JsonArrOfMarkSheetShowValue[$OrderKey]=$OrderSeq;
        $JsonArrOfMarkSheetShowValue['FontSize'.$OrderKey]=$ConfigTypFontSize[$OrderKey];
    }
   
    $JsonArrOfMarkSheetShowValue['FontSizefooter']=$ConfigTypFontSize[footer];

    // mamta
    $JsonArrOfMarkSheetShowValue['MarksContHeight']=$MarksContHeight;
    $JsonArrOfMarkSheetShowValue['MarksTblBorder']=$MarksTblBorder;
    $JsonArrOfMarkSheetShowValue['HeadContLcUc']=$HeadContLcUc;
    $JsonArrOfMarkSheetShowValue['MarksPattern']=$MarksPattern;

    $JsonArrOfMarkSheetShowValue=json_encode($JsonArrOfMarkSheetShowValue);
    
    $SqlUpdateMarkSheet="update `MarkSheetMaster` set MarkSheetName='$MarkSheetName', MarkSheetOrient='$MarkSheetOrient', MarkSheetRmk='$MarkSheetRmk', MarkSheetStat='1',MarkSheetBy='$login_id', MarkSheetTime='$TimeStamp',MarkSheetShowTyp='$ImpMarksheetShowTyp' ,MarkSheetAbbr='$MarkSheetAbbr',MarkSheetTitle='$MarkSheetTitle', MarkSheetFontSize='$MarkSheetFontSize',MarkSheetShowValue='$JsonArrOfMarkSheetShowValue' where MarkSheetId='$MarkSheetId' limit 1";
    $ResUpdateMarkSheet=fexecute($SqlUpdateMarkSheet);
    $JsonArrOfMarkSheetShowValue=json_decode($JsonArrOfMarkSheetShowValue);

    $TrackString=array("Table"=>"MarkSheetMaster","EntryTime"=>$TimeStamp,"MarkSheetName"=>$MarkSheetName,"MarkSheetShowTyp"=>$ImpMarksheetShowTyp,"MarkSheetAbbr"=>$MarkSheetAbbr,"MarkSheetShowValue"=>$JsonArrOfMarkSheetShowValue,"MarkSheetId"=>$MarkSheetId,"login_id"=>$login_id,"Page"=>"MarkSheetConfigSave.php");
    $JsonTrackString=json_encode($TrackString);
    change_log($login_id,$JsonTrackString,"MARKSHEET","UPDATE_CONFI_SCHEMA");
    foreach($JsonArrOfMarkSheetShowValue as $ActionShowValKey => $ActionShowVal)
    {
        ?><script> $('#<? echo $ActionShowValKey;?>').val('<? echo $ActionShowVal; ?>'); </script><?
    }
    if($ResUpdateMarkSheet)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Marksheet Definition Updated Successfully...!', 'Green', 'close','','','');exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Update Definition Marksheet...!', 'Red', 'close','','','');exit();
    }
}
elseif($_REQUEST['spcl_value']=='ShowGroup')
{?>
    <label>Group <font color='red'>*</font></label>
    <select id="MsGroupCode" name="MsGroupCode" class="form-control input-sm" onchange='ajax_combo3("MarkSheetConfigSave.php","#MarksStatement","#DivGrpName","",".body_overlay","AddGrpName")'>
        <option value="" >Select</option>
        <option value="N" >Add New</option>
        <option value="NG" >No Group</option>
        <option value="G" >Subjects Group</option>
        <? 
        $SqlMarkSheetHead="SELECT distinct MsGroupName FROM `MarkSheetHead` where MsGroupName is not NULL and MsHeadStat='1'";
        $ResSqlMarkSheetHead=fexecute($SqlMarkSheetHead);
        while($DataResSqlMarkSheetHead=farray_fetch($ResSqlMarkSheetHead))
        {
            extract($DataResSqlMarkSheetHead); ?>
            <option value="<? echo $MsGroupName; ?>" ><? echo $MsGroupName; ?></option><? 
        }?>
    </select>
    <label style="margin-top:15px;">Add Sequence No. <font color='red'>*</font></label>
    <input type="text" name="MsSeqNo" id="MsSeqNo" value="<? echo 0;?>"  onkeypress="return isNumber(event)" maxlength="2"  class="form-control input-sm"> 

    <label style="margin-top:15px;">Height <font color='red'>*</font></label>
    <input type="text" name="MsHeight" id="MsHeight" value="0" class="form-control input-sm" onkeypress="return isNumber(event)" maxlength="2" ><?
}
elseif($_REQUEST['spcl_value']=='AddGrpName')
{
    if($MsGroupCode=='N')
    {?>
        <label>Add Group Name</label>
        <input type="text" name="TextGrpName" id="TextGrpName" value="" class="form-control input-sm"> <?
    }
    else
    {?>
        <label>Add Group Name</label>
        <input type="text" name="TextGrpName" id="TextGrpName" value="" disabled class="form-control input-sm"> <?
    }?>
    <label style="margin-top:15px;">Width <font color='red'>*</font></label>
    <input type="text" name="MsWidth" id="MsWidth" value="0" class="form-control input-sm" onkeypress="return isNumber(event)" maxlength="2" >

    <label style="margin-top:15px;">Head Active / In-Active <font color='red'>*</font></label>
        <select id="MsHeadActive" name="MsHeadActive" class="form-control input-sm">
            <option value="" >Select</option>
            <option value="on" selected>Head Active</option>
            <option value="off" >Head In-Active</option>
        </select>
    <script> ajax_combo3("MarkSheetConfigSave.php","#MarksStatement","#ShowHeadId","",".body_overlay","ShowGroupWiseHeads")</script><?
}
elseif($_REQUEST['spcl_value']=='ShowGroupWiseHeads')
{
  if($del_id!='undefined' ){$Arrdel_id=explode('|',$del_id);}
   ?><script type="text/javascript" src="../js/multiselect.js"></script>
    <script type="text/javascript">
        $(function() 
        {
            $('.multiselect-ui').multiselect({
                includeSelectAllOption: true,
                enableFiltering: true,
                 maxHeight: 350      
            });
        });
    </script><?
    if($MsGroupCode=='G')
    {
        $SnSrNo=GetSnSrNo($sel_session);
        $ExmSrNo=GetExmSrNo($ExmId);
        $sel_branch=get_val("SELECT CfBrId FROM `Exams` where EmId='$EmId' limit 1","CfBrId");
        
        $SqlExamSub="SELECT EsId,EsParent,EsName,EsPSubId,EsThPr FROM `ExamSub` where EsEmId='$EmId' and EsStrId='$sel_branch' and EntryStat='1' and EsType in ('E','H')";
        $ResSqlExamSub=fexecute($SqlExamSub);
        unset($ArrEsParent);unset($ArrEsName);unset($ArrEsThPr);
        while($ResSqlExamSubData=farray_fetch($ResSqlExamSub))
        {
            extract($ResSqlExamSubData);
            $ArrEsParent[$EsId]=$EsParent;
            $ArrEsName[$EsId]=$EsName;
            $ArrEsThPr[$EsId]=$EsThPr;
        }
        $RecentExmIdForGPmaster=get_val("select ExmId from CtGroupMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and StrId='$sel_branch' and EntryStat='1' order by Id desc limit 1","ExmId");

         $SqlGroupMaster="select Id from CtGroupMaster where  ExmId='$RecentExmIdForGPmaster' and EmId='$EmId' and StrId='$sel_branch' and EntryStat='1' and GrpLvl='S'";//SnNo='$sel_session' and
        $ResGroupMaster=fexecute($SqlGroupMaster); $ArrForSubjectGroups=array();
        while($DataGroupMaster=farray_fetch($ResGroupMaster))
        {
            extract($DataGroupMaster);
            $SqlGrpDet="select HeadId from CtGroupDetails where GroupId='$Id'";
            $ResGrpDet=fexecute($SqlGrpDet);
           
            $GroupsHeadCode='';
            $GroupsHeadName='';
            while($DataGrpDet=farray_fetch($ResGrpDet))
            {
                extract($DataGrpDet);
                if(empty($GroupsHeadCode)){ $SignForId='|';}else{$SignForId='';}
                $GroupsHeadCode=$GroupsHeadCode.$ArrEsThPr[$ArrEsParent[$HeadId]].'-'.$ArrEsThPr[$HeadId].$SignForId;
                if(empty($GroupsHeadName)){ $SignForName='+';}else{$SignForName='';}
                $GroupsHeadName=$GroupsHeadName.$ArrEsName[$ArrEsParent[$HeadId]].'-'.$ArrEsName[$HeadId].$SignForName;
            }
            $ArrForSubjectGroups[$GroupsHeadCode]=$GroupsHeadName;
        }?>
        <label>Add Heads <font color='red'>*</font></label>
        <select id="MsHeadCode" name="MsHeadCode[]" class="form-control input-sm multiselect-ui" multiple="multiple" size='6' ><? 
            foreach($ArrForSubjectGroups as $Index3 => $HeadingCodes)
            {?>
                <option value="<? echo $Index3; ?>" ><? echo $HeadingCodes; ?></option><?
            } ?>
        </select><?
    }
    else
    {?>
        <label>Add Heads <font color='red'>*</font></label>
        <select id="MsHeadCode" name="MsHeadCode[]" class="form-control input-sm multiselect-ui"  multiple="multiple"  >
            <? 
            foreach($HidArrHeadingCode as $Index3 => $HeadingCodes)
            {
                $HeadingNames=$HidArrHeadingName[$Index3];    ?>
                <option value="<? echo $HeadingCodes; ?>" <?if(sizeof($Arrdel_id)>0){?>disabled <?}?>><? echo $HeadingNames; ?></option><? 
            } ?>
        </select><?
    }
    $ImpMsHeadCode='"'.implode('","',$Arrdel_id).'"';
    ?><script> $('#MsHeadCode').val([<? echo $ImpMsHeadCode; ?>]);</script><?
}
elseif($_REQUEST['spcl_value']=='DefineMarksheetHeads')
{
    $HtmlArray=['MsGroupCode','MsHeadName','MsHeadCode','MinOrder','MaxOrder','ObtOrder','ShowTyp','MsWidth','MsAlign','MsHeight','MsApplyFor'];
    $AlertArray=['Group','Marksheet Head Name','Marksheet Head Code','Min Marks','Max Marks','Obt Marks','Show Type','Width','Alignment','Height','Apply For'];
    if($MsGroupCode=='N')
    {
        $MsGroupName=$TextGrpName;
        array_push($HtmlArray,'TextGrpName');
        array_push($AlertArray,"Add Group Name");
    }
    else{
        $MsGroupName=$MsGroupCode;
    }
    
    foreach($HtmlArray as $Index => $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter '.$AlertArray[$Index].'...!', 'Red', 'close','','','',$HtmlEle);exit();
		}
    }
  
    $ArrOrder=array($MinOrder,$MaxOrder,$ObtOrder);
    $ArrOrderSumm=array($MsSummation_min,$MsSummation_max,$MsSummation_obt);
    $ArrOrderName=array("Min","Max","Obt");
    $AssociativOrder=array();
    $AssociativOrderForSumm=array();
    foreach($ArrOrder as $KeyIndex =>$OrderVal)
    {
        $SummVal=$ArrOrderSumm[$KeyIndex];
        if($SummVal!='1'){ $SummVal=0;}
        if($OrderVal!='0')
        {
            $AssociativOrder[$OrderVal] = $ArrOrderName[$KeyIndex];
            $AssociativOrderForSumm[$OrderVal] = $SummVal;
        }
    }
    ksort($AssociativOrder);
    ksort($AssociativOrderForSumm);
   
    if(count(array_unique(array_filter($ArrOrder))) != count(array_filter($ArrOrder)) )
    {
        new_alert('fa fa-warning', 'WARNING', 'Duplicate Order Found For Min/Max/Obt Marks Order...!', 'Red', 'close','','','',$HtmlEle);
			exit();
    }
    $ArrMsShowTyp=array('EC','SN','AM','SC','CM','G','GP','CG','NO','C','EXM','REMARK');
    if(in_array($ShowTyp,$ArrMsShowTyp))
    {
        $MsOrder="|Obt|";
    }
    else
    {
        $MsOrder="|".implode('|',$AssociativOrder)."|";
      
    }
    $MsSummation="|".implode('|',$AssociativOrderForSumm)."|";
    $PipeMsHeadCode=implode("|",$MsHeadCode);
    if(empty($MsHeadActive)){ $MsHeadActive='off';}
    $ExtraINfoForHeads=array("MarksMode"=>$MarksMode,"IsBold"=>$IsBold);
    $EncodedExtraINfoForHeads=json_encode($ExtraINfoForHeads);
    $SqlInsertHeads="insert into `MarkSheetHead` (`MsHeadId`, `MarkSheetId`, `MsHeadName`, `MsHeadCode`, `MsHeadGroup`, `MsHeadBy`, `MsHeadTime`, `MsHeadStat`,`MsGroupName`,`MsOrder`,`MsShowType`,`MsSeqNo`,`MsAlign`,`MsWidth`,`MsSummation`,`MsHeight`,`MsHeadActive`,`MsApplyFor`,`MsHeadExtra`) VALUES ('', '$MarkSheetId', '$MsHeadName', '$PipeMsHeadCode', '$MsHeadGroup', '$login_id', '$TimeStamp', '1','$MsGroupName','$MsOrder','$ShowTyp','$MsSeqNo','$MsAlign','$MsWidth','$MsSummation','$MsHeight','$MsHeadActive','$MsApplyFor','$EncodedExtraINfoForHeads')";
    $ResInsertHeads=fexecute($SqlInsertHeads);

    $TrackString=array("Table"=>"MarkSheetHead","MarkSheetId"=>$MarkSheetId,"MarkSheetTime"=>$CurrentTime,"MsShowType"=>$ShowTyp,"MsHeadExtra"=>$ExtraINfoForHeads,"MarkSheetBy"=>$login_id,"Page"=>"MarkSheetConfigSave.php");
    $JsonTrackString=json_encode($TrackString);
    change_log($login_id,$JsonTrackString,"MARKSHEET","ADD_MARK_HEAD");

    $ArrOfFormEle=array('MsHeadName','MsHeadCode','MsWidth','MinOrder','MaxOrder','MsSeqNo','ObtOrder','MsWidth','MsHeight','MsAlign','TextGrpName','MsApplyFor','ShowTyp','MarksMode','IsBold');
    $ArrOfFormEleVal=array('','','','0','0','0','0','0','0','Center','','3','','DECI','0');
    foreach($ArrOfFormEle as $EleIndex => $Ele)
    {
        ?><script> $("#<? echo $Ele;?>").val("<? echo $ArrOfFormEleVal[$EleIndex];?>"); </script><?
    }?>
    <script>
    $("#MsHeadCode").multiselect("clearSelection");
    $("#MsHeadGroup").prop('checked', false);
    $('#MsHeadActive').val('on');
    $("#MsSummation_min").prop('checked', false);
    $("#MsSummation_max").prop('checked', false);
    $("#MsSummation_obt").prop('checked', false);
    </script>
     <script> ajax_combo3("MarkSheetHeadsConfigSave.php","#MarksStatement","#ViewHeads","",".body_overlay","ViewHeads"); </script>
    <?
    if($ResInsertHeads)
    {
       ?><script>ajax_combo3("MarkSheetConfigSave.php","#MarksStatement","#DivMsGroupCode","",".body_overlay","ShowGroup");</script> <?
        new_alert('fa fa-check', 'SUCCESS', 'Marksheet Heads Defined Successfully...!', 'Green', 'close','','',''); exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Update Marksheet Heads...!', 'Red', 'close','','',''); exit();
    }
}

elseif($_REQUEST['spcl_value']=='DeleteMarkSheetConfirmation')
{
    $DelId=$_REQUEST['del_id'];
    $MarkSheetShowValue=get_val("select MarkSheetShowValue from MarkSheetMaster where MarkSheetStat='1' and MarkSheetId='$DelId' limit 1","MarkSheetShowValue");
    $JsonArrOfMarkSheetShowValue=json_decode($MarkSheetShowValue);
    $MarksheetType=$JsonArrOfMarkSheetShowValue->MarksheetType;
    $AlreadyAssigned=get_val("SELECT `Id` FROM `AssignMarkSheet` WHERE `EntryStat`='1' and `MarkSheetId`='$DelId' limit 1","Id");
    if(!empty($AlreadyAssigned) and $MarksheetType=='1')
    {
        new_alert('fa fa-warning', 'WARNING', 'Mark Sheet Configuration is already assigned. Please removed the assignment ...!', 'Red', 'close','','','');exit();
    }
    ?>
    <script>
        if (confirm("Are you sure you want to delete")) 
        {
            ajax_combo3("MarkSheetConfigSave.php","#MarkSheetMaster","#ShowMsg","",".body_overlay","DeleteMarkSheet",<?php echo $DelId; ?>);
        }
        else
        {
           exit();
        }
    </script>
    <?
}
elseif($_REQUEST['spcl_value']=='DeleteMarkSheet')
{
    $DelId=$_REQUEST['del_id'];
    $SqlAssignMarkSheet="update `AssignMarkSheet` set EntryStat='0' WHERE `MarkSheetId` = '$DelId'";
    $ResSqlAssignMarkSheet=fexecute($SqlAssignMarkSheet);
    
    $SqlDelMarkSheet="update MarkSheetMaster set MarkSheetStat='0' where MarkSheetId='$DelId' limit 1";
    $ResDelMarkSheet=fexecute($SqlDelMarkSheet);

    $TrackString=array("Table"=>"MarkSheetMaster","EntryTime"=>$TimeStamp,"MarkSheetId"=>"$DelId","MarkSheetStat"=>'0',"login_id"=>$login_id,"Page"=>"MarkSheetConfigSave.php");
    $JsonTrackString=json_encode($TrackString);
    change_log($login_id,$JsonTrackString,"MARKSHEET","DELETE_MARKS_SCHEMA");
    ?><script>
    ajax_combo3("MarkSheetConfigSave.php","#MarkSheetMaster","#FeesMasterTbl","",".body_overlay","ShowMarkSheetMaster",<? echo $MarkSheetId; ?>);
    </script><?
    if($ResDelMarkSheet)
    {
       ?><script>ajax_combo3("MarkSheetConfigSave.php","#MarksStatement","#DivMsGroupCode","",".body_overlay","ShowGroup")</script> <?
        new_alert('fa fa-check', 'SUCCESS', 'Marksheet Details Deleted Successfully...!', 'Green', 'close','','','');exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Delete Marksheet Details...!', 'Red', 'close','','','');exit();
    }
}
elseif($_REQUEST['spcl_value']=='ShowMarkSheetMaster')
{
    include("MarkSheetMasterTbl.php");
}

elseif($_REQUEST['spcl_value']=='AddOrUpdateHeaderConfig')
{
    if(!empty($HeaderColum) or !empty($HeaderRowNo) )
    {
        if(!empty($MarkSheetHeader))
        {
            $DecodedPrevMarkSheetHeader=json_decode($MarkSheetHeader, true);
            foreach($DecodedPrevMarkSheetHeader as $HeaderIndex => $HeaderInfo)
            {
                if($HeaderInfo[RowNo]==$HeaderRowNo and $HeaderInfo[ColumnNo]!=$HeaderColum)
                {
                    new_alert('fa fa-warning', 'WARNING', 'Row '.$HeaderRowNo.' Configuration is Already Done..!', 'Red', 'close','','',''); exit(); 
                }
            }
        }
        if(sizeof(array_filter($CustomColumn)) != $HeaderColum )
        {
            new_alert('fa fa-warning', 'WARNING', 'Please select All Fields..!', 'Red', 'close','','',''); exit();
        }
        elseif(sizeof(array_filter($ColumnLabel)) != $HeaderColum )
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Enter All Fields Label..!', 'Red', 'close','','',''); exit();
        }
        elseif(array_sum($ColumnWidth) > '100')
        {
            new_alert('fa fa-warning', 'WARNING', 'Field Width Must be Less than 100...!', 'Red', 'close','','',''); exit();
        }
        elseif(array_sum($ColumnValueWidth) > '100')
        {
            new_alert('fa fa-warning', 'WARNING', 'Field Width Must be Less than 100...!', 'Red', 'close','','',''); exit();
        }
        elseif(empty($LeftCustomColumn) and !empty($HeaderColum) and !empty($HeaderRowNo))
        {
            new_alert('fa fa-warning', 'WARNING', 'Please select Field..!', 'Red', 'close','','','','LeftCustomColumn'); exit();
        }
        elseif(empty($RightCustomColumn) and !empty($HeaderColum) and !empty($HeaderRowNo) )
        {
            new_alert('fa fa-warning', 'WARNING', 'Please select Field..!', 'Red', 'close','','','','LeftCustomColumn'); exit();
        }

        if(!empty($HeaderColum) and  !empty($HeaderRowNo) )
        {
            $JsonHeader[]=array("RowNo"=>$HeaderRowNo,"ColumnNo"=>$HeaderColum,"ColumnName"=>array_filter($CustomColumn),"ColumnWidth"=>array_filter($ColumnWidth),"ColumnLabel"=>array_filter($ColumnLabel),"CustomBoldField"=>array_filter($CustomBoldField),"ColumnValueWidth"=>array_filter($ColumnValueWidth) );
        
            $CornerHeaderField1=array("LeftCustomColumn"=>$LeftCustomColumn);
            $CornerHeaderField2=array("RightCustomColumn"=>$RightCustomColumn);
            array_push($JsonHeader,$CornerHeaderField1);
            array_push($JsonHeader,$CornerHeaderField2);
        
            $JsonEncodeHeader=json_encode($JsonHeader); 
            if(!empty($MarkSheetHeader))
            {
                $DecodedPrevMarkSheetHeader=json_decode($MarkSheetHeader, true); 
                foreach($DecodedPrevMarkSheetHeader as $HeaderIndex => $HeaderInfo)
                {
                    if($HeaderInfo[RowNo]==$HeaderRowNo and $HeaderInfo[ColumnNo]==$HeaderColum)
                    {
                        unset($DecodedPrevMarkSheetHeader[$HeaderIndex]);
                    }
                    if(!empty($HeaderInfo[LeftCustomColumn]) )
                    {  
                        unset($DecodedPrevMarkSheetHeader[$HeaderIndex]);
                    }
                    if(!empty($HeaderInfo[RightCustomColumn]))
                    {  
                        unset($DecodedPrevMarkSheetHeader[$HeaderIndex]);
                    }
                } 
                $JsonHeader=array_merge($DecodedPrevMarkSheetHeader,json_decode($JsonEncodeHeader, true));
                $JsonEncodeHeader=json_encode($JsonHeader);   
            }
        
            $JsonEncodeHeader=mysqli_real_escape_string($conn,$JsonEncodeHeader);
            $UpdateMarkSheetMaster="update `MarkSheetMaster` set MarkSheetHeader='$JsonEncodeHeader'  where MarkSheetId='$MarkSheetId' limit 1";
            $ResUpdateMarkSheetMaster=fexecute($UpdateMarkSheetMaster);
            ?><script> 
                $('#HeaderRowNo').val('');
                $('#HeaderColum').val('');
                $('#MarkSheetHeader').val('<? echo $JsonEncodeHeader?>');
                ajax_combo3("MarkSheetHeaderConfigSave.php","#MarksStatement","#HeaderConfigTbl","",".body_overlay","HeaderConfigTbl");
                ajax_combo3("MarkSheetHeaderConfigSave.php","#MarksStatement","#MarkHeader","",".body_overlay","ShowHeaderConfig");   
            </script><?
             $TrackString=array("Table"=>"MarkSheetMaster","EntryTime"=>$TimeStamp,"UpdateCol"=>"MarkSheetHeader","UpdateQuery"=>$JsonHeader,"MarkSheetId"=>$MarkSheetId,"login_id"=>$login_id,"Page"=>"MarkSheetConfigSave.php");
             $JsonTrackString=json_encode($TrackString);
             change_log($login_id,$JsonTrackString,"MARKSHEET","ADD_HEADER");
            if($ResUpdateMarkSheetMaster)
            {
                new_alert('fa fa-check', 'SUCCESS', 'Marksheet Header Added Successfully...!', 'Green', 'close','','',''); exit();
            }
            else
            {
                new_alert('fa fa-warning', 'WARNING', 'Failed To Added Marksheet Header...!', 'Red', 'close','','',''); exit();
            }
        }
    } 
    elseif(!empty($RowNoForCType) or !empty($ColumNoForCType)  or !empty($TypeOfConfig))
    {
        if((sizeof(array_filter($CustomCummuColumn)) != $ColumNoForCType)  or (sizeof(array_filter($CummuColumnLabel)) != $ColumNoForCType) and $TypeOfConfig!='4')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please select All Fields / Label ..!', 'Red', 'close','','',''); exit();
        }
        elseif( (array_sum($CummuColumnValueWidth) > '100') or (array_sum($CummuColumnWidth) > '100') )
        {
            new_alert('fa fa-warning', 'WARNING', 'Field Width Must be Less than 100...!', 'Red', 'close','','',''); exit();
        }
        if(!empty($RowNoForCType) and  !empty($ColumNoForCType) and !empty($TypeOfConfig) )
        {
            $CummuJsonHeader[]=array("ConfigType"=>$TypeOfConfig,"RowNo"=>$RowNoForCType,"ColumnNo"=>$ColumNoForCType,"ColumnName"=>array_filter($CustomCummuColumn),"ColumnWidth"=>array_filter($CummuColumnWidth),"ColumnLabel"=>array_filter($CummuColumnLabel),"CustomBoldField"=>array_filter($CummuCustomBoldField),"ColumnValueWidth"=>array_filter($CummuColumnValueWidth) );
            $JsonEncodeCummu=json_encode($CummuJsonHeader);
            if(!empty($MarkSheetExtra))
            {
                $DecodedPrevMarkSheetExtra=json_decode($MarkSheetExtra, true); 
                foreach($DecodedPrevMarkSheetExtra as $ExtraIndex => $ExtraInfo)
                {
                    if($ExtraInfo[RowNo]==$RowNoForCType and $ExtraInfo[ColumnNo]==$ColumNoForCType and $ExtraInfo[ConfigType]==$TypeOfConfig)
                    {
                        unset($DecodedPrevMarkSheetExtra[$ExtraIndex]);
                    }
                } 
                $CummuJsonHeader=array_merge($DecodedPrevMarkSheetExtra,json_decode($JsonEncodeCummu, true));
                $JsonEncodeCummu=json_encode($CummuJsonHeader);   
            }
           
            $JsonEncodeCummu=mysqli_real_escape_string($conn,$JsonEncodeCummu);
            $UpdateMarkSheetMaster="update `MarkSheetMaster` set MarkSheetExtra='$JsonEncodeCummu'  where MarkSheetId='$MarkSheetId' limit 1";
            $ResUpdateMarkSheetMaster=fexecute($UpdateMarkSheetMaster);
            ?><script> 
                $('#RowNoForCType').val('');
                $('#TypeOfConfig').val('');
                $('#ColumNoForCType').val('');
                $('#MarkSheetExtra').val('<? echo $JsonEncodeCummu?>');
                $("#ResOfConfigType").empty();
                ajax_combo3("MarkSheetOthDetailsConfigSave.php","#MarksStatement","#ResOfConfigTypeTbl","",".body_overlay","ShowCummuConfigTbl"); 
            </script><?
             $TrackString=array("Table"=>"MarkSheetMaster","EntryTime"=>$TimeStamp,"UpdateCol"=>"MarkSheetExtra","UpdateQuery"=>$CummuJsonHeader,"MarkSheetId"=>$MarkSheetId,"login_id"=>$login_id,"Page"=>"MarkSheetConfigSave.php");
             //CreateErrorLog("MarksheetConfig.txt","ADD_TYPE_OF_CONFIG",$TrackString);
             $JsonTrackString=json_encode($TrackString);
             change_log($login_id,$JsonTrackString,"MARKSHEET","ADD_TYPE_OF_CONFIG");
            if($ResUpdateMarkSheetMaster)
            {
                new_alert('fa fa-check', 'SUCCESS', 'Marksheet Configuration Details Added Successfully...!', 'Green', 'close','','',''); exit();
            }
            else
            {
                new_alert('fa fa-warning', 'WARNING', 'Failed To Added Marksheet Configuration Details...!', 'Red', 'close','','',''); exit();
            } 
        }   
    } 
}
elseif($_REQUEST['spcl_value']=='SaveHeaderConfig')
{
    
    if(empty($MarkSheetId))
    {
        ?><script> ajax_combo3("MarkSheetConfigSave.php","#MarksStatement","#SaveMsg","",".body_overlay","DefineMarksheet") </script><?
        
    }
    else
    {
        ?><script> ajax_combo3("MarkSheetConfigSave.php","#MarksStatement","#SaveMsg","",".body_overlay","AddOrUpdateHeaderConfig") </script><?
    }
}
$TblArray=array('MarkSheetMaster','MarkSheetHead');
$TabFields=array('MarkSheetAbbr','MarkSheetName','MarkSheetRmk','MarkSheetTitle','MsGroupName','MsHeadName');
$InfoSchem=GetINFORMATION_SCHEMA($TblArray,$TabFields,$mysql_database,'1');
foreach($InfoSchem as $Key =>$Schem)
{
    if($Key=='MsGroupName'){$Key='TextGrpName';}
    ?> <script> $("#<? echo $Key?>").attr('maxlength','<? echo $Schem;?>');</script><?
}

?>