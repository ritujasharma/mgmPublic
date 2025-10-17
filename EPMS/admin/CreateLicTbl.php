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
					<th>
						<?if($MeetType=='1'){ echo $MeetTypeVal="LIC Name"; }
    					elseif($MeetType=='2'){ echo $MeetTypeVal="Impact Assessment Name"; }?>
    				</th>
					<th style="text-align:center;">From Date</th>
					<th style="text-align:center;">To Date</th>
					<th style="text-align:center;">Action</th>
				</tr>
			</thead>
			<tbody>
			<?
				$LicId = get_val("select LicId from LicMaster where SnNo='$sel_session' and FacId ='$sel_faculty' and CgId='$sel_college' and  LicTyp='$MeetType' and LicStat='1' and EntryStat='E' limit 1","LicId");
				$perPage = new PerPage("5");
				$paginationlink = "CreateLicTbl.php?page=";
				$formid='#Lic';
				$responseid='#LicList';
				$loaderclass='.body_overlay';
				$page = 1;
				if(!empty($_REQUEST["page"]))
				{
					$page = $_REQUEST["page"];
				}
				$start = ($page-1)*$perPage->perpage;
				if($start < 0) { $start = 0; }
				$Sql="select * from LicChild where LicId='$LicId' and LicChStat='1'"; 
				$Query =  $Sql . " limit " . $start . "," . $perPage->perpage; 
				$Result=fexecute($Query);
				$Count=$start;
				while($Row=farray_fetch($Result))
				{
					extract($Row);
				?>
					<tr>
						<td style="text-align:center;"><? echo ++$Count; ?></td>
						<td><? echo $LicName; ?></td>
						<td style="text-align:center;">
						<? 
							$date=date_create($LicFrmDt);
							$LicFrmDt=date_format($date,"d-m-Y");
							echo $LicFrmDt;
						?>
						</td>
						<td style="text-align:center;">
						<? 
							$date=date_create($LicToDt);
							$LicToDt=date_format($date,"d-m-Y");
							echo $LicToDt;
						?>
						</td>
						<td style="text-align:center;">
							<a href="#" onclick="return EditLic(<?echo $LicChId;?>);"><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:15px;"></i></a>
						</td>
					</tr>
				<?
				}
				if($Count==0)
				{
				?>
					<tr>
						<td colspan="6" style="text-align:center; color:red;">No Records Found...!</td>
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
</div>