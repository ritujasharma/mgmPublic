<?php
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);

require_once('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',10,10,35,15,10,10);
$mpdf->SetDisplayMode('fullpage');

$header = '
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center" colspan="2"><h3 style="margin-bottom: 15px;">'.UNIVERSITY_NAME_HALLTICKET.'</h3>
            <h3>Preference Count Report</h3></td>
        </tr>
    </tbody>
</table>';

$footer = '
<table style="font-size:10px !important;" width="100%" border="0" style="border:0px;">
    <tr>
        <td style="font-size:10px !important;" align="left"><b>Page {PAGENO} of {nb}</b></td>
        <td style="font-size:10px !important;" align="right"><b>Print Date & Time: </b>'.$date.'</td>
    </tr>
</table>';

$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLFooter($footer);
?>
<html>
<head>
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:10px!important;
}
.wrap table {
}
table tr td {
	font-size:14px!important;
    padding: 5px;

}
table.head tr td {
    background: #eee;
}
.inner_table {
}
.block
{
	display: block;
}
</style>
</head>
<body>

<?
if ($AdmModeId == '') {
    $AdmModeId = '5';
}
if ($sel_session == '') {
    $sel_session ='2';
}
?>
<table border="1" width="100%" style="border-collapse: collapse;">

    <thead>
        <tr>
            <th>Sn No.</th>
            <th>Course Name</th>
            <th>College Name</th>
            <th style="text-align:center">Total Application Received</th>
            <th style="text-align:center">Paid Application Received</th>
            <th style="text-align:center">Unpaid Application Received</th>
        </tr>
    </thead>
    <tbody>
        <?
        $count=0;
        $SqlFetch="SELECT PrefAdmCoId,PrefAdmCgId FROM `AdmModePref` where PrefAdmMode='2' and PrefAdmModeId='$AdmModeId' and PrefSnSrNo='$sel_session' and PrefAdmCgId!='2' and PrefAdmStat='1' and EntryStat='E'";//and StudPrefCoId='$sel_course' and StudPrefCgId='$sel_college'
        $ResFetch=fexecute($SqlFetch);
        while($GetFetch=farray_fetch($ResFetch))
        {
            extract($GetFetch);
            $CourseName=get_val("select CoName from Courses where CfCoId='$PrefAdmCoId' limit 1","CoName");
            $CollegeName=get_val("select CgName from Colleges where CgId='$PrefAdmCgId' limit 1","CgName");
            
            //$SqlCountFetch="SELECT StudPrefAutoId FROM `PreAdmStudPref` where StudPrefAdmMode='2' and StudPrefAdmModeId='$AdmModeId' and StudPrefSnNo='$sel_session' and StudPrefCoId='$PrefAdmCoId' and StudPrefCgId='$PrefAdmCgId'";
            $Condition = "select a.StudReqId from PreAdmStudRequest as a inner join PreAdmStudPref as b on a.StudReqStuId=b.StudPreStudId and a.StudReqUniqId=b.StudPrefUniqId  where b.StudPrefAdmMode='2' and b.StudPrefAdmModeId='$AdmModeId' and b.StudPrefSnNo='$sel_session' and b.StudPrefCoId='$PrefAdmCoId' and b.StudPrefCgId='$PrefAdmCgId' and a.StudReqStat='1' and b.StudPrefStat='1'";

            $SqlCountFetch=$Condition;
            $ResCountFetch=fexecute($SqlCountFetch);
            $GetCountFetch=fnum_rows($ResCountFetch);

            $SqlPaidCountFetch=$Condition." and a.StudReqPayStat='1'";
            $ResPaidCountFetch=fexecute($SqlPaidCountFetch);
            $GetPaidCountFetch=fnum_rows($ResPaidCountFetch);
            
            $SqlUnPaidCountFetch=$Condition." and a.StudReqPayStat='0'";
            $ResUnPaidCountFetch=fexecute($SqlUnPaidCountFetch);
            $GetUnPaidCountFetch=fnum_rows($ResUnPaidCountFetch);
            $TotalCount += $GetCountFetch;
            $TotalPaidCount += $GetPaidCountFetch;
            $TotalUnpaidCount += $GetUnPaidCountFetch;
            ?>
            <tr>
                <td><?= ++$count;?></td>
                <td><?= $CourseName;?></td>
                <td><?= $CollegeName;?></td>
                <td style="text-align:center"><?= $GetCountFetch;?></td>
                <td style="text-align:center"><?= $GetPaidCountFetch;?></td>
                <td style="text-align:center"><?= $GetUnPaidCountFetch;?></td>
            </tr>
            <?
        } 
        ?>
        <tr>
            <th colspan="3" style="text-align:right;">Total Application</th>
            <th style="text-align:center"><?= $TotalCount; ?></th>
            <th style="text-align:center"><?= $TotalPaidCount; ?></th>
            <th style="text-align:center"><?= $TotalUnpaidCount; ?></th>
        </tr>
    </tbody>
</table>
</body>
</html>
<?php 
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>