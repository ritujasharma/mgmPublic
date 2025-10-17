<style>
table, th, td {
    border: 1px solid black;
    border-collapse: collapse;
    padding: 5px;
}
table tr td{font-size:12px;}
</style>
<?
ini_set('max_execution_time', '30000'); //300 seconds = 5 minutes
ini_set('display_errors', 1);
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','LEGAL-L','','',5,5,60,25,10,10);
$mpdf->useSubstitutions = false; 
$mpdf->simpleTables = true;
$mpdf->SetDisplayMode('fullpage');
$mpdf->useSubstitutions = false; 
$mpdf->simpleTables = true;

extract($_POST);
if($_SESSION['CgId']==""){
    $CgId=$sel_college;
}
$AcadSesName=GetSnName($sel_session);
$ExmName=GetExmName($ExmId);
$FacName=GetMasterName('Faculty',$sel_faculty);
$CoName=GetMasterName('Courses',$sel_course);
$BrName=GetMasterName('branch',$sel_branch);
$EmName=GetMasterName('Exams',$EmId);
$CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1",'CgName');
$ExmSrNo=GetExmSrNo($ExmId);

$SqlSubMaster="select EsId, EsName, EsMaxMarks from ExamSub where EsEmId='$EmId' and EntryStat='1' and EsType='S'";
$ResSubMaster=fexecute($SqlSubMaster);
while($GetSubMaster=farray_fetch($ResSubMaster))
{
    extract($GetSubMaster);
    $ArrOfEsIdss[]=$EsId;
    $ArrOfEsName[]=$EsName;

    if(SHOW_MARKS_MODE=='INTEGER')
    {
        $EsMaxMarks=intval($EsMaxMarks);
    }
    
    $ArrOfMaxMarks[]=$EsMaxMarks;
}

if(NAAC_CAPTION=='True')
{
   $NaacDesc= NaacCaption($sel_session); 
}
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
    <td align="center"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><h5>'.$NaacDesc.'</h5><h4>'.$CgName.'</h4><h4>Marks Dashboard</h4></td>
</tr>
</tbody>
</table>
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td width="20%" ><b>Academic Year: </b>'.$AcadSesName.'</td>
    <td width="30%" ><b>Name Of Examination: </b>'.$ExmName.'</td>
</tr>
<tr>
    <td width="30%" ><b>Faculty: </b>'.$FacName.'</td>
    <td width="50%" ><b>Course: </b>'.$CoName.'</td>	
</tr>
<tr>
	<td><b>Branch: </b>'.$BrName.'</td>
    <td><b>Exam : </b>'.$EmName.'</td>
</tr>
</tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td width="33.33%" align="left" style="font-size:12px !important; border:0px;">Print Date:'.$TimeStamp.'</td>
        <td width="13.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);
