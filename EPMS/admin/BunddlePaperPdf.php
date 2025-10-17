<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,50,10,10,10);
$mpdf->SetDisplayMode('fullpage');
$mode= $_REQUEST['mode'];
$SnName=GetSnName($sel_session);
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
$colg_name=get_val("select CgName from Colleges where CgId='$sel_center' limit 1", "CgName");
$co_name=get_val("select CoName from Courses where CfCoId='$sel_course' limit 1", "CoName");
$br_name=get_val("select branch_name from branch where CfBrId='$sel_branch' limit 1", "branch_name");
$BundleSize="select * from codes where CdType='BundleSize' order by CdSeq DESC";
$ResBunsize=fexecute($BundleSize);
unset( $ArrCdId); unset($ArrCdDesc);
while($GetSize=farray_fetch($ResBunsize))
{
    extract($GetSize);
    $ArrCdId[]=$CdId;
    $ArrCdDesc[]=$CdDesc;
}
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center" colspan="4"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>'.$colg_name.'</h4><br><h4>Question Paper / Answersheet Packing List</h4></td>
        </tr>
        <tr>
            <td  style="padding-top:10px;padding-bottom:10px;"><b>Academic Year :</b> '.$SnName.'</td>
            <td  style="padding-top:10px;padding-bottom:10px;"><b>Faculty :</b> '.$faculty_name.'</td>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Course :</b> '.$co_name.'</td>
            <td  style="padding-top:10px;padding-bottom:10px;"><b>Branch :</b> '.$br_name.'</td>
           
            <td  style="padding-top:10px;padding-bottom:10px;"><b>Print Date :</b> '.$TimeStamp.'</td>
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
define("Bunddle1", 30); define("Bunddle2", 15);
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
<table border="1" width="100%" style="border-collapse: collapse;">
<thead>
<tr>
    <td width="3%" style="text-align: center"><b>Sr No</b></td>
    <td style="text-align: center"><b>Date</b></td>
    <td style="text-align: center"><b>Time</b></td>
    <td style="text-align: center"><b>Session</b></td>
    <td><b>Subject Name</b></td>
    <td style="text-align: center"><b>Subject Code</b></td>
    <td width="7%" style="text-align: center"><b>Student Count</b></td>
    <?foreach($ArrCdId as $Key=>$SingleVal)
    {
        $Size=$ArrCdDesc[$Key];
        ?>
        <td style="text-align: center"><b><?echo $Size;?></b></td>
        <?
    }?> 
</tr>
</thead>
<tbody>
        <?
        $SqlTimeTbl="select * from CtTimeTable where SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId'";
        $ResTimeTbl=fexecute($SqlTimeTbl);
        $Count=0;
        unset($ArrTotNoOf30); unset($ArrTotNoOf15);
        while($GetTimeTbl=farray_fetch($ResTimeTbl))
        {
            extract($GetTimeTbl);
            $GetCtDate=get_val("select date_of_exam from CtDateMaster where SnNo='$SnNo' and ExmId='$ExmId' and sr_no='$Date_sr_no'","date_of_exam");
            $GetDate=date("d/m/Y", strtotime($GetCtDate));
          
            $SqlTime="select * from CtTimeMaster where SnNo='$sel_session' and ExmId='$ExmId' and SrNo='$Time_sr_no'";
            $ResTime=fexecute($SqlTime);
            $GetTime=farray_fetch( $ResTime);
            extract($GetTime);

            $GetSession=get_val("select CdDesc from codes where CdType='Exm_Sessn' and CdCode='$Exm_session' limit 1","CdDesc");
            $GetSub=get_val("select EsName from ExamSub where EsEmId='$EmId' and EsStrId='$sel_branch' and EsId='$EsId'","EsName");
            $GetSubCode=get_val("select EsCode from ExamSub where EsEmId='$EmId' and EsStrId='$sel_branch' and EsId='$EsId'","EsCode");
            $GetStuCnt=get_val("select No_of_students from CtAssign_student_th where SnNo='$sel_session' and FacId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CenterId='$sel_center' and ExmId='$ExmId' limit 1","No_of_students");
            $GetBufferValue=get_val("select BufferValue from ExmQpAnsChild where SnNo='$sel_session' and ExmId='$ExmId' and CgId='$sel_center' and EmId='$EmId'","BufferValue");
            $ExtraStudCnt=round(($GetBufferValue/100)*$GetStuCnt);
            $StudCnt= $GetStuCnt+$ExtraStudCnt;
        ?>
        <tr>
            <td  style="text-align: center"><?echo ++$Count;?></td>
            <td><?echo $GetDate." (".date("l", strtotime($GetCtDate)).")" ;?></td>
            <td style="text-align: center"><?echo $Stime ." To " .$Etime ;?></td>
            <td style="text-align: center"><?echo $GetSession;?></td>
            <td><?echo $GetSub;?></td>
            <td style="text-align: center"><?echo $GetSubCode;?></td>
            <td style="text-align: center"><?echo $StudCnt;?></td>
		<?
			$RemStudCnt=$StudCnt; unset($ArrNoOfPackets);
            foreach($ArrCdId as $Key=>$SingleVal)
            {
                $BundleSize=$ArrCdDesc[$Key];
				// echo "<br>".$RemStudCnt;
				if($RemStudCnt>0)
				{
					if($RemStudCnt<$BundleSize){ $RemStudCnt=$BundleSize; }
					$NoOfPackets=$RemStudCnt/$BundleSize;   
					$NoOfPackets=intval($NoOfPackets); 
					$RemStudCnt=$RemStudCnt-($BundleSize*$NoOfPackets);
					$ArrNoOfPackets[]=$NoOfPackets;
				}
				else
				{
					$NoOfPackets=0;
				}
				
		?>
				<td style="text-align: center"><?echo $NoOfPackets ;?></td>
		<?
            }
            //echo "|". implode("|",$ArrNoOfPackets)."|";
            $GetQPAnsBunCnt=get_val("select QpAnsBundCount from ExmQpAnsChild  where SnNo='$sel_session' and ExmId='$ExmId' and CgId='$sel_center' and EmId='$EmId'","QpAnsBundCount");
            $Arr[]=$GetQPAnsBunCnt;
            $Bundle=explode('|', $GetQPAnsBunCnt);
            $ArrTotNoOf30[]=$Bundle[1];
            $ArrTotNoOf15[]=$Bundle[2];
		?>
        </tr>
      <?}
      if($Count==0)
      {
        ?> <tr><td style="text-align:center;color:red" colspan="11">No Records Found...!</td> </tr>
        <script>$("#Entpdf").prop("disabled", true);</script><?
      }
      ?>
    </tbody>
</table>
<br>
<div style="width:20%; float: right;">
<table border="1" style="border-collapse: collapse;">
    <thead>
    <tr>
        <td rowspan="2"><b>Packet Summary</b></td>
        <?foreach($ArrCdId as $Key=>$SingleVal)
            {
             $Size=$ArrCdDesc[$Key];
             ?>
             <td style="text-align: center"><b><?echo $Size;?></b></td>
             <?
            }?>
        <td style="text-align: center"><b>Total</b></td>
    </tr>
    </thead>
    <tbody>
    <tr>
        
        <td style="text-align: center"><?echo $Bun30=array_sum($ArrTotNoOf30);?></td>
        <td style="text-align: center"><?echo $Bun15=array_sum($ArrTotNoOf15);?></td>
        <td style="text-align: center"><?echo $Total=$Bun30+$Bun15;?></td>
    </tr>
    </tbody>
</table>
</div>
</body>
</html>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML(utf8_encode($html)); 
$mpdf->Output();
?>