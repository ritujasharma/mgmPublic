<?
ini_set('max_execution_time', 99999990);
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',3,3,31,5,5,5);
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
$SubjectName="";
if($sel_subject!="")
{
    $EsName=get_val("select EsName from ExamSub where EsId='$sel_subject' limit 1","EsName");
    $SubjectName=$EsName;
    if($SelPart!="")
    {
        $EsThPr=get_val("select EsThPr from ExamSub where EsId='$SelPart' limit 1","EsThPr");
        $EsName=get_val("select CdDesc from codes where CdType='part' and CdCode='$EsThPr' limit 1","CdDesc");
        $SubjectName=$SubjectName." | ".$EsName;
        if($SelHead!="")
        {
            $EsThPr=get_val("select EsThPr from ExamSub where EsId='$SelHead' limit 1","EsThPr");
            $EsName=get_val("select CdDesc from codes where CdType='EHIH' and CdCode='$EsThPr' limit 1","CdDesc");
            $SubjectName=$SubjectName." | ".$EsName;
            if($SelPaper!="")
            {
                $EsName=get_val("select EsName from ExamSub where EsId='$SelPaper' limit 1","EsName");
                $SubjectName=$SubjectName." | ".$EsName;
                if($SelSection!="")
                {
                    $EsName=get_val("select EsName from ExamSub where EsId='$SelSection' limit 1","EsName");
                    $SubjectName=$SubjectName." | ".$EsName;
                    if($SelSubSection!="")
                    {
                        $EsName=get_val("select EsName from ExamSub where EsId='$SelSubSection' limit 1","EsName");
                        $SubjectName=$SubjectName." | ".$EsName;
                    }
                }
            }
        }
    }
}

$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <!-- <td><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td> -->
            <td colspan="2" width="100%"><h3>' . UNIVERSITY_NAME_HALLTICKET . ' ( ' . $CgName . ' )</h3></td>
        </tr>
        <!--<tr>
            <td width="20%" style="padding-top:10px;padding-bottom:10px;"><b>Academic Year</b></td>
            <td width="30%" style="padding-top:10px;padding-bottom:10px;"><b>Name Of Examination</b></td>
            <td width="40%" style="padding-top:10px;padding-bottom:10px;"><b>Course</b></td>
            <td width="10%" style="padding-top:10px;padding-bottom:10px;"><b>Branch</b></td>
        </tr>-->
        <tr>
            <td colspan="2" width="100%" style="padding-top:10px;padding-bottom:10px;">'.$SnName.' | '.$ExmName.' | '.$CoName.' | '.$BrName.'</td>
            <!--<td width="30%" style="padding-top:10px;padding-bottom:10px;">'.$ExmName.'</td>
            <td width="40%" style="padding-top:10px;padding-bottom:10px;">'.$CoName.'</td>
            <td width="10%" style="padding-top:10px;padding-bottom:10px;">'.$BrName.'</td>-->
        </tr>
        <tr>
            <td width="50%" style="padding-top:10px;padding-bottom:10px;"><b>Exam Name : </b>'.$EmName.'</td>
            <td width="50%" style="padding-top:10px;padding-bottom:10px;"><b>Print Date : </b>'.$TimeStamp.'</td>
        </tr>
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);
?>
<html>
<head>
<style type="text/css">
    table thead tr {
        background-color:#d8d6d4;
    }
    table thead th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:10px;
        padding:2px !important;
        padding-left:05px !important;
    }

    h1 {
        font-size:40px;
    }
</style>
</head>
<body>
<?
$SqlWrkFlwElg="select a.RgNo, b.EfRollNo from CtStuWrkFlwElgMaster as a inner join ExamForms as b on a.RgNo=b.EfRgId where a.ElgStat=1 and a.WrkFlwId='5' and a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EmId='$EmId' and a.CgId='$CgId' order by b.EfRollNo";
$ResWrkFlwElg=fexecute($SqlWrkFlwElg);
?>
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr style="margin-top:10;margin-bottom:10;">
        <?
        $Count=0;
        $ArrRollNo=array("AK19");
        while($DataWrkFlwElg=farray_fetch($ResWrkFlwElg))
        {
            extract($DataWrkFlwElg);
            $EfRollNo=get_val("select EfRollNo from ExamForms where EfRgId='$RgNo' limit 1","EfRollNo");
        
            if(!in_array($EfRollNo, $ArrRollNo) and $ColOne=="")
            {
        ?>
                <td style="text-align:center" height="109" width="210"><h1><?echo $EfRollNo;?></h1></td>
        <?
                array_push($ArrRollNo,$EfRollNo);
                $ColOne=$EfRollNo;
            }
            if(!in_array($EfRollNo, $ArrRollNo) and $ColTwo=="")
            {
        ?>
                <td style="text-align:center" height="109" width="210"><h1><?echo $EfRollNo;?></h1></td>
        <?
                array_push($ArrRollNo,$EfRollNo);
                $ColTwo=$EfRollNo;
            }
            if(!in_array($EfRollNo, $ArrRollNo) and $ColThree=="")
            {
        ?>
                <td style="text-align:center" height="109" width="210"><h1><?echo $EfRollNo;?></h1></td>
                
        <?  
                array_push($ArrRollNo,$EfRollNo);
                $ColThree=$EfRollNo;
            }
            $Count++;
            $Flag=$Count%3;
            if($Flag==0)
            {
                $ColOne="";
                $ColTwo="";
                $ColThree="";
        ?>
                </tr>
                <tr style="margin-top:10;margin-bottom:10;">
        <?
            }
        }
        ?>
    </tbody>
</table>
</body>
</html>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>