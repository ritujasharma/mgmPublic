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
$CoName=GetMasterName("Courses",$sel_course);
$BrName=GetMasterName("branch",$sel_branch);
$QpAnsTypeNm = get_val("SELECT CdDesc FROM `codes` WHERE `CdType`='QpAnsType' and CdId='$QpAnsMType' limit 1","CdDesc");

include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','L','','',10,10,45,20,10,10);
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
            <td align="center" colspan="4"><h3>'.$QpAnsTypeNm.'Paper Packets Summary</h3></td>
        </tr>
        <tr>
            <td  style="padding-top:10px;padding-bottom:10px;"><b>Academic Year :</b> '.$SnName.'</td>
            <td  style="padding-top:10px;padding-bottom:10px;"><b>Name Of Examination :</b> '.$ExmName.'</td>
        
            <td  style="padding-top:10px;padding-bottom:10px;"><b>Course :</b> '.$CoName.'</td>
            <td  style="padding-top:10px;padding-bottom:10px;"><b>Branch :</b> '.$BrName.'</td>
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
<?php
$BundleSize="select * from codes where CdType='BundleSize' order by CdSeq DESC";
$ResBunsize=fexecute($BundleSize);
$NoOfPckt = mysqli_num_rows($ResBunsize);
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
            <th style="text-align:center;vertical-align: middle;" rowspan="2">SrNo</th>
            <th style="text-align:center;vertical-align: middle;" rowspan="2">Center Code</th>
            <th style="text-align:left;vertical-align: middle;" rowspan="2">Center  Name</th>
            <th style="text-align:center;" rowspan="2">No.of Student</th>
            <th style="text-align:center;" rowspan="2">Examination Date</th>
            <th style="text-align:center;" rowspan="2">Subjects</th>
            <th style="text-align:center;" rowspan="2">Subject Code</th>
            <th style="text-align:center;" colspan="<?php echo $NoOfPckt;?>">Question Packets</th>
            <th style="text-align:center;" rowspan="2">Ver I</th>
            <th style="text-align:center;" rowspan="2">Ver II</th>
            <th style="text-align:center;" rowspan="2">Ver III</th>
            <th style="text-align:center;" rowspan="2">Ver IV</th>
        </tr>
        <tr>
            <?php
            foreach($ArrCdId as $Key=>$SingleVal)
                {
                    $Size=$ArrCdDesc[$Key];
            ?>
                    <th style="text-align: center"><?php echo $Size;?></th>
            <?
                }
            ?>
        </tr>
    </thead>
    <tbody>
        <?php
            $CenterSql ="SELECT DISTINCT(CenterId) as EfCent FROM `CtAssign_student_th` where `SnNo`='$sel_session'  and `ExmId`='$ExmId' and FacId='$sel_faculty'  and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EntryStat='1' order by EfCent ASC";
            $ResCenterSql = fexecute($CenterSql);
            while($GetCenter = farray_fetch($ResCenterSql))
            {
                $EfCent = $GetCenter['EfCent'];
                $CollegeCode=get_val("select CgCode from Colleges where CgId='$EfCent' limit 1", "CgCode");
                $CollegeName=get_val("select CgName from Colleges where CgId='$EfCent' limit 1", "CgName");
            
                /*To Get CenterWise Students Count Based On Registration*/
                $StudCountSql = "SELECT sum(No_of_students) as  StudCount FROM `CtAssign_student_th` WHERE SnNo='$sel_session' and ExmId='$ExmId' and FacId='$sel_faculty'  and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CenterId='$EfCent' and EntryStat ='1'";

                $GetCenterWiseStudCount = get_val($StudCountSql,"StudCount");

                $SqlTimeTbl="SELECT EsId,Paper,Date_sr_no,Ver1,Ver2,Ver3,Ver4 from CtTimeTable where `SnNo` = '$sel_session' AND `ExmId` = '$ExmId' AND `FcId` = '$sel_faculty' AND `CoId` = '$sel_course' AND `BrId` = '$sel_branch' AND `EmId`='$EmId'";
                $ResTimeTbl=fexecute($SqlTimeTbl);
                $NoOfRows = mysqli_num_rows($ResTimeTbl);
                $NoOfRows = $NoOfRows+1;
                unset($ArrOfGetDate);
                unset($ArrOfEsName);
                unset($ArrOfEsCode);
                unset($ArrOfPaperName);
                unset($ArrOfPaperCode);
                unset($ArrOfVer1);
                unset($ArrOfVer2);
                unset($ArrOfVer3);
                unset($ArrOfVer4);
                unset($ExplodeQpAnsBund);
                while($GetTimeTbl = farray_fetch($ResTimeTbl))
                {
                    extract($GetTimeTbl);

                    $GetCtDate=get_val("select date_of_exam from CtDateMaster where SnNo='$sel_session' and ExmId='$ExmId' and sr_no='$Date_sr_no'","date_of_exam");
                    $ArrOfGetDate[$Date_sr_no]=date("d/m/Y", strtotime($GetCtDate));

                    $ArrOfEsName[$Date_sr_no]=get_val("select EsName from ExamSub where EsId='$EsId' limit 1","EsName");
                    $ArrOfEsCode[$Date_sr_no]=get_val("select EsCode from ExamSub where EsId='$EsId' limit 1","EsCode");

                    $ArrOfPaperName[$Date_sr_no]=get_val("select EsName from ExamSub where EsId='$Paper'","EsName");
                    $ArrOfPaperCode[$Date_sr_no]=get_val("select EsThPr from ExamSub where EsId='$Paper'","EsThPr");

                
                    $GetQpAnsMstId = get_val("SELECT QpAnsMId FROM `ExmQpAnsMaster` where SnNo='$sel_session' and ExmId='$ExmId' and  CgId='$EfCent' and QpAnsMType='$QpAnsMType' and QpAnsMExamDt='$Date_sr_no' and QpAnsMStat='1' and EntryStat='E' limit 1","QpAnsMId");

                    $GetQpAnsBund=get_val("SELECT QpAnsBundCount from ExmQpAnsChild where QpAnsMId='$GetQpAnsMstId' and SnNo='$sel_session' and ExmId='$ExmId' and  CgId='$EfCent' and EmId='$EmId' and EsId='$EsId'  and Paper='$Paper' and QpAnsType='$QpAnsMType' and QpAnsStat='1' and EntryStat='E' limit 1 ","QpAnsBundCount");
                    ///$ExplodeQpAnsBund = array_values(array_filter(explode("|", $GetQpAnsBund)));
                    $ExplodeQpAnsBund[$Date_sr_no] = array_values(array_filter(explode("|", $GetQpAnsBund)));

                    $ArrOfVer1[$Date_sr_no]=$Ver1;
                    $ArrOfVer2[$Date_sr_no]=$Ver2;
                    $ArrOfVer3[$Date_sr_no]=$Ver3;
                    $ArrOfVer4[$Date_sr_no]=$Ver4;
                }
        ?>
                <tr>
                    <td style="text-align: center" rowspan="<?php echo $NoOfRows; ?>"><?php echo ++$Count;?></td>      
                    <td style="text-align: center;" rowspan="<?php echo $NoOfRows; ?>"><?php echo $CollegeCode;?></td>
                    <td style="text-align: left" rowspan="<?php echo $NoOfRows; ?>"><?php echo $CollegeName;?></td>
                    <td style="text-align: center" rowspan="<?php echo $NoOfRows; ?>"><?php echo $GetCenterWiseStudCount?></td>
                </tr>
                 <?php
                foreach ($ArrOfGetDate as $key => $GetDate) 
                {
                    $EsName = $ArrOfEsName[$key];
                    $EsCode = $ArrOfEsCode[$key];

                    $PaperName = $ArrOfPaperName[$key];
                    $PaperCode = $ArrOfPaperCode[$key];

                    $Ver1 = $ArrOfVer1[$key];
                    $Ver2 = $ArrOfVer2[$key];
                    $Ver3 = $ArrOfVer3[$key];
                    $Ver4 = $ArrOfVer4[$key];

                    $SingleQpAnsBund = $ExplodeQpAnsBund[$key];
                    //krsort($SingleQpAnsBund);
                    ?>
                        <tr>
                            <td><?php echo $GetDate;?></td>
                            <td><?php echo $EsName." ".$PaperName;?></td>
                            <td><?php echo $EsCode;?></td>
                            <?php
                            foreach($ArrCdId as $Key=>$SingleVal)
                            {
                                ///$Pkt=$ExplodeQpAnsBund[$Key];
                                $Pkt=$SingleQpAnsBund[$Key];
                                if($Pkt==""){$Pkt="0";}
                                ?>
                                    <td style="text-align: center"><?php echo $Pkt;?></td>
                                <?php
                            }
                            ?>
                            <td style="text-align: center"><?php echo $Ver1;?></td>
                            <td style="text-align: center"><?php echo $Ver2;?></td>
                            <td style="text-align: center"><?php echo $Ver3;?></td>
                            <td style="text-align: center"><?php echo $Ver4;?></td>
                        </tr>
                    <?php
                }
                ?>
        <?php  } ?>
         <?php            
        if ($Count==0)
        {
            $ColCount = 11+$NoOfPckt;
        ?>
            <tr>
                <td style="text-align:center;color:red" colspan="<?php echo $ColCount;?>">No Records Found...!</td>
            </tr>
        <?php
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