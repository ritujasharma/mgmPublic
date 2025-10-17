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
$mpdf=new mPDF('win-1252','A4','','',10,10,45,10,10,10);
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
            <td align="center" colspan="3"><h3>Statistical Information of Subjectwise Total Students and Packets</h3></td>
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
    $ArrCdDesc[]=$CdDesc;
}
?>
<table border="1" width="100%" style="border-collapse: collapse;">
    <thead>
        <tr>
        	<th style="text-align:center;vertical-align: middle;">SrNo</th>
            <th style="text-align:left;vertical-align: middle;">Course  Name</th>
            <th style="text-align:left;vertical-align: middle;">Subject Name</th>
            <th style="text-align:center;">Exam Date</th>
            <th style="text-align:center;">Time</th>
            <th style="text-align:center;">Code</th>
            <th style="text-align:center;">Ver-I</th>
            <th style="text-align:center;">Ver-II</th>
            <th style="text-align:center;">Ver-III</th>
            <th style="text-align:center;">Ver-IV</th>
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
            <th style="text-align:center;">CAP-30</th>
            <th style="text-align:center;">CAP-15</th>
            <th style="text-align:center;">Total Print MCQ (A)</th>
            <th style="text-align:center;">Total Print SAQ LAQ (B+C)</th>
        </tr>
    </thead>
    <tbody>
    	<?
            $CourseSql = "SELECT * from Courses where CfFcId='$sel_faculty' and CfLevelId='$sel_level' and EntryStat='1'";
            $ResCourseSql = fexecute($CourseSql);
            while($GetCourseSql = farray_fetch($ResCourseSql))
            {
                extract($GetCourseSql);
                $ArrCoId[] = $CfCoId;
            }
            $ImplodeCoId = implode(",", $ArrCoId);
            $CourseIdCondi = " and CoId IN($ImplodeCoId)";

            $TimeTblSql ="SELECT * from CtTimeTable  where SnNo='$m_sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and  Verified ='FS' and delete_stat!='delete' $CourseIdCondi order by CoId ";
            $ResTimeTbl = fexecute($TimeTblSql);
            $Count=0; 
            while($rows=farray_fetch($ResTimeTbl))
            {   
                $auto_id=$rows['id'];
                $date_sr_no=$rows['Date_sr_no'];
                $Ver1=$rows['Ver1'];
                $Ver2=$rows['Ver2'];
                $Ver3=$rows['Ver3'];
                $Ver4=$rows['Ver4'];
                $CAP_30=$rows['CAP_30'];
                $CAP_15=$rows['CAP_15'];
                $Remark=$rows['Remark'];
                $EmId=$rows['EmId'];

                $date_value=get_val("select date_of_exam from ". TABLE_DATE_MASTER ." where sr_no='$date_sr_no' and SnNo='$m_sel_session' and ExmId='$ExmId'","date_of_exam"); 
                if($date_value=='')
                {
                    $day='';
                }
                else
                {
                    $day=date('l', strtotime($date_value));
                }

                $newDate = date("d-m-Y", strtotime($date_value));
                $Time_sr_no=$rows['Time_sr_no'];
                
                $Stime=get_val("select Stime from ". TABLE_TIME_MASTER ." where SrNo='$Time_sr_no' and SnNo='$m_sel_session' and ExmId='$ExmId'","Stime"); 
                $Etime=get_val("select Etime from ". TABLE_TIME_MASTER ." where SrNo='$Time_sr_no' and SnNo='$m_sel_session' and ExmId='$ExmId'","Etime"); 

                $EsId=$rows['EsId'];        
                $sub_name=get_val("select EsName from ". TABLE_EXAMSUB ." where EsId='$EsId'","EsName");

                $paper_id=$rows['Paper'];
                $paper_name=get_val("select EsName from ". TABLE_EXAMSUB ." where EsId='$paper_id'","EsName");
                $paper_code=get_val("select EsThPr from ". TABLE_EXAMSUB ." where EsId='$paper_id'","EsThPr");

                if ($paper_name=='Not Applicable' or $paper_name=='NA' or $paper_name=='') 
                {
                    $paper_name="";
                }
                else
                {
                    $paper_name='-'.$paper_name;
                }

                if ($paper_code=='Not Applicable' or $paper_code=='NA' or $paper_code=='') 
                {
                    $paper_code="";
                }
                else
                {   
                    $paper_code='-'.$paper_code;
                }

                if ($m_sel_course!='') 
                {
                    $course=get_val("select CoName from Courses where CfCoId='$m_sel_course' limit 1","CoName");
                }
                else
                {
                    $CoId=$rows['CoId'];
                    $course=get_val("select CoName from Courses where CfCoId='$CoId' limit 1","CoName");
                }

                $sub_code=get_val("select EsCode from ". TABLE_EXAMSUB ." where EsId='$EsId'","EsCode");
                $EmId1=$rows['EmId'];
                if ($EmId=='') 
                {
                    $EmName=GetEmName($EmId1);
                }

                $EsPprId = $EsId."_".$paper_id;
                
                $StudentCount=get_val("select count(*) as No_of_students from ExamForms where SnNo='$sel_session'  and ExmId='$ExmId' and EfAprEsId like '%$EsId%'","No_of_students");

                $BufferStudCount=get_val("select sum(distinct(BufferValue)) as BufferValue from ExmQpAnsChild where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and QpAnsStat='1' and EntryStat='E' limit 1","BufferValue");

                $QpAnsBundSql = "select QpAnsBundType,QpAnsBundCount from ExmQpAnsChild where  SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and QpAnsStat='1' and EntryStat='E'";
                $ResQpAnsBundSql = fexecute($QpAnsBundSql);
                unset($ArrQpAnsCount30);
                unset($ArrQpAnsCount15);
                while($GetQpAnsBund = farray_fetch($ResQpAnsBundSql))
                {
                    extract($GetQpAnsBund);
                    $ExpQpAnsCount = explode("|", $QpAnsBundCount);

                    $ArrQpAnsCount30[] = $ExpQpAnsCount[1];
                    $ArrQpAnsCount15[] = $ExpQpAnsCount[2];
                }
                $Pkt30 = array_sum($ArrQpAnsCount30);
                $Pkt15 = array_sum($ArrQpAnsCount15);

                $TotMCQ = 30*$Pkt30 + 15*$Pkt15;
                $TotSLAQ = $TotMCQ + 30*$CAP_30;
        ?>
                <tr>
                    <td><?echo ++$Count; ?></td>      
                    <td><?echo $course?></td> 
                    <td><?echo $sub_name.$paper_name; ?></td>                             
                    <td><?echo $newDate. " (". $day .")"; ?></td>                    
                    <td><?echo $Stime.' to '.$Etime; ?></td>
                    <td><?echo $sub_code.$paper_code; ?></td>
                    <td><?echo $Ver1?></td>
                    <td><?echo $Ver2?></td>
                    <td><?echo $Ver3?></td>
                    <td><?echo $Ver4?></td>
                    <td><?echo $StudentCount?></td>
                    <td><?echo (int)($BufferStudCount); ?></td>
                    <td><?echo $Pkt30?></td>
                    <td><?echo $Pkt15?></td>
                    <td><?echo $CAP_30?></td>
                    <td><?echo $CAP_15?></td>
                    <td><?echo $TotMCQ?></td>
                    <td><?echo $TotSLAQ?></td>
                </tr>
        <?  } ?>
        <?            
        if ($Count==0)
        {
        ?>
            <tr>
                <td style="text-align:center;color:red" colspan="19">No Records Found...!</td>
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