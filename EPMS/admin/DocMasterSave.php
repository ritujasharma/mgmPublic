<?
require_once("../shared/shared_files.php");
require_once("app_post.php");
$LogFileName="DocumentMaster.txt";

extract($_POST);
$login_id=$_SESSION['login_id'];
$date=date('Y-m-d h:i:s');
$del_id=$_REQUEST['del_id'];
$TimeStamp=date('Y-m-d h:i:sa');
if($_REQUEST['spcl_value']=='ActionTyp')
{
	$ArrayDisable=["DocName","ctof_lvl","sel_level","sel_session","sel_faculty","sel_course","ConditionFor","DocumentType",'DocShortname'];
    foreach($ArrayDisable as $Element)
    {?>
    	<script>$("#<?echo $Element;?>").val("");</script><?
    }
	if($ActionTyp=='1')///document master
	{
		?>
	    <script> 
	    	var DivHide=["#DivSession","#DivCourseLvl","#DivAssign","#ctof_lvl","#DivFaculty","#DivCourse","#DivAssLvl",'#Divupdate'];
	    	var DivShow=["#DivAddBtn","#Docname","#DocumentType","#DocCondi",'#DocShortname'];
	    	for (i = 0; i < DivHide.length; i++) {	$(DivHide[i]).hide();}
	    	for (i = 0; i < DivShow.length; i++) {	$(DivShow[i]).show();}
	    </script>
		<label>Document Name<font style="color: red;">*</font></label>
		<input type="text" name="DocName" id="DocName" value="<? echo $DocName;?>" class="form-control input-sm" placeholder="Enter Document Name">
		
		<script type="text/javascript">
			ajax_combo3("DocMasterSave.php","#DocMaster","#DocList","",".body_overlay","DocList");
			ajax_combo3("DocMasterSave.php","#DocMaster","#DocumentType","",".body_overlay","ShowDocumentTyp");
			ajax_combo3("DocMasterSave.php","#DocMaster","#DocCondi","",".body_overlay","ShowDocumentCondition");
			ajax_combo3("DocMasterSave.php","#DocMaster","#DivAddBtn","",".body_overlay","AddBtn");
		</script><?
		$ArrForDocCondition=array();
		$ArrForDocConditionVal=array();
		$SqlcodesCONDOCPARA="SELECT CdCode,CdDesc,CdSpFlag FROM `codes` WHERE `CdType`='CONDOCPARA'";
		$ResCONDOCPARA=fexecute($SqlcodesCONDOCPARA);
		while($DataResCONDOCPARA=farray_fetch($ResCONDOCPARA))
		{
			extract($DataResCONDOCPARA);
			$ArrForDocCondition[$CdCode]=$CdDesc;
			$ArrForDocConditionVal[$CdCode]=$CdSpFlag;
			?><input type="hidden" name="ArrForDocConditionVal[<?echo trim($CdCode);?>]" value="<?echo $CdSpFlag;?>">
			<input type="hidden" name="ArrForDocCondition[<? echo trim($CdCode);?>]" value="<?echo $CdDesc;?>"><?
		}
		
		$SqlSocialResvMaster="SELECT SocialResvId,SocialResvName FROM `SocialResvMaster` where SocialResvStat='1'";
		$ResSocialResvMaster=fexecute($SqlSocialResvMaster);
		while($DataSocialResvMaster=farray_fetch($ResSocialResvMaster))
		{
			extract($DataSocialResvMaster);
			$ArrForDocCondition['SResv'.$SocialResvId]=$SocialResvName;
			$ArrForDocConditionVal['SResv'.$SocialResvId]='1';
			?>
			<input type="hidden" name="ArrForDocConditionVal[<?echo 'SResv'.$SocialResvId;?>]" value="1">
			<input type="hidden" name="ArrForDocCondition[<?echo 'SResv'.$SocialResvId;?>]" value="<? echo $SocialResvName;?>"><?
		}
	}
	elseif($ActionTyp=='2')///Assign document
	{ ?>
		<script> 
	    	var DivHide=["#DivAddBtn","#Docname","#DocumentType","#DocCondi","#DocShortname"];
			var DivShow=["#DivSession","#DivCourseLvl","#DivAssign","#ctof_lvl"];
	    	var DivShow=["#DivAssLvl"];
	    	for (i = 0; i < DivHide.length; i++) {	$(DivHide[i]).hide();}
	    	for (j = 0; j < DivShow.length; j++) {	$(DivShow[j]).show();}
	    	ajax_combo3("DocMasterSave.php","#DocMaster","#DivAssLvl","",".body_overlay","AssignLevel");
			ajax_combo3("DocMasterSave.php","#DocMaster","#DocList","",".body_overlay","DocList");
	    </script> <?
	}
	else
	{?>
		<script> 
	    	var DivHide=["#DivSession","#DivCourseLvl","#DivAssign","#DivFaculty","#DivCourse","#DivAddBtn",'#DivAssLvl',"#DocumentType","#DocCondi","#DocShortname"];
	    	for (i = 0; i < DivHide.length; i++) {	$(DivHide[i]).hide();}
			ajax_combo3("DocMasterSave.php","#DocMaster","#DocList","",".body_overlay","DocList");
		</script><?
	}
}
elseif($_REQUEST['spcl_value']=='ShowDocumentTyp')
{?>
	<label>Document Type <font style="color: red;">*</font></label>
	<select class="form-control input-sm" name="DocType" id="DocType">
		<option value=''>Select</option>
		<option value='CRD'>Caste Releated Documents</option>
		<option value='SRRD'>Special Reservation Releated Documents</option>
		<option value='QRD'>Quota Releated Documents</option>
		<option value='PRD'>Personal Documents</option>
		<option value='ARD'>Address Releated Documents</option>
		<option value='ASRD'>Admission Scheme Releated Documents</option>
		<option value='OTH'>Other Documents</option>
	</select><?
}
elseif($_REQUEST['spcl_value']=='ShowDocumentCondition')
{

	$ArrExtra1=array_filter(explode('|',$del_id));
    $ImpArrExtra1="'".implode("','",$ArrExtra1)."'";?>
	<label>Document Condition<font color='red'>*</font></label>
	<select id="ConditionFor" name="ConditionFor[]" class="multiselect-ui form-control input-sm" multiple="multiple" ><? 
		foreach($ArrForDocCondition as $KeyDocCondition => $DocCondition)
		{
			?><option value="<? echo trim($KeyDocCondition);?>" <? if(in_array(trim($KeyDocCondition),$ArrExtra1)){ ?> selected <?}?> ><? echo $DocCondition;?></option><?
		}
		?>    
	</select><?
}
elseif($_REQUEST['spcl_value']=='AssignLevel')
{?>
	<label>Assign Level</label><font style="color: red;">*</font>
    <select id="ctof_lvl" name="ctof_lvl" class="form-control input-sm" onchange='ajax_combo3("DocMasterSave.php","#DocMaster","#DivSession","",".body_overlay","Session");'>
        <option value="">Select</option>
        <option value="CO">Course Level</option>
        <option value="IC">Individual Course</option>
    </select>
	<script type="text/javascript">ajax_combo3("DocMasterSave.php","#DocMaster","#DocList","",".body_overlay","DocList");</script><?
}

