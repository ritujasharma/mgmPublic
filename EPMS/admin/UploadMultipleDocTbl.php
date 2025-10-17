<?
$ShowPagination='1';
require("../shared/shared_files.php");
$ArrEleCaption=['No.','Document Name','View'];
extract($_POST);
?>
<div class="col-md-12 abc1" style="padding:0px;">
	<div class="table-responsive">
		<table id="myTable" class="table table-hover">
			<thead>
				<tr>
					<?
					foreach ($ArrEleCaption as $key => $EleCaption) 
					{
						?>
							<th style="text-align:center;"><?echo $EleCaption;?></th>
						<?
					}
					?>
				</tr>
			</thead>
			<tbody>
				<?
					$perPage = new PerPage("5");
					$paginationlink = "UploadMultipleDocTbl.php?page=";
					$formid='#TcLcForm';
					$responseid='#DocList';
					$loaderclass='.body_overlay';
					$page = 1;
					if(!empty($_REQUEST["page"]))
					{
						$page = $_REQUEST["page"];
					}
					$start = ($page-1)*$perPage->perpage;
					if($start < 0) { $start = 0; }

					$Sql="SELECT * from TcLcDocs where TcLcId='$TcLcId' and TcLcDocStat='1' and EntryStat='E'"; 
					
					$Query =  $Sql . " limit " . $start . "," . $perPage->perpage; 
					$Result=fexecute($Query);
					$Count=$start;
					while($Row=farray_fetch($Result))
					{
						$FilePath="../uploads/TcLcUploads/".$UniqId."/";
						$DocFile = $FilePath.$Row['TcLcDocFile'];
						$DocName = $Row['TcLcDocName'];
				?>
						<tr>
							<td align="center"><? echo ++$Count; ?></td>
							<td align="center"><?echo $DocName;?></td>
							<td align="center" width="10%">
								<!-- <button type="button" class="open-AddBookDialog btn btn-sm" data-toggle="modal" data-target="#myModal<?echo $TcLcDocId;?>" data-prod-id="<? echo $DocName;?>" data-id="<? echo $DocFile;?>" title="View Challan Photo" style="width:100%;"><i class="fa fa-file" aria-hidden="true" style="color:#ff8d00;font-size:15px;"></i> View</button> -->
								<a href="#" class="open-AddBookDialog btn btn-sm" data-toggle="modal" data-target="#myModal<?echo $TcLcDocId;?>" data-prod-id="<? echo $DocName;?>" data-id="<? echo $DocFile;?>" title="View Challan Photo"><i class="fa fa-file" aria-hidden="true" style="color:#ff8d00;font-size:15px;"></i> View</a>
							</td>
							<!-- <td align="center"> -->
							<?
								// $SrcCgVeriStat = get_val("select SrcCgVeriStat from TcLcMaster where TcLcId='$TcLcId' and TcLcStat='1' and EntryStat='E' limit 1","SrcCgVeriStat");
								// $StuPayStat = get_val("select StuPayStat from TcLcMaster where TcLcId='$TcLcId' and TcLcStat='1' and EntryStat='E' limit 1","StuPayStat");
								
								// $HideDel="";
								// if($SrcCgVeriStat>0 or $StuPayStat>1)
								// {
								// 	$HideDel = "pointer-events:none";
								// }
								?>
								<?
								// if ($_SESSION['uniq_id']!="") 
								// {
									?>
									<!-- <a href="#" onclick="return DeleteSingleDoc(<?echo $TcLcDocId;?>);" style="<?echo $HideDel;?>">
									<i class="fa fa-trash" aria-hidden="true" style="color:red;font-size:15px;"></i>
									</a> -->
									<?
								// }
								?>
							<!-- </td> -->
						</tr>
				<?
					}
					if($Count==0)
					{
				?>
						<tr>
							<td colspan="13" style="text-align:center; color:red;">No Records Found...!</td>
						</tr>
				<?
					}
					if(empty($rowcount))
					{
						$Result=fexecute($Sql);
						$rowcount=mysqli_num_rows($Result);
					}
					$perpageresult = $perPage->getAllPageLinks($rowcount,$paginationlink,$formid,$responseid,$loaderclass);
				?>
				<script>
					$("#rowcount").val('<? echo $rowcount; ?>');
				</script>
			</tbody>
		</table>
	</div>
	<?
	if(!empty($perpageresult))
	{
	    ?> <div id="pagination"><? echo $perpageresult; ?></div> <?
	}
	?>
</div>
<div id="myModal<?echo $TcLcDocId;?>" class="modal fade" role="dialog" style="padding:0px;">
    <div class="modal-dialog" style="left:auto !important; width:80% !important; height:70% !important; padding-top:0px;">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><p id="pTest" style="margin-bottom:0px;"></p></h4>
            </div>
            <div class="modal-body">
                <embed scr="" id='show' frameborder="0" width="100%" height="100%"/>
            </div>
        </div>
    </div>
</div>
<script>
$(document).on("click", ".open-AddBookDialog", function () {
	var path = $(this).data('id');
	var docname = $(this).data('prod-id');
	jQuery('embed#show').attr('src', path);
	$('p#pTest').text(docname)
});
</script>
