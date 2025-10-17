<?
require_once("../MPDF/mpdf.php");
$mpdf=new mPDF('win-1252','A4','','',8,8,70,60,5,5);
ob_start();
require_once("../shared/config.php");
require_once("../shared/shared_files.php");
require_once("../shared/funclib/func_chklogs.php");
date_default_timezone_set("Asia/Kolkata"); $date=date("d-m-y h:i:s A");
//$mpdf=new mPDF('utf-8', array(31,22));
//$mpdf->setFooter("|Page {PAGENO} of {nb}|Print Date: $date");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
$sel_teacher_type=$_REQUEST['sel_teacher_type'];
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/table_config.php");
require_once("../shared/combo.php");
require_once("form_post.php");
extract($_POST);
if($_SESSION['CgId']==""){
    $CgId=$sel_college;
}
else
{
    $CgId=$_SESSION['CgId'];
    //$CgId=$sel_college;
}
$sql="select RgNo from CtStuWrkFlwElgMaster where SnNo='$m_sel_session' and ExmId='$ExmId' and EmId='$EmId' and WrkFlwId='$sel_workflow_type' and ElgStat='1' and CgId='$sel_college'";
$GetWrkfltyp=get_val("select CdDesc from codes where CdType='EE' and CdCode='$sel_workflow_type'","CdDesc");
$Result=fexecute($sql);
include('../shared/pdf_header.php');   // execute the file
$header = ob_get_contents();
$SnName=GetSnName($sel_session);
$ExmName=GetExmName($ExmId);
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
$CfCoId=GetCfCoId($EmId);
$CoName=GetMasterName("Courses",$CfCoId);
$CgName=get_val("select CgName from Colleges where CgId='$sel_college' limit 1","CgName");
$CgAddr=get_val("select CfAdd1 from Colleges where CgId='$CgId' limit 1","CfAdd1");
$CfBrId=GetCfBrId($EmId);
$BrName=GetMasterName("branch",$CfBrId);
$EmName=GetEmName($EmId);
//$header = require_once("../shared/pdf_header.php");

if (PARAM_CONFIG_MODE == 'SSUHS') 
{
    $SnName = substr($SnName,5,9);
    $HeaderContent = '<td colspan="2"><b>Academic Year : </b>'.$SnName.'</td>';
}
else 
{
    $HeaderContent = '<td><b>Academic Year : </b>'.$SnName.'</td><td><b>Name of Examination : </b>'.$ExmName.'</td>';
}
if(NAAC_CAPTION=='True')
{
   $NaacDesc= NaacCaption($sel_session); 
}

$header='
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
    <td align="center" colspan="2"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><h5>'.$NaacDesc.'</h5>
    <h4>'.$GetWrkfltyp.' List</h4>
    </td>
</tr>
</tbody>
</table><br>
<table border="1" width="100%" style="border-collapse: collapse;">
        <tr>
        '.$HeaderContent.'
        </tr>
        <tr>
            <td><b>Faculty : </b>'.$faculty_name.'</td>
            <td><b>Course : </b>'.$CoName.'</td>
        </tr>
        <tr>
            <td><b>Branch : </b>'.$BrName.'</td>
            <td><b>Exam : </b>'.$EmName.'</td>
        </tr> 
         <tr>
            <td colspan="2"><b>College : </b>'.$CgName.' '.$CgAddr.'</td>
        </tr>
</table>
';
$mpdf->SetHTMLHeader($header);		
$footer = '<table width="100%" style="border:0px !important;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px !important; border:0px !important; text-align: center">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px !important; border:0px !important;"></td></tr></table>';
$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLHeader($header,'E');
$mpdf->SetHTMLFooter($footer);
$mpdf->SetHTMLFooter($footerE,'E');



if ($sel_workflow_type=='2') {
	$Name_t=" Admission Form";
}elseif ($sel_workflow_type=='3') {
	$Name_t=" Exam Form";
}else{
    $Name_t=" HallTicket";
}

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

