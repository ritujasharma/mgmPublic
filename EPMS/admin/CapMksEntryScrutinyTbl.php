<?php
if($_SESSION['CgId'])
{
    $CapCentCond="and CapCentId='$sel_college'";
    $EntryFlagCond="";

}
elseif(!$_SESSION['CgId'])
{
    $CapCentCond="";
    $EntryFlagCond=" and EntryFlag='E'";
}

$AnsId='0';
$SqlAnsPrintExmMaster="select * from AnsExmPrintMaster where (AnsBNo='$TxtBatchOrBNo' or AnsExmBarcode='$UniqBCode') $CapCentCond and AnsBundleNo!='0' and AnsStat='1' and EntryStat='1' limit 1";
$ResAnsPrintExmMaster=fexecute($SqlAnsPrintExmMaster);
$GetAnsPrintExmMaster=farray_fetch($ResAnsPrintExmMaster);
extract($GetAnsPrintExmMaster);

if(!$_SESSION['CgId'])
{
    $CapCentName=GetMasterName("Colleges",$CapCentId);
}

if($AnsId=='' or $AnsId=='0')
{
    new_alert('fa fa-check', 'WARNING', 'Invalid Answersheet Barcode OR BNo....!', 'Red', 'close','','','','TxtBatchOrBNo','TxtBatchOrBNo');
    exit();
}

if($UniqBCode==$AnsExmBarcode and $SpclValue!="ShowAnsDetails1")
{
    $ExmnrIdOfTxtBatchOrBNo= substr($TxtBatchOrBNo, 0, 1);
    if($ExmnrIdOfTxtBatchOrBNo>0)
    {
        ?><script>$("#Exminr").val("<?php echo $ExmnrIdOfTxtBatchOrBNo; ?>");</script><?php
    }
    $EvalType="E".$ExmnrIdOfTxtBatchOrBNo;
}

if($Exminr!='' and $SpclValue=="ShowAnsDetails1")
{
    $EvalType='E'.$Exminr;
}

if($EvalType=='E3')
{
    $SqlMarksMaster1="select Id, MarksId, AfId, Marks, Remark, EntryFlag, EvalType from CtStuMarkEntry where BarCode='$AnsExmBarcode' and RgNo='$EfRgId' and EfId='$EfId' $EntryFlagCond limit 1";
    $ResMarksMaster1=fexecute($SqlMarksMaster1);
    while($GetMarksMaster1=farray_fetch($ResMarksMaster1))
    {
        extract($GetMarksMaster1);
        if(!in_array($EvalType,$ArrOfExmEvalData))
        {
            $ArrOfExmEvalData[]=$EvalType;
            $ArrOfExmEntryFlag[$EvalType]=$EntryFlag;
            $ArrOfExmEntryFlag[]=$EvalType;
        }
    }

    if($ArrOfExmEntryFlag['E3']=='')
    {
        if($ArrOfExmEntryFlag['E1']!='E'){ $EvalType='E1'; $Exminr='1'; }
        elseif($ArrOfExmEntryFlag['E2']!='E'){ $EvalType='E2'; $Exminr='2'; }
        ?><script>$("#Exminr").val("<?php echo $Exminr; ?>");</script><?php
    }
}

