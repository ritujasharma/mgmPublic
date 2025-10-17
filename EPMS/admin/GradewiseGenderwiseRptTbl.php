<html>
<head>
<style type="text/css">
table tr tr {
background-color:#d8d6d4;
}
table thead tr th
{
    text-align: center;
}
table tr th {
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
$AllClg = explode("|",$sel_college);
$ArrAllCollege = array_filter($AllClg);
$GetCollege="select CgId,CONCAT(CgCode,' - ',CgName) AS CgName from Colleges where CgId in ('" . implode($ArrAllCollege, "', '") . "')";
$ResultClg=fexecute($GetCollege);
unset($ArrCgId); unset($ArrCgName);
while($GetResult=farray_fetch($ResultClg))
{
    extract($GetResult);
    $ArrCgId[]=$CgId;
    $ArrCgName[$CgId]=$CgName;
}

$ArrGradePointMaster=CgpaGradePointMaster($sel_faculty,$sel_course,$sel_branch,$EmId);
$GpMasterCount = count($ArrGradePointMaster);
$GpMasterColSpan = $GpMasterCount+$GpMasterCount+2;
// echo "<pre>"; print_r($ArrGradePointMaster);
$StuTotCnt=get_val("SELECT count(icr.RgNo) as TotCnt FROM `icrregnforms` as icr join `ExamForms` as exm on exm.EfRgId = icr.RgNo where exm.SnNo ='$sel_session' and exm.ExmId ='$ExmId' and exm.EfStrId='$sel_branch'and exm.EfEmId='$EmId' and exm.EfCgId='$sel_college' and exm.EfPayStat='E' and exm.ResProStat='1'  and exm.EntryFlag='E'","TotCnt");
?>

<font color="green"><b>Total Student Count : <?echo $StuTotCnt;?><b></font><br> <br>
<table id="myTable" width="100%" class="table mytable table-hover table-bordered">
    <thead>
        <tr>
            <?foreach($ArrGradePointMaster as $Grade)  
            {
                ?><th width="2%" colspan="2"><?echo $Grade['GradeName'];?></th><?
            }?>
            <th width="2%" colspan="2">Total</th>
        </tr>
        <tr>
            <?
            foreach($ArrGradePointMaster as $Grade)  
            {
                ?> 
                <th align="center">Girls</th>   
                <th align="center">Boys</th>
                <?
            }
            ?>
            <th align="center">Girls</th>
            <th align="center">Boys</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        foreach ($ArrCgId as $Index => $ClgIdSingle) 
        {
            ?>
            <tr>
                <td colspan="<?php echo $GpMasterColSpan; ?>"><b><?php echo $ArrCgName[$ClgIdSingle]; ?></b></td>
            </tr>
            <tr>
                <?
                foreach($ArrGradePointMaster as $Grade)  
                {
                    $GradePoints= $Grade['GradeName'];
                    $StuGradeFcunt=get_val("SELECT count(icr.RgNo) as Fcnt FROM `icrregnforms` as icr join `ExamForms` as exm on exm.EfRgId = icr.RgNo where exm.SnNo ='$sel_session' and exm.ExmId ='$ExmId' and exm.EfStrId='$sel_branch'and exm.EfEmId='$EmId' and exm.EfCgId='$ClgIdSingle' and exm.EfPayStat='E' and exm.ResProStat='1' and exm.EfGrdPts='$GradePoints' and exm.EntryFlag='E' and icr.Sex='F'","Fcnt");
                    
                    $StuGradeMcunt=get_val("SELECT count(icr.RgNo) as Mcnt FROM `icrregnforms` as icr join `ExamForms` as exm on exm.EfRgId = icr.RgNo where exm.SnNo ='$sel_session' and exm.ExmId ='$ExmId' and exm.EfStrId='$sel_branch'and exm.EfEmId='$EmId' and exm.EfCgId='$ClgIdSingle' and exm.EfPayStat='E' and exm.ResProStat='1' and exm.EfGrdPts='$GradePoints' and exm.EntryFlag='E' and icr.Sex='M'","Mcnt");
                 
                    ?>
                    <td align="center"><?echo $StuGradeFcunt;?></td>
                    <td align="center"><?echo $StuGradeMcunt;?></td>
                    <?
                }
                $GirlsTot=get_val("SELECT count(icr.RgNo) as TotalGrls FROM `icrregnforms` as icr join `ExamForms` as exm on exm.EfRgId = icr.RgNo where exm.SnNo ='$sel_session' and exm.ExmId ='$ExmId' and exm.EfStrId='$sel_branch'and exm.EfEmId='$EmId' and exm.EfCgId='$ClgIdSingle' and exm.EfPayStat='E' and exm.ResProStat='1' and exm.EntryFlag='E' and icr.Sex='F'","TotalGrls");

                $BoysTot=get_val("SELECT count(icr.RgNo) as TotalBoys FROM `icrregnforms` as icr join `ExamForms` as exm on exm.EfRgId = icr.RgNo where exm.SnNo ='$sel_session' and exm.ExmId ='$ExmId' and exm.EfStrId='$sel_branch'and exm.EfEmId='$EmId' and exm.EfCgId='$ClgIdSingle' and exm.EfPayStat='E' and exm.ResProStat='1' and exm.EntryFlag='E' and icr.Sex='M'","TotalBoys");
                ?>
                <td align="center"><?echo $GirlsTot;?></td>
                <td align="center"><?echo $BoysTot;?></td>
            </tr>
            <?php 
        }
        ?>
    </tbody>
</table>
</body>
</html>