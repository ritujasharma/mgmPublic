<?
$ShowPagination='1';
require("../shared/shared_files.php");
// $MeetTypeVal="";
// if($MeetType=='1'){ $MeetTypeVal="BOS"; }
// elseif($MeetType=='2'){ $MeetTypeVal="Faculty"; }
?>
<div class="col-md-12 abc2" style="padding:0px;">
	<div class="table-responsive">
		<table id="myTable" class="table table-hover">
			<thead>
				<tr>
					<th style="text-align:center;">Sr No.</th>
					<!-- <th><? // echo $MeetTypeVal; ?> Name</th> -->
					<th>Member Name</th>
					<th style="text-align:center;">Mobile No.</th>
					<th>Email Id</th>
					<th>Holding Position</th>
                    <th style="text-align:center;">Action</th>
				</tr>
			</thead>
			<tbody>
			<?
				$perPage = new PerPage("5");
				$paginationlink = "CreateBosFacMemTbl.php?page=";
				$formid='#BosFac';
				$responseid='#BosFacMemList';
				$loaderclass='.body_overlay';
				$page = 1;
				if(!empty($_REQUEST["page"]))
				{
					$page = $_REQUEST["page"];
				}
				$start = ($page-1)*$perPage->perpage;
				if($start < 0) { $start = 0; }
				$Sql="select * from BosFacMember where BosFacChId='$BosFacChId' and BosFacMemStat='1' and EntryStat='E' order by BosFacPosId"; 
				$Query =  $Sql . " limit " . $start . "," . $perPage->perpage; 
				$Result=fexecute($Query);
				$Count=$start;
				while($Row=farray_fetch($Result))
				{
                    extract($Row);
                    // $BosFacName=get_val("select BosFacName from BosFacChild where BosFacChId='$BosFacChId' limit 1","BosFacName");
                    $BosFacPosName=get_val("select CdDesc from codes where CdType='MEMB_TYP' and CdId='$BosFacPosId' limit 1","CdDesc");
                    $SqlTeacherProfile="select FullName, MiddleName, LastName, Mobile, EmailId from TeacherProfile where TId='$TId' limit 1";
                    $ResTeacherProfile=fexecute($SqlTeacherProfile);
                    $Row=farray_fetch($ResTeacherProfile);
                    extract($Row);
				?>
					<tr>
						<td style="text-align:center;"><? echo ++$Count; ?></td>
						<!-- <td><? // echo $BosFacName; ?></td> -->
						<td><? echo $FullName." ".$MiddleName." ".$LastName; ?></td>
						<td style="text-align:center;"><? echo $Mobile; ?></td>
						<td><? echo $EmailId; ?></td>
                        <td><? echo $BosFacPosName; ?></td>
						<td style="text-align:center;">
							<a href="#" onclick="return DelBosFacMem(<?echo $BosFacMemId;?>);"><i class="fa fa-trash" aria-hidden="true" style="color:red;font-size:15px;"></i></a>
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
					<script>
						$("#BtnPdf").prop("disabled",true);$("#BtnApprove").prop("disabled",false);
					</script>
				<?
				}
				else
				{
				?>
					<script>
						$("#BtnPdf").prop("disabled",false);$("#BtnApprove").prop("disabled",false);
					</script>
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
<div class="col-md-12 abc2">
<?
if(!empty($perpageresult))
{
    ?> <div id="pagination"><? echo $perpageresult; ?></div> <?
}
?>
</div>