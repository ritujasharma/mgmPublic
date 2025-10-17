<?
// $ShowPagination='1';
require("../shared/shared_files.php");
?>
<div class="col-md-12 abc1">
	<div class="table-responsive">
		<table id="myTable" class="table table-hover">
			<thead>
				<tr>
					<th style="text-align:center;">Sr No.</th>
					<th>Teacher Name</th>
					<th style="text-align:center;">Mobile No.</th>
					<th style="text-align:center;">Email Id</th>
					<th style="text-align:center;">Holding Position</th>
					<th style="text-align:center;">Action</th>
				</tr>
			</thead>
			<tbody>
			<?
				if ($MeetType=='4') 
				{
					$SqlBosFacId="SELECT BosFacId from BosFacMaster where SnNo='$sel_session' and BosFacTyp='3' and BosFacStat='1' and EntryStat='E'";


					$BosFacRes=fexecute($SqlBosFacId);
					while ($BosFacData=farray_fetch($BosFacRes)) 
					{
						$ArrOfBosFacId[]=$BosFacData['BosFacId'];
					}

					$BosFacChild="SELECT BosFacChId from BosFacChild where BosFacId in ( '" . implode($ArrOfBosFacId, "', '") . "' ) and BosFacChStat='1' and EntryStat='E'";
					$ResBosFacChild=fexecute($BosFacChild);
					while ($BosChildData=farray_fetch($ResBosFacChild)) 
					{
						$ArrOfBosFacChId[]=$BosChildData['BosFacChId'];
					}

					$BosCondition=" in ( '" . implode($ArrOfBosFacChId, "', '") . "' ) ";
				}
				else
				{
					$BosCondition=" = ".$BosFacChId;
				}
				$SqlBosFacMember="SELECT TId from BosFacMember where BosFacChId $BosCondition and BosFacMemStat='1'";
				$ResBosFacMember=fexecute($SqlBosFacMember);
				while($RowBosFacMember=farray_fetch($ResBosFacMember))
				{
					$ArrMembers[]=$RowBosFacMember['TId'];
				}
		
				/* $perPage = new PerPage("5");
				$paginationlink = "CreateBosFacTList.php?page=";
				$formid='#BosFac';
				$responseid='#BosFacTList';
				$loaderclass='.body_overlay';
				$page = 1;
				if(!empty($_REQUEST["page"]))
				{
					$page = $_REQUEST["page"];
				}
				$start = ($page-1)*$perPage->perpage;
				if($start < 0) { $start = 0; } */
				$Sql="SELECT TId, TeacherId, FullName, MiddleName, LastName, Mobile, EmailId from TeacherProfile where (FullName like '%$TeacherSearch%' or Mobile='$TeacherSearch' or EmailId like '$TeacherSearch') and TId not in ( '" . implode($ArrMembers, "', '") . "' )"; 
				// $Query =  $Sql . " limit " . $start . "," . $perPage->perpage; 
				$Result=fexecute($Sql);
				$Count=0;
				while($Row=farray_fetch($Result))
				{
					extract($Row);
				?>
					<tr>
						<td style="text-align:center;"><? echo ++$Count; ?></td>
						<td><? echo $FullName." ".$MiddleName." ".$LastName; ?></td>
						<td style="text-align:center;"><? echo $Mobile; ?></td>
						<td style="text-align:center;"><? echo $EmailId; ?></td>
						<td style="text-align:center;">
							<? SelectMemberType('','','','','',$disabled,'Mtyp_'.$TId,'',$compl); ?>
						</td>
						<td style="text-align:center;">
							<a style="color:green;" href="#" onclick="ajax_combo3('CreateBosFacSave.php','#BosFac','#SaveMsg','','.body_overlay','AddBosFacMember','<? echo $TId; ?>')">Add</a>
						</td>
					</tr>
				<?
				}
				if($Count==0)
				{
				?>
					<tr>
						<td colspan="6" style="text-align:center; color:red;">No Records Found OR Member Already Exists...!</td>
					</tr>
				<?
				}
				/* if(empty($rowcount))
				{
					$Result=fexecute($Sql);
					$rowcount=mysqli_num_rows($Result);
				}
				$perpageresult = $perPage->getAllPageLinks($rowcount,$paginationlink,$formid,$responseid,$loaderclass); */
			?>
				<!--<script>
					$("#rowcount").
					val('<? // echo $rowcount; ?>');
				</script>-->
			</tbody>
		</table>
	</div>
</div>
<div class="col-md-12">
<?
/* if(!empty($perpageresult))
{
    ?> <div id="pagination"><? echo $perpageresult; ?></div> <?
} */
?>
</div>