<?
require_once("../shared/shared_files.php");

$Sql="select UsrName, MobNo from CtUserInfo where UsrRole='R1'";
$Res=fexecute($Sql);
while($Data=farray_fetch($Res))
{
	extract($Data);
	$Password=base64_encode($MobNo);
	$Ins="insert into CtLogin (`uname`, `upass`, `last_modify`, `CgCode`, `role_id`) values ('$UsrName', '$Password', '$CurrentTime', '$UsrName', 'R1')";
	$ResIns=fexecute($Ins);
}
?>