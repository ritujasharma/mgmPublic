<?php
require_once("../shared/shared_files.php");
require_once('../MPDF/mpdf.php');
$login_id=$_SESSION['login_id'];
$CgId=$_SESSION['CgId'];

extract($_POST);
$mpdf=new mPDF('win-1252','A4','','',3,3,31,5,5,5);
$mpdf->SetDisplayMode('fullpage');
$mpdf->useSubstitutions = false; 
$mpdf->simpleTables = true;

$SnName=GetSnName($sel_session);
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
$ExmName=GetExmName($ExmId);
$EmName=GetEmName($EmId);
$CoName=GetMasterName("Courses",$sel_course);
$BrName=GetMasterName("branch",$sel_branch);

$ArrOfChildEsId=array_filter(explode("|",$AnsChildEsId));
$SubjectId=$ArrOfChildEsId[1];

$SubjectName=GetMasterName('ExamSub',$SubjectId)."|".implode("|",GetHeaderName($AnsChildEsId,'','1'));

if($_SESSION['CgId']=="")
{
    $CgId=$sel_college;
}

$CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
?>
<html>
    <head>
    </head>
    <body>
        <?php
        $header='
        <table border="1" style="border-collapse: collapse;font-size:10px;" width="100%">
            <tr>
                <td>'.UNIVERSITY_NAME_HALLTICKET.'</td>
                <td>'.$CgName.'</td>
            </tr>
            <tr>
                <td>Academic Year : '.$SnName.'</td>
                <td>Examination : '.$ExmName.'</td>
            </tr>
            <tr>
                <td>Course : '.$CoName.'</td>
                <td>Branch : '.$BrName.'</td>
            </tr>
            <tr>
                <td>Exam : '.$EmName.'</td>
                <td>Subject : '.$SubjectName.'</td>
            </tr>
        </table>
        <table border="1" style="border-collapse: collapse;font-size:15px;" width="100%">
            <tr>
                <td>Supervisor Signature : </td>
            </tr>
        </table>
        ';
        $mpdf->SetHTMLHeader($header);
        ?>
        <table border="1" width="100%" style="border-collapse: collapse; font-size:10px;">
            <tbody>
            <?php
            foreach($HidFormNo as $BarcodeIndex => $SingleFormNo)
            {
                $AnsBarcode=$HidBarId[$BarcodeIndex];
                $Source="https://barcode.pariksha.live/v1/".$AnsBarcode.".png";

                $SingleRgNo=$HidEfRgId[$BarcodeIndex];
                $ProfPic="../uploads/".$SingleRgNo."/".$HidProfImg[$BarcodeIndex];
                ?>
                <tr style="margin-top:10;margin-bottom:10;">
                    <td width="10%" height="111px;"><img src="<? echo $ProfPic; ?>" height="109" width="100"></td>
                    <td width="20%"><?php echo "Name : ".$HidStuName[$BarcodeIndex]; ?><br>
                        <?php echo "PR No. : ".$SingleRgNo;?><br>
                        <?php echo "Seat No. : ".$HidRollNo[$BarcodeIndex];?><br><br>
                        <?php echo "Signature : ";?><br>
                    </td>
                    <td style="text-align:center" width="35%"><img src="<?php echo $Source; ?>" height="60" width="210"></td>
                    <td style="text-align:center" width="35%"><img src="<?php echo $Source; ?>" height="60" width="210"></td>
                </tr>
                <?php
            }
            ?>
            </tbody>
        </table>
    </body>
</html>
<?php
$ArrOfPdfSubjectName=explode(" ",$SubjectName);
$FinalPdfName=implode("_",$ArrOfPdfSubjectName);
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output($FinalPdfName.'_Page_'.$page_href.'.pdf','D');
?>