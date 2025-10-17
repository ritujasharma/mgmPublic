<style type="text/css">
    table thead tr {
     
    }
   
   
    .body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
    .body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<?
ob_start();
session_start();
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,65,15,5,6);
$mpdf->SetDisplayMode('fullpage'); 

require_once("../shared/shared_files.php");
extract($_POST);

$SessionName=get_val("SELECT concat(SnYear,' - ',SnName) as SnName FROM `Sessions` where SnNo='$sel_session' limit 1","SnName");
$ExmFullName=get_val("select ExmFullName from CtDefExam where SnNo='1' and ExmStat='1' and ExmId='$ExmId' limit 1","ExmFullName"); 
$CourseName=get_val("select CoName from Courses where CfCoId='$sel_course' limit 1","CoName");
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty' limit 1","FcDesc");
$college_name=get_val("select CgName from Colleges where CgId='$sel_center' limit 1","CgName");
$branch_name=get_val("select branch_name from branch where CfBrId='$sel_branch' limit 1","branch_name");
$header=file_get_contents("../shared/pdf_header.php");

$header=$header.'<table width="100%"  style="border:1px !important;" cellpadding=3 cellspacing=3>
        <tr>
            <td style="text-align:center;font-weight:bold;font-size:14px !important;" colspan="2"> College-Exam Wise Student Name List </td>
        </tr>
        <tr>
            <td style=" border:1px !important;font-weight:bold"> Academic Year: '.$SessionName.'</td>
            <td style=" border:1px !important;font-weight:bold">Name Of Examination:'.$ExmFullName.'</td>
        </tr>
        <tr>
                <td style=" border:1px !important;font-weight:bold" > Faculty: '.$faculty_name.'</td>
                <td style=" border:1px !important;font-weight:bold;" > Course: '.$CourseName.'</td>
        </tr>
        <tr><td style=" border:1px !important;font-weight:bold" colspan="2"> Center Name: '.$college_name.'</td></tr>
    </table>  <hr>';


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
  
   <? include 'ClgExmWiseStuNameListTbl.php';?>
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
