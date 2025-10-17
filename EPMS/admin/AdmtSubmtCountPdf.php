<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,45,10,10,5);
$mpdf->SetDisplayMode('fullpage');
$mode= $_REQUEST['mode'];
$SnName=GetSnName($sel_session);
if(NAAC_CAPTION=='True')
{
   $NaacDesc= NaacCaption($sel_session); 
}
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center" colspan="2"><h2>'.UNIVERSITY_NAME_HALLTICKET.'</h3><h5>'.$NaacDesc.'</h5></td>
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
<h4 style="text-align: center">Admissions submitted Students MIS for [Academic Year <?echo $SnName;?>]</h4>
<table border="1" width="100%" style="border-collapse: collapse;">
<thead>
    <tr>
        <td width="4%"><b>Sr No</b></td>
        <td><b>District</b></td>
        <td><b>Taluka</b></td>
        <td><b>City</b></td>
        <td><b>College Code</b></td>
        <td><b>College Name</b></td>
        <td align="center"><b>Total Admission Submitted</b></td>
        <td align="center"><b>Total Eligibility Processed</b></td>
        <td align="center"><b>Eligibility not Processed</b></td>
    </tr>
</thead>
<tbody>
<?
        $SqlCollege= "select * From Colleges where CgId in (select CfCgId from cocolleges where SnNo='$sel_session')";
        $ResCollege=fexecute($SqlCollege);
        while($GetResult=farray_fetch($ResCollege))
        {
            extract($GetResult);

            $CityName=get_val("select TnName from Towns where CfTnId='$CfTnId' limit 1","TnName");

            $TotAdmitted=get_val("select count(AfId) as cnt from CtAdmsnForm where SnNo='$sel_session' and CgId='$CgId' limit 1","cnt");

            $TotEligible=get_val("select count(AfId) as Eligibl from CtAdmsnForm as a inner join icrregnforms as b on a.RgNo=b.RgNo where a.SnNo='$sel_session' and a.CgId='$CgId' and a.RgNo!='' and b.CfApprovStat='H' limit 1","Eligibl");

            $NotEligible=$TotAdmitted-$TotEligible;

            ?>
                <tr>
                    <td><?echo ++$Count;?></td>
                    <td><?echo $DsName;?></td>
                    <td><?echo $TnName;?></td>
                    <td><?echo $CityName;?></td>
                    <td align="center"><?echo $CgCode;?></td>
                    <td ><?echo $CgName;?></td>
                    <td align="center"><?echo $TotAdmitted;?></td>
                    <td align="center"><?echo $TotEligible;?></td>
                    <td align="center"><?echo $NotEligible;?></td>
                    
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
$mpdf->WriteHTML(utf8_encode($html)); 
$mpdf->Output();
?>