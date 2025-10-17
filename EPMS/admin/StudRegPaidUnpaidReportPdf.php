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
            <h3>Student Paid Unpaid Count Report</h3></td>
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
            <th width="5%">Sn.No</th>
            <th width="5%">Registration Number</th>
            <th width="10%">Name of Student</th>
            <th width="10%">Mobile Number</th>
            <th width="10%">Email ID</th>
            <th width="10%">Paid Status</th>
        </tr>
    </thead>
    <tbody>
        <?
        $count=0;
        //$SqlFetch="SELECT StudPrefUniqId,StudPreStudId FROM `PreAdmStudPref` where StudPrefAdmMode='2' and StudPrefAdmModeId='$AdmModeId' and StudPrefSnNo='$sel_session' and StudPrefCoId='$sel_course' and StudPrefCgId='$sel_college' ";
        $SqlFetch="select distinct(a.StudPrefUniqId), a.StudPreStudId, b.StudReqPayStat, b.StudReqAmnt,c.StuFirstNameEng, c.StuMidNameEng, c.StuLastNameEng, c.StuLoginId, d.StuMobNo, d.StuEmailId from PreAdmStudPref as a inner join PreAdmStudRequest as b on a.StudPreStudId=b.StudReqStuId and a.StudPrefUniqId=b.StudReqUniqId inner join TabStuPersonal as c on a.StudPreStudId=c.StuId and a.StudPrefUniqId=c.StuUniqId inner join TabStuAddress as d on a.StudPreStudId=d.StuId and a.StudPrefUniqId=d.StuUniqId where a.StudPrefAdmMode='2' and a.StudPrefAdmModeId='$AdmModeId' and a.StudPrefSnNo='$sel_session' and b.StudReqStat='1' ";// and a.StudPrefCoId='$sel_course'and a.StudPrefCgId='$sel_college' 
        $ResFetch=fexecute($SqlFetch);
        while($GetFetch=farray_fetch($ResFetch))
        {
            extract($GetFetch);
            /*$AcdYearName=get_val("select SnYear from Sessions where SnNo='$sel_session' limit 1","SnYear");
            $CourseName=get_val("select CoName from Courses where CfCoId='$sel_course' limit 1","CoName");
            $CollegeName=get_val("select CgName from Colleges where CgId='$sel_college' limit 1","CgName");
            $AdmMode=get_val("select SnYear from Sessions where SnNo='$AdmModeId' limit 1","SnYear");
            $StuAdmModeName=get_val("SELECT AdmModeName from `AdmModeConfig` where AdmModeStat='1' and AdmModeType='2' and AdmModeId='$AdmModeId' limit 1","AdmModeName"); */
            $RgNo=get_val("select uname from CtLogin where login_id='$StuLoginId' limit 1","uname");
        ?>
            <tr>
                <td><?= ++$count;?></td>
                <td><?= $RgNo; ?></td>
                <td><?= $StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng ; ?></td>
                <td><?= $StuMobNo;?></td>
                <td><?= $StuEmailId;?></td>
                <td><? if ($StudReqPayStat == '0') {echo "Unpaid";} else{echo "Paid";}?></td>
            </tr>
        <? } ?>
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