<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$StuUniqId=$uniq_id=$_SESSION['uniq_id'];
$RgNo=$_SESSION['RgNo'];
define("COPYRIGHT", "Powered by Talisma, a wholly owner subsidiary of Campus Management.", true);
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,40,10,10,5);
$mpdf->SetDisplayMode('fullpage');
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>Branch Master</h4></td>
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
            <th>Sr.No.</th>
            <th><?php echo $FacTitle; ?> Code</th>
            <th style='text-align:left'><?php echo $FacTitle; ?> Name</th>
            <th><?php echo $CourseCaption; ?> Code</th>
            <th style='text-align:left'><?php echo $CourseCaption; ?> Name</th>
            <th>Branch Code</th>
            <th>Branch Name</th>
        </tr>
    </thead>
    <tbody>
<?
        $Condition="";
        if($sel_course!="")
        {
            $Condition=$Condition . " and CfCoId='$sel_course'"; 
        }
        else
        {
            $Condition="";
        }
       $SqlBranch="select * from branch where EntryStat='1'  $Condition"; 
       $ResBranch=fexecute($SqlBranch);
       $count=0;
       while($DataBranch=farray_fetch($ResBranch))
       {
            extract($DataBranch);
            $SfacCode=get_val("SELECT CoFcCode FROM Courses where CoCode='$course_code'","CoFcCode");
            $FacName=get_val("SELECT FcDesc FROM Faculty where FcCode='$SfacCode'","FcDesc");
            $CoName=get_val("SELECT CoName FROM Courses where CoCode='$course_code'","CoName");
           ?>
           <tr>
                <td style="text-align:center;"><?echo ++$count;?></td>
                <td style="text-align:center;"><?echo $SfacCode;?></td>
                <td style="text-align:left;"><?echo $FacName;?></td>
                <td style="text-align:center;"><?echo $course_code;?></td>
                <td><?echo $CoName;?></td>
                <td style="text-align:center;"><?echo $branch_code;?></td>
                <td style="text-align:center;"><?echo $branch_name;?></td>
           </tr>
           <?
       }
       if($count==0)
        {
?>
            <tr>
                <td style="text-align:center;color:red" colspan="7">No Records Found...!</td>
            </tr>
<?
        }
?>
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