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
					<th style="text-align: left;">Teacher Name</th>
					<th style="text-align:center;">Mobile No.</th>
					<th style="text-align:left;">Email Id</th>
					<th style="text-align:left;">Role</th>
					<th style="text-align:center;">Action</th>
				</tr>
			</thead>
			<tbody>
			<?
				$ChildAutoId=get_val("SELECT ComId FROM `AddCommitteMem` WHERE EntryStat='1' and SnNo='$sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and MeetType='$MeetType' and  ComtiId='$BosFacChId' limit 1","ComId");

				$SqlBosFacMember="SELECT * from AddCommitteMemChild where ComId='$ChildAutoId' and SubId='$sel_subject' and EntryStat='1'";
				$ResBosFacMember=fexecute($SqlBosFacMember);
				while($RowBosFacMember=farray_fetch($ResBosFacMember))
				{
					extract($RowBosFacMember);
					$FullName=get_val("select FullName from TeacherProfile where TId='$TeId' ","FullName");
					$MiddleName=get_val("select MiddleName from TeacherProfile where TId='$TeId' ","MiddleName");
					$LastName=get_val("select LastName from TeacherProfile where TId='$TeId' ","LastName");
					$Mobile=get_val("select Mobile from TeacherProfile where TId='$TeId' ","Mobile");
					$EmailId=get_val("select EmailId from TeacherProfile where TId='$TeId' ","EmailId");
				?>
					<tr>
						<td style="text-align:center;"><? echo ++$Count; ?></td>
						<td><? echo $FullName." ".$MiddleName." ".$LastName; ?></td>
						<td style="text-align:center;"><? echo $Mobile; ?></td>
						<td style="text-align:left;"><? echo $EmailId; ?></td>
						<td style="text-align:left;">
							<? 
							echo $RoleName=get_val("select role_description from RoleMaster where role_id='$RoleId' and role_type='PSC' limit 1","role_description"); 
							?>
						</td>
						<td style="text-align:center;">
							<a href="#" onclick="return DelBosFacMem(<?echo $AcmChId;?>);"><i class="fa fa-trash" aria-hidden="true" style="color:red;font-size:15px;"></i></a>
						</td>
					</tr>
				<?
				}
				if($Count==0)
				{
				?>
					<tr>
						<td colspan="6" style="text-align:center; color:red;">No Records Found ...!</td>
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
					$("#rowcount").val('<? // echo $rowcount; ?>');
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
<script type="text/javascript">
function DelBosFacMem(AcmChId)
{
	$.confirm({
		icon: 'fa fa-trash',
		title: 'Delete',
		content: 'Are You Sure?',
		type: 'red',
		typeAnimated: true,
		buttons: {
			yes: function () {
				ajax_combo3('AssignMemberSave.php','#AssignMember','#SaveMsg','','.body_overlay','DeleteMember',AcmChId);
			},
			cancel: function () {
			}
		}
	});
}
</script>