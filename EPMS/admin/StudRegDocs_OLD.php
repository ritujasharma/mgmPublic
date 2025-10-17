
<table class="table responsive"  style="font-size:13px;" id="Docs"><?

$DisplayPayBtn="display:none";
$DocCondi=GetAsignDocCondi($sel_session,$m_sel_course,$LevelId);
unset($TotDocs); unset($NotUploadedDocs);

$onchange="";
$show_upload_button="hidden";
$CheckBox="file";//$CheckBox="checkbox";
$readonly="";//$readonly="readonly";
$checked="checked";
$disabled="";//$disabled="disabled";
$style="display:none";

$sql_uploads="select distinct DocId, FileName, Remark from doc_upload where FormNo='$FormNo' and uniq_id='$m_uniq_id'";
$res_uploads=fexecute($sql_uploads);
$CountofDocs=mysqli_num_rows($res_uploads);
while($data_uploads=farray_fetch($res_uploads))
{

	$Docidfordelete=$data_uploads['DocId'];
	$FileName=$data_uploads['FileName'];
	
	$SqlSelect=get_val("select a.id as Ids FROM doc_upload a inner join doc_upload b where a.FormNo=b.FormNo and a.uniq_id=b.uniq_id and a.DocId=b.DocId and a.FileName=''  and a.FormNo='$FormNo'  and a.uniq_id='$m_uniq_id' and a.id!=b.id and a.DocId='$Docidfordelete' limit 1","Ids");
	if(!empty($SqlSelect))
	{
		$SqlDelete="delete FROM doc_upload where id='$SqlSelect' limit 1";
		$ResDelete=fexecute($SqlDelete);
	}
	 if($sel_stu_cate=='2')
	{
		$ArrDelDoc=['3','4','15'];
		foreach($ArrDelDoc as $DocKey)
		{
			if($DocKey==$Docidfordelete and $FileName=='')
			{
				 $SqlDelete="delete FROM doc_upload where DocId='$Docidfordelete' and FileName='' and FormNo='$FormNo' and uniq_id='$m_uniq_id' limit 1";
				$ResDelete=fexecute($SqlDelete);
			}
		}
	} 
	
	$ReUpdDoc[]=$UpDocId=$data_uploads['DocId'];

	$IsCompl=get_val("select IsCompl from CtAsignDoc where DocId='$UpDocId' and $DocCondi limit 1","IsCompl");
	$Remark[]=$data_uploads['Remark'];
	$TotDocs[]=$UpDocId;
	?><input type="hidden" name="UpDocId[]" id="UpDocId[]" value="<? echo $UpDocId; ?>"><?
	if($FileName=='' and $IsCompl!='0' and !empty($IsCompl))
	{
		$NotUploadedDocs[]=$UpDocId;?>
		<input type="hidden" name="NotUpDocId[]" id="NotUpDocId[]" value="<? echo $UpDocId; ?>"><?
	}
	elseif($FileName=='' and $IsCompl=='0')
	{?>
		<input type="hidden" name="NotCompUpDocId[]" id="NotCompUpDocId" value="<? echo $UpDocId; ?>"><?
	}
	else
	{?>
		<input type="hidden" name="NotUpDocId[]" id="NotUpDocId[]" value="<? echo $UpDocId; ?>"><?
	}
}

//if student login then all the admin related buttons should be disabled
if(!$_SESSION['uniq_id'])
{
	$show_final_submit="hidden";
	$show_upload_button="hidden";
	$submit_form="";
	$upload_doc="";
}

//If uploading of student documents are pending then don't show submit button. only show upload button
if(sizeof($NotUploadedDocs)>0 and $_SESSION['uniq_id'])
{
	$show_upload_button="submit";
	$show_final_submit="hidden";
	$upload_doc="upload_doc";
	$submit_form="";
	$CheckBox="file";$style="display:none";
	$checked="";
	$disabled="";
	$onchange='onchange="return validate_doc_upd(this,this.id);"';
	$Condition=" and l.DocId  IN ( '" . implode($TotDocs, "', '") . "' )";
}
$dischk='display:none';
//If uploading of all documents is dont, then shown submit button only
if(sizeof($NotUploadedDocs)==0 and $_SESSION['uniq_id'])
{
	$show_final_submit="submit";
	$show_upload_button="hidden";
	$submit_form="submit_form";
	$dischk='';
	$upload_doc="";
	$Condition=" and l.DocId  IN ( '" . implode($TotDocs, "', '") . "' )";
}

if(sizeof($ReUpdDoc)>0 and $_SESSION['uniq_id'] and sizeof($NotUploadedDocs)=='0')
{ 
	$show_upload_button="submit";
	$upload_doc="upload_doc";
}
//if student submitted the form then to hide the buttons
if($stage4=='yes' and $_SESSION['uniq_id'] and $CfApprovStat!='CR' and $CfApprovStat!='FR' and $CfApprovStat!='SR' and $CfApprovStat!='HR' and $stage3!='yes')///03-07-2019
{
	$show_final_submit="hidden";
}

if(!$_SESSION['uniq_id'] and $stage4=='yes')
{ 
	$Condition=" and l.DocId  IN ( '" . implode($TotDocs, "', '") . "' )";
}

