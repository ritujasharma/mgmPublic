<?
require_once("../shared/shared_files.php");
$time_start = microtime(true);
for($i=0;$i<50;$i++)
{
	$SqlTeacherProfile5="select * from TeacherProfile";
	$ResTeacherProfile5=fexecute($SqlTeacherProfile5);
}
$time_end = microtime(true);
$time = $time_end - $time_start;

echo "Did nothing in $time seconds\n";
?>