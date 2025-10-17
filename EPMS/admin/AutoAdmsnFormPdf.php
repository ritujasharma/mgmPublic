<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',15,15,50,10,10,5);
$mpdf->SetDisplayMode('fullpage');
$SnName=GetSnName($sel_session);
$ExmName=GetExmName($ExmId);
$CoName=GetMasterName('Courses',$sel_course);
$FacName=GetMasterName('Faculty',$sel_faculty);
$BrName=GetMasterName("branch",$sel_branch);
$EmName=GetMasterName('Exams',$EmId);

if($_SESSION['CgId'])
{
    $sel_college=$CgId;
}
$CgName=GetMasterName('Colleges',$sel_college);
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center"><h2>'.UNIVERSITY_NAME_HALLTICKET.'</h2><h5>'.$NaacDesc.'</h5><h4>Admission Form Filling Status</h4></td>
        </tr>
        <tr>
            <td  style="padding-top:5px;padding-bottom:5px;"><b>Academic Year :</b> '.$SnName.'</td>
            <td  style="padding-top:5px;padding-bottom:5px;"><b>Name of Examination :</b> '.$ExmName.'</td>  
        </tr>
        <tr>
            <td style="padding-top:5px;padding-bottom:5px;" ><b>Faculty :</b> '.$FacName.'</td>
            <td  style="padding-top:5px;padding-bottom:5px;"><b>Course :</b> '.$CoName.'</td>
        </tr>
        <tr>
            <td  style="padding-top:5px;padding-bottom:5px;" colspan="2"><b>College :</b> '.$CgName.'</td>
        </tr>
        <tr>
            <td style="padding-top:5px;padding-bottom:5px;"><b>Branch :</b> '.$BrName.'</td>
            <td style="padding-top:5px;padding-bottom:5px;"><b>Exam :</b> '.$EmName.'</td>
        </tr>
    </tbody>
</table>
';

$mpdf->SetHTMLHeader($header);

$footer = '<table width="100%" style="border:0px !important;margin-top:15%;">
<tr>
<td width="90%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$TimeStamp.'</td>
<td  style="font-size:11px !important; border:0px !important;">Page {PAGENO} of {nb}</td>

</tr>
</table>';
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
    $CurrentPg=basename($_SERVER['PHP_SELF']);
    if(in_array($CurrentPg,$CondPhpArrr))
    {
        $ExmSrNo=GetExmSrNo($ExmId);
        $Key=array_search($CurrentPg,$CondPhpArrr);
        $CondId=$CondIdsArrr[$Key];
        $WrkFlwId=CheckCondWrkFLwId($ExmSrNo,$EmId,$CondId);
        if($WrkFlwId=='')
        {
            die();
        }
    }
    
    if(SESSION_CALENDAR=="True")
    {
        DataEntryStat($ExmId, $EmId, "1", $CurrentDate, $ExtraParam, "0", "Admission Form Filling Date Is Closed...!");
    }
    
    $SqlExamSub="select EsId, EsName from ExamSub where EsType='S' and EsThPr='S' and EsEmId='$EmId' and EntryStat='1'";
    $ResExamSub=fexecute($SqlExamSub);
    while($GetExamSub=farray_fetch($ResExamSub))
    {
        extract($GetExamSub);

        if($EsOpCode=='' or $EsOpCode=='|' or $EsOpCode=='||'){ $EsOpCode='-11'; }

        $ArrOfEsId[]=$EsId;
        $ArrOfEsName[]=$EsName;
    }

    ?><br>
    <table border="1" width="100%" style="border-collapse: collapse;">
        <thead>
            <tr>
                <td nowrap width="05%" style="text-align:center;"><b>No.</b></td>
                <td nowrap width="10%" style="text-align:center;"><b>PR No.</b></td>
                <td nowrap width="35%" style="text-align:left;"><b>Student Name</b></td>
                <td nowrap width="30%" style="text-align:left;"><b>Appearing Subject</b></td>
                <td nowrap width="10%" style="text-align:center;"><b>Status</b></td>
            </tr>
        </thead>
        <tbody>
            <?
            if($_SESSION['CgId'])
            {
               $sel_college=$CgId;
            }

            $SqlCtStuWrkFlwElgMaster="select RgNo, FormStat, Extra1 from CtStuWrkFlwElgMaster where ExmId='$ExmId' and EmId='$EmId' and CgId='$sel_college' and WrkFlwId='2' and ElgStat='1' order by RgNo";
            $ResCtStuWrkFlwElgMaster=fexecute($SqlCtStuWrkFlwElgMaster);
            $count=0;
            while($DataCtStuWrkFlwElgMaster=farray_fetch($ResCtStuWrkFlwElgMaster))
            {
                extract($DataCtStuWrkFlwElgMaster);
                $MatchVal="|".$ExmId."=>1|";
                $Queryicrregnforms="select concat(Name,' ',Father,' ',CfLastName) as FullName,CfIsProv from icrregnforms where RgNo='$RgNo' and CfCoId='$sel_course' limit 1";
				$ResQueryicrregnforms=fexecute($Queryicrregnforms);
				$DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
				$StudName=$DataQueryicrregnforms['FullName'];
				$CfIsProv=$DataQueryicrregnforms['CfIsProv'];
                $PROV_PRN_IDENTIFIER='';
                
                if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
				{
					$PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
                }
                
                unset($ArrOfEfAppearEsId);
                unset($ArrOfEfAppearEsName);
                unset($PipeEfAppearEsName);
                $ArrOfEfAppearEsId=array_filter(array_unique(explode("|",$Extra1)));

                foreach($ArrOfEfAppearEsId as $SingleAppearEsId)
                {
                    if(in_array($SingleAppearEsId,$ArrOfEsId))
                    {
                        $IndexOfEsId=array_search($SingleAppearEsId,$ArrOfEsId);
                        $ArrOfEfAppearEsName[]=$ArrOfEsName[$IndexOfEsId];
                    }

                    $PipeEfAppearEsName=implode(", ",$ArrOfEfAppearEsName);
                }

                $EfStatus="<b><font color='red'>Form Generated</font></b>";
                $DontShow='False';
                if($FormStat=='1')
                {
                    $EfStatus="<b><font color='green'>Form Filled</font></b>";
                    $DontShow='True';
                }

                ?>
                <tr>
                    <td nowrap style="text-align:center;"><? echo ++$count; ?></td>
                    <td nowrap style="text-align:center;"><? echo $PROV_PRN_IDENTIFIER.$RgNo; ?></td>
                    <td nowrap style="text-align:left;"><? echo $StudName; ?></td>
                    <td nowrap style="text-align:left;"><? echo $PipeEfAppearEsName; ?></td>
                    <td nowrap style="text-align:center;"><? echo $EfStatus; ?></td>
                </tr>
                <?
            }
            if($count==0)
            {
                ?>
					<tr>
						<td style="text-align:center;color:red" colspan="4">No Records Found...!</td>
					</tr>
			    <?
            }
            ?>
        </tbody>
    </table>    
</body>
</html>
<?
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output(); 
exit;
?>