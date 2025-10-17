<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$StuUniqId=$uniq_id=$_SESSION['uniq_id'];
$RgNo=$_SESSION['RgNo'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
define("COPYRIGHT", "Powered by Talisma, a wholly owner subsidiary of Campus Management.", true);
extract($_POST);
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,40,10,10,5);
$mpdf->SetDisplayMode('fullpage');
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>Exam Master</h4></td>
        </tr>
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer = '<table width="100%" style="border:0px !important;margin-top:15%;">
<tr>
    <td  align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$TimeStamp.'</td>
    <td  align="center" style="font-size:11px !important; border:0px !important;">'.COPYRIGHT.'</td>
    <td  style="font-size:11px !important; border:0px !important;">Page {PAGENO} of {nb}</td>
</tr>
</table>';
$mpdf->SetHTMLFooter($footer);
?>
<html>
    <head>
    <style type="text/css">
    table thead tr {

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
    <table width="100%" style="margin-top:10px; margin-bottom:10px;border-collapse: collapse;" border="1" >
    <thead>
        <tr>
            <th>Sr. No.</th>
            <th>Super Faculty Code</th>
            <th align="left">Super Faculty Name</th>
            <th><?php echo $FacTitle; ?> Code</th>
            <th align="left"><?php echo $FacTitle; ?> Name</th>
            <th><?php echo $CourseCaption; ?> Code</th>
            <th align="left"><?php echo $CourseCaption; ?> Name</th>
            <th align="center">Branch Code</th>
            <th align="center">Branch Name</th>
            <th align="center">Exam Code</th>
            <th style='text-align:left'>Exam Name</th>
        </tr>
    </thead>
    <tbody>
        <?
            $Condition="";
            if($sel_faculty!='' and $sel_course!='' and $sel_branch!='')
            {
                $Condition=$Condition . " and CfCoId='$sel_course' and CfBrId='$sel_branch'"; 
            }
            else
            {
                $Condition="";
            }
            $SqlExams="select * from Exams where EntryStat='1' $Condition order by EmSrNo"; 
            $ResExams=fexecute($SqlExams);
            $count=0;
            while($DataExams=farray_fetch($ResExams))
            {
                extract($DataExams);
                $facCode=get_val("SELECT CoFcCode FROM Courses where CfCoId='$CfCoId'","CoFcCode");
                $facName=get_val("SELECT FcDesc FROM Faculty where FcCode='$facCode'","FcDesc");
                $SfacCode=get_val("SELECT SFacCode FROM Faculty where FcCode='$facCode'","SFacCode");
                $SfacName=get_val("SELECT SFacName FROM CtSuperFaculty where SFacCode='$SfacCode'","SFacName");
                $branchCode=get_val("SELECT branch_code FROM branch where CfBrId='$CfBrId'","branch_code");
                $branchName=get_val("SELECT branch_name FROM branch where CfBrId='$CfBrId'","branch_name");
                $CoName=get_val("SELECT CoName FROM Courses where CoCode='$EmCoCode'","CoName");
                ?>
                <tr>
                    <td align="center"><?echo ++$count ;?></td>
                    <td align="center"><?echo $SfacCode;?></td>
                    <td align="left"><?echo $SfacName;?></td>
                    <td align="center"><?echo $facCode;?></td>
                    <td align="left"><?echo $facName;?></td>
                    <td align="center"><?echo $EmCoCode;?></td>
                    <td align="left"><?echo $CoName;?></td>
                    <td align="center"><?echo $branchCode;?></td>
                    <td align="center"><?echo $branchName;?></td>
                    <td align="center"><?echo $EmCode;?></td>
                    <td align="left"><?echo $EmName;?></td>
                </tr>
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