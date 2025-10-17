<?
ob_start();
require_once("../shared/shared_files.php");
include('../MPDF/mpdf.php');
/* $mpdf=new mPDF('win-1252','A4','','',10,10,65,25,15,10);
$mpdf->SetDisplayMode('fullpage');
$mpdf->useSubstitutions = false; 
$mpdf->simpleTables = true; */
extract($_POST);

date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');

$EntryReportBundleId=base64_decode($_REQUEST['ParmXE']);
$VerifReportBundleId=base64_decode($_REQUEST['ParmXV']);
$CnfrmReportBundleId=base64_decode($_REQUEST['ParmXC']);
$EvalType=$_REQUEST['ParmEv'];

//marks entry
if($EntryReportBundleId!='')
{
    $ReportName="CAP Marks Entry Report";
    $BundleId=$EntryReportBundleId;
}
//marks verification
elseif($VerifReportBundleId!='')
{
    $ReportName="CAP Marks Verification Report";
    $BundleId=$VerifReportBundleId;
}
//marks confirmation
elseif($CnfrmReportBundleId!='')
{
    $ReportName="CAP Marks Confirmation Report";
    $BundleId=$CnfrmReportBundleId;
}

$SqlBundleMaster="select SnNo, ExmId, EmId, EsId, ChildEsId, CapCentId, BundleNo, BundleSize, BundleSizeReg from BundleMaster where BundleId='$BundleId' and BundleStat='1' and EntryStat='1'";
$ResBundleMaster=fexecute($SqlBundleMaster);
$GetBundleMaster=farray_fetch($ResBundleMaster);
extract($GetBundleMaster);

$SqlAnsDetails="select AnsBNo, AnsExmBarcode from AnsExmPrintMaster where ExmId='$ExmId' and ChildEsId='$ChildEsId' and AnsBundleNo='$BundleNo' limit $BundleSize";
$ResAnsDetails=fexecute($SqlAnsDetails);
while($GetAnsDetails=farray_fetch($ResAnsDetails))
{
    extract($GetAnsDetails);
    $ArrAnsExmBarcode[]=$AnsExmBarcode;
    $ArrAnsBNo[$AnsExmBarcode]=$AnsBNo;
    $ArrOfMarksObt[$AnsExmBarcode]="Marks_Entry_Pending";
}

$SqlCodes="select CdId, CdDesc from codes where CdType='Exm_Atnd'";
$ResCodes=fexecute($SqlCodes);
while($GetCodes=farray_fetch($ResCodes))
{
    extract($GetCodes);
    $ArrOfCdId[$CdId]=$CdDesc;
}

$EvalTypes='E'.$EvalType;
$SqlMarksMaster="select Marks, Remark, EntryFlag, BarCode from CtStuMarkEntry where Barcode IN ( '" . implode($ArrAnsExmBarcode, "', '") . "' ) and EntryFlag IN ('V','C','E') and EvalType='$EvalTypes'";
$ResMarksMaster=fexecute($SqlMarksMaster);
while($GetMarksMaster=farray_fetch($ResMarksMaster))
{
    extract($GetMarksMaster);

    if($Remark=='0')
    {
        $Remark='';
    }

    if($EntryFlag=='V' and $VerifReportBundleId!='')
    {
        $Marks='Verification Pending';
        echo "<h3>Marks Confirmation Pending For Selected Bundle...!</h3>"; die();
    }

    elseif($EntryFlag!='E' and $CnfrmReportBundleId!='')
    {
        $Marks='Confirmation Pending';
        echo "<h3>Marks Confirmation Pending For Selected Bundle...!</h3>"; die();
    }

    $ArrOfMarksObt[$BarCode]=$Marks;
    $ArrOfRemarkss[$BarCode]=$Remark;
    $ArrOfEntryFlg[$BarCode]=$EntryFlag;
    $ArrOfBarcodes[]=$BarCode;
}

if(in_array('Marks_Entry_Pending',$ArrOfMarksObt))
{
	echo "<h3>Marks Confirmation Pending For Selected Bundle...!</h3>"; die();
}

