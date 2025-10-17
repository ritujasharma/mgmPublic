<?
require_once("../shared/shared_files.php");
$SqlExamSub="select distinct(EsId) from ExamSub where EsType='S' and EsExmAdd='' limit 1";
$ResExamSub=fexecute($SqlExamSub);
$Counter=0;
$RowExamSub=farray_fetch($ResExamSub);
$EsId=$RowExamSub['EsId'];
$SqlDelete="delete a.* from CtStuMarksMasterBackUp as a inner join CtStuMarksMasterBackUp as b where a.ExmId=b.ExmId and a.EmId=b.EmId and a.EsId=b.EsId and a.ChildEsId=b.ChildEsId and a.RgNo=b.RgNo and a.MarksId!=b.MarksId and a.MarksId<b.MarksId and a.ExmId='105' and a.EsId='$EsId'";
$ResDelete=fexecute($SqlDelete);
if($ResDelete)
{
	echo $UpdExamSub="update ExamSub set EsExmAdd='C' where EsId='$EsId' limit 1";
	$ResUpdExamSub=fexecute($UpdExamSub);
}

echo "<br>Completed : ".$EsId;
?>