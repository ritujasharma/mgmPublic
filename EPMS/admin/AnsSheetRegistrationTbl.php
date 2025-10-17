<?php
$SqlAnsExmPrintMaster="SELECT * FROM `AnsExmPrintMaster` where ( AnsBNo='$CheckBNo' or AnsExmBarcode='$TxtBatchOrBNo')  and AnsStat='1' and EntryStat='1' and AnsBundleNo='0' and AnsBundleStat='1' limit 1";
$ResAnsExmPrintMaster=fexecute($SqlAnsExmPrintMaster);
$CountAnsExmPrintMaster=mysqli_num_rows($ResAnsExmPrintMaster);
if($CountAnsExmPrintMaster > 0)
{
    $GetAnsExmPrintMaster=farray_fetch($ResAnsExmPrintMaster);
    extract($GetAnsExmPrintMaster);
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
    $SingleChildEsNm=implode("|",GetHeaderName($ChildEsId,'','1'));?>
    <table class="table table-bordered">
        <tbody>
            <tr>
                <td>
                    <b>Session : </b><? echo $SessionName;?>
                    <input type="hidden" name="sel_session" id="sel_session" value="<? echo $SnNo;?>">
                </td>
                <td>
                    <b>Examination :</b> <? echo $ExmFullName;?>
                    <input type="hidden" name="ExmId" id="ExmId" value="<? echo $ExmId;?>">
                </td>
                <td><b>Faculty : </b><? echo $FacultyName;?></td>
            </tr>
            <tr>
                <td><b>Course :</b> <? echo $CourseName;?></td>
                <td><b>Branch : </b><? echo $BranchName;?></td>
                <td>
                    <b>Exam : </b><? echo $ExamName;?>
                    <input type="hidden" name="EmId" id="EmId" value="<? echo $EmId;?>">
                    <input type="hidden" name="EsId" id="EsId" value="<? echo $EsId;?>">
                    <input type="hidden" name="ChildEsId" id="ChildEsId" value="<? echo $ChildEsId;?>">
                </td>
            </tr>
            <tr>
                <td><b>Subject Name : </b><? echo $SubjectName;?></td>
                <td><b>Subject Details : </b><? echo $SingleChildEsNm;?></td>
                <td></td>
            </tr>
        </tbody>
    </table>
    <script>
    ajax_combo3("AnsSheetRegistrationSave.php","#AnsReg","#BundleNo","",".body_overlay","ShowBundleNo");
    setTimeout(function(){ $('#sel_bundleno').val('<?php echo $HidBundleNo; ?>'); }, 200);
    </script><?php
    
}
else
{
    $ChkValidTxtBatchOrBNo=get_val("SELECT AnsId FROM `AnsExmPrintMaster` where ( AnsBNo='$CheckBNo' or AnsExmBarcode='$TxtBatchOrBNo' ) and  AnsStat='1' and EntryStat='1' and AnsBundleStat='1' limit 1","AnsId");
    
    if($ChkValidTxtBatchOrBNo=='')
    {
        new_alert('fa fa-check', 'WARNING', 'Entered Barcode / BNo. Does Not Exist...!', 'Red', 'close','','','',"TxtBatchOrBNo");
        ?><script type="text/javascript">$('#TxtBatchOrBNo').val('');$('#UpdBundNo').prop('disabled', true);</script><?
        exit();
    }
    else
    {
        $SqlAnsExmPrintMaster="SELECT AnsBundleNo,CapCentId FROM `AnsExmPrintMaster` where (AnsBNo='$CheckBNo' or AnsExmBarcode='$TxtBatchOrBNo' ) and  AnsStat='1' and EntryStat='1' and AnsBundleStat='1' limit 1";
        $ResAnsExmPrintMaster=fexecute($SqlAnsExmPrintMaster);
        $DataAnsExmPrintMaster=farray_fetch($ResAnsExmPrintMaster);
        extract($DataAnsExmPrintMaster);
        $CgName=get_val("SELECT CgName FROM `Colleges` where CgId='$CapCentId' limit 1","CgName");
        if($AnsBundleNo!='0')
        {
            new_alert('fa fa-check', 'WARNING', 'Anshwersheet Is Already Registered with '.$CgName.'...!', 'Red', 'close','','','',"TxtBatchOrBNo");
            ?><script type="text/javascript">$('#TxtBatchOrBNo').val('');$('#UpdBundNo').prop('disabled', true);</script><?
            exit();
        }
    }
    
}
?>