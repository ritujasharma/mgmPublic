<?php
ob_start();
require_once("../shared/shared_files.php");
$CgId_sess=$_SESSION['CgId'];
if ($CgId_sess) {
    $College_name=get_val("select CgName from Colleges where CgId='$CgId_sess' limit 1","CgName");
    $cond="and t.CgId='$CgId_sess'";
}else{
    $cond="and t.CgId='$sel_college'";
    $College_name=get_val("select CgName from Colleges where CgId='$sel_college' limit 1","CgName");
}
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$ActpPdf=$_GET['A'];
if($ActpPdf=='Actp')
{
    $Cond="ta.AcptStat='Y'";
    $TechData="Accepted";
}
elseif($ActpPdf=='Rj') 
{
    $Cond="ta.AcptStat='N'";
    $TechData="Rejected";
}
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,45,10,10,10);
$mpdf->SetDisplayMode('fullpage');
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center" colspan="3">
                <h2>'.UNIVERSITY_NAME_HALLTICKET.'</h2>
                <br>
                <h2>'.$TechData.' Teacher Data</h2>
            </td>
        </tr>
       
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td width="33.33%" align="left" style="font-size:12px !important; border:0px;"></td>
        <td width="33.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
        <td width="33.33%" align="right" style="font-size:12px !important; border:0px;">Print Date:'.$TimeStamp.'</td>
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);
?>
<style>
table thead tr {
    background-color:#d8d6d4;
    padding: 4px;
}
table thead th {
    font-size:12px;
    padding:3px !important;
    padding-left:05px !important;
}
table tbody td {
    font-size:12px;
    padding:3px !important;
    padding-left:05px !important;
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<div class="row">
    <div class="col-md-12 col-md-offset-0 table-responsive" style="border:0px;">
        <table width="100%" id="myTable" class="table table-hover" style="border-collapse: collapse;" border="1">
            <thead>
                <tr>
                    <th style="text-align:center">Sr No.</th>
                    <th style="text-align:left;">College Name</th>
                    <th style="text-align:left;">Full Name (Surname First ) of The Teacher </th>
                    <th style="text-align:left;">Exam</th>
                    <th style="text-align:left;">Subject</th>
                    <th style="text-align:center">Mobile Number</th>
                    <th style="text-align: left;">Email Id</th>
                    <th style="text-align: center;" >Status</th>
                </tr>
            </thead>
            <tbody id="myTableBody">
            <?
                $sql="select t.TId,t.TeacherId,t.FullName,t.MiddleName,t.Mobile,t.EmailId,t.CgId,ta.Id,ta.AcptStat,ta.SubId,ta.Remark From TeacherProfile as t inner join TeacherApprovalDetails as ta on t.TId=ta.TeId and t.CgId=ta.CgId where t.IsRelieved='0' and ta.SnNo='$sel_session' and ta.SubId='$sel_subject' and ta.EntryStat='1' and ta.FacId='$sel_faculty' and ta.CoId='$sel_course' and ta.CgId='$sel_college' and ta.DeptId='$sel_dept' and t.ProfileStat='F' and $Cond";
                $sql_res=fexecute($sql);
                $count=0;
                while ($data=farray_fetch($sql_res)) 
                {
                    extract($data);
                    $SubjectName=get_val("select EsName from CtAcadSub where Id='$SubId' limit 1","EsName");
                    $EmId=get_val("select EmId from CtAcadSub where Id='$SubId' limit 1","EmId");
                    $EmName=get_val("select EmName from Exams where EmId='$EmId' and EntryStat='1' limit 1","EmName");
                    if ($AcptStat=='Y') 
                    {
                        $AcptStat="Accepted";
                    }
                    elseif($AcptStat=='N') 
                    {
                        $AcptStat="Rejected";
                    }
                ?>
                    <tr>
                        <td style="text-align:center"><?echo ++$count;?></td>
                        <td ><?echo $College_name;?></td>
                        <td ><?php echo $FullName." ".$MiddleName." ".$LastName;?></td>
                        <td><? echo $EmName; ?></td>
                        <td><? echo $SubjectName; ?></td>
                        <td style="text-align:center"><?php echo $Mobile;?></td>
                        <td style="text-align: left;"><?php echo $EmailId;?></td>
                        <td style="text-align: center;"><?echo $AcptStat; ?></td>
                    </tr>
            <?  }
                if ($count==0) 
                {
                    
                    ?> <tr><td colspan="8" style="font-size: 12px;color: red;text-align: center;">No Records Found..!</td></tr> <?
                }
            ?>
            </tbody>
        </table>
    </div>
</div>
<?
$html=ob_get_contents();
ob_end_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8'); // HTML contains invalid UTF-8 character(s) + Marathi Font...
$mpdf->WriteHTML($html);
// $mpdf->WriteHTML(utf8_encode($html)); // HTML contains invalid UTF-8 character(s) - this error we added this line
$mpdf->Output();
?>