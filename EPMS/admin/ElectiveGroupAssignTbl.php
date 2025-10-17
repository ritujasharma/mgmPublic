<?php
$SqlCoColleges="select CfCoId, CfBrId, CfCgId from cocolleges where SnNo=$sel_session and CfCoId=$sel_course and CfCgId=$sel_college order by CfCgId";
$ResCoColleges=fexecute($SqlCoColleges);
while($GetCoColleges=farray_fetch($ResCoColleges)){
    extract($GetCoColleges);
    $ArrOfCoColleges[]=array('CfCoId'=>$CfCoId,'CfBrId'=>$CfBrId,'CfCgId'=>$CfCgId,'EmId'=>$SingleExamMaster['EmId']);
    $ArrOfCollegeId[]=$CfCgId;
}

$SqlBranchMaster="select CfCoId, CfBrId, branch_name, pattern_name from branch where CfCoId=$sel_course and EntryStat=1";
$ResBranchMaster=fexecute($SqlBranchMaster);
while($GetBranchMaster=farray_fetch($ResBranchMaster)){
    extract($GetBranchMaster);
    $ArrOfBranchMaster[$CfBrId]=array('CfCoId'=>$CfCoId, 'CfBrId'=>$CfBrId, 'branch_name'=>$branch_name, 'pattern_name'=>$pattern_name);
    $ArrOfCfBrId[]=$CfBrId;
}

$SqlExamMaster="select CfBrId, EmId, EmName, CfOptGrpCnt, CfCmpGrpCnt from Exams where CfCoId=$sel_course and CfBrId IN ('" . implode($ArrOfCfBrId, "', '") . "') and EntryStat=1 and CfOptGrpCnt>0 and EmGrpClg=1 order by CfCoId, EmSrNo";
$ResExamMaster=fexecute($SqlExamMaster);
while($GetExamMaster=farray_fetch($ResExamMaster)){
    extract($GetExamMaster);
    $ArrOfExamMaster[$EmId]=array('CfBrId'=>$CfBrId, 'EmId'=>$EmId, 'EmName'=>$EmName, 'CfOptGrpCnt'=>$CfOptGrpCnt, 'CfCmpGrpCnt'=>$CfCmpGrpCnt);
    $ArrOfExamId[]=$EmId;
    ?><input type='hidden' name='ArrOfHidEmId[]' id='ArrOfHidEmId[]' value='<?php echo $EmId; ?>'><?php
}

$SqlGrpMaster="select OpEmId, OpStrId, OpCode, OpGrpCode, OpGrpName from EsOptions where OpEmId IN ('" . implode($ArrOfExamId, "', '") . "')";
$ResGrpMaster=fexecute($SqlGrpMaster);
while($GetGrpMaster=farray_fetch($ResGrpMaster)){
    extract($GetGrpMaster);

    // second sem exam id array
    $EmSrNo = GetEmSrNo($OpEmId);
    if ($EmSrNo == 2) 
    {
        // check if there is exactly 2 group in particular sem.
        if ($ArrOfExamMaster[$OpEmId]['CfOptGrpCnt'] <= 2) 
        {
            $ArrEmGrpCodes[$OpStrId.'_'.$OpEmId.'_'.$EmSrNo.'_'.$sel_college][] = $OpGrpCode;
        }
    }
    $ArrOfEsOptions[]=array('OpEmId'=>$OpEmId, 'OpStrId'=>$OpStrId, 'OpCode'=>$OpCode, 'OpGrpCode'=>$OpGrpCode, 'OpGrpName'=>$OpGrpName);
}

$SqlExamSub="select EsId, EsName, EsOpCode, EsEmId from ExamSub where EsEmId IN ('" . implode($ArrOfExamId, "', '") . "') and EntryStat=1 and EsOpCode!='' order by EsEmId, EsPrint";
$ResExamSub=fexecute($SqlExamSub);
while($GetExamSub=farray_fetch($ResExamSub)){
    extract($GetExamSub);
    $ArrOfEsOpCode=array_unique(array_filter(explode("|",$EsOpCode)));
    foreach($ArrOfEsOpCode as $SingleEsOpCode){
        $ArrOfExamSub["-".$EsEmId."-".$SingleEsOpCode."-".$EsId]=$EsName;
    }
}
?>
<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th width="05%" style="text-align:center;">No.</th>
            <th width="30%" style="text-align:left;">Branch - Pattern Name</th>
            <th width="20%" style="text-align:left;">Exam Name</th>
            <th width="45%" style="text-align:left;">Elective Group & Subject Details</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $Counter=0;
    foreach($ArrOfCoColleges as $SingleCoColleges){
        $CourseId=$SingleCoColleges['CfCoId'];
        $BranchId=$SingleCoColleges['CfBrId'];
        $CollegeId=$SingleCoColleges['CfCgId'];
        
        foreach($ArrOfExamMaster as $SingleExamMaster){
            if($SingleExamMaster['CfBrId']==$BranchId){
                $EmIdSingle=$SingleExamMaster['EmId'];
                ?>
                <tr>
                    <td style="text-align:center;"><?php echo ++$Counter; ?></td>
                    <td style="text-align:left;"><?php echo $ArrOfBranchMaster[$BranchId]['branch_name']." - ".$ArrOfBranchMaster[$BranchId]['pattern_name']; ?></td>
                    <td style="text-align:left;"><?php echo $SingleExamMaster['EmName']; ?></td>
                    <td style="text-align:left;">
                    <table width='100%'>
                    <tbody>
                    <?php
                    $CounterOfTd=-1;
                    foreach($ArrOfEsOptions as $SingleEsOptions){
                        if($SingleEsOptions['OpEmId']==$EmIdSingle){
                            $EmOpCode=$SingleEsOptions['OpCode'];
                            ?>
                            <tr>
                            <td width='25%'><?php
                            echo "<input type='checkbox' class='".$EmIdSingle."' name='ArrOfCgCoBrEmOpCode[]' id='".$EmIdSingle."-".$EmOpCode."' value='".$EmIdSingle."-".$EmOpCode."'> ".$SingleEsOptions['OpGrpName']."&nbsp;";?>
                            </td>
                            <td><?php 
                            $Counts=0;
                            foreach($ArrOfExamSub as $IndexHybrid => $Value){
                                if(strpos($IndexHybrid, '-'.$EmIdSingle.'-'.$EmOpCode) !== false){
                                    echo "<font color='red'>".++$Counts.")</font> ".$Value.", ";
                                }
                            }?></td>
                            </tr><?php
                        }
                    }
                    ?>
                    </tbody>
                    </table>
                    </td>
                </tr>
                <?php
            }
        }
    }
    ?>
    </tbody>