elseif($_REQUEST['spcl_value']=='AddBtn')
{?>
 	<input type="button" name="AddDoc" id="AddDoc" value="Add Document" class="btn btn-primary btn-sm" onclick='ajax_combo3("DocMasterSave.php","#DocMaster","#DocList","",".body_overlay","AddDoc");'>
 	<input type="button" name="Back" id="Back" value="Back" class="btn btn-danger btn-sm" onclick='window.location.href="univ_home.php"'>
	<script type="text/javascript">ajax_combo3("DocMasterSave.php","#DocMaster","#DocList","",".body_overlay","DocList");</script><?
}

elseif($_REQUEST['spcl_value']=='Session')
{
	$ArrayDisable=["sel_level","sel_session","sel_course","sel_faculty"];
    foreach($ArrayDisable as $Element){?><script>$("#<?echo $Element;?>").val("");</script><? }

    if($ActionTyp=='2' and $ctof_lvl=='CO')
    { 
    	$onclick='ajax_combo3("DocMasterSave.php","#DocMaster","#DivCourseLvl","",".body_overlay","CourseLvl");';?>
    	<script> 
	    var DivHide=["#DivFaculty","#DivCourse"];
	    var DivShow=["#DivSession","#DivCourseLvl","#DivAssign","#ctof_lvl"];
	    for (i = 0; i < DivHide.length; i++) {	$(DivHide[i]).hide();}
	    for (j = 0; j < DivShow.length; j++) {	$(DivShow[j]).show();}
		</script><?
    }
    if($ActionTyp=='2' and $ctof_lvl=='IC')
    {
    	$onclick='ajax_combo3("DocMasterSave.php","#DocMaster","#DivFaculty","",".body_overlay","Faculty");';?>
    	<script> 
	    var DivHide=["#DivCourseLvl"];
	    var DivShow=["#DivSession","#DivAssign","#ctof_lvl","#DivFaculty","#DivCourse"];
	    for (i = 0; i < DivHide.length; i++) {	$(DivHide[i]).hide();}
	    for (j = 0; j < DivShow.length; j++) {	$(DivShow[j]).show();}
		</script><?
    }
   select_session('1','1',$size,'form-control input-sm','0','',$onclick,'1');
   ?><script type="text/javascript">ajax_combo3("DocMasterSave.php","#DocMaster","#DocList","",".body_overlay","DocList");</script><?
}

