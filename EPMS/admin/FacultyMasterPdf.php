<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$StuUniqId=$uniq_id=$_SESSION['uniq_id'];
$RgNo=$_SESSION['RgNo'];
define("COPYRIGHT", "Powered by Talisma, a wholly owned subsidiary of Campus Management.", true);
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);

include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,40,10,10,10);
$mpdf->SetDisplayMode('fullpage');
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>'.$FacTitle.'
            Master</h4></td>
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
        <th style="text-align:center;">Sr.No.</th>
        <!-- <th>Super Faculty Code</th> -->
        <!-- <th style="text-align:left;">Super Faculty Name</th> -->
        <th style="text-align:center;"><?php echo $FacTitle; ?> Code</th>
        <th style='text-align:left'><?php echo $FacTitle; ?> Name</th>
    </tr>
</thead>
<tbody>
<?
        /*if ($sel_sup_fact) 
        {
            $cond="and SFacId='$sel_sup_fact'";
        }else
        {
            $cond="";
        }*/
        $setSql = "SELECT `FcCode`,`SFacCode`,`FcDesc` FROM `Faculty` where EntryStat='1' $cond";  
        $setRec = fexecute($setSql);  
        $count=0;
        while ($rec = farray_fetch($setRec)) 
        {
            extract($rec);
            $SFac=get_val("select SFacName from CtSuperFaculty where SFacCode='$SFacCode' limit 1","SFacName");
?>
            <tr>
                <td style="text-align:center;"><?echo ++$count;?></td>
                <!-- <td style="text-align:center;"><?//echo $SFacCode;?></td>
                <td><?//echo $SFac;?></td> -->
                <td style="text-align:center;"><?echo $FcCode;?></td>
                <td><?echo $FcDesc;?></td>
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