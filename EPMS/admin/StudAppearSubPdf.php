<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',8,8,65,10,10,10);
$mpdf->SetDisplayMode('fullpage');
$SnName=GetSnName($sel_session);
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
$ExmName=GetExmName($ExmId);
$EmName=GetEmName($EmId); 
$CoName=GetMasterName("Courses",$sel_course);
$BrName=GetMasterName("branch",$sel_branch);
$ShId=GetShId($sel_session,$ExmId,$EmId);
if($_SESSION['CgId']==""){
    $CgId=$sel_college;
}
$CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");

$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center" colspan="3"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>'.$CgName.'</h4><br><h4>COLLEGEWISE STUDENT NAME LIST</h4></td>
        </tr>
    </tbody>
</table>
<br>
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Academic Year : </b>'.$SnName.'</td>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Name Of Examination : </b>'.$ExmName.'</td>
        </tr>
        <tr>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Course Name : </b>'.$CoName.'</td>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Branch - Pattern Name : </b>'.$BrName.'</td>
        </tr>
        <tr>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Exam Name : </b>'.$EmName.'</td>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Print Date : </b>'.$TimeStamp.'</td>
        </tr>
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td width="13.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);
?>
<html>
<head>
<style type="text/css">
    table thead tr {
        background-color:#d8d6d4;
    }
    table thead td {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:10px;
        padding:2px !important;
        padding-left:05px !important;
    }
</style>
</head>
<body>
    <table border="1" width="100%" style="border-collapse: collapse;">
       <thead repeat_header="1">
            <tr>
                <td width="5%" style="padding-top:10px;padding-bottom:10px;"><b>No.</b></td>
                <td width="10%" style="padding-top:10px;padding-bottom:10px;"><b>PR No.</b></td>
                <td width="14%" style="padding-top:10px;padding-bottom:10px;"><b>Seat No.</b></td>
                <td width="34%" style="padding-top:10px;padding-bottom:10px;"><b>Candidate Name</b></td>
                <td width="30%" style="padding-top:10px;padding-bottom:10px;"><b>Appearing Subject</b></td>
            </tr>
        </thead>
        <tbody>
        <?
        if (PARAM_CONFIG_MODE=='MGM') 
        {
            $pamentCond="and EfPayStat in ('S','E')";
        }else{$pamentCond="and EfPayStat='E'";}
        $SqlStudentlist="select EfRgId as RgNo, EfAprEsId as Extra1, EfRollNo from ExamForms where ExmId='$ExmId' and EfCgId='$CgId' and EfEmId='$EmId' and EfRollNo!='' $pamentCond order by EfRollNo";
        $ResStudentlist=fexecute($SqlStudentlist);
        $Count=0;
        while($DataStudentlist=farray_fetch($ResStudentlist))
        {
            unset($sub_name);
            extract($DataStudentlist);
            unset($EsNameArr);
            unset($SubjectArr);
            $EsNamesPipe='';
            $SubjectArr=array_filter(explode('|',$Extra1));
            foreach($SubjectArr as $EsId)
            {
                $EsNameArr[]=get_val("select EsName from ExamSub where EsId='$EsId' limit 1","EsName");
            }
            $EsNamesPipe=implode(" <font color='red'><b>|</b></font> ",$EsNameArr);
            
            $Queryicrregnforms="select FullName,Name,Father,CfLastName,Mother, CfIsProv from icrregnforms where RgNo='$RgNo' limit 1";
            $ResQueryicrregnforms=fexecute($Queryicrregnforms);
            $DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
            
            $FullName=$DataQueryicrregnforms['FullName'];
            $CfIsProv=$DataQueryicrregnforms['CfIsProv'];
            $Name=$DataQueryicrregnforms['Name'];
            $Father=$DataQueryicrregnforms['Father'];
            $CfLastName=$DataQueryicrregnforms['CfLastName'];
            $Mother=$DataQueryicrregnforms['Mother'];
            $PROV_PRN_IDENTIFIER='';
            
            if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
            {
                $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
            }
            if(PARAM_CONFIG_MODE=='MUHS')
            {
                $CandidateName=$FullName; 
            }
            else{
                $CandidateName=$CfLastName." ".$Name." ".$Father; 
            }
        ?>
        <tr>
            <td style="text-align:center"><?echo ++$Count;?></td>
            <td><? echo $PROV_PRN_IDENTIFIER.$RgNo; ?></td>
            <td><? echo $EfRollNo; ?></td>
            <td><? echo $CandidateName; ?></td>
            <td><? echo $EsNamesPipe; ?></td>
        </tr>

        <? } 
        ?>
        </tbody>
    </table>
</body>
</html>
<?

$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML(utf8_encode($html)); // HTML contains invalid UTF-8 character(s) - this error we added this line
$mpdf->Output();
?>