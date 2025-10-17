<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$date=date("d-m-y h:i:s A");
extract($_POST);
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',10,10,45,10,6,6);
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
if(NAAC_CAPTION=='True')
{
   $NaacDesc= NaacCaption($sel_session); 
}
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
    <td align="center" colspan="2"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><h5>'.$NaacDesc.'</h5><h4>M.S.S. Report</h4></td>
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
<body>
<?
$SubjectSql = "select EsId,EsCode,EsName from ExamSub where EsStrId='$sel_branch' and EsEmId='$EmId' and EsParent='0' and EsThPr='S' and EntryStat='1' order by EsId ASC";
$SubjectRes=fexecute($SubjectSql);
$ChildSubCount = 0;
while($SubjectRow=farray_fetch($SubjectRes))
{
    $Subject = $SubjectRow['EsId'];
    $SubjectCode = $SubjectRow['EsCode'];
    $SubjectName = $SubjectRow['EsName'];

    $ChildSubjectSql = "select ChildEsId from CtExmTimeMaster where ExmId='$ExmId' and EmId='$EmId' and SnNo='$sel_session' and EsId='$Subject' order by EsId ASC";
    $ChildSubjectRes = fexecute($ChildSubjectSql);
    while($ChildSubjectRow=farray_fetch($ChildSubjectRes))
    {
        $ChildSubCount++;
        $ChildSubject = $ChildSubjectRow['ChildEsId'];
        $ArrChildSub = array_filter(explode("|", $ChildSubject));
        count($ArrChildSub);
        $ChildSubId = $ArrChildSub[4];
        $ChildSubjectName = get_val("select EsName from ExamSub where EsId='$ChildSubId'  and EntryStat='1' limit 1","EsName");
    ?>
        <table border="1" width="100%" style="border-collapse: collapse;">
        <thead>
            <tr>
                <th colspan="3" align="left" style="border:0px!important;padding: 4px;">
                    <font>Subject : <?echo $SubjectCode;?> - <?echo $SubjectName;?> <?if($ChildSubjectName!=""){echo "(".$ChildSubjectName.")";}?>
                </th>
            </tr>
            <tr>
                <?
                    $SqlCtExmTimeMaster="select ExmDate,ExmFrmTime,ExmToTime from CtExmTimeMaster where ExmId='$ExmId' and EmId='$EmId' and SnNo='$sel_session' and EsId='$Subject' and ChildEsId='$ChildSubject' order by EsId ASC ";
                    $ResCtExmTimeMaster=fexecute($SqlCtExmTimeMaster);
                    while($DateTimeData=farray_fetch($ResCtExmTimeMaster))
                    {
                        extract($DateTimeData);
                        ///echo "Date :".$ExmDate."<p style='float:right;'> Time : ".$ExmFrmTime."-".$ExmToTime."</p>";
                        ?>
                        <th style="border:0px!important;text-align: left;">Date : <?echo $ExmDate;?></th>
                        <th colspan="2" style="border:0px!important;text-align: center;">Time : <?echo $ExmFrmTime."-".$ExmToTime;?></th>
                        <?
                    }
                ?>
            </tr>
            <tr>
                <th rowspan="2" style="text-align:left;vertical-align: middle;" width="70%">Name of Venue</th> 
                <th colspan="2" style="text-align:center;padding: 4px;">No. of Total Candidates</th>
            </tr>
            <tr>
                <th style="text-align: center;padding: 4px;">Exempted</th>
                <th style="text-align: center;padding: 4px;">To Appear</th>
            </tr>
        </thead>
        <tbody>
        <?
            $CenterSql ="SELECT distinct(EfCent) as EfCent FROM `ExamForms` WHERE `SnNo` ='$sel_session' and `ExmId` ='$ExmId' and `EfStrId`='$sel_branch'and `EfEmId`='$EmId' and `EfAprEsId` LIKE "."'%|".$Subject."|%' and `EfCent`!='0'";
            $CenterRes=fexecute($CenterSql);
            $Count=0;
            while($CenterRow=farray_fetch($CenterRes))
            {
                $Count++;
                $CenterId = $CenterRow['EfCent'];
                $CenterName = get_val("SELECT CgName FROM `Colleges` where CgId='$CenterId' limit 1","CgName");

                $TotalStudentSql ="SELECT count(EfRgId) as cnt FROM `ExamForms` WHERE `SnNo` ='$sel_session' and `ExmId` ='$ExmId' and `EfStrId`='$sel_branch'and `EfEmId`='$EmId' and `EfCent`='$CenterId'";
                $TotalStudentCount = get_val($TotalStudentSql,"cnt");

                $StudentSql ="SELECT count(EfRgId) as cnt FROM `ExamForms` WHERE `SnNo` ='$sel_session' and `ExmId` ='$ExmId' and `EfStrId`='$sel_branch'and `EfEmId`='$EmId' and `EfAprEsId` LIKE '%|".$Subject."|%' and `EfCent`='$CenterId'";
                $StudentCount = get_val($StudentSql,"cnt");

                $ExStudentCount = $TotalStudentCount-$StudentCount;
        ?>
                <tr>
                    <td align="left" width="70%"><?echo $CenterId."-".$CenterName;?></td>
                    <td align="center"><?echo $ExStudentCount;?></td>
                    <td align="center"><?echo $StudentCount;?></td>
                </tr>
        <?
            }
            if($Count==0)
            {
        ?>
                <tr>
                    <td style="text-align:center;color:red; vertical-align:middle;" colspan="3">No Records Found...!</td>
                </tr>
        <?
            }
        ?>
        </tbody>      
        </table>
    <br>
    <?
    }
}
?>
</body>
</html>
<?
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output(); 
exit;
?>