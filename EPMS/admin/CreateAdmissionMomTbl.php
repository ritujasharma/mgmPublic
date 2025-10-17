<?
$ShowPagination='1';
require("../shared/shared_files.php");
?>
<div class="col-md-12 abc" style="padding:0px;">
	<div class="table-responsive">
		<table id="myTable" class="table table-hover">
			<thead>
				<tr>
					<th style="text-align:center;">Sr No.</th>
					<th style="text-align:center;">Mom Date</th>
					<th style="text-align:center;">Mom Uploaded Files</th>
					<th style="text-align:center;">Action</th>
				</tr>
			</thead>
			<tbody>
			<?
				$perPage = new PerPage("5");
				$paginationlink = "CreateAdmissionMomTbl.php?page=";
				$formid='#AdmissionMom';
				$responseid='#ShowList';
				$loaderclass='.body_overlay';
				$page = 1;
				if(!empty($_REQUEST["page"]))
				{
					$page = $_REQUEST["page"];
				}
				$start = ($page-1)*$perPage->perpage;
				if($start < 0) { $start = 0; }
				$CondDate='';
				if($MomDate!='')
				{
					$CondDate=" and MomDate='$MomDate'";
				}
				$Sql="select * from BosFacMomMaster where AgendaId='$AgendaId' and MomStat='1' and EntryStat='E' $CondDate order by MomDate"; 
				$Query =  $Sql . " limit " . $start . "," . $perPage->perpage; 
				$Result=fexecute($Query);
				$Count=$start;
				while($Row=farray_fetch($Result))
				{
					extract($Row);
					$FileNameFinal="../uploads/MoM_".$sel_session.$MeetType.$BosFacChId.$AgendaId."/".$MomDate."/";
					$GetDate=date("d-m-Y", strtotime($MomDate));
					$ArrFiles=array_filter(explode("|",$MomFiles));
				?>
					<tr>
						<td style="text-align:center;"><? echo ++$Count; ?></td>
						<td style="text-align:center;"><? echo $GetDate; ?></td>
						<td style="text-align:center;">
						<?
							foreach($ArrFiles as $Key => $SingleFile)
							{
						?>
								<a href="#" class="ModalDocumentViewer" style="color:green; text-decoration:none;" data-toggle="modal" data-target="#ModalView" data-prod-id="MoM File - <? echo $Key++; ?>" data-id="<? echo $FileNameFinal.$SingleFile; ?>" title="View Document">
									View
								</a>
								<br>
						<?
							}
						?>
						</td>
						<td style="text-align:center;">
							<a href="#" onclick="return DelMom(<?echo $MomId;?>);"><i class="fa fa-trash" aria-hidden="true" style="color:red;font-size:15px;"></i></a>
							<b> | </b>
							<a href="#" style="text-decoration:none; color: green;" onclick="return SendEmail(<?echo $MomId;?>);">Send Email</a>
						</td>
					</tr>
				<?
				}
				if($Count==0)
				{
				?>
					<tr>
						<td colspan="4" style="text-align:center; color:red;">No Records Found...!</td>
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
</div>
<div class="col-md-12 abc">
<?
if(!empty($perpageresult))
{
    ?> <div id="pagination"><? echo $perpageresult; ?></div> <?
}
?>
</div>