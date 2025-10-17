<?php
echo "Die Added";
die();
$SqlSubjectMaster="select EsId, EsEmId, EsStrId from ExamSub WHERE `EsCode` LIKE 'CP1204L' and EntryStat=1";
$ResSubjectMaster=fexecute($SqlSubjectMaster);
while($GetSubjectMaster=farray_fetch($ResSubjectMaster)){
    extract($GetSubjectMaster);
    echo "<br> Start of new batch : <br>";
    echo "<br>".$SqlCtAdmsnForms="update CtAdmsnForm set AdmEsId = Replace(AdmEsId,'|$EsId|', '|'), AtndEsId = Replace(AtndEsId,'|$EsId|', '|'), ExmEsId = Replace(ExmEsId,'|$EsId|', '|') where AdmEsId like '%|$EsId|%' and EmId='$EsEmId'";
    $ResCtAdmsnForms=fexecute($SqlCtAdmsnForms);

    echo "<br>".$SqlExamForms="update ExamForms set EfAprEsId = Replace(EfAprEsId,'|$EsId|', '|') where EfAprEsId like '%|$EsId|%' and EfEmId='$EsEmId'";
    $ResExamForms=fexecute($SqlExamForms);

    echo "<br>".$SqlCtStuWrkFlw="update CtStuWrkFlwElgMaster set Extra1 = Replace(Extra1,'|$EsId|', '|') where Extra1 like '%|$EsId|%' and EmId='$EsEmId' and ElgStat='1'";
    $ResCtStuWrkFlw=fexecute($SqlCtStuWrkFlw);

    echo "<br>". $SqlMarksMaster="delete from CtStuMarksMaster where EsId='$EsId' and EmId=$EsEmId";
    $ResMarksMaster=fexecute($SqlMarksMaster);

    echo "<br>".$SqlMarksMaster="delete from CtStuMarksMasterLog where EsId='$EsId' and EmId=$EsEmId";
    $ResMarksMaster=fexecute($SqlMarksMaster);

    echo "<br>".$SqlExamSub="update ExamSub set EntryStat=0 where EsEmId=$EsEmId and EsPSubId=$EsId";
    $ResExamSub=fexecute($SqlExamSub);

    echo "<br>";
    echo "<br>";
    echo "<br>";
}
?>