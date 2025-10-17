<?php
ob_start();
require_once("../shared/shared_files.php");
require_once("numtoword.php");

$login_id=$_SESSION['login_id'];
$CgId=$_SESSION['CgId'];

date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$curtdate=date('d/m/Y');

$SnName=GetSnName($sel_session);
$ExmName=GetExmName($ExmId);
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");

include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',10,10,45,20,10,10);
$mpdf->SetDisplayMode('fullpage');
$mpdf->setFooter("||Print Date: $TimeStamp");

$header='
<table  border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center" colspan="3">
                <h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3>
            </td>
        </tr>
    </tbody>
</table>
<table  border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center" colspan="3"><h3>Coursewise Total Students and Packets Summary</h3></td>
        </tr>
        <tr>
            <td  style="padding-top:10px;padding-bottom:10px;"><b>Academic Year :</b> '.$SnName.'</td>
            <td  style="padding-top:10px;padding-bottom:10px;"><b>Name Of Examination :</b> '.$ExmName.'</td>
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
define("Bunddle1", 30); define("Bunddle2", 15);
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
    input[type=text]
    { 
        width: 50px!important;
        height: 20px!important;
        border:0px;
    }
    </style>
</head>
<body>
<?
$BundleSize="select * from codes where CdType='BundleSize' order by CdSeq DESC";
$ResBunsize=fexecute($BundleSize);
unset($ArrCdId); unset($ArrCdDesc);
while($GetSize=farray_fetch($ResBunsize))
{
    extract($GetSize);
    $ArrCdId[]=$CdId;
    //krsort($ArrCdId);
    $ArrCdDesc[]=$CdDesc;
}
?>
<table border="1" width="100%" style="border-collapse: collapse;">
    <thead>
        <tr>
            <th style="text-align:center;vertical-align: middle;">SrNo</th>
            <th style="text-align:left;vertical-align: middle;">Course  Name</th>
            <th style="text-align:center;">Student</th>
            <th style="text-align:center;">10%</th>
            <?
            foreach($ArrCdId as $Key=>$SingleVal)
                {
                    $Size=$ArrCdDesc[$Key];
            ?>
                    <th style="text-align: center">Pkt-<?echo $Size;?></th>
            <?
                }
            ?>
        </tr>
    </thead>
    <tbody>
    	<?
        if ($sel_branch!="") 
        {
            $BranchCondi = " and CfBrId='$sel_branch'";
        }
        if ($EmId!="") 
        {
            $EmIdCondi = " and EmId='$EmId'";
        }
            $CourseSql = "SELECT * from Courses where CfFcId='$sel_faculty' and CfLevelId='$sel_level' and CfCoId='$sel_course' and EntryStat='1'";
            $ResCourseSql = fexecute($CourseSql);
            while($GetCourseSql = farray_fetch($ResCourseSql))
            {
                extract($GetCourseSql);

                $ExamSql ="SELECT * FROM `Exams` WHERE `CfCoId` = '$CfCoId' and EntryStat='1'  $BranchCondi $EmIdCondi";
                $ResExamSql = fexecute($ExamSql);
                unset($GetEmIdWiseStudCount);
                $TotPkt30 = "0";
                $TotPkt15 = "0";
                $EmId ="";
                while($GetExamSql = farray_fetch($ResExamSql))
                {
                    $EmId = $GetExamSql['EmId'];

                    ///$StudCountSql = "SELECT count(*) as StudCount FROM `ExamForms` where `SnNo`='$sel_session'  and `ExmId`='$ExmId' and `EfEmId`='$EmId' and EntryFlag='E'";

                    /*To Get CenterWise Students Count Based On Registration*/
                    $StudCountSql = "SELECT sum(No_of_students) as  StudCount FROM `CtAssign_student_th` WHERE SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EntryStat ='1'";
                   
                    $GetEmIdWiseStudCount[] = get_val($StudCountSql,"StudCount");

                    $BufferStudCount=get_val("select sum(distinct(BufferValue)) as BufferValue from ExmQpAnsChild where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and QpAnsType='$QpAnsMType' and QpAnsStat='1' and EntryStat='E' limit 1","BufferValue");

                    $QpAnsBundSql="select distinct(QpAnsBundCount) as QpAnsBundCount from ExmQpAnsChild where  SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and QpAnsType='$QpAnsMType' and QpAnsStat='1' and EntryStat='E'";

                    $ResQpAnsBundSql = fexecute($QpAnsBundSql);
                    unset($ArrQpAnsCount);
                    while($GetQpAnsBund = farray_fetch($ResQpAnsBundSql))
                    {
                        extract($GetQpAnsBund);
                        $ArrQpAnsCount[]= $QpAnsBundCount;
                    }
                   
                    unset($ArrQpAnsCount30);
                    unset($ArrQpAnsCount15);
                    foreach ($ArrQpAnsCount as $key => $QpAnsCount) 
                    {
                        $ExpQpAnsCount = explode("|", $QpAnsCount); //Count Value Of BunddleSize

                        $ArrQpAnsCount30[] = $ExpQpAnsCount[1];
                        $ArrQpAnsCount15[] = $ExpQpAnsCount[2];
                    }
                    $Pkt30 = array_sum($ArrQpAnsCount30);
                    $Pkt15 = array_sum($ArrQpAnsCount15);

                    $TotPkt30 = $TotPkt30 + $Pkt30;
                    $TotPkt15 = $TotPkt15 + $Pkt15;
                }
                $TotStudentCount = array_sum($GetEmIdWiseStudCount);
                if($TotStudentCount=="")
                {
                    $TotStudentCount = "0";
                }
        ?>
                <tr>
                    <td style="text-align: center"><?echo ++$Count; ?></td>      
                    <td style="text-align: left"><?echo $CoName;?></td>
                    <td style="text-align: center"><?echo $TotStudentCount?></td>
                    <td style="text-align: center"><? echo (int)$BufferStudCount; ?></td>
                    <td style="text-align: center"><?echo $TotPkt15?></td>
                    <td style="text-align: center"><?echo $TotPkt30?></td>
                </tr>
        <?  } ?>
        <?            
        if ($Count==0)
        {
        ?>
            <tr>
                <td style="text-align:center;color:red" colspan="6">No Records Found...!</td>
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