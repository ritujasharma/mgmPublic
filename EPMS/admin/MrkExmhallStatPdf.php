<?
ob_start();
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,40,10,10,1);
$mpdf->SetDisplayMode('fullpage');
if(NAAC_CAPTION=='True')
{
   $NaacDesc= NaacCaption($sel_session); 
}
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><h5>'.$NaacDesc.'</h5><br><h4>Marksheet / Hallticket / Exam Statistics Report</h4></td>
        </tr>
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer = '<table width="100%" style="border:0px !important;margin-top:15%;">
<tr>
<td width="90%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$TimeStamp.'</td>
<td  style="font-size:11px !important; border:0px !important;">Page {PAGENO} of {nb}</td>

</tr>
</table>';
$mpdf->SetHTMLFooter($footer);

$ConditionCgId="";
if($_SESSION['CgId']!=""){
    $CgId=$_SESSION['CgId'];
	$ConditionCgId=" and CgId='$CgId'";
}
else
{
	$CgId=$sel_college;
	if($CgId!="")
	{
		$ConditionCgId=" and CgId='$CgId'";
	}
}

if($sel_course!='' and PARAM_CONFIG_MODE=="MGM")
{
    $Condition=" and EmId IN (select EmId from Exams where CfCoId='$sel_course')";
}
if($EmId!='')
{
    $Condition=" and EmId='$EmId'";
}

if($sel_workflow_type=='3')
{
    $Lable1="Exam Form Generated ";
    $Lable2="Exam Form Filled ";
    $Lable3="Fees Paid ";
}
elseif($sel_workflow_type=='5')
{
    $Lable1="HallTicket Generated";
    $Lable2="Downloaded HallTicket";
}
elseif($sel_workflow_type=='2')
{
    $Lable1="Admission Form Generated ";
    $Lable2="Admission Form Fill ";
}
elseif($sel_workflow_type=='6')
{
    $Lable1="Marksheet Generated ";
    $Lable2="Marksheet Downloaded ";
}

$HallticktGen=get_val("select Count(*) as HCount from CtStuWrkFlwElgMaster where SnNo='$m_sel_session' and ExmId='$ExmId' and WrkFlwId='5' and ElgStat='1' $ConditionCgId $Condition ","HCount");
       
          
$HallticktDownLd=get_val("select Count(*) as Num from CtStuWrkFlwElgMaster where SnNo='$m_sel_session' and ExmId='$ExmId' and WrkFlwId='5' and ElgStat='1'and FormStat='1' $ConditionCgId $Condition ","Num");

$ExmFormGen=get_val("select Count(EfId) as ExmCnt from CtStuWrkFlwElgMaster where SnNo='$m_sel_session' and ExmId='$ExmId' and WrkFlwId='3' and ElgStat='1'and FormStat='1' $ConditionCgId $Condition","ExmCnt");

$ExmFormFilled=get_val("select count(EfId) as EfId from ExamForms where SnNo='$m_sel_session' and ExmId='$ExmId' and EfEmId='$EmId' and EfCgId='$CgId' limit 1","EfId");

$FeesPaid=get_val("select count(EfId) as Fees from ExamForms where SnNo='$m_sel_session' and ExmId='$ExmId' and EfEmId='$EmId' and EfCgId='$CgId' and EfPayStat='S' limit 1","Fees");

$AdmsFrmFill=get_val("select count(AfId) as num2 from CtAdmsnForm where SnNo='$m_sel_session' and ExmId='$ExmId' and CfCoId='$sel_course' and CgId='$CgId' and EmId='$EmId' limit 1 ","num2");

$AdmsFrmGen=get_val("select count(AfId) as AfId from CtStuWrkFlwElgMaster where SnNo='$m_sel_session' and ExmId='$ExmId' and WrkFlwId='2' and ElgStat='1'and FormStat='1' $ConditionCgId $Condition","AfId");

$MarkSheetGen=get_val("select count(EfId) as Num3  from ExamForms where SnNo='$m_sel_session' and ExmId='$ExmId' and EfEmId='$EmId' and EfCgId='$CgId' and ResProStat='1' limit 1","Num3");

$MarkSheetApprv=get_val("select count(EfId) as Num4 from ExamForms where SnNo='$m_sel_session' and ExmId='$ExmId' and EfEmId='$EmId' and EfCgId='$CgId' and EfSemeResult='P' limit 1","Num4");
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
                    <th style="text-align:center"><?echo $Lable1;?></th>
                    <th style="text-align:center"><?echo $Lable2;?></th>
                    <?if($sel_workflow_type=='3'){?>
                    <th style="text-align:center"><?echo $Lable3;?></th>
                    <? } ?>
                </tr>
            </thead>
            <tbody>
                <?
                if($sel_workflow_type=='5')
                {
                   ?>
                   <tr>
                       <td align="center"><?echo $HallticktGen;?></td>
                       <td align="center"><?echo $HallticktDownLd;?></td>
                   </tr>
                   <?
                }
                elseif($sel_workflow_type=='3')
                {
                    ?>
                   <tr>
                       <td align="center"><?echo $ExmFormGen;?></td>
                       <td align="center"><?echo $ExmFormFilled;?></td>
                       <td align="center"><?echo $FeesPaid;?></td>
                   </tr>
                   <?
                }
                elseif($sel_workflow_type=='2')
                {
                    ?>
                    <tr>
                        <td align="center"><?echo $AdmsFrmGen;?></td>
                        <td align="center"><?echo $AdmsFrmFill;?></td>
                    </tr>
                    <?
                }
                elseif($sel_workflow_type=='6')
                {
                    ?>
                    <tr>
                        <td align="center"><?echo $MarkSheetGen;?></td>
                        <td align="center"><?echo $MarkSheetApprv;?></td>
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