if($m_mode=='add')
{
	$checked="checked";$disabled="disabled";
	unset($DefaultDocCon);
	$sqlDocIsdel="SELECT * FROM `CtListDoc` where DocIsDel='0'";
	$resDocIsdel=fexecute($sqlDocIsdel);
	while($dataDocIsdel=farray_fetch($resDocIsdel))
	{
		$DefaultDocCon[]=$dataDocIsdel['DocId'];
	}
	
	$DefaultDocCon="and l.DocId not IN ('" . implode($DefaultDocCon, "', '") . "' )";
}
else
{
	if($_SESSION['uniq_id'])
	{
		$CheckBox="file"; 
		$onchange='onchange="return validate_doc_upd(this,this.id);"';
		$disabled="";//6-05-2019
	}
	$sql_uploads="select DocId, FileName, Remark from doc_upload where FormNo='$FormNo' and uniq_id='$m_uniq_id' and FileName!='' ";//die();
	if($CountofDocs!='0'){
		$DefaultDocCon="and l.DocId  IN ( '" . implode($TotDocs, "', '") . "' )";
	}
	
	//if student submitted the form then to hide the buttons
	if($stage4=='yes' and $_SESSION['uniq_id'] and $CfApprovStat!='CR' and $CfApprovStat!='FR' and $CfApprovStat!='SR' and $CfApprovStat!='HR' and $stage3!='yes' )	 //03-07-2019
	{
		$show_upload_button="hidden";
		$show_final_submit="hidden";
		$CheckBox="CheckBox"; $readonly="readonly";
		$DisplayPayBtn="";
	}
}

$sql_doc="select distinct l.DocId, l.DocName,a.IsCompl from CtListDoc as l join CtAsignDoc as a on l.DocId=a.DocId where $DocCondi $DefaultDocCon  $Condition  order by a.DocOrder";
$res_doc=fexecute($sql_doc);
$ResCou=mysqli_num_rows($res_doc);
?>
<tr>
	<th style="text-align:center;" width="5%">Sr No.</th>
	<th  >Document Name</th>
	<th style="text-align:center;" colspan="2">Action</th><?
	$ArrMode=array('add','edit');
	if(!in_array($_GET['mode'],$ArrMode))
	{?>
		<th width="15%">Remark</th>
		<? if(!$_SESSION['uniq_id'])
		{?>
			<th >Clear Remark</th><? 
		} 
	}
	else{
		?><th width="15%">Remark</th><?
	}?>
</tr>
<?$i=1;
unset($ArrComplDoc);
while($data_doc=farray_fetch($res_doc))
{
	$DocId=$data_doc['DocId'];
	$DocName=$data_doc['DocName']; 
	$IsCompl=$data_doc['IsCompl']; 
	$GetDocStat=get_val("select DocId from doc_upload where FormNo='$FormNo' and uniq_id='$m_uniq_id' and DocId='$DocId' limit 1","DocId");
	$GetFileName=get_val("select FileName from doc_upload where FormNo='$FormNo' and uniq_id='$m_uniq_id' and DocId='$DocId' limit 1","FileName");
	if($IsCompl!='0' and $GetFileName=='')
	{
		$ArrComplDoc[]=$DocId;
	}
	if(in_array($DocId,$TotDocs))
	{
		$position=array_search($DocId,$TotDocs);
		$txt_rmk=$Remark[$position];
	}
	$btn_function="return btn_change();";
?>
<tr>
	<td style="text-align:center;"><? echo $i++;?></td>
	
	<td width="60%"><? echo $DocName; if($IsCompl!='0'){?> <font style="color: red;">*</font><?}?></td>
	<td align="center"><?
	 	$time =  microtime(true);
		if($GetFileName!='')
		{?>
			<button type="button" data-toggle="modal" data-prod-id="<? echo $DocName;?>" data-id="<? echo '../uploads/'.$m_uniq_id.'/'.$GetFileName."?time=".$time;?>" title="Add this item" class="open-AddBookDialog btn btn-info btn-xs" data-target="#myModal_<? echo $DocId; ?>" name="view_lc_cert">VIEW</button></td><?
		}?>
	</td>
	<td align="center">	
		<input <? echo $checked; echo " "; echo $readonly;echo " ";  echo $disabled;?> type="<? echo $CheckBox;?>" name="<? echo $CheckBox."_".$DocId;?>" id="<? echo $CheckBox."_".$DocId;?>" value="<? echo $DocId;?>" <?echo $onchange;?> checked  style="<? //echo $style;?>";> 
		<input type="text" name="<? echo $CheckBox."_".$DocId;?>" value="<? echo $DocId;?>">
	</td>
	
	<? 
	$ArrMode=array('add','edit');
	//if($_GET['mode']!='add')
	
	if(!in_array($_GET['mode'],$ArrMode))
	{?>
		<td>
			<input class="remark" type="text" name="<? echo 'txt_rmk_'.$DocId;?>" id="<? echo 'txt_rmk_'.$DocId;?>" value="<? echo $txt_rmk;?>" size="25" onkeyup="<? echo $btn_function;?>">
		</td>
		<? if(!$_SESSION['uniq_id'])
		{?>
			<td>
				<input type="button" name="<? echo 'clr_rmk_'.$DocId;?>" id="<? echo 'clr_rmk_'.$DocId;?>" value="Clear" class="btn btn-danger btn-xs" onclick="return clr_rmk(<? echo $DocId; ?>);">
			</td>
		<? } 
	}
	else
	{?>
		<td><? echo $txt_rmk;?></td><?
	}?>
</tr>
<div id="myModal_<? echo $DocId; ?>" class="modal fade" role="dialog" >
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header" style="padding-top: 5px; padding-bottom: 5px; height: 36px;">
				<h4 class="modal-title"><p id="pTest"></p></h4>
			</div>
			<div class="modal-body">
				<embed scr="" id='show' frameborder="0" width="100%" height="500px"/>
			</div>
		</div>
	</div>
</div>
<?
}
?>

</table>
<script>
$(document).on("click", ".open-AddBookDialog", function ()
{
var time='<? echo $time;?>';
var myBookId = $(this).data('id');
var docname = $(this).data('prod-id');
jQuery('embed#show').attr('src',myBookId + '?time=' + time);
$('p#pTest').text(docname);
});
</script>