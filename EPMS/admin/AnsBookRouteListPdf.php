<?
ob_start();
session_start();
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,45,15,5,6);
$mpdf->SetDisplayMode('fullpage');

require_once("../shared/shared_files.php");
extract($_POST);

$RecentSnNo=get_val("select max(SnNo) as MaxSnNo from CtAssign_student_th where EntryStat='1' and SnNo<='$sel_session' limit 1","MaxSnNo");
$RecentExmId=get_val("select max(ExmId) as MaxExmId from CtAssign_student_th where EntryStat='1' and SnNo<='$RecentSnNo' and ExmId<='$ExmId' limit 1","MaxExmId");
$SessionName=get_val("SELECT concat(SnYear,' - ',SnName) as SnName FROM `Sessions` where SnNo='$sel_session' limit 1","SnName");
$ExmFullName=get_val("select ExmFullName from CtDefExam where SnNo='1' and ExmStat='1' and ExmId='$ExmId' limit 1","ExmFullName");

$header=file_get_contents("../shared/pdf_header.php");

$header=$header.'<table width="100%"  style="border:1px !important;" cellpadding=3 cellspacing=3>
        <tr>
            <td style="text-align:center;font-weight:bold;font-size:14px !important;" colspan="2"> Route List (Answer Books) </td>
        </tr>
        <tr>
            <td style=" border:1px !important;font-weight:bold"> Academic Year: '.$SessionName.'</td>
            <td style=" border:1px !important;text-align:right;font-weight:bold">Name Of Examination:'.$ExmFullName.'</td>
        </tr>
    </table>';


$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLHeader($header);
date_default_timezone_set("Asia/Kolkata"); 
    $date=date("d-m-y h:i:s A");
    $footer = '<table width="100%"  style="border:0px !important;">
        <tr>
            <td width="33%" style="border:0px !important;"></td>
            <td width="33%" style="text-align: center; border:0px !important;">Page {PAGENO}/{nbpg}</td>
            <td width="33%" style="text-align: right; border:0px !important;">Print Date:'.$date.'</td>
        </tr>
    </table>';
    $mpdf->SetHTMLFooter($footer);
?>
<html>
<head>
<style>
    table >tr >td
    {
        border:1px solid!important;
        width: 100%
    }
    table thead tr {
        background-color:#d8d6d4;
    }
    table thead th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }
</style>
</head>
<body>

<div class="container-fluid">
<div class="panel-body" >
<div class="row">
   <? include 'AnsBookRouteListTbl.php';?>
</div>
</div>
</div>
</body>
</html>
<?php 
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output(); 
exit;
?>