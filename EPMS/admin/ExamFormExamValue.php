<?php
require_once("../shared/shared_files.php");

echo $SqlExamForms="select EfId, EfRgId, EfEmId, ExmId, ExmSrNo from ExamForms where EfEmId='39' and EfRgId='21110100104'";
$GetExamForms=fexecute($SqlExamForms);
while($FetchExamForms=farray_fetch($GetExamForms))
{
	extract($FetchExamForms);
	echo "<br>".$SqlMarks="select * from CtStuMarksMaster where ExmId='$ExmId' and RgNo='$EfRgId' and EmId='$EfEmId' order by MarksId desc";
	$GetMarks=fexecute($SqlMarks);
	while($FetchMarks=farray_fetch($GetMarks))
	{
		extract($FetchMarks);
		
		echo "<br>".$SqlChkDuplicate="delete from CtStuMarksMaster where RgNo='$RgNo' and EmId='$EmId' and ExmId='$ExmId' and EsId='$EsId' and ChildEsId='$ChildEsId' and ChildSeq='$ChildSeq' and MarksId<$MarksId order by MarksId desc";
		$ResChkDuplicate=fexecute($SqlChkDuplicate);
	}
}
die();
$SqlExamForms="select EfId, EfRgId, EfEmId, ExmId, ExmSrNo from ExamForms where (EfResult='F' or EfResult='P') and ExamValue IS NULL limit 60";  // and EfRgId in ('11610100009')
$ResExamForms=fexecute($SqlExamForms);
while($GetExamForms=farray_fetch($ResExamForms))
{
    extract($GetExamForms);
    unset($ArrayOfAdmEsId);
    //pipe separated subjects fetched for respective student (for which he is taken admission)
    $AdmEsId=get_val("select AdmEsId from CtAdmsnForm where RgNo='$EfRgId' and EmId='$EfEmId' limit 1","AdmEsId");
    $ArrayOfAdmEsId=array_filter(explode("|",$AdmEsId));
    $FailedSubCountAfterRp=0;
    foreach($ArrayOfAdmEsId as $SingleEsId)
    {
        $ObtMarks=0;
        $Grace=0;
        $SqlGetMarks="select ObtMarks, PassFailStat from CtStuMarksMaster where ExmSrNo<='$ExmSrNo' and EmId='$EfEmId' and EsId='$SingleEsId' and ChildEsId like '|$SingleEsId|' and RgNo='$EfRgId' and EntryFlag='E' order by MarksId desc limit 1";
        $ResGetMarks=fexecute($SqlGetMarks);
        $StuGetMarks=farray_fetch($ResGetMarks);
        extract($StuGetMarks);
        
        if($PassFailStat=='0' or $ObtMarks=='0')
        {
            $FailedSubCountAfterRp++;
            $FailedSubEsIdArr[]=$SingleEsId;
        }
    }
    $ExamValue=GetExamValue($ExmId);
    // Update ExamForms Record Of Student (Obtained Marks, Status, Percentage, Grace if Applied)
    date_default_timezone_set('Asia/Kolkata');
    $ResProTime=date('Y-m-d h:i:sa');
    echo "<br>".$UpdTotMarks="update ExamForms set ExamValue='$ExamValue', EfFailEsCount='$FailedSubCountAfterRp' where EfId='$EfId' limit 1";
    $ResTotMarks=fexecute($UpdTotMarks);
}
?>