if($Condition!='')
{
    //$sql="select RgNo, Extra1, FormStat, CgId, EmId from CtStuWrkFlwElgMaster where SnNo='$m_sel_session' and ExmId='$ExmId' and WrkFlwId='$sel_workflow_type' and ElgStat='1' $ConditionCgId $Condition order by CgId, EmId";
    $SqlStud="select c.RgNo, c.Extra1, c.FormStat, c.CgId, c.EmId, c.ElgId, e.EfRollNo from CtStuWrkFlwElgMaster as c join  ExamForms as e ON c.RgNo=e.EfRgId and c.SnNo=e.SnNo and c.ExmId=e.ExmId where c.SnNo='$m_sel_session' and c.ExmId='$ExmId' and c.WrkFlwId='$sel_workflow_type' and c.ElgStat='1' and c.CgId='$CgId' and c.EmId='$EmId' and e.SnNo='$m_sel_session' and e.ExmId='$ExmId' and e.EfCgId='$CgId' and e.EfEmId='$EmId' order by e.EfRollNo";
    $Result=fexecute($sql);
}
?>
<html>
<head>
<style>
table, th, td {
    border: 1px solid black;
    border-collapse: collapse;
    padding: 5px;
}
table tr td{font-size:12px;}
</style>
</head>
<body>
<!--     <table border="1" width="100%" style="border-collapse: collapse;">
        <tr>
            <td><b>Academic Year : </b><?echo $SnName;?></td>
            <td><b>Name of Examination : </b><?echo $ExmName;?></td>
        </tr>
        <tr>
            <td><b>Faculty : </b><?echo $faculty_name;?></td>
            <td><b>Course : </b><?echo $CoName;?></td>
        </tr>
        <tr>
            <td><b>Branch : </b><?echo $BrName;?></td>
            <td><b>Exam : </b><?echo $EmName;?></td>
        </tr> 
         <tr>
            <td colspan="2"><b>College : </b><?echo $CgName;?></td>
        </tr>
    </table>
<br> -->
<!-- <h4>Student List Of <? //echo $Name_t; ?></h4> -->
<table border="1" width="100%" style="border-collapse: collapse;">
    <thead repeat_header="1">
    <tr>
 	<td width="8%"> <b>Sr No</b></td>
 	<td align="center" width="20%"><b><?php echo $PrnRgTitle; ?></b></td>
 	<td align="center" width="15%"><b><?php echo $SeatNoTitle; ?></b></td>
 	<td align="left"><b>Candidate Name</b></td>
 	<td align="left"><b>Student Signature</b></td>
 	</tr>
 </thead>