elseif($_REQUEST['spcl_value']=='CourseLvl')
{
	$ArrayDisable=["sel_level","sel_course","sel_faculty"];
    foreach($ArrayDisable as $Element)
    {?>
    	<script>$("#<?echo $Element;?>").val("");</script><?
    }
   
    $onclick='ajax_combo3("DocMasterSave.php","#DocMaster","#DivAssign","",".body_overlay","BtnAssign");';
	select_level($condition,"1","1",$size,'form-control input-sm','0',"Course Level",'','',$onclick,'1');
	?><script type="text/javascript">ajax_combo3("DocMasterSave.php","#DocMaster","#DocList","",".body_overlay","DocList");</script><?
}

elseif($_REQUEST['spcl_value']=='Courses')
{
	select_course($condition,"1","1",$size,"form-control input-sm chosen",$disabled,'ajax_combo3("DocMasterSave.php","#DocMaster","#DivAssign","",".body_overlay","BtnAssign");',$label,$name,$value,'1');
	?><script type="text/javascript">ajax_combo3("DocMasterSave.php","#DocMaster","#DocList","",".body_overlay","DocList");</script><?
}

elseif($_REQUEST['spcl_value']=='Faculty')
{
	$ArrayDisable=["sel_course"];
    foreach($ArrayDisable as $Element){?><script>$("#<?echo $Element;?>").val("");</script><?}
	select_faculty($condition,"1","1",$size,'form-control input-sm','0','ajax_combo3("DocMasterSave.php","#DocMaster","#DivCourse","",".body_overlay","Courses");',"",$name,$value,'1');
	?><script type="text/javascript">ajax_combo3("DocMasterSave.php","#DocMaster","#DocList","",".body_overlay","DocList");</script><?
}
elseif($_REQUEST['spcl_value']=='BtnAssign')
{?>
	<script type="text/javascript">ajax_combo3("DocMasterSave.php","#DocMaster","#DocList","",".body_overlay","DocList");</script><?
	
	$onclick='ajax_combo3("DocMasterSave.php","#DocMaster","#DocMsg","",".body_overlay","AssignDoc");';
	$disabled="";?>
	<input type="button" name="AssignDoc" id="AssignDoc" value="Assign" class="btn btn-primary btn-sm" onclick='<? echo $onclick;?>' <? echo $disabled;?> >
	<script type="text/javascript">ajax_combo3("DocMasterSave.php","#DocMaster","#DocList","",".body_overlay","DocList");</script><?
}

