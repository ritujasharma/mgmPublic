<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
$del_id=$_REQUEST['del_id'];

if($_REQUEST['spcl_value']=='SearchTeacherDel')
{
	if($SearchField=="")
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Enter Text To Search...!', 'Red', 'close');
		exit();
	}
    $SqlTeacherProfile="select * from TeacherProfile where (FullName like '%$SearchField%' or MiddleName like '%$SearchField%' or LastName like '%$SearchField%' or Mobile like '%$SearchField%' or EmailId like '%$SearchField%' or Aadhaar like '%$SearchField%')";// FOR NOT IN OUR SYSTEM and TeacherTyp not in('O','N','OST')
	$ResTeacherProfile=fexecute($SqlTeacherProfile);
?>
	<table id="myTable" class="table table-hover abc" style="margin-bottom:50px;">
		<thead >
			<tr>
				<th style="text-align:center;vertical-align:middle;">Sr No.</th>
				<th style="text-align:left;vertical-align:middle;">Name</th>
				<th style="text-align:left;vertical-align:middle;">Mobile No.</th>
				<th style="text-align:left;vertical-align:middle;">Email Id</th>
				<th style="text-align:left;vertical-align:middle;">Faculty</th>
				<th style="text-align:left;vertical-align:middle;">College</th>
				<th style="text-align:left;vertical-align:middle;">Status</th>
				<th style="text-align:center;vertical-align:middle;">Action</th>
			</tr>
		</thead>
		<tbody>
<?
	while($DataTeacherProfile=farray_fetch($ResTeacherProfile))
	{
		extract($DataTeacherProfile);
		$FcDesc=get_val("select FcDesc from Faculty where CfFacId='$CfFacId' limit 1","FcDesc");
		$CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
		if($IsRelieved=="1"){$Status="Relieved";}
		elseif($IsRelieved=="2"){$Status="Resigned";}
		elseif($IsRelieved=="3"){$Status="Expired";}
		elseif($IsRelieved=="4"){$Status="Retired";}
		elseif($IsRelieved=="5"){$Status="Rejected";}
		else{$Status="NA";}
?>
			<tr>
				<td style="text-align:center;vertical-align:middle;"><? echo ++$Counter; ?></td>
				<td style="text-align:left;vertical-align:middle;"><? echo $FullName." ".$MiddleName." ".$LastName; ?></td>
				<td style="text-align:left;vertical-align:middle;"><? echo $Mobile; ?></td>
				<td style="text-align:left;vertical-align:middle;"><? echo $EmailId; ?></td>
				<td style="text-align:left;vertical-align:middle;"><? echo $FcDesc; ?></td>
				<td style="text-align:left;vertical-align:middle;"><? echo $CgName; ?></td>
				<td style="text-align:left;vertical-align:middle;"><? echo $Status; ?></td>
				<td style="text-align:center;vertical-align:middle;">
					<a href="#" onclick="DeleteTeacherRecord(<?echo $TId;?>);"><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:15px;"></i></a>
				</td>
			</tr>
<?
	}
?>
		</tbody>
	</table>
<?
}

if($_REQUEST['spcl_value']=='BtnDelTeacher')
{
	$SqlTeacherProfile1="select * from TeacherProfile where TId='$del_id' limit 1";
	$ResTeacherProfile1=fexecute($SqlTeacherProfile1);
	$DataTeacherProfile1=farray_fetch($ResTeacherProfile1);
	extract($DataTeacherProfile1);
	
	$InsTeacherProfileDelete="insert into `TeacherProfileDelete`(`TId`, `TeacherId`, `TeacherNo`, `OldCgCode`, `Initial`, `FullName`, `MiddleName`, `LastName`, `Dob`, `Mobile`, `EmailId`, `PhotoPath`, `Category`, `Gender`, `Address`, `Pincode`, `Aadhaar`, `CfFacId`, `CgCode`, `CgId`, `LoginId`, `ProfileStat`, `IsColgAppr`, `IsRelieved`, `LoginOtp`, `TeacherTyp`, `EntryBy`, `EntryTime`) values ('$TId', '$TeacherId', '$TeacherNo', '$OldCgCode', '$Initial', '$FullName', '$MiddleName', '$LastName', '$Dob', '$Mobile', '$EmailId', '$PhotoPath', '$Category', '$Gender', '$Address', '$Pincode', '$Aadhaar', '$CfFacId', '$CgCode', '$CgId', '$LoginId', '$ProfileStat', '$IsColgAppr', '$IsRelieved', '$LoginOtp', '$TeacherTyp', '$login_id', '$CurrentTime')";
	$ResInsTeacherProfileDelete=fexecute($InsTeacherProfileDelete);
	
	if($ResInsTeacherProfileDelete)
	{
		$DelCtLogin="delete from CtLogin where login_id='$LoginId' limit 1";
		$ResDelCtLogin=fexecute($DelCtLogin);
		$DelTeacherProfile="delete from TeacherProfile where TId='$del_id' limit 1";
		$ResDelTeacherProfile=fexecute($DelTeacherProfile);
		
		if($ResDelCtLogin and $ResDelTeacherProfile)
		{
			new_alert('fa fa-check', 'SUCCESS', 'Teacher Details Deleted Successfully...!', 'Green', 'close');
			?><script>
				ajax_combo3("DeleteTeacherSave.php","#DeleteTeacher","#ShowList","",".body_overlay","SearchTeacherDel");
			</script><?
			exit();
		}
		else
		{
			new_alert('fa fa-warning', 'WARNING', 'Failed To Delete Teacher Details...!', 'Red', 'close');
			?><script>
				ajax_combo3("DeleteTeacherSave.php","#DeleteTeacher","#ShowList","",".body_overlay","SearchTeacherDel");
			</script><?
			exit();
		}
	}
	else
	{
		new_alert('fa fa-warning', 'WARNING', 'Failed To Delete Teacher Details...!', 'Red', 'close');
		?><script>
				ajax_combo3("DeleteTeacherSave.php","#DeleteTeacher","#ShowList","",".body_overlay","SearchTeacherDel");
		</script><?
		exit();
	}
}
?>