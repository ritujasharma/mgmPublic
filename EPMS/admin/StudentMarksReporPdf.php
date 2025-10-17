<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',15,15,60,25,15,10);
$mpdf->SetDisplayMode('fullpage');
//$mpdf->setFooter("||Print Date: $TimeStamp");
$SnName=GetSnName($sel_session);
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
$ExmName=GetExmName($ExmId);
$EmName=GetEmName($EmId);
$CoName=GetMasterName("Courses",$sel_course);
$BrName=GetMasterName("branch",$sel_branch);
$ShId=GetShId($sel_session,$ExmId,$EmId);
$Batch_date=date("d-M-Y");
if($_SESSION['CgId']==""){
    $CgId=$sel_college;
}
$CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
if ($ThExType=='IN') 
{
    $Cols=2;
    $HeadName1="Internal Assessment";
}
elseif ($ThExType=='EX') 
{
    $Cols=3;
    $HeadName1="External Assessment";
}
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
    <td align="center" colspan="3"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>'.$HeadName1.'</h4></td>
</tr>
<tr>
    <td width="20%" ><b>Academic Year: </b>'.$SnName.'</td>
    <td width="40%" ><b>Name Of Examination: </b>'.$ExmName.'</td>
    <td width="40%" ><b>Course: </b>'.$CoName.'</td>
    
</tr>

<tr>
    <td colspan="2" ><b>Branch: </b>'.$BrName.'</td>
    <td colspan="2" ><b>Exam : </b>'.$EmName.'</td>
    
</tr>
<tr>
    <td colspan="4">Colllege:<h5>'.$CgName.'</h5></td>
    
</tr>
</tbody>
</table><br><br><br><br><br><br>
';
$mpdf->SetHTMLHeader($header);
?>
<style type="text/css">
    #tdh {height: 20px;}
</style>

<?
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
<html>
<head>
<style type="text/css">
    table thead tr {
        background-color:#d8d6d4;
    }
    table thead th {
        font-size:10px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:10px;
        padding:4px !important;
        padding-left:05px !important;
    }
</style>
</head>
<body>
<?
    $SqlSubject="SELECT * FROM `ExamSub` where EsEmId='$EmId'  and EsType='S' and EntryStat='1'";
    $SubRes=fexecute($SqlSubject);unset($ArrOfThEsMaxMarks);unset($ArrOfPrEsMaxMarks);unset($ArrOFSubName);unset($ArrOFEsIdHead);unset($ArrOFEsNameHead);unset($ArrOFHd);
    while ($SubData=farray_fetch($SubRes)) 
    {
        extract($SubData);
        $ArrOFSubName[]=$EsName;
        $SqlStudent="select a.EfRollNo, a.EfRgId from ExamForms as a inner join CtStuWrkFlwElgMaster as b on a.EfRgId=b.RgNo and a.EfEmId=b.EmId and a.ExmId=b.ExmId where a.EfEmId='$EmId' and b.EmId='$EmId' and a.EfAprEsId like '%|$EsId|%' and b.Extra1 like '%|$EsId|%' and b.WrkFlwId='5' and b.CgId='$sel_college' and b.ElgStat='1' order by a.EfRollNo ASC";
        $ResStudent=fexecute($SqlStudent);unset($ArrOfRgNo);unset($ArrOfRollNo);
        while($GetStudent=farray_fetch($ResStudent))
        {
            extract($GetStudent);
            $ArrOfRgNo[]=$EfRgId;
            $ArrOfRollNo[]=$EfRollNo;
        }
        $SqlExamSub="select EsId as EsId2 from ExamSub where EsParent='$EsId' and EsType='E' and EntryStat='1' and EsThPr='$ThExType'";
        $ResExam=fexecute($SqlExamSub);
        
        while ($ExamData=farray_fetch($ResExam)) 
        {
            extract($ExamData);
            $ArrOFHd[]=$EsId2;
            $SqlHead="select EsId as EsId3,EsThPr as EsThPr3,EsMaxMarks as EsMaxMarks3,EsName as EsNameHead from ExamSub where EsParent='$EsId2' and EsType='H' and EntryStat='1'";
            $ResHead=fexecute($SqlHead);
            while ($HeadData=farray_fetch($ResHead)) 
            {
                extract($HeadData);
                $ArrOfEsSectionChildEsId[]=GetChildEsId($EsId3,'');
                $ArrOFEsNameHead[]=$EsNameHead;
                $ArrOFEsIdHead[]=$EsId3;
                $ArrOfThEsMaxMarks[]=$EsMaxMarks3;
            }
        }
    }
    
