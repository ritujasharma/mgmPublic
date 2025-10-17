<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
//$mpdf=new mPDF('win-1252','A4','','',15,15,55,10,10,10);
$mpdf=new mPDF('win-1252','A4','','',8,8,30,60,5,5);
$mpdf->SetDisplayMode('fullpage');
$mpdf->setFooter("||Print Date: $TimeStamp");


$SnName=GetSnName($sel_session);
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
$ExmName=GetExmName($ExmId);
$EmName=GetEmName($EmId);
$CoName=GetMasterName("Courses",$sel_course);
$BrName=GetMasterName("branch",$sel_branch);
$ShId=GetShId($sel_session,$ExmId,$EmId);
$sel_subject=$_REQUEST['sel_pracsubject'];
if($_SESSION['CgId']==""){
    $CgId=$sel_college;
}
$CgName=get_val("select CgName from Colleges where CgId='$sel_center' limit 1","CgName");
$sub_name=get_val("select EsName from ExamSub where EsId='$sel_subject' limit 1","EsName");

$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center" colspan="3"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>'.$CgName.'</h4><br><h4>Subject Wise Practical Schedule Of '.$EmName.' '. $SnName.' </h4></td>
        </tr>
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td width="33.33%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$TimeStamp.'</td>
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
                <td width="8%" style="padding-top:10px;padding-bottom:10px;"><b>Sr No.</b></td>
                <td width="16%" style="padding-top:10px;padding-bottom:10px;"><b>Subject Name</b></td>
                <td width="12%" style="padding-top:10px;padding-bottom:10px;"><b>Batch</b></td>
                <td width="24%" style="padding-top:10px;padding-bottom:10px;"><b>Date</b></td>
                <td width="40%" style="padding-top:10px;padding-bottom:10px;"><b>Seat Number</b></td>
            </tr>
        </thead>
        <tbody>
        <?
        $sql1="select * from ". TABLE_BATCH_MASTER ." where SnNo='$m_sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and CoId='$m_sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and Centre_id='$sel_center' and From_date!='0000-00-00' and EntryStat='1'";
           $res1=fexecute($sql1);unset($Batch_name);unset($From_date);
            while($row=farray_fetch($res1))
            {
                //extract($row);
                //$Batch_size[]=$row['Batch_name'];
                $Batch_name[]=$row['Batch_name'];
                $From_date[]=$row['From_date'];
            }
           
        $Count=1;
        foreach ($Batch_name as $key => $value) 
        {
           
        	$SqlStudentlist="select Studid,Batch from ". TABLE_ASSIGN_BATCH ." where SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$m_sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and CentreId='$sel_center' and Batch='$value'";

            $ResStudentlist=fexecute($SqlStudentlist);
            
            unset($seat_no);
            while($DataStudentlist=farray_fetch($ResStudentlist))
            {
                extract($DataStudentlist);
                $seat_no[]=get_val("select EfRollNo from ExamForms where EfRgId='$Studid' and EfEmId='$EmId' and EfRollNo!='' and EfPayStat='E' ","EfRollNo"); // removed for cross center 07-10-24 yb - and EfCgId='$sel_center' 
            }   $seat_nos=implode(' , ',$seat_no);
            
            ?>
        <tr>
            <td style="padding-top:10px;padding-bottom:10px;text-align:center;vertical-align: top;">
                <?echo $Count++;?></td>
            <td style="padding-top:10px;padding-bottom:10px;vertical-align: top;"><? echo $sub_name; ?></td>
            <td style="padding-top:10px;padding-bottom:10px;vertical-align: top;">
                <? echo $value; ?>  
            </td>
            <td style="padding-top:10px;padding-bottom:10px;vertical-align: top;">
                <? echo date("d/m/Y", strtotime($From_date[$key])); ?></td>
            <td style="padding-top:10px;padding-bottom:10px;"><? echo $seat_nos; ?></td>
        </tr>

        <?  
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