$SqlCoBrName="select CfBrId, CfCoId from Exams where EmId='$EmId' limit 1";
$ResCoBrName=fexecute($SqlCoBrName);
$GetCoBrName=farray_fetch($ResCoBrName);
extract($GetCoBrName);

$FacultyId=GetMasterId('Faculty',$CfCoId);
$CapCentName=GetMasterName('Colleges',$CapCentId);
$FacultyName=GetMasterName('Faculty',$FacultyId);
$CourseName=GetMasterName('Courses',$CfCoId);
$BranchName=GetMasterName('branch',$CfBrId);
$ExamName=GetMasterName('Exams',$EmId);
$SubjectName=GetMasterName('ExamSub',$EsId);
$SingleChildEsNm=implode("|",GetHeaderName($ChildEsId,'','1'));

echo $header='
<table border="1" width="100%" style="border-collapse:collapse;">
    <tbody>
    <tr>
        <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
        <td align="center" ><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><b>'.$ReportName.'</b></td>
    </tr>
    </tbody>
</table>
<table border="1" width="100%" style="border-collapse:collapse;font-size:12px;margin-top:2px;">
    <tr>
        <td width="50%" align="left">Academic Year : '.GetSnName($SnNo).'</td>
        <td width="50%" align="left">Examination : '.GetExmName($ExmId).'</td>
    </tr>
    <tr>
        <td width="50%" align="left">Faculty : '.$FacultyName.'</td>
        <td width="50%" align="left">Course : '.$CourseName.'</td>
    </tr>
    <tr>
        <td width="50%" align="left">Branch : '.$BranchName.'</td>
        <td width="50%" align="left">Exam : '.$ExamName.'</td>
    </tr>
    <tr>
        <td width="50%" align="left">Subject : '.$SubjectName.'</td>
        <td width="50%" align="left">Subject Details : '.$SingleChildEsNm.'</td>
    </tr>
</table>
<table border="1" width="100%" style="border-collapse:collapse;font-size:12px;margin-top:2px;">
    <tr>
        <td width="50%" align="left">Evaluation Type : Examiner - '.$EvalType.'</td>
        <td width="50%" align="left">Bundle No. : '.$BundleNo.'</td>
    </tr>
</table>
<table border="1" width="100%" style="border-collapse:collapse;font-size:12px;margin-top:2px;">
    <tr>
        <td width="100%" align="left">Center : '.$CapCentName.'</td>
    </tr>
</table>';
?>
<table border="1" width="100%" style="border-collapse:collapse;font-size:12px">
    <tr>
        <th width="10%" align="center">Sr No.</th>
        <th width="50%" align="left">Answersheet BNo.</th>
        <th width="20%" align="center">Marks Obtained</th>
        <th width="20%" align="left">Remark</th>
    </tr>

<?php
//$mpdf->SetHTMLHeader($header);
foreach($ArrAnsExmBarcode as $IndexBarcode => $SingleBarcode)
{
    $RemarkId=$ArrOfRemarkss[$SingleBarcode];
    ?>
    <tr>
        <td align="center"><?php echo ++$Counter; ?></td>
        <td align="left"><?php echo $ArrAnsBNo[$SingleBarcode]; ?></td>
        <td align="center"><?php echo $ArrOfMarksObt[$SingleBarcode]; ?></td>
        <td align="left"><?php echo $ArrOfCdId[$RemarkId]; ?></td>
    </tr>
    <?php
}
?>
</table>
<?php
echo "<br>";
echo "<br>";
echo "<br>";
echo "<br>";
echo "<br>";
echo "<br>";
echo $footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td width="50%" align="left" style="font-size:12px !important; border:0px;">Print Date : '.$TimeStamp.'</td>
        <td width="50%" align="right" style="font-size:12px; border:0px !important; text-align:center;">Signature of Verifier</td>
    </tr>
</table>
';
//$mpdf->SetHTMLFooter($footer);

/* $html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output(); */
?>