<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$date=date("d-m-y h:i:s A");
extract($_POST);
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',15,15,50,30,6,6);
$mpdf->SetDisplayMode('fullpage');
$SnName=GetSnName($sel_session);
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
$ExmName=GetExmName($ExmId);
$EmName=GetEmName($EmId);
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
$CoName=GetMasterName("Courses",$sel_course);
$BrName=GetMasterName("branch",$sel_branch);

$footer = '<table width="100%" style="border:0px !important;margin-top:15%;">
<tr>
<td width="90%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$TimeStamp.'</td>
<td  style="font-size:11px !important; border:0px !important;">Page {PAGENO} of {nb}</td>

</tr>
</table>';
//$header=file_get_contents("../shared/pdf_header.php");

$header='
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td align="center" width="25%"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
    <td align="center" colspan="2"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>Student FeedBack Report</h4></td>
</tr>
<tr>
    <td><b>Academic Year: </b>'.$SnName.'</td>
    <td><b>Course: </b>'.$CoName.'</td>
    <td><b>Branch: </b>'.$BrName.'</td>
</tr>
<tr>
    <td colspan="2"><b>Name Of Examination: </b>'.$ExmName.'</td>
    <td><b>Exam : </b>'.$EmName.'</td>
</tr>
</tbody>
</table>
';
$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLFooter($footer);
?>
<html>
<head>
<style type="text/css">
    table thead tr th {
        font-size:10px;
        padding:10px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:10px;
        padding:10px !important;
        padding-left:05px !important;
    }
</style>
</head>
<?
$FeedbackLable="select * from codes where CdType='FEEDBCK' order by CdSeq";
$ResFeedbackLable=fexecute($FeedbackLable);
unset($ArrCdId); unset($ArrCdDesc);
while($GetFeedBackLable=farray_fetch($ResFeedbackLable))
{
    extract($GetFeedBackLable);
    $ArrCdId[]=$CdId;
    $ArrCdDesc[]=$CdDesc;
}
?>
<body>
    <table id="abc" class="table table-hover" border="1" cellspacing="0" style="width:100%!important;border-collapse: collapse;">
    <thead>
        <tr>
            <th  style="text-align: center">Sr No</th>
            <th>Particulars</th>
        <?
            foreach($ArrCdId as $Key=>$SingleVal)
            {
                $FLable=$ArrCdDesc[$Key];
        ?>
                <th style="text-align: center"><?echo $FLable;?></th>
        <?
            }
        ?>
        </tr>
    </thead>
    <tbody>
        <?
            $CdSpFlag = get_val("select CdCode from codes where CdType='GR_HTYPE' and CdId='$Gri_HType' limit 1","CdCode");
            ///$UId = get_val("select AutoId from codes where CdType='GR_SHTYPE' and CdSpFlag='$CdSpFlag' and CdId='$Gri_SHType' limit 1","AutoId");

            $AssFeedbackHeads="select * from CtAssignFeedbackHeads where FHeadTyp='$Gri_HType' and FSubHTyp='$Gri_SHType' order by AssFhId";
            $ResAssFeedbackHeads=fexecute($AssFeedbackHeads);
            $Count=0;
            while($GetAssFeedbackHeads=farray_fetch($ResAssFeedbackHeads))
            {
                ++$Count;
                extract($GetAssFeedbackHeads);
                $Particulars = get_val("select Particulars from CtFeedbackHeads where FhId='$FhId' and ParticularsStat='1' and EntryStat='E' limit 1","Particulars");
                ///$ArrFhId[]=$FhId;///$ArrParticulars[]=$Particulars;
        ?>
            <tr>
                <td style="text-align: center;vertical-align: middle;"><? echo $Count; ?></td>
                <td style="text-align: left;vertical-align: middle;"><? echo $Particulars; ?></td>
                <td style="text-align: center;vertical-align: middle;">
                    <?
                    $StatisSql = "SELECT count(*) as cnt FROM `CtFeedbackMasterChild` where `FmId`IN (SELECT FmId FROM `CtFeedbackMaster` WHERE `FeedHeadTyp`='$Gri_HType' and `FeedSubHTyp`='$Gri_SHType') and FhId='$FhId' and FbPoint='1' and FbStat='1'";
                    echo $StatisCnt = get_val($StatisSql,"cnt");
                    ?>
                </td>
                <td style="text-align: center;vertical-align: middle;">
                    <?
                    $UnStatisSql = "SELECT count(*) as cnt FROM `CtFeedbackMasterChild` where `FmId`IN (SELECT FmId FROM `CtFeedbackMaster` WHERE `FeedHeadTyp`='$Gri_HType' and `FeedSubHTyp`='$Gri_SHType') and FhId='$FhId' and FbPoint='2' and FbStat='1'";
                    echo $UnStatisCnt = get_val($UnStatisSql,"cnt");
                    ?>
                </td>
            </tr>
        <?
            }
            if ($Count==0) 
            {
                ?>
                <tr>
                    <td style="text-align:center;color:red" colspan="4">No Records Found...!</td>
                </tr>
                <script>$("#Entpdf").prop("disabled", true);</script>
                <?
            }
        ?>
    </tbody>
    </table>
</body>
</html>
<?
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output(); 
exit;
?>