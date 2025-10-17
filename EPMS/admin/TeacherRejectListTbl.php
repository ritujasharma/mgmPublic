<?
$ShowPagination='1';
require("../shared/shared_files.php");
if($_SESSION['CgId']!="")
{
    unset($ArrCgId);
    unset($ArrCgName);
    $ArrCgId[]=$CgId=$_SESSION['CgId'];
    $ArrCgName[]=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
    $sel_faculty=get_val("select CfFcId from Colleges where CgId='$CgId' limit 1","CfFcId");
}elseif ($_SESSION['CgId']=="") 
{
	unset($ArrCgId);
    unset($ArrCgName);
    $ArrCgId[]=$sel_college;
    $ArrCgName[]=get_val("select CgName from Colleges where CgId='$sel_college' limit 1","CgName");
    //$sel_faculty=get_val("select CfFcId from Colleges where CgId='$sel_college' limit 1","CfFcId");
}
?>
<div class="col-md-12">
<div class="table-responsive">
<table id="myTable" class="table table-hover abc">
    <thead >
        <tr>
            <th style="text-align:center;">Sr No.</th>
            <th>Teacher Name</th>
            <th>Mobile No.</th>
            <th>Email Id</th>
            <?if ($_SESSION['CgId']=="") {?>
            <th>UserName</th>
            <th>Password</th>
        	<? } ?>
            <th style="text-align:center;">View Profile</th>
        </tr>
    </thead>
    <tbody>
	<?
		$Count=$start;
		$perPage = new PerPage("15");
		$paginationlink = "TeacherRejectListTbl.php?page=";
		$formid='#TeacherProfileReject';
		$responseid='#ShowTeacherStat';
		$loaderclass='.body_overlay';
		$page = 1;
		if(!empty($_REQUEST["page"])) {
			$page = $_REQUEST["page"];
		}
		$start = ($page-1)*$perPage->perpage;
		if($start < 0) { $start = 0; }
		foreach($ArrCgId as $CKey => $CgId)
		{
	?>
		<!--<tr>
			<th colspan="5" style="text-align:center;"><? echo $ArrCgName[$CKey]; ?></th>
		</tr>-->
	<?
			$Count=$start;
			$Sql="select * from TeacherProfile where CfFacId='$sel_faculty' and CgId='$CgId' and IsRelieved='5'"; 
			$Query =  $Sql . " limit " . $start . "," . $perPage->perpage;  // 
			$Result=fexecute($Query);
			while($Row=farray_fetch($Result))
			{
				extract($Row);
		?>
				<tr>
					<td style="text-align:center;"><? echo ++$Count; ?></td>
					<td><? echo $FullName." ".$MiddleName." ".$LastName; ?></td>
					<td><? echo $Mobile; ?></td>
					<td><? echo $EmailId; ?></td>
					<?if ($_SESSION['CgId']=="") {?>
		            <td>
		            	<?php
						$str="select uname from CtLogin where login_id='$LoginId' limit 1";
						echo $UserName = get_val($str,'uname');
						?>	
					</td>
		            <td>
		            	<?php
						$str="select upass from CtLogin where login_id='$LoginId' limit 1";
						$UserPass = get_val($str,'upass');
						
						if(PARAM_CONFIG_MODE=="MGM")
						{
							echo $Pass=PasswordDecryption($UserPass,PWDKEY);
						}
						else{
							echo base64_decode($UserPass);
						}
						?>
		            </td>
		        	<? } ?>
					<td style="text-align:center;">
						<a href='teacher_profile.php?mode=edit&MType=RejectList&TId=<?echo base64_encode($TId);?>&TeacherId=<?echo base64_encode($TeacherId);?>'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
					</td>
				</tr>
		<?
			}
			if(empty($rowcount)) {
				$Result  = mysqli_query($conn,$Sql);
				$rowcount=mysqli_num_rows($Result);
			}
			?><script>
				$("#rowcount").val('<? echo $rowcount; ?>');
			</script><?
			$perpageresult = $perPage->getAllPageLinks($rowcount,$paginationlink,$formid,$responseid,$loaderclass);
		}
	?>
    </tbody>
</table>
</div>
</div>
<div class="col-md-12">
<?
if(!empty($perpageresult))
{
    ?> <div id="pagination"><? echo $perpageresult; ?></div> <?
}
?>
</div>