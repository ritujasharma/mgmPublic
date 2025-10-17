<?
// $ShowHeader='1';
// $ShowFooter='1';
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
//$mpdf->setFooter("||Print Date: $TimeStamp");

$SnName=GetSnName($sel_session);
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
$ExmName=GetExmName($ExmId);
$EmName=GetEmName($EmId);
$CoName=GetMasterName("Courses",$sel_course);
$BrName=GetMasterName("branch",$sel_branch);
$ShId=GetShId($sel_session,$ExmId,$EmId);
if($_SESSION['CgId']!="")
{
    $sel_center=$CgId;  
}
$CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
$CenterName=get_val("select CgName from Colleges where CgId='$sel_center' limit 1","CgName");
$SubjectName="";
if($sel_subject!="")
{
    $EsName=get_val("select EsName from ExamSub where EsId='$sel_subject' limit 1","EsName");
    $SubjectName=$EsName;
}

$header='
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
    <td align="center" colspan="3"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br>
    <h4>'.$EmName.' Tentative Practical Time Table '.$ExmName.' '.$SnName.'</h4>
    </td>
</tr>
<tr>
    <td width="20%" ><b>Academic Year: </b>'.$SnName.'</td>
    <td width="30%" ><b>Name Of Examination: </b>'.$ExmName.'</td>
    <td width="40%" ><b>Course: </b>'.$CoName.'</td>
    <td width="10%" ><b>Branch: </b>'.$BrName.'</td>
</tr>
</tbody>
</table>
';
/*<tr>
    <td width="20%" ><b>Academic Year: </b>'.$SnName.'</td>
    <td width="30%" ><b>Name Of Examination: </b>'.$ExmName.'</td>
    <td width="40%" ><b>Course: </b>'.$CoName.'</td>
    <td width="10%" ><b>Branch: </b>'.$BrName.'</td>
</tr>

<tr>
    <td colspan="4" ><b>Exam : </b>'.$EmName.' Tentative Practical Time Table</td>
</tr>*/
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
    table thead th {
        font-size:10px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:10px;
        padding:2px !important;
        padding-left:05px !important;
    }
    table,td
    {
        font-size:12px;
    }
</style>
</head>
<body>
<br>
<?

$Cols=sizeof($ArrSubId);
$Colscg=sizeof($ExpArrCgId);

?>
    
    <table border="1" width="100%" style="border-collapse: collapse;">
        <thead>
        <tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
            <th width="" style="text-align:center;">College Code</th>
            <th width="" style="text-align:left;">College Name</th>
            <th width="" style="text-align:left;">Club Center Name</th>
            <th width="" colspan="<? ?>" style="text-align:center;"> <?echo GetEmName($EmId);  ?></th>
        </tr>
        
        </thead>
            <?
            $sqlreg="select distinct(CgId),ClbCentId from PracticalTimeTable where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EntryStat='1'";
            $resreg=fexecute($sqlreg);$cnt=0;unset($ExpArrCgId);
            while ($data1=farray_fetch($resreg)) 
            {
                extract($data1);
                $ExpArrCgId[]=$CgId;
                $ClbCentIdExp=array_filter(explode("|", $ClbCentId));
                
                $SubSql="select SubId,FromDate,ToDate from PracticalTimeTable where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EntryStat='1' and CgId='$CgId'";
                $SubRes=fexecute($SubSql);unset($ArrFromDate);unset($ArrSubId);unset($ArrToDate);
                while ($SubData=farray_fetch($SubRes)) 
                {
                    extract($SubData);
                    $ArrSubId[]=$SubId;
                    $ArrFromDate[]=$FromDate;
                    $ArrToDate[]=$ToDate;
                }
                
                $CgCode=get_val("select CgCode From Colleges where CgId='$CgId' limit 1","CgCode");
                $CgName=get_val("select CgName From Colleges where CgId='$CgId' limit 1","CgName");
            ?>
            <tbody>
            <tr>
                <td style="text-align: center;"><? echo $CgCode; ?></td>
                <td style="text-align:left;"><? echo $CgName; ?></td>
                <td style="text-align:left;">
                	<? 
                	if (!empty($ClbCentIdExp)) 
                	{	$count=0;
                		foreach ($ClbCentIdExp as $keyc => $cvalue) 
                		{
                			$sqlclg="select CgCode,CgName From Colleges where CgId='$cvalue'";
                			$resclg=fexecute($sqlclg);
                			$clgdata=farray_fetch($resclg);
                			extract($clgdata);
                			++$count." ".$CgCode." ".$CgName; 
                		}
                	} 
                ?></td>
                <td style="text-align:left;">
                <? 
                foreach ($ArrSubId as $Skey => $Svalue) 
                {
                    $EsName=get_val("select EsName from ". TABLE_EXAMSUB . " where EsId='$Svalue' and EntryStat='1' limit 1","EsName");
                ?>
             
                <b><? echo $EsName."</b><br>".date("d/m/Y", strtotime($ArrFromDate[$Skey]))."<br> <center> To </center> <br> ".date("d/m/Y", strtotime($ArrToDate[$Skey]));echo "<br>"; ?>
                
                    
                <?  } 
                 ?>
                 </td>
            </tr>
            </tbody>
        <?
        }
        ?>
    </table><pagebreak>
    <?

$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$blankpage = $mpdf->page + 1;
$mpdf->DeletePages($blankpage);
$mpdf->Output();
?>