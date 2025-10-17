<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,50,10,10,5);
$mpdf->SetDisplayMode('fullpage');
$mode= $_REQUEST['mode'];
$SnName=GetSnName($sel_session);
$ExmName=GetExmName($ExmId);
if(NAAC_CAPTION=='True')
{
   $NaacDesc= NaacCaption($sel_session); 
}
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center" colspan="2"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><h5>'.$NaacDesc.'</h5><br><h4>'.$colg_name.'</h4><br><h4>Admission Count StatisticsStatistical Report</h4></td>
        </tr>
        <tr>
            <td  style="padding-top:10px;padding-bottom:10px;"><b>Academic Year :</b> '.$SnName.'</td>
            <td  style="padding-top:10px;padding-bottom:10px;"><b>Name of Examination :</b> '.$ExmName.'</td>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Print Date :</b> '.$TimeStamp.'</td>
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
<?
$SqlCategoy="select * from CtCatMaster";
$ResCategoy=fexecute($SqlCategoy);
unset($ArrCatId); unset($ArrCatCode);
while($GetCategoy=farray_fetch($ResCategoy))
{
    extract($GetCategoy);
    $ArrCatId[]=$CatId;
    $ArrCatCode[]=$CatCode;
}
$SqlCourse="select distinct(CoYears) as CoYears from Courses where IsExamDept='1' and CoStat='1' order by CoYears";
$ResCourse=fexecute($SqlCourse);
unset($ArrCoYears); unset($ArrAllCfCoId); unset($ArrAllCoName); unset($ArrAllEmId); unset($ArrAllEmName); 
while($GetCourse=farray_fetch($ResCourse))
{
    $CoYears=$GetCourse['CoYears'];
    $ArrCoYears[]=$CoYears;
    
    unset($ArrCfCoId); unset($ArrCoName); unset($ArrEmId); unset($ArrEmName);
    $SqlCoName="select CfCoId, CoName from Courses where CoYears='$CoYears' and IsExamDept='1' and CoStat='1'";
    $ResCoName=fexecute($SqlCoName);
    while($GetCoName=farray_fetch($ResCoName))
    {
        extract($GetCoName);
        $ArrCfCoId[]=$CfCoId;
        $ArrCoName[]=$CoName;

        unset($ArrayEmId); unset($ArrayEmName);
        $SqlExams="select EmId, EmName from Exams where CfCoId='$CfCoId'";
        $ResExams=fexecute($SqlExams);
        while($DataExams=farray_fetch($ResExams))
        {
            $ArrayEmId[]=$EmId=$DataExams['EmId'];
            $ArrayEmName[]=$EmName=$DataExams['EmName'];
        }

        $ArrEmId[]=$ArrayEmId;
        $ArrEmName[]=$ArrayEmName;
    }
    $ArrAllCfCoId[]=$ArrCfCoId;
    $ArrAllCoName[]=$ArrCoName;
    $ArrAllEmId[]=$ArrEmId;
    $ArrAllEmName[]=$ArrEmName;
}
?>
<table border="1" width="100%" style="border-collapse: collapse;">
<thead repeat_header="1">
    <!-- <tr>
        <td></td>
        <td ></td>
        
    </tr> -->
    <tr>
        <td rowspan="2"><b>Sr No</b></td> <!--  अ.क्र -->
        <td rowspan="2"><b>Course Name</b></td>   <!-- अभ्यास क्रमाचे नाव -->
        <td rowspan="2"><b>Year</b></td>       <!-- वर्ष  -->
        <td colspan="2"><b>Admitted students</b></td>   <!-- परिक्षेसाठी नोंदवलेल्या विद्यार्थ्यांची संख्या  -->
        <?
        foreach($ArrCatId as $Index=>$SingleCate)
        {
            $Category=$ArrCatCode[$Index];
            ?><td colspan="2" style="text-align:center;"><b><?echo $Category;?></b></td><?
        }
        ?>
        <td colspan="2"><b>PHY</b></td>
        <td colspan="2"><b>Minority</b></td>
        <td  colspan="2"><b>Foreigner</b></td>
        <td colspan="2"><b>Total</b></td>
        <!-- <td colspan="2" style="text-align:center;"><b>Total</b></td>  -->  <!-- एकूण  -->
    </tr>
    <tr>
        <!-- <td></td>  मुले मुली -->  
        <td>Girls</td>   
        <td>Boys</td>
