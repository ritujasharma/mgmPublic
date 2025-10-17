<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',15,15,50,25,15,10);
$mpdf->SetDisplayMode('fullpage');
$SnName=GetSnName($sel_session);
$mode="pdf";
$StateNAme=get_val("select StateName from CtState where StateId='$sel_state' and StateStat='1'","StateName");
$DistrictName=get_val("select DsName from Districts where CfDsId='$sel_district' and DsStat='1'","DsName");
if(NAAC_CAPTION=='True')
{
   $NaacDesc= NaacCaption($sel_session); 
}
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
    <td align="center" colspan="2"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><h5>'.$NaacDesc.'</h5><br><h4>Center List</h4></td>
</tr>
<tr>
    <td width="10%" ><b>Academic Year: </b>'.$SnName.'</td>
    <td width="30%" ><b>State: </b>'.$StateNAme.'</td>
    <td width="30%" ><b>District: </b>'.$DistrictName.'</td>
</tr>
</tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td width="33.33%" align="left" style="font-size:12px !important; border:0px;">Print Date:'.$TimeStamp.'</td>
        <td width="13.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
        <td width="53.33%" style="font-size:14px; border:0px !important; text-align:right;">Signature Of HOD&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Signature Of DEAN</td>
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
    table tr th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:10px;
        padding:2px !important;
        padding-left:05px !important;
    }
    #cgname{text-align: left;}
</style>
</head>
<body>
    <?
    include("AssignCenterCExTbl.php");
    ?>

</body>
</html>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>