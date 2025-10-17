<div class="panel panel-default" style="margin-bottom:10px;">
    <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Document Upload</strong></div>
    <div class="panel-body table-responsive" style="background-color:#EEEEEE;" id="pbody_doc_upd">
        <div class="row">
            <div class="form-group col-md-4">
                <? document_type('1','','','form-control input-sm',$disabled,'','ajax_combo3("ajax_admin.php","#tprofile","#table_doc_upd","",".body_overlay","document_type")');?>
            </div>
            <div class="form-group col-md-4">
                <? input_type('Issued By Authority','text','DocIssuedBy','DocIssuedBy',$DocIssuedBy,'form-control input-sm','','','','',$disabled,'','','','',$style); ?>
            </div>
            <div class="form-group col-md-2">
                <? input_type('Date Of Issue','date','DocIssueDate','DocIssueDate',$DocIssueDate,'form-control input-sm','','','','',$disabled,'','','','',$style); ?>
            </div>
            <div class="form-group col-md-2">
                <? input_type('File To Upload','file','DocFilePath','DocFilePath',$DocFilePath,'form-control input-sm','','','','',$disabled,'','','','',$style); ?>
            </div>
        </div>
        <div class="row">
            <div class="col-md-8">
                <div class="loader_doc_upd" style="display:none;">
                    <img src="../images/loading.gif" alt="Loading..." width="40px" height="30px">
                </div>
            <?	
                if($resins_TeacherDoc and $is_ajax=="True")
                {
                    echo "<h5 id='div_doc_upd' style='color:green; margin-bottom:0px;'><b>Document Uploaded Successfully...!</b></h5>";
                }
				elseif($resdel_CtTeacherDoc and $is_ajax=="True")
				{
					echo "<h5 id='div_doc_upd' style='color:green; margin-bottom:0px;'><b>Document Details Deleted Successfully...!</b></h5>";
				}
				elseif((!$resins_TeacherDoc or !$resdel_CtTeacherDoc) and $is_ajax=="True")
                {
                    echo "<h5 id='div_doc_upd' style='color:red; margin-bottom:0px;'><b>Something Went Wrong, Please Try Again...!</b></h5>";
                }
				elseif($ThrowError=='true')
				{
					echo "<h5 id='div_doc_upd' style='color:red; margin-bottom:0px;'><b>Duplicate document found, Please Try Again...!</b></h5>";
				}
            ?>
            </div>
			<div class="col-md-2">
				<!-- <button type="button" style="float:right;" class="btn btn-primary btn-sm" data-toggle="collapse" data-target="#doc_demo">View Records</button> -->
			</div>
            <div class="col-md-2">
                <input type="submit" style="float:right;" class="btn btn-primary btn-sm" name="btn_doc_upd" id="btn_doc_upd" value="Save Document Details" />
            </div>
        </div>
    </div>
</div>

<!-- collapse -->
<div class="table-responsive" id="table_doc_upd">
	<table id="myTable" class="table table-hover">
		<thead>
			<tr>
				<th style="text-align:center">No.</th>
				<th>Document Name</th>
				<th>Issued By</th>
				<th>Issue Date</th>
				<th>Status</th>
				<th style="text-align:center;">Action</th>
			</tr>
		</thead>
		<tbody>
		<?
			$sql_CtTeacherDoc="select * from ". TABLE_TDOC ." where TeacherId='$TeacherId'";
			$res_CtTeacherDoc=fexecute($sql_CtTeacherDoc);
			$row_cnt=fnum_rows($res_CtTeacherDoc);
			if($row_cnt==0)
			{
			?>
				<tr><td colspan="6" align="center" style="color:red; font-size:15px !important;">No Documents Found...!</td></tr>
			<?
			}else
			{
				$m_cnt=0;
				while($data_CtTeacherDoc=farray_fetch($res_CtTeacherDoc))
				{
					$Id=$data_CtTeacherDoc['Id'];
					$DocType=$data_CtTeacherDoc['DocType'];
					$DocShName=get_val("select DocShName from ". TABLE_TEACHER_DOC ." where DocId='$DocType' limit 1","DocShName");
					$DocName=get_val("select DocName from ". TABLE_TEACHER_DOC ." where DocId='$DocType' limit 1","DocName");
					$DocDelAlw=get_val("select DocDelAlw from ". TABLE_TEACHER_DOC ." where DocId='$DocType' limit 1","DocDelAlw");
					$DocIssuedBy=$data_CtTeacherDoc['DocIssuedBy'];
					$DocIssueDate=$data_CtTeacherDoc['DocIssueDate'];
					//$DocIssueDate=date("d-m-Y", strtotime($DocIssueDate));
					
					if($DocIssueDate=="0000-00-00" or $DocIssueDate=="")
					{
						$DocIssueDate="Not Applicable";
					}
					else
					{
						$DocIssueDate=date("d-m-Y", strtotime($DocIssueDate));
					}
					$DocStatus=$data_CtTeacherDoc['DocStatus'];
					$DocFilePath=$data_CtTeacherDoc['DocFilePath'];
					$final_path="../TeacherDoc/".$DocFilePath;
		?>
					<tr>
						<td style="text-align:center"><?echo ++$m_cnt;?></td>
						<td><?echo $DocName;?></td>
						<td><?echo $DocIssuedBy;?></td>
						<td><?echo $DocIssueDate;?></td>
						<td><?echo $DocStatus;?></td>
						<td >
							<!-- <a href="#" class="open-AddBookDialog" data-toggle="modal" data-prod-id="<? echo $DocName;?>" data-id="<? echo $final_path;?>" title="View <?echo $DocShName;?>" data-target="#myModal" name="view_document">View</a> -->

							<?$time =  microtime(true);?>
							<button type="button" data-toggle="modal" data-prod-id="<? echo $DocName;?>" data-id="<? echo $final_path."?time=".$time;?>" title="View <?echo $DocShName;?>" class="open-AddBookDialog" data-target="#myModal_<? echo $DocType; ?>" name="view_document">View</button>
	

							<? 
							if($_SESSION['froleid']=='R2')
							{
								echo " <b>|</b> ";?>
								<a href="#" onclick="return del_doc_det(<?echo $Id;?>);"><i class="fa fa-trash-o" aria-hidden="true" style="color:black;font-size:15px;"></i></a><?
							}
							elseif($DocDelAlw=="1" and $ProfileVerified!="True"){ ?>	
								<? echo " <b>|</b> ";?>
								<a href="#" onclick="return del_doc_det(<?echo $Id;?>);"><i class="fa fa-trash-o" aria-hidden="true" style="color:black;font-size:15px;"></i></a>
							<? } 
							?>
						</td>
						
					</tr>
				
					<div id="myModal_<? echo $DocType; ?>" class="modal fade container" >
						<div class="modal-dialog col-md-12">
							<div class="modal-content">
								<div class="modal-header">
									<h4 class="modal-title"><p id="pTest"></p></h4>
								</div>
								<div class="modal-body" style="display: inline-block!important;width:100%!important;height: 300px!important">
									<embed scr="" id='show' frameborder="0" width="100%" height="500px"/>
								</div>
								
							</div>
						</div>
					</div>
					
					<?
				}
			}?>
		</tbody>
	</table>
</div>
<input type="hidden" name="IsDocDet" id="IsDocDet" value=<?echo $m_cnt;?> />