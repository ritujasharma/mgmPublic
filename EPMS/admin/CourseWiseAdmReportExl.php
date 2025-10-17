<?
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');

header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=CourseWiseAdmissionCount.xls");  
header("Pragma: no-cache");  
header("Expires: 0");  
?>
<!DOCTYPE html>
<html>

<body>
<table border="1" style="border-collapse: collapse;">
    <thead>
        <tr>
            <th class="text-center">Sr No.</th>
            <th>Name of College</th>
            <th>Total Intake</th>
            <!-- All course loop -->
            <?php 
            $sql="SELECT distinct(CCoCode) from cocolleges where SnNo='$sel_session' order by CCoCode";
            $res=fexecute($sql);
            while($data=farray_fetch($res))
            { 
                extract($data);
                $ArrAllCourse[] = $CCoCode;
            }

            $ArrOfAllCourse = array_filter($ArrAllCourse);
            foreach ($ArrOfAllCourse as $key => $value)
            {
                ?>
                <th class="text-center"><?php echo $value; ?></th>
                <?php 
            }
            ?>
            <th class="text-center">Total Admission Count</th>
        </tr>
    </thead>
    <tbody>
        <?
            $count=0;
            // Total of All courses of a particular college
            $TotIntake=0;
            // Total of All college Intake value
            $AllClgIntake=0;
            // All college all course admitted count
            $AllClgStuIntake=0;
            $SqlAllClg="SELECT CgName,CgId from Colleges where CgId IN (SELECT distinct(CfCgId) from cocolleges where SnNo='$sel_session') ORDER BY CgId";
            $ResAllClg=fexecute($SqlAllClg);
            while($DataAllClg=farray_fetch($ResAllClg))
            {
                extract($DataAllClg); ?>
                <tr>
                    <td style="text-align:center;vertical-align: middle;"><?echo ++$count;?></td>
                    <td style="text-align:left;vertical-align: middle;"><?echo $CgName;?></td>
                    <?php
                    unset($TotIntake);
                    // unset($ArrIntake);
                    unset($ArrCoCode);
                    $SqlAllCourse = "SELECT Intake,CCoCode,CfBrId from cocolleges where CfCgId='$CgId' AND SnNo='$sel_session' ORDER BY CCoCode";
                    $ResAllCourse=fexecute($SqlAllCourse);
                    while($DataAllCourse=farray_fetch($ResAllCourse))
                    {
                        extract($DataAllCourse); 
                        $TotIntake = $TotIntake+$Intake;
                        $ArrCoCode[] = $CCoCode;

                        // $ArrIntake[$CCoCode] = $Intake;
                    }
                    // echo "<pre>";
                    // print_r($ArrIntake);
                    // print_r($ArrCoCode);
                    // echo "</pre>";
                    ?>
                    <td style="text-align: center;vertical-align: middle;"><?echo $TotIntake;?></td>
                    <?php 
                    foreach ($ArrOfAllCourse as $key => $course)
                    {
                        if (in_array($course, $ArrCoCode))
                        {?>
                            <td style="text-align: center;vertical-align: middle;">
                                <!-- Displaying Branch -->
                                <?php //echo $key.' - '.$course; ?>
                                <table border="1" style="width: 100%;">
                                    <tr><th>Branch</th><th>Admission Count</th></tr>
                                    <?php
                                    $SelBranch = "SELECT CfCoId,CfBrId, Intake FROM cocolleges WHERE SnNo='$sel_session' AND CCoCode='$course' AND CfCgId='$CgId'";
                                    $ResBranch=fexecute($SelBranch);
                                    while($DataBranch=farray_fetch($ResBranch))
                                    {
                                        extract($DataBranch); 
                                        $BranchName = GetMasterName("branch",$CfBrId);
                                        $AdmCount=get_val("SELECT COUNT(a.StuId) as IntakeCnt FROM `TabStuPersonal` as a inner join `TabStuAcademic` as b on a.StuUniqId=b.StuUniqId where a.StuSnNo='$sel_session' and b.StuAcadCgId='$CgId' and b.StuAcadCoId='$CfCoId' AND b.StuAcadBrId='$CfBrId' and b.StuAcadBrId!='0' and b.StuAcadEmId!='0' and  a.StuStat='1' AND b.StuStat='1'","IntakeCnt");
                                        ?>
                                        <tr>
                                            <td style="text-align: center;vertical-align: middle;"><?php echo $BranchName;?></td>
                                            <td style="text-align: center;vertical-align: middle;"><?php echo $AdmCount;?></td>
                                        </tr>
                                        <?php

                                        // Array of admitted student count vertical summession
                                        $ArrAllClgCo[$course][] = $AdmCount;
                                    }
                                    ?>
                                </table>
                                <!-- Displaying Branch -->
                            </td>
                            <?php
                        }
                        else
                        {
                            ?>
                            <td style="text-align: center;vertical-align: middle;">-</td>
                            <?php
                        }
                    }
                    ?>
                    <td style="text-align: center;vertical-align: middle;">
                    <?php
                        echo $StudIntake=get_val("SELECT COUNT(a.StuId) as IntakeCnt FROM `TabStuPersonal` as a inner join `TabStuAcademic` as b on a.StuUniqId=b.StuUniqId where a.StuSnNo='$sel_session' and b.StuAcadCgId='$CgId' and b.StuAcadBrId!='0' and b.StuAcadEmId!='0' and  a.StuStat='1' AND b.StuStat='1'","IntakeCnt");

                        $AllClgStuIntake += $StudIntake;
                    ?>
                    </td>
                </tr>
                <?php
                // All colleges all course intake total
                $AllClgIntake += $TotIntake;
            }
        
            if($count==0)
            {
                ?>
                <tr>
                    <td style="text-align: center;color: red;" colspan="4">No Records Found...!</td>
                </tr>
                <?
            }
            else
            {
                ?>
                <tr>
                    <td style="text-align:right" colspan="2"><b>Total : </b></td>
                    <td style="text-align: center;vertical-align: middle;"><b><?echo $AllClgIntake; ?></b></td>
                    <?php
                        // echo "<pre>";
                        // print_r($ArrAllClgCo);
                        foreach ($ArrOfAllCourse as $key => $courses)
                        {
                            ?><td style="text-align: center;vertical-align: middle;"><?php echo $IntakeSum = array_sum($ArrAllClgCo[$courses]);?></td><?php
                        }
                    ?>
                    <td style="text-align: center;vertical-align: middle;"><?echo $AllClgStuIntake; ?></td>
                </tr>
                <?
            }
        ?>
    </tbody>
</table>
</body>
</html>