elseif($_REQUEST['spcl_value']=='AssignDoc')
{
	$sql_del='';
	if($ActionTyp=='2' and $ctof_lvl=='CO')
	{
		$ValidArray=['sel_session','sel_level'];
		$sql_del="delete from " . TABLE_AsignDoc . " where LevelId='$sel_level' and SnNo='$sel_session' and CoId='0' ";
	}
	if($ActionTyp=='2' and $ctof_lvl=='IC')
	{
		$ValidArray=['sel_session','sel_faculty','sel_course'];
		$sql_del="delete from " . TABLE_AsignDoc . " where LevelId='0' and SnNo='$sel_session' and CoId='$sel_course' ";
	}
	$res_del=fexecute($sql_del);
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
			new_alert('fa fa-check', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);exit();
        }
	}
	
	if(count(array_filter($DocOrder)) !=  count(array_unique(array_filter($DocOrder)))  and PARAM_CONFIG_MODE=="MUHS")
	{
		new_alert('fa fa-check', 'WARNING', 'Duplicate Document Order Found ...!', 'Red', 'close','','','',$Element); exit();
	}
	if(count(array_filter($ReportDocOrder)) !=  count(array_unique(array_filter($ReportDocOrder)))  and PARAM_CONFIG_MODE=="MUHS")
	{
		new_alert('fa fa-check', 'WARNING', 'Duplicate Report Order Found ...!', 'Red', 'close','','','',$Element); exit();
	}
	$SnSrNo=GetSnSrNo($sel_session);
	
	foreach($ChkDocId as $key => $DocId)
	{
		$report="Single_".$DocId;
		$Order='';
		if(in_array($DocId,$AllDocuments))
		{
			$Order=$DocOrder[array_search($DocId,$AllDocuments)];
		}
		$reportVal=$_REQUEST[$report];
		$IsReport='';
		if($reportVal=='Y')
		{
			$IsReport=$DocId;
		}
		$compulsoryName="ISCompl_".$DocId;
		$compVal=$_REQUEST[$compulsoryName];
	    $SqlIns="INSERT INTO " . TABLE_AsignDoc . " (`Id`, `SnNo`, `SnSrNo`, `LevelId`, `CoId`, `DocId`, `DocOrder`, `IsCompl`,`IsReport`, `EntryUser`, `EntryTime`,`Reportorder`) VALUES ('','$sel_session','$SnSrNo','$sel_level','$sel_course','$DocId','$Order','$compVal','$IsReport','$login_id','$date','$ReportDocOrder[$DocId]')";
		$Res=fexecute($SqlIns);	
		
		$TrackString=array("Table"=>TABLE_AsignDoc,"SnNo"=>$sel_session,"SnSrNo"=>$SnSrNo,"LevelId"=>$sel_level,"CoId"=>$sel_course,"DocId"=>$DocId,"DocOrder"=>$Order,"IsCompl"=>$compVal,"EntryUser"=>$login_id,"EntryTime"=>$date,"IsReport"=>$IsReport,"Reportorder"=>$ReportDocOrder[$DocId]);
		$JsonTrackString=json_encode($TrackString);	
		change_log($login_id,$JsonTrackString,$DocId,"ASIGN_DOC");
		$Module="ASIGN_DOC";
		CreateErrorLog($LogFileName,$Module,$TrackString);
	}
	?><script type="text/javascript">ajax_combo3("DocMasterSave.php","#DocMaster","#DocList","",".body_overlay","DocList");</script><?
	if($res_del and !$Res)
	{
		new_alert('fa fa-check', 'SUCCESS', 'Documents Deallocated Successfully...!', 'Green', 'close','','','');exit();
	}
	if($Res or $res_del)
	{
		new_alert('fa fa-check', 'SUCCESS', 'Documents Assigned Successfully...!', 'Green', 'close','','','');exit();
	}
	else
	{
		new_alert('fa fa-warning', 'WARNING', 'Something Went Wrong, Please Try Again...!', 'Red', 'close','','','');exit();
	}
}

