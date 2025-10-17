<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$date=date("d-m-y h:i:s A");
extract($_POST);
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',15,15,50,30,6,6);
$mpdf->SetDisplayMode('fullpage');
$SnName=GetSnName($sel_session);
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
$ExmName=GetExmName($ExmId);
$EmName=GetEmName($EmId);
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
$CoName=GetMasterName("Courses",$sel_course);
$BrName=GetMasterName("branch",$sel_branch);
if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...

}
$footer = '<table width="100%" style="border:0px !important;margin-top:15%;">
<tr>
<td width="90%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$TimeStamp.'</td>
<td  style="font-size:11px !important; border:0px !important;">Page {PAGENO} of {nb}</td>

</tr>
</table>';
//$header=file_get_contents("../shared/pdf_header.php");

$header='
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td align="center" width="25%"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
    <td align="center" colspan="2"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>Student Passing Report</h4></td>
</tr>
<tr>
    <td><b>Academic Year: </b>'.$SnName.'</td>
    <td colspan="2"><b>Name Of Examination: </b>'.$ExmName.'</td>
</tr>
<tr>
    <td><b>Course: </b>'.$CoName.'</td>
    <td><b>Branch: </b>'.$BrName.'</td>
    <td><b>Exam : </b>'.$EmName.'</td>
</tr>
</tbody>
</table>
';
$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLFooter($footer);
?>
<html>
<head>
<style type="text/css">
    table thead tr th {
        font-size:10px;
        padding:5px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:10px;
        padding:5px !important;
        padding-left:05px !important;
    }
    .clgName{ font-size: 12px; font-weight: bolder; margin: 10px auto; }
</style>
</head>
<body>
<?
    $B= $sel_college;
    $A=  explode("|",$B);
    $SinglCgId=array_filter($A);
    $GetCollege="select CgId,CONCAT(CgCode,' - ',CgName) AS CgName from Colleges where CgId in ('" . implode($SinglCgId, "', '") . "')";
    $ResultClg=fexecute($GetCollege);
    unset($ArrCgId); unset($ArrCgName);
    while($GetResult=farray_fetch($ResultClg))
    {
        extract($GetResult);
        $ArrCgId[]=$CgId;
        $ArrCgName[]=$CgName;
    }
    foreach($ArrCgId as $Key => $SingleCgId)
    {
        $ColgName=$ArrCgName[$Key];
    
        $ArrGradePointMaster=CgpaGradePointMaster($sel_faculty,$sel_course,$sel_branch,$EmId);
        if(sizeof($ArrGradePointMaster)>0)
        {
           /*  $FacName=GetMasterName("Faculty",$sel_faculty);
            $CoName=GetMasterName("Courses",$sel_course);
            $EmName=GetEmName($EmId); */
            ?>
            <table border="1" style="width:100%!important;border-collapse: collapse;">
                <caption class="clgName">Collage : <?echo $ColgName;?></caption>
                <thead>
                    <!-- <tr>
                        <th colspan="9">Collage : <?echo $ColgName;?></th>
                    </tr> -->
                    <tr>
                   <!--  <th style="text-align: center;" width="5%">Faculty</th>
                    <th style="text-align: center;" width="5%">Course</th>
                    <th style="text-align: center;" width="5%">Exam</th> -->
                        <?
                            foreach($ArrGradePointMaster as $Grade)  
                            {
                                ?>
                                <th style="text-align: center;">
                                    <?echo $Grade['GradeName'];?>
                                </th>
                                <?   
                            }
                        ?>
                        <th style="text-align: center;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?
                    $TotalNoOfStudPass = get_val("SELECT count(EfId) as cnt FROM `ExamForms` where SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId'  and EntryFlag='E'  and ResProStat='1' and EfCgId='$SingleCgId' and EfResult='P'","cnt"); //and EfCgId='$sel_college' //EfCgId in ('" . implode($A, "', '") . "')//and EfPayStat='E'
                    
                    $TotCountOfStud=get_val("SELECT count(EfId) as cnt FROM `ExamForms` where SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId'  and EntryFlag='E'  and ResProStat='1' and EfCgId='$SingleCgId'","cnt");
                   
                    ?>
                    <tr>
                   <!--  <td><?php echo $FacName;?></td>
                    <td><?php echo $CoName;?></td>
                    <td><?php echo $EmName;?></td> -->
                    <?
                    foreach($ArrGradePointMaster as $Grade)
                    {
                        $GradeName=$Grade['GradeName'];
                        ?>
                            <td align="center" style="vertical-align: middle;">
                                    <?
                                    //$GetGradeWiseStudSql="SELECT count(icr.RgNo) as cnt FROM `icrregnforms` as icr join `ExamForms` as exm on exm.EfRgId = icr.RgNo where exm.SnNo ='$sel_session' and exm.ExmId ='$ExmId' and exm.EfStrId='$sel_branch'and exm.EfEmId='$EmId' and exm.EfCgId='$sel_college' and exm.EfPayStat='E' and exm.ResProStat='1' and exm.EfGrdPts='$GradeName' and exm.EntryFlag='E'";

                                    $GetGradeWiseStudSql="SELECT count(EfId) as cnt FROM `ExamForms` where SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId'  and EntryFlag='E' and ResProStat='1' AND EfGrdPts='$GradeName' and EfCgId='$SingleCgId'"; //and EfCgId='$sel_college' 
                                    echo $CountOfStud = get_val($GetGradeWiseStudSql,"cnt");
                                    ?>
                                </td>
                            
                        <?
                        //$TotCountOfStud = $CountOfStud+$TotCountOfStud;
                    }
                    ?>
                        <td align="center" style="vertical-align: middle;"><?echo $TotCountOfStud;?></td>
                    </tr>
                </tbody>
            </table>
            <?
        }
        else
        {
            ?>
            <script>$("#Entpdf").prop("disabled", true);</script>
            <span style="color: red;">No Records Found...</span>
            <?
        }
    }
?>
</body>
</html>
<?
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output(); 
exit;
?>
<table border="1" width="100%" style="border-collapse: collapse;">
        <?
        $ArrGradePointMaster=CgpaGradePointMaster($sel_faculty,$sel_course,$sel_branch,$EmId);
        ?>
        <thead>
            <tr>
            <?
            foreach($ArrGradePointMaster as $Grade)  
            {
                ?>
                <th style="text-align: center;"><?echo $Grade['GradeName'];?></th>
                <?   
            }
            ?>
                <th style="text-align: center;">Total</th>
            </tr>
        </thead>
        <tbody>
        <?
            $TotalNoOfStudPass = get_val("SELECT count(EfId) as cnt FROM `ExamForms` where SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId' and EfCgId='$sel_college'  and EntryFlag='E' and EfPayStat='E' and ResProStat='1'","cnt");
            ?>
            <tr>
            <?
            foreach($ArrGradePointMaster as $Grade)
            {
                $GradeName=$Grade['GradeName'];
                ?>
                <td align="center" style="vertical-align: middle;">
                <?
                    $GetGradeWiseStudSql="SELECT count(EfId) as cnt FROM `ExamForms` where SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId' and EfCgId='$sel_college'  and EntryFlag='E' and EfPayStat='E' and ResProStat='1' AND EfGrdPts='$GradeName'";
                    echo $CountOfStud = get_val($GetGradeWiseStudSql,"cnt");
                ?>
                </td>
                <?
                    $TotCountOfStud = $CountOfStud+$TotCountOfStud;
            }
            ?>
                    <td align="center" style="vertical-align: middle;"><?echo $TotCountOfStud;?></td>
            </tr>
        </tbody>
</table>