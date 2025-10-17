<script>
    $('#Exminr option[value="1"]').remove();
    $('#Exminr option[value="2"]').remove();
    $('#Exminr option[value="3"]').remove();
    $('#Exminr').append('<option value="1">Examiner - 1</option>');
    $('#Exminr').append('<option value="2">Examiner - 2</option>');
    $('#Exminr').append('<option value="3">Examiner - 3</option>');
</script>
<?php
$SqlAnsExmPrintMaster="SELECT * FROM `AnsExmPrintMaster` where ( AnsBNo='$TxtBatchOrBNo' or AnsExmBarcode='$UniqBCode')  and AnsStat='1' and EntryStat='1' limit 1";
$ResAnsExmPrintMaster=fexecute($SqlAnsExmPrintMaster);
$GetAnsExmPrintMaster=farray_fetch($ResAnsExmPrintMaster);
extract($GetAnsExmPrintMaster);
if($AnsId > 0 and $AnsBundleNo!=0)
{
    $ExplodeChildEsId=explode("|", $ChildEsId);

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
    <?php
	$SqlCheckMarksEntry="select b.EvalType, b.EntryFlag from CtStuMarkMaster as a inner join CtStuMarkEntry as b on a.MarksId=b.MarksId where a.ExmId='$ExmId' and a.EmId='$EmId' and a.ChildEsId='$ChildEsId' and a.EsId='$EsId' and b.CgId='$CollegeId' and b.EfId='$EfId' and b.RgNo='$EfRgId' order by Id desc";
	$ResCheckMarksEntry=fexecute($SqlCheckMarksEntry);
	while($GetCheckMarksEntry=farray_fetch($ResCheckMarksEntry))
	{
		extract($GetCheckMarksEntry);
		$ArrOfEvaluatorEntry[]=$EvalType;
		$ArrOfEvaluatorFlags[$EvalType]=$EntryFlag;
	}
	
	if(!in_array('E1',$ArrOfEvaluatorEntry)){ $ExmnrIdOfTxtBatchOrBNo='1'; ?><script>$('#Exminr option[value="2"]').remove(); $('#Exminr option[value="3"]').remove();</script><?php }
	elseif(!in_array('E2',$ArrOfEvaluatorEntry)){ $ExmnrIdOfTxtBatchOrBNo='2'; ?><script>$('#Exminr option[value="1"]').remove(); $('#Exminr option[value="3"]').remove();</script><?php }
    elseif(in_array('E3',$ArrOfEvaluatorEntry) and $ArrOfEvaluatorFlags['E3']=='N'){ $ExmnrIdOfTxtBatchOrBNo='3'; ?><script>$('#Exminr option[value="1"]').remove(); $('#Exminr option[value="2"]').remove();</script><?php } 
    else{ ?><script>$('#Exminr option[value="1"]').remove(); $('#Exminr option[value="2"]').remove(); $('#Exminr option[value="3"]').remove();</script><?php }
    ?>
    <script>$("#Exminr").val('<?php echo $ExmnrIdOfTxtBatchOrBNo; ?>');</script>
	<?php
}
elseif($AnsBundleNo==0)
{
    new_alert('fa fa-check', 'WARNING', 'Please Enter Valid Answersheet Barcode OR BNo...!', 'Red', 'close','','','',"TxtBatchOrBNo");
    ?><script>$('#Search').attr('disabled', false);</script><?php
    ?><script>$('#TxtBatchOrBNo').val('');</script><?php
    exit();
}
?>
<input type="hidden" name="EmId" id="EmId" value="<? echo $EmId;?>">
<input type="hidden" name="EsId" id="EsId" value="<? echo $EsId;?>">
<input type="hidden" name="EfRgId" id="EfRgId" value="<? echo $EfRgId;?>">
<input type="hidden" name="CollegeId" id="CollegeId" value="<? echo $CollegeId;?>">
<input type="hidden" name="EfId" id="EfId" value="<? echo $EfId;?>">
<input type="hidden" name="ChildEsId" id="ChildEsId" value="<? echo $ChildEsId;?>">