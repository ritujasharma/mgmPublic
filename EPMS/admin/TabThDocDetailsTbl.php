<style type="text/css">
    #StudDocDetailsTbl thead tr {
        background-color:#d8d6d4;
    }
    #StudDocDetailsTbl thead th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    #StudDocDetailsTbl tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }
</style>
<!--<div class="row" style="padding-top:45px; padding-bottom:6px;">-->
 <div class="col-md-12" style="padding-top:45px; padding-bottom:6px;">
						<table id="StudDocDetailsTbl" width="100%" align="center">
							<thead>
								<tr>
									<th width="10%" style="text-align:center">Sr No.</th>
									<th width="30%">Documents Name</th>
									<th width="30%">Documents Description</th>
									<th width="20%" style="text-align:center">View</th>
									<? $app_stat=get_val("select App_Stat from " . TABLE_THESIS . " where 	`Mobile`='$Uname'limit 1","App_Stat");
										if($app_stat=='R' or $app_stat=='E')
										{
											$styles="style='text-align:center;display:none;'";
											$style="style='padding-bottom: 2px;display:none;'";
										}else
										{
											$styles="style='text-align:center;'";
											$style="style='padding-bottom: 2px;'";
										}?>
									<th width="20%" <?echo $styles ?>>Action</th>
									<!--<th width="20%" style="text-align:center">Remarks</th>-->
								</tr>
							</thead>
							<tbody>
								<?
								$StuId=get_val("select StuId from ".TABLE_THESIS."   where AfId='$AfId'","StuId");
								$FileNameFinal="../uploads/Thesis/".$StuId."/";
								$SqlDocMaster="SELECT * from ".TABLE_DOCUPLOAD." where  EntryStat='1' and StuId='$StuId' order by Id ";
								
								$ResSqlDocMaster=fexecute($SqlDocMaster);
								while($DataDocMaster =farray_fetch($ResSqlDocMaster))
								{
									extract($DataDocMaster);
									
									$Did[]=$StuFileDocId;
									$FileName[]=$StuFileName;
									
								}
								foreach($Did as $key =>  $DocId)
								{
									$SqlTabStuDocument="select * from ".TABLE_DOCUMENT." where DocId='$DocId' and EntryStat='1' ORDER BY `DocOrder`";
									$ResTabStuDocument=fexecute($SqlTabStuDocument);
									$DataTabStuDocument=farray_fetch($ResTabStuDocument);
									extract($DataTabStuDocument);
									$id=$Id;
									//$Id=$DocId;
									$docName[]=$DocName;
									$StuFileDesc=get_val("select StuFileDesc from ".TABLE_DOCUPLOAD." where StuId='$StuId' and StuFileDocId='$Id'","StuFileDesc");
									?>
									<tr>
										 <td style="text-align:center; vertical-align:middle;"><? echo ++$Count; ?></td>
										 <td class="text-left"><? echo $docName[$key]; ?></td>
										 <td class="text-left"><? echo $StuFileDesc; ?></td>
										 <td class="text-center">
											<!-- <a href="#" class="ModalDocumentViewer" style="color:green; text-decoration:none;" data-toggle="modal" data-target="#ModalView" data-prod-id="<? echo $DocName; ?>" data-id="<? echo $FileNameFinal.$FileName[$key]; ?>" title="View Document">
											  View
											 </a>-->
											 <!--<a href="#" class="open-AddBookDialog btn btn-sm view_data" id="<?php echo $FileNameFinal.$FileName[$key]; ?>" ><i class="fa fa-file" aria-hidden="true" style="color:#ff8d00;font-size:15px;"></i> View Document</a>-->
											 <a  href="<?echo $FileNameFinal.$FileName[$key];?>" style="background-color:<? echo $style_btn_color;?>"   name="view_lc_cert" target="_blank">											  View Document</a>
										</td>
										<td align="center"  <?echo $style;?>>
											<a href="#" onclick='return ajax_combo3("TabThDocDetailsSave.php","#FormTabMenu","#status","",".body_overlay","delete_state","<? echo $id; ?>");'  disabled><i class="fa fa-trash" aria-hidden="true" style="color: red"></i></a>
										</td>
										<!--<td align="center" style="padding-bottom: 2px;">
											<a href="#"class="open-AddBookDialog  view_data" id="<?php echo $Id; ?>" >View</a>
										</td>-->
										 
										</tr>
								<?}
								
								//print_r($docId);
								?>
							</tbody>
						</table>
					</div>
                </div>
				<div id="dataModal" class="modal fade container"  style="margin-left: -16%!important;">  
	<div class="modal-dialog col-md-12" style="width:50%!important;"> 
		<div class="modal-content">  
			<div class="modal-header">  
				<button type="button" class="close" data-dismiss="modal">&times;</button>
			  <h4 class="modal-title" align="center" style="font-size:20"><b>Student Remark Details</b></h4> 
			</div>  
			<div class="modal-body" id="document_detail" style="display: inline-block!important;width:100%!important;height: 300px!important"></div>  
			<div class="modal-footer">  
				<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>  
			</div>  
		</div>  
	</div>  
</div>
<script>
	$(document).on('click', '.view_data', function() 
	{
		var DocId = $(this).attr("Id");
		
		if (DocId != '') 
		{
			$.ajax({
			url: "mymodaldoc.php",
			method: "POST",
			data: {
			DocId: DocId
			},
			success: function(data) 
			{
				$('#document_detail').html(data);
				$('#dataModal').modal('show');
			}
			});
		}
	});
</script>