///////add documents///////
elseif($_REQUEST['spcl_value']=='AddDoc')
{
	$ElemForvalid=array($DocName);
	$MsgForvalid=array("Enter Document Name");
	if(PARAM_CONFIG_MODE!='MUHS')
	{
		array_push($ElemForvalid,$DocType,$ConditionFor);
		array_push($MsgForvalid,"Select Document Type","Select Document Condition");
	}
	GetValidationMsg($ElemForvalid,$MsgForvalid);
	unset($ArrDocTypVal);
	foreach($ConditionFor as $CondiFor)
	{
		$ArrDocTypVal[]=$ArrForDocConditionVal[$CondiFor];
	}
	
	$ImpConditionFor='|'.implode('|',$ConditionFor).'|';
	if(!empty($ArrDocTypVal))
	{
		$ImpArrDocTypVal=implode('|',$ArrDocTypVal);
	}
	
	$sql = "INSERT INTO ". TABLE_DOCUMENT ." (`DocTypCode`, `DocName`, `DocAlert`, `DocOrder`, `DocIsDel`, `DocShName`, `IsReport`, `Reportorder`, `DocTypVal`, `Extra1`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$DocType','$DocName','$DocName','','1','$DocShName','','','$ImpArrDocTypVal','$ImpConditionFor','1','$login_id','$TimeStamp')";
	
	$res=fexecute($sql);
	$ArrayDisable=["DocName","DocType",'DocShName'];
    foreach($ArrayDisable as $Element)
    {?>
    	<script>$("#<?echo $Element;?>").val("");  $("#ConditionFor").multiselect("clearSelection");</script><?
	}
	?><script type="text/javascript">ajax_combo3("DocMasterSave.php","#DocMaster","#DocList","",".body_overlay","DocList");</script><?
	if($res)
	{
		new_alert('fa fa-check','SUCESS','Document Added Sucessfully...!', 'Green', 'close','','','');exit();
	}else
	{
		new_alert('fa fa-check','WARNING','Something Went Wrong...!', 'Red', 'close','','','');exit();
	}// mamta
}

elseif($_REQUEST['spcl_value']=='DocList')
{
	if($ActionTyp=='2' and $ctof_lvl=='IC' and !empty($sel_session) and !empty($sel_faculty) and !empty($sel_course) )
	{
		include 'DocMasterTbl.php';
	}
	elseif($ActionTyp=='2' and $ctof_lvl=='CO' and !empty($sel_session) and !empty($sel_level))
	{
		include 'DocMasterTbl.php';
	}elseif($ActionTyp=='1')
	{
		include 'DocMasterTbl.php';
	}
}

elseif($_REQUEST['spcl_value']=='DelDoc')
{
	$sqldel="DELETE FROM ".TABLE_DOCUMENT ."  WHERE `DocId`='$del_id'";
	$del=fexecute($sqldel);
	if($del)
	{
		new_alert('fa fa-CLOSE','WARNING','Document Deleted Sucessfully...!', 'Red', 'close','','','');?>
		<script type="text/javascript">
			$('#DocName').val(''); 
			$('#DocShName').val(''); 
			ajax_combo3("DocMasterSave.php","#DocMaster","#DocList","",".body_overlay","DocList");
		</script><?exit();
	}
}
elseif($_REQUEST['spcl_value']=='edit_doc')
{
	$del_id=$_REQUEST['del_id'];
	$SqlEdit="SELECT DocName,DocTypCode,DocShName,Extra1 from CtListDoc WHERE DocId='$del_id' limit 1";
	$ResEdit=fexecute($SqlEdit);
	$DataEdit=farray_fetch($ResEdit);
	extract($DataEdit); 
	   
	$ValidArray=['DocName','DocType','DocShName'];
	foreach($ValidArray as $key => $HtmlEle)
	{
		$value = $DataEdit[$key];?>
		<script>
			$("#<? echo $HtmlEle;?>").val("<? echo $value; ?>");
		</script><?
	}
    ?>
    <script>
		ajax_combo3("DocMasterSave.php","#DocMaster","#DocCondi","",".body_overlay","ShowDocumentCondition","<? echo $Extra1;?>");
		$('#btn_update').attr('onclick','return ajax_combo3("DocMasterSave.php","#DocMaster","#DocList","",".body_overlay","UpdateDoc","<? echo $del_id; ?>");');
    	$("#Divupdate").show();$("#AddDoc").hide(); 
    </script><? exit();
}