<?  
    foreach($ArrCatId as $Index=>$SingleCate)
    {
?>
        <td>Girls</td>   
        <td>Boys</td><?
    }
?>
        <td>Girls</td>   
        <td>Boys</td>
        <td>Girls</td>   
        <td>Boys</td>
        <td>Girls</td>   
        <td>Boys</td>
        <td>Girls</td>   
        <td>Boys</td>
       <!--  <td>Girls</td>   
        <td>Boys</td> -->
    </tr>
</thead>
<tbody>

<?
    foreach($ArrCoYears as $Index => $SingleCoYears)
    {  
        $ArrSingleCoId= $ArrAllCfCoId[$Index];
        $ArrSingleCoName= $ArrAllCoName[$Index];
        $ArrSingleEmId= $ArrAllEmId[$Index];
        $ArrSingleEmName= $ArrAllEmName[$Index];
        if($SingleCoYears==1){$SingleCoYears="One Year courses";}  /* एकवर्षीय अभ्यासक्रम  */
        if($SingleCoYears==2){$SingleCoYears="Two Year courses";}  /* द्विवार्षिक  अभ्यासक्रम  */
        if($SingleCoYears==3){$SingleCoYears="Three Year courses";}   /* त्रिवार्षिक  अभ्यासक्रम  */
        if($SingleCoYears==4){$SingleCoYears="Four Year courses";}   /* चार वर्षीय  अभ्यासक्रम  */
        if($SingleCoYears==5){$SingleCoYears="Five Year courses";}     /* पाच वर्षीय अभ्यासक्रम  */
        if($SingleCoYears==6){$SingleCoYears="Six Year courses";}       /* सहा वर्षीय अभ्यासक्रम  */
?>
    <tr>
        <td colspan="38"><?echo  $SingleCoYears;?></td>
    </tr>
<?
        $Count=0;

        foreach($ArrSingleEmId as $Key => $SingleEmId)
        {
            $SingleCoId=$ArrSingleCoId[$Key];
            $SingleCoName=$ArrSingleCoName[$Key];
            $SingleEmName=$ArrSingleEmName[$Key];
            $ExamCount=sizeof($SingleEmId);
            foreach($SingleEmId as $Key2 => $EmId)
            {
                $EmName=$SingleEmName[$Key2];
                $FemaleCount=get_val("select count(a.EfId) as Count from ExamForms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId'  and b.sex='F'","Count");
               
                $MaleCount=get_val("select count(a.EfId) as Count from ExamForms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId'  and b.sex='M'","Count");

                $CondiPassStud="";
                if(PARAM_CONFIG_MODE!= 'HBSU')
                {
                   /// $CondiPassStud=" and a.EfResult='P'"; 
                }

                $TotF=get_val("select count(a.EfId) as TotF from ExamForms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId' $CondiPassStud and b.sex='F'","TotF");

                $TotM=get_val("select count(a.EfId) as TotM from ExamForms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId' $CondiPassStud  and b.sex='M'","TotM");

                $PhyCntF=get_val("select count(a.EfId) as TotPhyF from ((Examforms as a inner join icrregnforms as b on a.EfRgId=b.RgNo) inner join TabStuReservation as r on a.EfRgId=r.StuRgNo) where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId'  $CondiPassStud  and b.sex='F' and r.StuPhyHand > 0  limit 1","TotPhyF");

                $PhyCntM=get_val("select count(a.EfId) as TotPhyM from ((Examforms as a inner join icrregnforms as b on a.EfRgId=b.RgNo) inner join TabStuReservation as r on a.EfRgId=r.StuRgNo) where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId'  $CondiPassStud  and b.sex='M' and r.StuPhyHand > 0  limit 1","TotPhyM");

                $MinorityCntF=get_val("select count(a.EfId) as MinorityF from   ((Examforms as a inner join icrregnforms as b on a.EfRgId=b.RgNo) inner join TabStuReservation as r on a.EfRgId=r.StuRgNo) where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId'  $CondiPassStud  and b.sex='F' and r.StuMinority!=0","MinorityF");

                $MinorityCntM=get_val("select count(a.EfId) as MinorityM from   ((Examforms as a inner join icrregnforms as b on a.EfRgId=b.RgNo) inner join TabStuReservation as r on a.EfRgId=r.StuRgNo) where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId'  $CondiPassStud  and b.sex='M' and r.StuMinority!=0","MinorityM");

                $ForeignerF=get_val("select count(a.EfId) as ForeignF from Examforms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId'  $CondiPassStud  and b.sex='F' and b.Nation!='77'","ForeignF");

                $ForeignerM=get_val("select count(a.EfId) as ForeignM from Examforms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId'  $CondiPassStud  and b.sex='M' and b.Nation!='77'","ForeignM");
                if($Key2<1)
                {
?>
                    <tr>
                        <td rowspan="<? echo $ExamCount; ?>" style="vertical-align:middle;"><? echo ++$Count; ?></td>
                        <td rowspan="<? echo $ExamCount; ?>" style="vertical-align:middle;"><? echo $SingleCoName; ?></td>
                        <td><? echo $EmName; ?></td>
                        <td><? echo $FemaleCount; ?></td>
                        <td><? echo $MaleCount; ?></td>
                        <?
                        foreach($ArrCatId as $Index=>$SingleCate)
                        {
                            $GetCasteF=get_val("select count(a.EfId) as Fcnt from ExamForms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId' and b.sex='F' and b.Caste='$SingleCate' $CondiPassStud","Fcnt"); 
            
                            $GetCasteM=get_val("select count(a.EfId) as Mcnt from ExamForms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId' and b.sex='M' and b.Caste='$SingleCate' $CondiPassStud","Mcnt");
?>
                            <td><? echo $GetCasteF; ?></td>
                            <td><? echo $GetCasteM; ?></td>
<?
                        } 
?>                     
                        <td><?echo $PhyCntF;?></td>
                        <td><?echo $PhyCntM;?></td>
                        <td><?echo $MinorityCntF;?></td>
                        <td><?echo $MinorityCntM;?></td>
                        <td><?echo $ForeignerF;?></td>
                        <td><?echo $ForeignerM;?></td>
                       <td><?echo $TotF;?></td>
                       <td><?echo $TotM;?></td>
                    </tr>  
<?
                }
                else
                {
?>
                    <tr>
                        <td><? echo $EmName; ?></td>
                        <td><? echo $FemaleCount; ?></td>
                        <td><? echo $MaleCount; ?></td>
                        <?
                        foreach($ArrCatId as $Index=>$SingleCate)
                        {
                           $GetCasteF=get_val("select count(a.EfId) as Fcnt from ExamForms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId' and b.sex='F' and b.Caste='$SingleCate' $CondiPassStud","Fcnt");
                           $GetCasteM=get_val("select count(a.EfId) as Mcnt from ExamForms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId' and b.sex='M' and b.Caste='$SingleCate' $CondiPassStud","Mcnt");                     
?>
                           <td><? echo $GetCasteF; ?></td>
                           <td><? echo $GetCasteM; ?></td>
<?  
                        }
?>                  
                    <td><?echo $PhyCntF;?></td>
                    <td><?echo $PhyCntM;?></td>
                    <td><?echo $MinorityCntF;?></td>
                    <td><?echo $MinorityCntM;?></td>
                    <td><?echo $ForeignerF;?></td>
                    <td><?echo $ForeignerM;?></td>
                    <td><?echo $TotF;?></td>
                    <td><?echo $TotM;?></td>
                    </tr>
<?
                }
            }
        }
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