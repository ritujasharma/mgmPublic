<?php
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$SnName=GetSnName($sel_session);
ob_start();
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A3-L','','',10,10,65,20,10,10);
$mpdf->SetDisplayMode('fullpage');

echo $header='
<table  border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center">
                <h2>'.UNIVERSITY_NAME_HALLTICKET.'</h2>
            </td>
        </tr>
         <tr>
        	<td>Academic Year : '.$SnName.'</td>
            <td align="center"><h2>College Wise Course Wise Admission Count Report</h2></td>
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
$mpdf->setFooter("||Print Date: $TimeStamp");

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
        font-size:10px;
        padding:2px !important;
        padding-left:05px !important;
    }
    </style>
</head>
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
                    <td style="text-align:center"><?echo ++$count;?></td>
                    <td style="text-align:left"><?echo $CgName;?></td>
                    <?php
                    unset($TotIntake);
                    // unset($ArrIntake);
                    unset($ArrCoCode);
                    // unset($ArrBrId);
                    $SqlAllCourse = "SELECT Intake,CCoCode,CfBrId from cocolleges where CfCgId='$CgId' AND SnNo='$sel_session' ORDER BY CCoCode";
                    $ResAllCourse=fexecute($SqlAllCourse);
                    while($DataAllCourse=farray_fetch($ResAllCourse))
                    {
                        extract($DataAllCourse); 
                        $TotIntake = $TotIntake+$Intake;
                        $ArrCoCode[] = $CCoCode;

                        // $ArrIntake[$CCoCode] = $Intake;
                        //$ArrBrId[] = $CCoCode.'-'.$CfBrId.'-'.$Intake;
                    }
                    // echo "<pre>";
                    // print_r($ArrIntake);
                    // print_r($ArrCoCode);
                    // print_r($ArrBrId);
                    // echo "</pre>";
                    ?>
                    <td class="text-center bold-font"><?echo $TotIntake;?></td>
                    <?php 
                    foreach ($ArrOfAllCourse as $key => $course)
                    {
                        if (in_array($course, $ArrCoCode))
                        {?>
                            <td class="text-center">
                                <!-- Displaying Branch -->
                                <?php //echo $key.' - '.$course; ?>
                                <table>
                                    <tr><th>Branch</th><th>Admission Count</th></tr>
                                    <?php
                                    $SelBranch = "SELECT CfCoId,CfBrId, Intake FROM cocolleges WHERE SnNo='$sel_session' AND CCoCode='$course' AND CfCgId='$CgId'";
                                    $ResBranch=fexecute($SelBranch);
                                    while($DataBranch=farray_fetch($ResBranch))
                                    {
                                        extract($DataBranch); 
                                        $BranchName = GetMasterName("branch",$CfBrId);
                                        // echo "SELECT COUNT(a.StuId) as IntakeCnt FROM `TabStuPersonal` as a inner join `TabStuAcademic` as b on a.StuUniqId=b.StuUniqId where a.StuSnNo='$sel_session' and b.StuAcadCgId='$CgId' and b.StuAcadCoId='$CfCoId' AND b.StuAcadBrId='$CfBrId' and b.StuAcadBrId!='0' and b.StuAcadEmId!='0' and  a.StuStat='1' AND b.StuStat='1'";
                                        $AdmCount=get_val("SELECT COUNT(a.StuId) as IntakeCnt FROM `TabStuPersonal` as a inner join `TabStuAcademic` as b on a.StuUniqId=b.StuUniqId where a.StuSnNo='$sel_session' and b.StuAcadCgId='$CgId' and b.StuAcadCoId='$CfCoId' AND b.StuAcadBrId='$CfBrId' and b.StuAcadBrId!='0' and b.StuAcadEmId!='0' and  a.StuStat='1' AND b.StuStat='1'","IntakeCnt");
                                        ?>
                                        <tr>
                                            <td><?php echo $BranchName;?></td>
                                            <td class="text-center bold-font"><?php echo $AdmCount;?></td>
                                        </tr>
                                        <?php
                                        // Array for vertical summation of course.
                                        // $ArrAllClgCo[$course][] = $Intake;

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
                            <td class="text-center">-</td>
                            <?php
                        }
                    }
                    ?>
                    <td class="text-center adm-count">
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
                    <td style="text-align:center;color:red" colspan="4">No Records Found...!</td>
                </tr>
                <?
            }
            else
            {
                ?>
                <tr>
                    <td style="text-align:right" colspan="2"><b>Total : </b></td>
                    <td class="text-center"><b><?echo $AllClgIntake; ?></b></td>
                    <?php
                        // echo "<pre>";
                        // print_r($ArrAllClgCo);
                        foreach ($ArrOfAllCourse as $key => $courses)
                        {
                            ?><td class="text-center"><?php echo $IntakeSum = array_sum($ArrAllClgCo[$courses]);?></td><?php
                        }
                    ?>
                    <td class="text-center"><?echo $AllClgStuIntake; ?></td>
                </tr>
                <?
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