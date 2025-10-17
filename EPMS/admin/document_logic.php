<?
$ashu="ashu";
	if($m_mode!='add')
	{
		//echo $sql_doc="select DocId from " . TABLE_ASSIGN_DOC . " where CasteCode='$sel_admi_cat' and CfCoId='$CfCoId'";
		if($cet_mark >=120 && $cet_mark <=150){
			$sql_doc="select DocId from " . TABLE_ASSIGN_DOC . " where CasteCode='$sel_stu_cate' and CfCoId='$CoId' and CTypeId='$sel_quota'";
		}
		else{
			$sql_doc="select DocId from " . TABLE_ASSIGN_DOC . " where CasteCode='$sel_admi_cat' and CfCoId='$CoId' and CTypeId='$sel_quota'";
		}
		$res_doc=fexecute($sql_doc); 
		while($data=farray_fetch($res_doc)){
			$DocId[]= $documentid=$data['DocId'];
			$DocName[]= get_val("select DocName from " . TABLE_DOCUMENT . " where DocId='$data[DocId]'","DocName");
			$DocAlert[]= get_val("select DocAlert from " . TABLE_DOCUMENT . " where DocId='$data[DocId]'","DocAlert");
			if($FormNo=='' and $sid!=''){
				$FormNo=$sid;
				$m_uniq_id=$uniq_id;
			}
			$FileName[]=get_val("select FileName from " . TABLE_UPLOAD . " where DocId='$data[DocId]' and FormNo='$FormNo' and uniq_id='$m_uniq_id'","FileName"); ?>
		<?}
			
		$sql="select DocId,Remark,RmkStatus from " . TABLE_UPLOAD . " where FormNo='$FormNo' and uniq_id='$m_uniq_id'";
		$res=fexecute($sql); 
		while($fetch=farray_fetch($res)){
			$UploadDoc[]=$fetch['DocId'];
			$Remark[]=$fetch['Remark']; 
			$RmkStatus[]=$fetch['RmkStatus']; ?>
			<input type="hidden" name="old_doc[]" value="<?php echo $fetch['DocId'];?>">
		<? } ?>
		
		<table class="table" border="1" width="100%">
		<th>Name of Document</th>
		<th>Uplaod</th>
		<th colspan="2">Remark</th>
		<?php for($i=0; $i<sizeof($DocId); $i++){ ?>
		<tr>
			<td width="50%"><?echo $DocId[$i]."-".$DocName[$i];?></td>
			<?php if($m_mode!="view"){?>
				<td width="5%">
				<?
				if(!in_array($DocId[$i],$UploadDoc)){} else{
					$rmk_id=array_search($DocId[$i],$UploadDoc);}
				?>
				<?if((($Remark[$rmk_id]!='' or $FileName[$i]=='') and $RmkStatus[$rmk_id]!='1') or !in_array($DocId[$i],$UploadDoc)){ ?>
					<input type="file" name="<?php echo $DocId[$i];?>" id="<?echo $DocId[$i];?>">
					<input type="hidden" name="doc[]" value="<?php echo $DocId[$i];?>">
					<input type="hidden" name='js_doc[]' id='js_doc[]' value='<? echo $DocId[$i];?>'>
					<input type="hidden" name='js_comp_alrt[]' id='js_comp_alrt[]' value='<? echo $DocAlert[$i];?>'>
				<? }
				else{
				?>
					<button type="button" <?if(!in_array($DocId[$i],$UploadDoc)){?> disabled<?}?> data-toggle="modal" data-prod-id="<? echo $DocName[$i];?>" data-id="<? echo '../uploads/'.$sid.'/'.$FileName[$i];?>" title="Add this item" class="open-AddBookDialog btn btn-info btn-xs" data-target="#myModal" name="view_lc_cert">VIEW</button></td>
				<? } ?>
				<td><?php 
				if(!in_array($DocId[$i],$UploadDoc)){} else{
					$rmk_id=array_search($DocId[$i],$UploadDoc);
				echo $Remark[$rmk_id]; } ?></td>
			<?}
			elseif($m_mode=="view"){
				$rmk_id='';
				if(!in_array($DocId[$i],$UploadDoc)){} else{
				$rmk_id=array_search($DocId[$i],$UploadDoc); }
				?>
				<td width="5%"><button <?if(!in_array($DocId[$i],$UploadDoc)){?> disabled<?}?> type="button" data-toggle="modal" data-prod-id="<? echo $DocName[$i];?>" data-id="<? echo '../uploads/'.$FormNo.'/'.$FileName[$i];?>" title="Add this item" class="open-AddBookDialog btn btn-info btn-xs" data-target="#myModal" name="view_lc_cert">VIEW</button></td>
				<td><input type="text" id="<? echo $DocId[$i]; ?>" name="<? echo $DocId[$i]; ?>" value="<?echo $Remark[$rmk_id];?>" onkeyup="return disable_approve();"/></td>
				<td><input type="button" class="btn btn-danger btn-xs" value="Clear" onclick="return clear_remark(<? echo $DocId[$i]; ?>);"></td>
				<input type="hidden" name="upload_doc[]" value="<?echo $DocId[$i];?>">
			<?php } ?>
		</tr>
		<?php } ?>
		<!-- Modal -->
		<div id="myModal" class="modal fade" role="dialog">
			<div class="modal-dialog modal-lg">
				<div class="modal-content">
					<div class="modal-header" style="padding-top: 5px; padding-bottom: 5px; height: 36px;">
						<!--<button type="button" class="close" data-dismiss="modal">&times;</button>-->
						<h4 class="modal-title"><p id="pTest"></p></h4>
					</div>
					<div class="modal-body">
						<embed scr="" id='show' frameborder="0" width="100%" height="500px"/>
					</div>
				</div>
			</div>
		</div>
		</table>
	<? }  ?>
	<script>
	$(document).on("click", ".open-AddBookDialog", function (){
		var myBookId = $(this).data('id');
		var docname = $(this).data('prod-id');
		jQuery('embed#show').attr('src', myBookId);
		$('p#pTest').text(docname)
	});
	</script>