<?php
$ArrOfAnsChildEsId=array_unique(array_filter(explode('|',$AnsChildEsId)));
$IndexOfEndEsId=sizeof($ArrOfAnsChildEsId);
$EsId=$ArrOfAnsChildEsId[1];
$EndEsId=$ArrOfAnsChildEsId[$IndexOfEndEsId];

unset($ArrOfExaminers);
unset($ArrOfTeacherName);

$SqlEvaluators="select TchrId from OeAsgnSb where SnNo=$sel_session and ExmId=$ExmId and EmId=$EmId and EsId=$EsId and EndEsId=$EndEsId and EntryStat=1";
$ResEvaluators=fexecute($SqlEvaluators);
while($GetEvaluators=farray_fetch($ResEvaluators)){
    extract($GetEvaluators);
    $ArrOfExaminers[]=$TchrId;
}

$SqlExaminerInfo="select Id, concat(Fname,' ',Mname,' ',Lname) as TeacherName from CtUserInfo where Id IN ( '" . implode($ArrOfExaminers, "', '") . "' ) and IsActive=1";
$ResExaminerInfo=fexecute($SqlExaminerInfo);
while($GetExaminerInfo=farray_fetch($ResExaminerInfo)){
    extract($GetExaminerInfo);
    $ArrOfTeacherName[$Id]=$TeacherName;
}

?>
<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th style="text-align:center;">No.</th>
            <th style="text-align:left;">Examiner Name</th>
            <th style="text-align:center;">Assign Answersheets</th>
            <th style="text-align:center;">Assigned</th>
            <th style="text-align:center;">Evaluated</th>
            <th style="text-align:center;">Pending</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $SrNoCount=0;
        foreach($ArrOfExaminers as $SingleExaminer){
        ?>
        <tr>
            <td style="text-align:center;"><?php echo ++$SrNoCount; ?></td>
            <td style="text-align:left;"><?php echo $ArrOfTeacherName[$SingleExaminer]; ?></td>
            <td style="text-align:center;"><input type='text' size='10'></td>
            <td style="text-align:center;"></td>
            <td style="text-align:center;"></td>
            <td style="text-align:center;"></td>
        </tr>
        <?php
        }
        ?>
    </tbody>
</table>