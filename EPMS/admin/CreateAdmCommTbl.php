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
						<?if($MeetType=='1'){ echo $MeetTypeVal="Committee Name"; }?>
    				</th>
					<th style="text-align:center;">From Date</th>
					<th style="text-align:center;">To Date</th>
					<th style="text-align:center;">Action</th>
				</tr>
			</thead>
			<tbody>
			<?
			$AdmCommId=get_val("select BosFacId from BosFacMaster where SnNo='$sel_session' and BosComTyp='3' and BosFacTyp='$MeetType' and BosFacStat='1' and EntryStat='E' limit 1","BosFacId");
			$perPage = new PerPage("3");
			$paginationlink = "CreateAdmCommTbl.php?page=";
			$formid='#AdmComm';
			$responseid='#AdmCommList';
			$loaderclass='.body_overlay';
			$page = 1;
			if(!empty($_REQUEST["page"]))
			{
				$page = $_REQUEST["page"];
			}
			$start = ($page-1)*$perPage->perpage;
			if($start < 0) { $start = 0; }

			$Sql="select * from BosFacChild where BosFacId='$AdmCommId'"; 
			$Query =  $Sql . " limit " . $start . "," . $perPage->perpage; 
			$Result=fexecute($Query);
			$Count=$start;
			while($Row=farray_fetch($Result))
			{
				extract($Row);
			?>
			<tr>
				<td style="text-align:center;"><? echo ++$Count; ?></td>
				<td><? echo $BosFacName; ?></td>
				<td style="text-align:center;">
				<?
					$date=date_create($BosFacFrmDt);
					$BosFacFrmDt=date_format($date,"d-m-Y");
					echo $BosFacFrmDt;
				?>
				</td>
				<td style="text-align:center;">
				<? 
					$date=date_create($BosFacToDt);
					$BosFacToDt=date_format($date,"d-m-Y");
					echo $BosFacToDt;
				?>
				</td>
				<td style="text-align:center;">
					<a href="#" onclick="return EditAdmComm(<?echo $BosFacChId;?>);">
						<i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:15px;"></i>
					</a>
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
			</tbody>
			<script>
				$("#rowcount").val('<? echo $rowcount; ?>');
			</script>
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