elseif($_REQUEST['spcl_value']=='UpdateDoc')
{
	$del_id=$_REQUEST['del_id'];
	unset($ArrDocTypVal);
	foreach($ConditionFor as $CondiFor)
	{
		$ArrDocTypVal[]=$ArrForDocConditionVal[$CondiFor];
	}
	$ImpConditionFor='|'.implode('|',$ConditionFor).'|';
	if(!empty($ArrDocTypVal))
	{
		$ImpArrDocTypVal=implode('|',$ArrDocTypVal);
	}
	
	$SqlUpdateDoc = "UPDATE CtListDoc SET DocName='$DocName',DocAlert='$DocName',DocTypCode='$DocType',DocTypVal='$ImpArrDocTypVal',Extra1='$ImpConditionFor',DocShName='$DocShName' WHERE DocId='$del_id'";
	$ResUpdate=fexecute($SqlUpdateDoc);
	$ValidArray=['DocName','DocType'];
	foreach($ValidArray as $HtmlEle)
	{
		?> <script>$("#<? echo $HtmlEle;?>").val(""); </script> <?php
	}?>
	<script>
		$("#Divupdate").hide(); 
		$("#ConditionFor").multiselect("clearSelection");
		ajax_combo3("DocMasterSave.php","#DocMaster","#DivAddBtn","",".body_overlay","AddBtn");
		ajax_combo3("DocMasterSave.php","#DocMaster","#DocList","",".body_overlay","DocList");
	</script><?php

	if($ResUpdate)
	{
		new_alert('fa fa-success', 'Success', 'Document Detail Updated successfully...!', 'Green', 'close','','','','');exit();
	}
	else 
	{
		new_alert('fa fa-warning', 'WARNING', 'Unable To Update Document Detail...!', 'Red', 'close','','','','');exit();
	}
}
elseif($_REQUEST['spcl_value']=='DelDocAssignmentConfirmation')
{?>
	<script>
	  	var confirmation = confirm("Do you really want to delete this document, because this document is already uploaded by some students");
		if (confirmation) 
		{
			ajax_combo3("DocMasterSave.php","#DocMaster","#DocMsg","",".body_overlay","DelDocAssignment","<? echo $del_id;?>");
		}
		else
		{
			ajax_combo3("DocMasterSave.php","#DocMaster","#DocList","",".body_overlay","DocList");
		}
	</script><?
}
elseif($_REQUEST['spcl_value']=='DelDocAssignment')
{
	$SqlAssignedDoc="SELECT * from " . TABLE_AsignDoc . " where Id='$del_id' limit 1";
	$ResAssignedDoc=fexecute($SqlAssignedDoc);
	$GetAssignedDoc=farray_fetch($ResAssignedDoc);
	extract($GetAssignedDoc);
	$TrackString=array("Table"=>TABLE_AsignDoc,"SnNo"=>$SnNo,"SnSrNo"=>$SnSrNo,"LevelId"=>$LevelId,"CoId"=>$CoId,"DocId"=>$DocId,"DocOrder"=>$DocOrder,"IsCompl"=>$IsCompl,"EntryUser"=>$EntryUser,"EntryTime"=>$EntryTime,"IsReport"=>$IsReport,"Reportorder"=>$Reportorder);
	$JsonTrackString=json_encode($TrackString);
	
	$sql_delete="delete from " . TABLE_AsignDoc . " where Id='$del_id' limit 1";
	$ResDelet=fexecute($sql_delete);
	?><script type="text/javascript">ajax_combo3("DocMasterSave.php","#DocMaster","#DocList","",".body_overlay","DocList");</script><?
	if($ResDelet)
	{
		$Module="ASIGN_DOC_DELETE";
		CreateErrorLog($LogFileName,$Module,$TrackString);
		change_log($login_id,$JsonTrackString,$DocId,"ASIGN_DOC_DELETE");
		new_alert('fa fa-success', 'Success', 'Document Assignment Details Deleted successfully...!', 'Green', 'close','','','','');exit();
	}
	else 
	{
		new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Document Assignment Details...!', 'Red', 'close','','','','');exit();
	}
}
?>
<script type="text/javascript"> $(".chosen").chosen();</script> 
<script type="text/javascript">
		$(function() {
    $('.multiselect-ui').multiselect({
        includeSelectAllOption: true,
		maxHeight: 350  
    });
});
</script>
