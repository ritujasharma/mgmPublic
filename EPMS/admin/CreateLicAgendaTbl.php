<?
$ShowPagination='1';
require("../shared/shared_files.php");
?>
<div class="col-md-12 abc" style="padding:0px;">
	<div class="table-responsive">
		<table id="myTable" class="table table-hover">
			<thead>
				<tr>
					<th width="04%" style="text-align:center;">No.</th>
					<th width="16%">Agenda Title</th>
					<th width="26%">Agenda Description</th>
					<th width="20%">Agenda Venue</th>
					<th width="07%" style="text-align:center;">Agenda Date</th>
					<th width="07%" style="text-align:center;">Agenda Time</th>
					<th width="10%" style="text-align:center;">Agenda File</th>
					<th width="15%" style="text-align:center;">Action</th>
				</tr>
			</thead>
			<tbody>
				<?
				$perPage = new PerPage("5");
				$paginationlink = "CreateLicAgendaTbl.php?page=";
				$formid='#LicAgenda';
				$responseid='#LicAgendaTbl';
				$loaderclass='.body_overlay';
				$page = 1;
				if(!empty($_REQUEST["page"]))
				{
					$page = $_REQUEST["page"];
				}
				$start = ($page-1)*$perPage->perpage;
				if($start < 0) { $start = 0; }
				$Sql="select * from LicAgenda where SnNo='$sel_session' and LicTyp='$MeetType' and LicChId='$LicChId' and AgendaStat='1'"; 
				$Query =  $Sql . " limit " . $start . "," . $perPage->perpage; 
				$Result=fexecute($Query);
				$Count=$start;
				while($Row=farray_fetch($Result))
				{
					extract($Row);
				?>
					<tr>
						<td style="text-align:center;"><? echo ++$Count; ?></td>
						<td><? echo $AgendaTitle; ?></td>
						<td><pre><? echo $AgendaDesc; ?></pre></td>
						<td><pre><? echo $AgendaVenue; ?></pre></td>
						<td style="text-align:center;">
                            <? 
                                $Date=date_create($AgendaDate);
                                $AgendaDate=date_format($Date,"d-m-Y");
                                echo $AgendaDate;
                            ?>
						</td>
						<td style="text-align:center;"><? echo $AgendaTime; ?></td>
						<td style="text-align:center;">
                            <a href="<? if($AgendaFile!=''){ echo "../uploads/LIC/".$sel_session.$sel_faculty.$sel_college.$MeetType.$LicChId."/".$AgendaFile; }else { echo "#"; } ?>" style="color:green; text-decoration:none;" target="_blank">View File</a>
                        </td>
						<td style="text-align:center;">
                            <a href="#" onclick="return EditAgenda(<?echo $AgendaId;?>);"><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:15px;"></i></a>
                            <b> | </b>
                            <a href="#" onclick="return DelAgenda(<?echo $AgendaId;?>);"><i class="fa fa-trash" aria-hidden="true" style="color:red;font-size:15px;"></i></a>
							<b> | </b>
							<a href="#" style="text-decoration:none; color: green;" onclick="return SendEmail(<?echo $AgendaId;?>);">Send Email</a>
						</td>
					</tr>
				<?
				}
				if($Count==0)
				{
				?>
					<tr>
						<td colspan="7" style="text-align:center; color:red;">No Records Found...!</td>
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