$SqlFetchMarks="select ObtMarks, RgNo,ChildEsId from CtStuMarksMaster where ExmId='$ExmId' and EmId='$EmId' and ChildEsId IN ('" . implode($ArrOfEsSectionChildEsId, "', '") . "' ) and EntryFlag='E' and RgNo IN ( '" . implode($ArrOfRgNo, "', '") . "' ) "; //, 
$ResFetchMarks=fexecute($SqlFetchMarks);//unset($ArrOfObtMarks);unset($ArrOfSetting);unset($ArrOfChildEsId);
while($GetFetchMarks=farray_fetch($ResFetchMarks))
{
    extract($GetFetchMarks);
    $ArrOfChildEsId[]=$ChildEsId;
    $ArrOfMarksRgNo[]=$RgNo;
    $ArrOfSetting[]=$RgNo."-".$ChildEsId;
    $ArrOfObtMarks[]=$ObtMarks;
}

?>

<table border="1" width="100%" style="border-collapse: collapse;">
    <thead>
        <tr>
             <th rowspan="2" style="text-align:left;">Seat No.</th>
            <th style="text-align:left;">PRN No.</th>
            <?
            foreach ($ArrOFSubName as $Eskey => $SubName) 
            {
                
            ?>
            <th colspan="<?echo $Cols;?>" style="text-align: center;"><?echo $SubName;?></th>
            <?}?>
            <th >Remarks</th>
        </tr>
        <tr>
            <th rowspan="2"></th>
            <?
            foreach ($ArrOFEsIdHead as $key => $EsdHead) 
            {
                ?><th colspan="<?echo $Cols;?>" style="text-align: center;"><?echo $ArrOFEsNameHead[$key]; ?> </th><?
            }
            ?>
            <th colspan="2"></th>
        </tr>
        <tr>

            <th style="text-align: left;">Max Marks  ==></th>
            <?
            foreach ($ArrOfThEsMaxMarks as $Thkey => $ThMaxMrk) 
            {
            ?>
            <th colspan="<?echo $Cols;?>" style="text-align: center;"><?echo $ThMaxMrk; ?></th>
            
            <?}?>
            <th></th>
        </tr>
      
    </thead>
    <tbody>
          <?
        foreach ($ArrOfRgNo as $Rgkey => $SingleRgNo) 
        {
            
        ?>
        <tr>
            <td style="text-align:left;"><?echo $ArrOfRollNo[$Rgkey];?></td>
            <td style="text-align:left;"><?echo $SingleRgNo; ?></td><?
            foreach($ArrOFEsIdHead as $Index3 => $SingleSectionId)
            {

                $CheckForChildEsId=$SingleRgNo."-".$ArrOfEsSectionChildEsId[$Index3];
                if(in_array($CheckForChildEsId,$ArrOfSetting))
                {
                    $SettingIndex=array_search($CheckForChildEsId,$ArrOfSetting);
                    $ShoMarks=$ArrOfObtMarks[$SettingIndex];
                    if($ShoMarks=='-11' or $ShoMarks=='-11.11')
                    {
                        $ShoMarks='AB';
                    }
                    if($ShoMarks=='-12')
                    {
                        $ShoMarks='NA';
                    }
                }
                else
                {
                    $ShoMarks='No Entry';
                }
                //$ArrOfToTal[]=$ShoMarks;
            ?>
            <td style="text-align: center;" colspan="<?echo $Cols;?>"><? echo $ShoMarks; ?></td>
            <?
            }
            ?>
            <td colspan="2"></td>
        </tr>
        <?}?>
    </tbody>
</table>

</body>
</html>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>