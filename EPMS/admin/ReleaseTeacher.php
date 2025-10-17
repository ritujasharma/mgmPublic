<link rel="stylesheet" href="../jquery_confirm/dist/jquery-confirm.min.css">
<script src="../jquery_confirm/dist/jquery-confirm.min.js"></script>
<?
require_once("../shared/shared_files.php");

$TId=base64_decode($_GET['TId']);
$TeacherId=base64_decode($_GET['TeacherId']);
$Rel=$_GET['Rel'];

$PrevCgId=get_val("select CgId from TeacherProfile where TId='$TId' limit 1","CgId");

$InsTeacherStatusTrack="insert into TeacherStatusTrack (`TId`, `PrevCgId`, `TStatTyp`, `EntryUser`, `EntryTime`) values ('$TId', '$PrevCgId', '$Rel', '$login_id', '$CurrentTime')";
$ResTeacherStatusTrack=fexecute($InsTeacherStatusTrack);

if($ResTeacherStatusTrack)
{
	$UpdTeacherProfile="update TeacherProfile set CgCode='', CgId='', IsRelieved='$Rel' where TId='$TId' limit 1";
	$ResUpd=fexecute($UpdTeacherProfile);

	if($ResUpd)
	{ 
		if($Rel=='1')
		{
			alert_sucess('list_teacher.php','Teacher Relieved From College Successfully...!');
		}
		elseif($Rel=='2')
		{
			alert_sucess('list_teacher.php','Teacher Resigned From College Successfully...!');
		}
		elseif($Rel=='3')
		{
			alert_sucess('list_teacher.php','Teacher Expired Status Updated Successfully...!');
		}
	}
	else
	{
		alert_sucess('list_teacher.php','Failed To Relieve Teacher / Resigned Teacher / Expired Teacher From College...!');
	}
}
else
{
	alert_sucess('list_teacher.php','Failed To Relieve Teacher / Resigned Teacher / Expired Teacher From College...!');
}
?>