<tbody>
        <?
        $AdmFormFilled=0; $AdmFormNotFilled=0;
        $ExamFormFilled=0; $ExamFormFeePaid=0; $ExamFormApproved=0; $ExamFormFeePend=0;
        while($Data=farray_fetch($Result))
        {
            extract($Data);
            unset($EsNameArr);
            unset($SubjectArr);
            $EsNamesPipe='';
            $EmName=get_val("select EmName from Exams where EmId='$EmId' limit 1","EmName");
            $SubjectArr=array_filter(explode('|',$Extra1));
            foreach($SubjectArr as $EsId)
            {
                $EsNameArr[]=get_val("select EsName from ExamSub where EsId='$EsId' limit 1","EsName");
            }
            $EsNamesPipe=implode(" <font color='red'><b>|</b></font> ",$EsNameArr);

            if($sel_workflow_type=="2") 
            {
                if($FormStat=='1') 
                {
                    $Status="<font color='green'><b>Admission Form Filled</b></font>"; $AdmFormFilled++;
                }else
                {
                    $Status="<font color='red'><b>Admission Form Not Filled</b></font>"; $AdmFormNotFilled++;
                }
                $AdmForm++;
            }
            elseif($sel_workflow_type=="3") 
            {
                $EfRollNo=get_val("select EfRollNo from ExamForms where SnNo='$m_sel_session' and ExmId='$ExmId' and EfEmId='$EmId' and EfRgId='$RgNo' limit 1","EfRollNo");
                $Status=get_val("select EfPayStat from ExamForms where SnNo='$m_sel_session' and ExmId='$ExmId' and EfEmId='$EmId' and EfRgId='$RgNo' limit 1","EfPayStat");
                
                if($FormStat=='1' and $Status=='N')
                {
                    $Status='<font color="green"><b>Form Filled</b></font>'; $ExamFormFilled++;
                }
                elseif($Status=='S' and $FormStat=='1')
                { 
                    $Status='<font color="blue"><b>Paid By Student</b></font>'; $ExamFormFeePaid++; $ExamFormFilled++;
                }
                elseif($Status=='E' and $FormStat=='1')
                { 
                    $Status='<font color="green"><b>Approved By Admin</b></font>'; $ExamFormApproved++; $ExamFormFeePaid++; $ExamFormFilled++;
                }
                elseif($Status=='' and $FormStat=='1')
                { 
                    $Status='<font color="red"><b>Payment Pending</b></font>'; $ExamFormFeePend++; $ExamFormFilled++;
                }
                else
                {
                    $Status='<font color="red"><b>Form Not Filled</b></font>';
                }
                
                if($Extra1==''){ $Status='<font color="red"><b>Not Eligible</b></font>'; }
                $ExamForm++;
            }
            elseif($sel_workflow_type=="5") 
            {
                $EfRollNo=get_val("select EfRollNo from ExamForms where SnNo='$m_sel_session' and ExmId='$ExmId' and EfEmId='$EmId' and EfRgId='$RgNo' limit 1","EfRollNo");
                $Status='<font color="green"><b>Generated</b></font>';
            }
            //$StudName=get_val("select concat(Name,' ',Father,' ',CfLastName) as FullName from icrregnforms where RgNo='$RgNo' limit 1","FullName");

            if(PARAM_CONFIG_MODE=='MUHS' or PARAM_CONFIG_MODE=='SSUHS')
            {
                $NameColumns="FullName";
            }
            else
            {
                $NameColumns="concat(Name,' ',Father,' ',CfLastName)";
            }
            $Queryicrregnforms="select $NameColumns as FullName,CfIsProv from icrregnforms where RgNo='$RgNo' and CfCoId='$sel_course' limit 1";
            $ResQueryicrregnforms=fexecute($Queryicrregnforms);
            $DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
            $StudName=$DataQueryicrregnforms['FullName'];
            $CfIsProv=$DataQueryicrregnforms['CfIsProv'];
            $PROV_PRN_IDENTIFIER='';
            
            if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
            {
                $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
            }
            
        ?>
        <tr>
            <td style="text-align:center"><?echo ++$Count;?></td>
            <td align="center"><? echo $PROV_PRN_IDENTIFIER.$RgNo; ?></td>
            <td align="center"><? echo $EfRollNo; ?></td>
            <td><? echo $StudName; ?></td>
            <td></td>
        </tr>
        <? } ?>
       <!--  <tr>
        	<td colspan="2"><b>Count Of Total Students: <span style="color:green"><?echo $Count;?></span></b></td>
        	<td colspan="2"><b>Count Of Fees Paid Students: <span style="color:green"><?echo $CntPaid;?></span></b></td>
        	<td colspan="2"><b>Count Of Fees Pending Students: <span style="color:red"><?echo $CntPending;?></span></b></td>
        </tr> -->
</table><br>

<table border="1" width="100%" style="border-collapse: collapse;">
    <?if($sel_workflow_type=="2") 
        { ?>
    <tr>
        <td><b>Count Of Total Students : </b><?echo $AdmForm;?></td>
        <td><b>Count Of Admission Form Filled:</b><?echo $AdmFormFilled;?></td>
        <td><b>Count Of Admission Form Pending:</b><?echo $AdmFormNotFilled;?></td>
    </tr>
    <? }elseif($sel_workflow_type=="3")
        { ?>
    <tr>
        <td><b>Count Of Total Students: </b><?echo $ExamForm;?></td>
        <td><b>Count Of Form Filled: </b><?echo $ExamFormFilled;?></td>
        <td><b>Count Of Fees Paid:</b><?echo $ExamFormFeePaid;?></td>
        <td><b>Count Of Fees Pending:</b><?echo $ExamFormFeePend;?></td>
    </tr> 
        <? } ?>
</table>
</body>
</html>
<?
$html = ob_get_contents();
ob_end_clean(); 
//$mpdf=new mPDF('utf-8', array(220,312));
$mpdf->WriteHTML($html);
$mpdf->SetDisplayMode('fullpage');
$mpdf->Output();  
exit;
?>