</table>
<?php
$SqlEsColleges="select EmId, AcadEsId from EsColleges where Mode=2 and SnNo=$sel_session and CgId=$sel_college and EntryStat=1";
$ResEsColleges=fexecute($SqlEsColleges);
while($GetEsColleges=farray_fetch($ResEsColleges))
{
    extract($GetEsColleges);
    $AcadEsId=json_decode($AcadEsId);
    foreach($AcadEsId as $OpCodeSingle)
    {
        ?><script>$('#<?php echo $EmId.'-'.$OpCodeSingle; ?>').attr('checked', true);</script><?php
    }
    // checked group em id array
    $ArrEmPrevGrp[$EmId] = $AcadEsId;
    
    $AfId='';
    $SqlAdmForm="select AfId from CtAdmsnForm where SnNo=$sel_session and (EmId=$EmId or NewEmId=$EmId) and CgId=$sel_college and EntryFlag='E'";
    $ResAdmForm=fexecute($SqlAdmForm);
    $GetAdmForm=farray_fetch($ResAdmForm);
    extract($GetAdmForm);
    if($AfId!='')
    {
        ?><script>$(".<?php echo $EmId; ?>").attr('disabled',true);</script><?php
        ?><script>$(".<?php echo $EmId; ?>").removeAttr("name");</script><?php
        ?><input type="hidden" name="HidDisEmId[]" value="<?php echo $EmId; ?>"><?php
    }
}
/*
    Mamta ( set groups based on previous sem )
*/
// echo "<pre>"; print_r($ArrEmGrpCodes);
foreach ($ArrEmGrpCodes as $CombIds => $GrpArr) 
{
    $SingleCombo = explode('_',$CombIds);
    $Branch = $SingleCombo[0];
    $Exam = $SingleCombo[1];
    $ExamSrNo = $SingleCombo[2];
    $CollegeId = $SingleCombo[3];

    // get previous exam id
    $SqlExam = "SELECT EmId FROM `Exams` WHERE `CfBrId` = '$Branch' AND EmSrNo < '$ExamSrNo' LIMIT 1";
    $ResExam = fexecute($SqlExam);
    $RowExam = farray_fetch($ResExam); 
    extract($RowExam);

    $EmGroup = $ArrEmPrevGrp[$EmId]; // previous exam group code
    $ArrSetGrp[$Exam] = array_diff($GrpArr,$EmGroup);
    // echo "<br>";print_r($ArrSetGrp);
    if (empty($ArrSetGrp[$Exam])) 
    {
        // check if 2 group assigned
        sort($EmGroup);
        sort($GrpArr);
        if ($EmGroup===$GrpArr)
        { 
            $ArrSetGrpBoth[$Exam] = $GrpArr;
        }
    }
   
    foreach($GrpArr as $GrpIn => $GrpCod)
    {
        ?>
        <script>
            $('#<?php echo $Exam.'-'.$GrpCod; ?>').css({"pointer-events":"none"});
            $('#<?php echo $Exam.'-'.$GrpCod; ?>').attr("readonly", true);
        </script>
        <?php
    }
}
foreach($ArrSetGrp as $EmIdIndex => $OpCodeSingle)
{
    foreach($OpCodeSingle as $GrpIndex => $GrpCod)
    {
        ?><script>$('#<?php echo $EmIdIndex.'-'.$GrpCod; ?>').attr('checked', true);</script><?php
    }
}
foreach($ArrSetGrpBoth as $EmIdIndex => $OpCodeSingle)
{
    foreach($OpCodeSingle as $GrpIndex => $GrpCod)
    {
        ?><script>$('#<?php echo $EmIdIndex.'-'.$GrpCod; ?>').attr('checked', true);</script><?php
    }
}
?>