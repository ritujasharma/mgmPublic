<?php
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$StuUniqId=$uniq_id=$_SESSION['uniq_id'];
$RgNo=$_SESSION['RgNo'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=GradewiseStudReport.xls");  
header("Pragma: no-cache");  
header("Expires: 0");  
extract($_POST);
?>

<html>
<head>
<style type="text/css">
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

<?php 
exit;
?>

<table width="100%" style="margin-top:10px; margin-bottom:10px;border-collapse: collapse;" border="1" >

    <?php   
     $B= $sel_college;
     $A=  explode("|",$B);
    $ArrGradePointMaster=CgpaGradePointMaster($sel_faculty,$sel_course,$sel_branch,$EmId); 
    $FacName=GetMasterName("Faculty",$sel_faculty);
    $CoName=GetMasterName("Courses",$sel_course);
    $EmName=GetEmName($EmId);
    ?>
    <thead>
            <tr>
                <th style="text-align: center;" width="5%">Faculty</th>
                <th style="text-align: center;" width="5%">Course</th>
                <th style="text-align: center;" width="5%">Exam</th>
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
        $TotalNoOfStudPass = get_val("SELECT count(EfId) as cnt FROM `ExamForms` where SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId' and  EfCgId in ('" . implode($A, "', '") . "')  and EntryFlag='E' and EfPayStat='E' and ResProStat='1'","cnt");
    ?>
            <tr>
            <td align="center"><?php echo $FacName;?></td>
            <td align="center"><?php echo $CoName;?></td>
            <td align="center"><?php echo $EmName;?></td>
    <?
            foreach($ArrGradePointMaster as $Grade)
            {
                $GradeName=$Grade['GradeName'];
    ?>
                <td align="center" style="vertical-align: middle;">
    <?
                    $GetGradeWiseStudSql="SELECT count(EfId) as cnt FROM `ExamForms` where SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId' and  EfCgId in ('" . implode($A, "', '") . "')  and EntryFlag='E' and EfPayStat='E' and ResProStat='1' AND EfGrdPts='$GradeName'";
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