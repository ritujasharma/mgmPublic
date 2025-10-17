<?
$JqueryInclude='1';
require_once("../shared/shared_files.php");
extract($_POST);
header("Content-type: application/vnd.ms-excel; name='excel'");
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=StudentMarks.xls");  
header("Pragma: no-cache");  
header("Expires: 0");
$AcadSesName=GetSnName($sel_session);
$ExmName=GetExmName($ExmId);
$FacName=GetMasterName('Faculty',$sel_faculty);
$CoName=GetMasterName('Courses',$sel_course);
$BrName=GetMasterName('branch',$sel_branch);
$EmName=GetMasterName('Exams',$EmId);

    $SqlSubject="SELECT * FROM `ExamSub` where EsEmId='$EmId'  and EsType='S' and EntryStat='1'";
    $SubRes=fexecute($SqlSubject);unset($ArrOfThEsMaxMarks);unset($ArrOfPrEsMaxMarks);unset($ArrOFSubName);unset($ArrOFEsIdHead);unset($ArrOFEsNameHead);unset($ArrOFHd);
    while ($SubData=farray_fetch($SubRes)) 
    {
        extract($SubData);
        $ArrOFSubName[]=$EsName;
        $SqlStudent="select a.EfRollNo, a.EfRgId,a.EfCgCode from ExamForms as a inner join CtStuWrkFlwElgMaster as b on a.EfRgId=b.RgNo and a.EfEmId=b.EmId and a.ExmId=b.ExmId where a.EfEmId='$EmId' and b.EmId='$EmId' and a.EfAprEsId like '%|$EsId|%' and b.Extra1 like '%|$EsId|%' and b.WrkFlwId='5' and b.ElgStat='1' order by a.EfRollNo ASC";
        $ResStudent=fexecute($SqlStudent);unset($ArrOfRgNo);unset($ArrOfRollNo);
        while($GetStudent=farray_fetch($ResStudent))
        {
            extract($GetStudent);
            $ArrOfRgNo[]=$EfRgId;
            $ArrOfRollNo[]=$EfRollNo;
            $ArrOfCgCode[]=$EfCgCode;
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
    
$SqlFetchMarks="select ObtMarks, RgNo,ChildEsId from CtStuMarksMaster where ExmId='$ExmId' and EmId='$EmId' and ChildEsId IN ('" . implode($ArrOfEsSectionChildEsId, "', '") . "' ) and EntryFlag='E' and RgNo IN ( '" . implode($ArrOfRgNo, "', '") . "' )";  //, 
$ResFetchMarks=fexecute($SqlFetchMarks);//unset($ArrOfObtMarks);unset($ArrOfSetting);unset($ArrOfChildEsId);
while($GetFetchMarks=farray_fetch($ResFetchMarks))
{
    extract($GetFetchMarks);
    $ArrOfChildEsId[]=$ChildEsId;
    $ArrOfMarksRgNo[]=$RgNo;
    $ArrOfSetting[]=$RgNo."-".$ChildEsId;
    $ArrOfObtMarks[]=$ObtMarks;
}
if ($ThExType=='IN') 
{
	$Cols=2;
    
}
elseif ($ThExType=='EX') 
{
	$Cols=3;
    
}
?>
<style type="text/css"> .color-red{ color: red !important; } </style>
<table id="myTable" width="100%" class="table table-hover abc" style="border:2px solid rgba(0,0,0,0.87)">
    <?php 
    if(PARAM_CONFIG_MODE=="MGM")
    {
        ?><tr nowrap><th colspan="<? echo $Cols; ?>" style="text-align:Center"><?php echo UNIVERSITY_NAME; ?></th></tr><?
    }
    ?>
    <tr nowrap><th colspan="<? echo $Cols; ?>" style="text-align:Center">Academic Session : <? echo $AcadSesName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $Cols; ?>" style="text-align:Center">Name of Examination : <? echo $ExmName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $Cols; ?>" style="text-align:Center">Faculty : <? echo $FacName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $Cols; ?>" style="text-align:Center">Course : <? echo $CoName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $Cols; ?>" style="text-align:Center">Branch : <? echo $BrName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $Cols; ?>" style="text-align:Center">Exam : <? echo $EmName; ?></th></tr>
</table>
<br><br><br>
<table id="myTable" border='1' class="table table-hover abc" style="border:2px solid rgba(0,0,0,0.87)">
    <thead>
        <tr>
            <th rowspan="2">College Code</th>
            <th>Seat No.</th>
            <th style="text-align:left;" rowspan="3">PR No.</th>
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
        </tr>
        <tr>

	    	<th style="text-align: right;">Max Marks  ==></th>
            <?
            foreach ($ArrOfThEsMaxMarks as $Thkey => $ThMaxMrk) 
            {
            ?>
	    	<th colspan="<?echo $Cols;?>" style="text-align: center;" ><?echo $ThMaxMrk; ?></th>
            
            <?}?>
    	</tr>
      
    </thead>
    <tbody>
        <?
        foreach ($ArrOfRgNo as $Rgkey => $SingleRgNo) 
        {
            
        ?>
        <tr>
            <td style="text-align:center;"><?php echo $ArrOfCgCode[$Rgkey];?></td>
            <td><?echo $ArrOfRollNo[$Rgkey];?></td>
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
			<td style="text-align: center;" colspan="<?echo $Cols;?>" style="text-align: center;"><? echo $ShoMarks; ?></td>
			<?
			}
			?>
			<td colspan="2"></td>
        </tr>
        <?}?>
    </tbody>
</table>
