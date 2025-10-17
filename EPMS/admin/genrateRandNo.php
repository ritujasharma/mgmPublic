<?
require_once("../shared/shared_files.php");

$sql="SELECT * FROM `rollno` where randno='' limit 100000";
$res=fexecute($sql);
while($data=farray_fetch($res))
{
    extract($data);
    $np = mt_rand('0','9999999');
     $upd="update rollno set randno='$np' where id='$id'  limit 1 ";
     $res1=fexecute($upd);
}

?>