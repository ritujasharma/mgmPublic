<!-- <div class="table responsive"> -->
	<?$ArrMode=array('add','edit');?>
<table class="table responsive"  style="font-size:13px;">
	<tr>
		<th style="text-align:center;" width="5%">Sr No.</th>
		<th style="text-align:left;" width="5%">Action</th>
		<th width="55%" >Document Name</th>
		
		<? if(!in_array($_GET['mode'],$ArrMode)){?>
		<th width="20%">Remark</th>
		<? if(!$_SESSION['uniq_id']){?>
		<th width="15%">Clear Remark</th>
		<? } }
		else{
		?><td width="15%">Remark</td><?
	}?>
	</tr>
	<?
	unset($TotDocs); unset($NotUploadedDocs);
	$onchange="";
	$show_upload_button="hidden";
	$CheckBox="checkbox";
	 $sql_uploads="select DocId, FileName, Remark from doc_upload where FormNo='$FormNo' and uniq_id='$m_uniq_id'";
	$res_uploads=fexecute($sql_uploads);
	while($data_uploads=farray_fetch($res_uploads))
	{
		$FileName=$data_uploads['FileName'];
		$UpDocId=$data_uploads['DocId'];
		$Remark[]=$data_uploads['Remark'];
		$TotDocs[]=$UpDocId;
		?><input type="hidden" name="UpDocId[]" id="UpDocId[]" value="<? echo $UpDocId; ?>"><?
		if($FileName==''){
			$NotUploadedDocs[]=$UpDocId;
			?>
			<input type="hidden" name="NotUpDocId[]" id="NotUpDocId[]" value="<? echo $UpDocId; ?>">
			<?
		}
	}
	//print_r($NotUploadedDocs);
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
		$CheckBox="file";
		$onchange='onchange="return validate_doc_upd(this,this.id);"';
		$Condition=" and l.DocId  IN ( '" . implode($TotDocs, "', '") . "' )";
	}
	//If uploading of all documents is dont, then shown submit button only
	if(sizeof($NotUploadedDocs)==0 and $_SESSION['uniq_id'])
	{
		$show_final_submit="submit";
		$show_upload_button="hidden";
		$submit_form="submit_form";
		$upload_doc="";
		$Condition=" and l.DocId  IN ( '" . implode($TotDocs, "', '") . "' )";
	}
	
	//if student submitted the form then to hide the buttons
	if($stage4=='yes' and $_SESSION['uniq_id'] and $CfApprovStat!='CR' and $CfApprovStat!='FR' and $CfApprovStat!='SR' and $CfApprovStat!='HR')
	{
		$show_upload_button="hidden";
		$show_final_submit="hidden";
	}
	
	if(!$_SESSION['uniq_id'] and $stage4=='yes')
	{ 
		$Condition=" and l.DocId  IN ( '" . implode($TotDocs, "', '") . "' )";
	}
	

	

	$DocCondi=GetAsignDocCondi($sel_session,$m_sel_course,$LevelId);
	/*if(empty($DocCondi))
    {
        alert_fail("DocMaster.php", "Please Assign Documents...!");
    }*/

	$sql_doc="select l.DocId, l.DocName from CtListDoc as l join CtAsignDoc as a on l.DocId=a.DocId where $DocCondi  $Condition   order by a.DocOrder";
	//echo $sql_doc="select DocId, DocName from CtListDoc $Condition order by DocOrder";
	$res_doc=fexecute($sql_doc);
	$ResCou=mysqli_num_rows($res_doc);
	$i=0;
	while($data_doc=farray_fetch($res_doc))
	{
		$DocId=$data_doc['DocId'];
		$DocName=$data_doc['DocName']; 
		$GetDocStat=get_val("select DocId from doc_upload where FormNo='$FormNo' and uniq_id='$m_uniq_id' and DocId='$DocId' limit 1","DocId");
		$GetFileName=get_val("select FileName from doc_upload where FormNo='$FormNo' and uniq_id='$m_uniq_id' and DocId='$DocId' limit 1","FileName");
		if(in_array($DocId,$TotDocs))
		{
			$position=array_search($DocId,$TotDocs);
			$txt_rmk=$Remark[$position];
		}
		if($DocId==$GetDocStat){$checked="checked";}
		else{$checked="";}
		
		$btn_function="return btn_change();";
	?>
	<tr>
		<td style="text-align:center;"><? echo ++$i;?></td>
		<td style="text-align:left;">
			<? if($GetFileName==''){
			?>
			<input <? echo $checked;?> type="<? echo $CheckBox;?>" name="<? echo $CheckBox."_".$DocId;?>" id="<? echo $CheckBox."_".$DocId;?>" value="<? echo $DocId;?>" <?echo $onchange;?>>
			<? } 
			elseif($GetFileName!=''){			?>
				<button type="button" data-toggle="modal" data-prod-id="<? echo $DocName;?>" data-id="<? echo '../uploads/'.$m_uniq_id.'/'.$GetFileName;?>" title="Add this item" class="open-AddBookDialog btn btn-info btn-xs" data-target="#myModal" name="view_lc_cert">VIEW</button></td>
			<?
			}?>
		</td>
		<td><? echo $DocName;?></td>
		
		<? if(!in_array($_GET['mode'],$ArrMode)){?>
		<td>
			<input class="remark" type="text" name="<? echo 'txt_rmk_'.$DocId;?>" id="<? echo 'txt_rmk_'.$DocId;?>" value="<? echo $txt_rmk;?>" size="25" onkeyup="<? echo $btn_function;?>">
		</td>
		<? if(!$_SESSION['uniq_id']){?>
		<td>
			<input type="button" name="<? echo 'clr_rmk_'.$DocId;?>" id="<? echo 'clr_rmk_'.$DocId;?>" value="Clear" class="btn btn-danger btn-xs" onclick="return clr_rmk(<? echo $DocId; ?>);">
		</td>
		<? } }
		else{
		?><td width="15%"><? echo $txt_rmk;?></td><?
	}?>
	</tr>
	<?
	}
	?>
	<div id="myModal" class="modal fade" role="dialog">
		<div class="modal-dialog" style="left:auto !important; width:80% !important; height:80% !important;">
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
	</table>
<!-- </div> -->
<script>
$(document).on("click", ".open-AddBookDialog", function (){
	var myBookId = $(this).data('id');
	var docname = $(this).data('prod-id');
	jQuery('embed#show').attr('src', myBookId);
	$('p#pTest').text(docname);
});
</script>