if($EvalType!='' or $Exminr!='')
{
    $Id='ABC';
    $SqlMarksMaster="select Id, MarksId, AfId, Marks, Remark, EntryFlag from CtStuMarkEntry where BarCode='$AnsExmBarcode' and RgNo='$EfRgId' and EfId='$EfId' and EvalType='$EvalType' limit 1";
    $ResMarksMaster=fexecute($SqlMarksMaster);
    $GetMarksMaster=farray_fetch($ResMarksMaster);
    extract($GetMarksMaster);
    
    if($Remark==0){ $Remark=''; }

    if($EntryFlag=='V')
    {
        ?><script>$("#VerifyMarks").prop('disabled',false);</script><?php
        ?><script>$("#ConfirmMarks").prop('disabled',true);</script><?php
    }
    elseif($EntryFlag=='C')
    {
        ?><script>$("#VerifyMarks").prop('disabled',false);</script><?php
        ?><script>$("#ConfirmMarks").prop('disabled',false);</script><?php
    }
    elseif($EntryFlag=='E' and $_SESSION['CgId'])
    {
        ?><script>$("#VerifyMarks").prop('disabled',true);</script><?php
        ?><script>$("#ConfirmMarks").prop('disabled',true);</script><?php
        new_alert('fa fa-check', 'Success', 'Marks Already Confirmed...!', 'Green', 'close','','','','TxtBatchOrBNo','');
    }

    if($Id=='' or  $EntryFlag=='N' or $Id=='ABC')
    {
        ?>
        <script>
        $("#TxtMks").val("");
        $("#Remark").val("");
        </script>
        <?php
        new_alert('fa fa-check', 'WARNING', 'Marks Entry Pending For Selected Combination...!', 'Red', 'close','','','','TxtBatchOrBNo','Exminr');
        exit();
    }
    ?>
    <script>
        $("#TxtMks").val("<?php echo $Marks; ?>");
        $("#Remark").val("<?php echo $Remark; ?>");
        $("#ShowAnsDetails").show();
    </script>
    <?php
    $SessionName=GetSnName($SnNo);
    $ExmFullName=GetExmName($ExmId);

    $SqlCoBrName="select CfBrId, CfCoId from Exams where EmId='$EmId' limit 1";
    $ResCoBrName=fexecute($SqlCoBrName);
    $GetCoBrName=farray_fetch($ResCoBrName);
    extract($GetCoBrName);

    $FacultyId=GetMasterId('Faculty',$CfCoId);
    $FacultyName=GetMasterName('Faculty',$FacultyId);
    $CourseName=GetMasterName('Courses',$CfCoId);
    $BranchName=GetMasterName('branch',$CfBrId);
    $ExamName=GetMasterName('Exams',$EmId);
    $SubjectName=GetMasterName('ExamSub',$EsId);
    $SingleChildEsNm=implode("|",GetHeaderName($ChildEsId,'','1'));

    $ExplodeChildEsId=array_filter(explode("|", $ChildEsId));
    $LastChildEsIdKey= end(array_keys($ExplodeChildEsId));
    $EndOfSeq=$ExplodeChildEsId[$LastChildEsIdKey];
        
    $SqlExamSub="select EsPassMarks, EsMaxMarks from ExamSub where EsId='$EndOfSeq' limit 1";
    $ResExamSub=fexecute($SqlExamSub);
    $GetExamSub=farray_fetch($ResExamSub);
    extract($GetExamSub);

    $SqlExams="SELECT EmVal, EmValDev FROM `Exams` where EmId='$EmId' limit 1";
    $ResExams=fexecute($SqlExams);
    $GetExams=farray_fetch($ResExams);
    extract($GetExams);

    if($EmVal=='' or $EmVal=='0')
    {
        new_alert('fa fa-close', 'WARNING', 'Please Define Evaluation Criteria First In Exam Master...!', 'Red', 'close','','','',"TxtMks","TxtMks");
        exit();
    }
    ?>
    <table class="table table-bordered">
        <tbody>
            <tr>
                <td>
                    <b>Session : </b><?php echo $SessionName; ?>
                    <input type="hidden" name="sel_session" id="sel_session" value="<? echo $SnNo;?>">
                </td>
                <td>
                    <b>Examination : </b><?php echo $ExmFullName;?>
                    <input type="hidden" name="ExmId" id="ExmId" value="<? echo $ExmId;?>">
                </td>
                <td><b>Faculty : </b><?php echo $FacultyName;?></td>
            </tr>
            <tr>
                <td><b>Course : </b> <?php echo $CourseName;?></td>
                <td><b>Branch : </b><?php echo $BranchName;?></td>
                <td><b>Exam : </b><?php echo $ExamName;?></td>
            </tr>
            <tr>
                <td><b>Subject : </b> <?php echo $SubjectName; ?></td>
                <td><b>Subject Details : </b><?php echo $SingleChildEsNm; ?></td>
                <td><b>Bundle No : </b><?php echo $AnsBundleNo; ?></td>
            
            </tr>
        </tbody>
    </table>
    <table class="table table-bordered HideWhenCapLogin" style="display:none;">
        <tbody>
            <tr>
                <td><b>CAP Center Name : </b><?php echo $CapCentName; ?></td>
            </tr>
        </tbody>
    </table>
    <input type='hidden' id='AutoId' name='AutoId' value='<? echo $Id; ?>'>
    <input type='hidden' id='EfRgId' name='EfRgId' value='<? echo $EfRgId; ?>'>
    <input type='hidden' id='MarksId' name='MarksId' value='<? echo $MarksId; ?>'>
    <input type='hidden' id='EsPassMarks' name='EsPassMarks' value='<? echo $EsPassMarks; ?>'>
    <input type='hidden' id='EsMaxMarks' name='EsMaxMarks' value='<? echo $EsMaxMarks; ?>'>
    <input type='hidden' id='EmVal' name='EmVal' value='<? echo $EmVal; ?>'>
    <input type='hidden' id='EmValDev' name='EmValDev' value='<? echo $EmValDev; ?>'>
    <input type='hidden' id='AfId' name='AfId' value='<? echo $AfId; ?>'>
    <input type='hidden' id='EfId' name='EfId' value='<? echo $EfId; ?>'>
    <input type='hidden' id='EmId' name='EmId' value='<? echo $EmId; ?>'>
    <input type='hidden' id='EsId' name='EsId' value='<? echo $EsId; ?>'>
    <input type='hidden' id='EndOfSeq' name='EndOfSeq' value='<? echo $EndOfSeq; ?>'>
    <input type='hidden' id='ChildEsId' name='ChildEsId' value='<? echo $ChildEsId; ?>'>
    <input type='hidden' id='sel_session' name='sel_session' value='<? echo $SnNo; ?>'>
    <input type='hidden' id='ExmId' name='ExmId' value='<? echo $ExmId; ?>'>
    <input type='hidden' id='SnSrNo' name='SnSrNo' value='<? echo GetSnSrNo($SnNo); ?>'>
    <input type='hidden' id='ExmSrNo' name='ExmSrNo' value='<? echo GetExmSrNo($ExmId); ?>'>
    <?php
}
else
{
    new_alert('fa fa-check', 'WARNING', 'Please Select Examiner...!', 'Red', 'close','','','','Exminr');
    exit();
}

if(!$_SESSION['CgId'])
{
    ?><script>$(".HideWhenCapLogin").show();</script><?php
}
?>