?>
<table border='1' style="border-collapse: collapse;width:100%;">
        <tr>
            <th style="text-align:center">No.</th>
            <th style="text-align:center">PR No.</th>
            <th style="text-align:center">Seat No.</th>
            <th style="text-align:left">Candidate Name</th>
            <th style="text-align:left">Failed Subjects</th>
            <th style="text-align:center">Marks Obtained</th>
            <th style="text-align:center">Total Marks</th>
        </tr>
        <?
		$sql="select a.RgNo, a.FormStat, a.CgId, a.EmId, b.EfRollNo, b.EfAprEsId, b.EfPasEsId from CtStuWrkFlwElgMaster as a inner join ExamForms as b on a.ExmId=b.ExmId and a.EmId=b.EfEmId and a.RgNo=b.EfRgId where a.SnNo='$m_sel_session' and a.ExmId='$ExmId' and a.EmId='$EmId' and a.WrkFlwId='5' and a.ElgStat='1' and EfResult='F' $ConditionCgId order by b.EfRollNo";
        $Result=fexecute($sql);
        while($Data=farray_fetch($Result))
        {
            extract($Data);
            
            $ArrOfAppearEsId=array_filter(array_unique(explode("|",$EfAprEsId)));
            $ArrOfPassedEsId=array_filter(array_unique(explode("|",$EfPasEsId)));
            unset($ArrOfFailedEsId);
            unset($ArrOfFailedEsName);
            unset($ArrOfFailedChildEsId);
            unset($ArrOfObtMarks);
            unset($ArrOfFinalObtMarks);
            unset($ArrOfEsMaxMarks);
            unset($ArrOfFinalMaxMaxks);
            unset($ArrOfObtMarksEsId);

            foreach($ArrOfAppearEsId as $SingleAppearEsId)
            {
                if(!in_array($SingleAppearEsId,$ArrOfPassedEsId))
                {
                    $ArrOfFailedEsId[]=$SingleAppearEsId;
                    $ArrOfFailedChildEsId[]="|".$SingleAppearEsId."|";
                    $IndexOfEsId=array_search($SingleAppearEsId,$ArrOfEsIdss);
                    $ArrOfFailedEsName[]=$ArrOfEsName[$IndexOfEsId];
                    $ArrOfEsMaxMarks[]=$ArrOfMaxMarks[$IndexOfEsId];
                }
            }

            $SqlStudMarks="select ObtMarks, EsId from CtStuMarksMaster where ExmId='$ExmId' and EmId='$EmId' and RgNo='$RgNo' and EsId IN  ( '" . implode($ArrOfFailedEsId, "', '") . "' ) and ChildEsId IN ( '" . implode($ArrOfFailedChildEsId, "', '") . "' )";
            $ResStudMarks=fexecute($SqlStudMarks);
            while($GetStudMarks=farray_fetch($ResStudMarks))
            {
                extract($GetStudMarks);
                if($ObtMarks=="-11.11")
                {
                    $ObtMarks="AB";
                }

                if(SHOW_MARKS_MODE=='INTEGER' and $ObtMarks!='AB')
                {
                    $ObtMarks=intval($ObtMarks);
                }
                
                $ArrOfObtMarks[]=$ObtMarks;
                $ArrOfObtMarksEsId[]=$EsId;
            }
           
            foreach($ArrOfFailedEsId as $MyIndex => $SingleFailedEsId1)
            {
                if(in_array($SingleFailedEsId1,$ArrOfObtMarksEsId))
                {
                    $Index2=array_search($SingleFailedEsId1,$ArrOfObtMarksEsId);
                    $ArrOfFinalObtMarks[]=$ArrOfObtMarks[$Index2];
                }
                else 
                {
                    $ArrOfFinalObtMarks[]='NA';
                }
                $ArrOfFinalMaxMaxks[]=$ArrOfEsMaxMarks[$MyIndex];
            }

            $Queryicrregnforms="select concat(Name,' ',Father,' ',CfLastName) as FullName, CfIsProv from icrregnforms where RgNo='$RgNo' and CfCoId='$sel_course' limit 1";
            $ResQueryicrregnforms=fexecute($Queryicrregnforms);
            $DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
            $StudName=$DataQueryicrregnforms['FullName'];
            $CfIsProv=$DataQueryicrregnforms['CfIsProv'];
            $PROV_PRN_IDENTIFIER='';
            
            if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
            {
                $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
            }
            
        ?>
        <tr>
            <td style="text-align:center;vertical-align:middle;"><?echo ++$Count;?></td>
            <td style="text-align:center;vertical-align:middle;"><? echo $PROV_PRN_IDENTIFIER.$RgNo; ?></td>
            <td style="text-align:center;vertical-align:middle;"><? echo $EfRollNo; ?></td>
            <td style="vertical-align:middle"><? echo $StudName; ?></td>
            <td><? 
                foreach($ArrOfFailedEsName as $SingleFailedEsName)
                {
                    echo $SingleFailedEsName."<br>";
                }
            ?></td>
            <td style="text-align:center"><? 
                foreach($ArrOfFinalObtMarks as $MyIndex2 => $ObtainedMarks)
                {
                    echo $ObtainedMarks."<br>";
                }
            ?></td>
            <td style="text-align:center"><? 
                foreach($ArrOfFinalObtMarks as $MyIndex2 => $ObtainedMarks)
                {
                    echo $ArrOfFinalMaxMaxks[$MyIndex2]."<br>";
                }
            ?></td>
        </tr>
        <? } ?>
</table>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>