<?
$XLMode="True";
//http://192.168.1.151:81/muhs_edps/shared/MarksWebService.php?Barcode=000010009001&Marks=81&EvalType=E1&AuthKey=ReactToPhpHandshake#
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");


$AuthKey=$_REQUEST['AuthKey']; //Authentication Key By CheckApp
$Barcode=$_REQUEST['Barcode']; //Barcode Value
$Marks=$_REQUEST['Marks']; //Marks Given By The Examiner
$EvalType=$_REQUEST['EvalType']; //Evaluation Type E1, E2....

// Data Validation and Data Sanitization Mukesh 08-02-24
$defaultErrorMsg = "Auth Key, Marks, Barcode and Evaluation Type Is Compulsory";

$Barcode = str_replace(' ', '', strtoupper($Barcode));

$EvalType = ($EvalType == 'E1' ? 'E1' : ($EvalType == 'E2' ? 'E2' : ($EvalType == 'E3' ? 'E3' : ($EvalType == 'E4' ? 'E4' : null))));

$enteredMarksType = '';
$Marks = strtoupper($Marks);
if (preg_match('/[A-Za-z]/', $Marks) && !preg_match('/[!@$&$#$%^*()+=\-\[\]\';,.\/{}|":<>?~\\\\]/', $Marks)) {
	$enteredMarksType = 'letter';
} elseif (preg_match('/^[0-9]*(\.[0-9]{0,2})?$/', $Marks) && !preg_match('/[!@$&$#$%^*()+=\-\[\]\';,\/{}|":<>?~\\\\]/', $Marks)) {
	$enteredMarksType = 'number';
}

if (!ctype_alnum($Barcode)) {
	$defaultErrorMsg = "Invalid Barcode. Alpha Numeric Barcode Only...!";
}
if ($EvalType == '' || $EvalType == null || $EvalType != 'E1' || $EvalType != 'E2' || $EvalType != 'E3' || $EvalType != 'E4') {
	$defaultErrorMsg = "Invalid Eval Type, E1, E2, E3, E4 Only...!";
}
if ($Marks <= 0 || $enteredMarksType == 'letter') {
	$defaultErrorMsg = 'Invalid Marks. Minus(-) Marks is Not Allowed, More Than 2 Decimal is not Allowed...!';
} 
if ($AuthKey!='ReactToPhpHandshake'){
	$defaultErrorMsg = "Invalid AuthKey";
}
// End of Data Validation and Data Sanitization

if($AuthKey=='ReactToPhpHandshake' and $Barcode!='' and ctype_alnum($Barcode) and $Marks!='' and $enteredMarksType != 'letter' and in_array($EvalType,array('E1','E2','E3','E4')))
{
    require_once("../shared/BarcodeFunctions.php");
    extract($_POST);

    $ArrayOfStudInfo=decode($Barcode); //function from BarcodeFunctions.php
    //print_r($ArrayOfStudInfo);
    $Lisence=$ArrayOfStudInfo[0]; //license key for CheckApp use only
    $ExmInfo=$ArrayOfStudInfo[1]; //Examination Info Short Key from CtStuMarkMaster Table
    $FormNo=$ArrayOfStudInfo[2]; //Student Form No from icrregnforms table
    $PlTmplt=$ArrayOfStudInfo[3]; //PL Template Id for CheckApp use only
	
    $SqlCheckMarkMaster="select SnNo, SnSrNo, ExmId, ExmSrNo, EmId, EsId, ChildEsId from CtStuMarkMaster where MarksId='$ExmInfo' limit 1";
    $ResCheckMarkMaster=fexecute($SqlCheckMarkMaster);
    $DataCheckMarkMaster=farray_fetch($ResCheckMarkMaster);
    extract($DataCheckMarkMaster);

    $ArrayChildEsId=array_filter(explode('|',$ChildEsId));
    $Index=sizeof($ArrayChildEsId);
    $EndOfSeq=$ArrayChildEsId[$Index];

    $SqlStudDetails="select EfCgId, AfId, EfId, EfRollNo, EfRgId from ExamForms where EfFormNo='$FormNo' and SnNo='$SnNo' and ExmId='$ExmId' and EfEmId='$EmId' limit 1";
    $ResStudDetails=fexecute($SqlStudDetails);
    $DataStudDetails=farray_fetch($ResStudDetails);
    extract($DataStudDetails);
	if($EfId=='')
	{
		$InvalidEntry='True';
		$Error="Invalid Barcode";
		$Status="False";
	}
	else
	{
		$SqlExamMaster="select EsPassMarks, EsMaxMarks, EsConfig from ExamSub where EsId='$EndOfSeq' limit 1";
		$ResExamMaster=fexecute($SqlExamMaster);
		$DataExamMaster=farray_fetch($ResExamMaster);
		extract($DataExamMaster);
		$DecodedEsConfig=json_decode($EsConfig);
        $DontMarkFailIfAbsent=$DecodedEsConfig[0]->DontMarkFailIfAbsent;

		if($DontMarkFailIfAbsent==1 and $Marks=='AB'){ $Marks="0"; }

		if($EsMaxMarks<$Marks)
		{ 
			//echo "Obtained Marks Should Be Less Than ". $EsMaxMarks ."...!";
			$InvalidEntry='True';
			$Error="Obtained Marks Should Be Less Than ". $EsMaxMarks;
			$Status="False";
		}
		else
		{
			if($EsPassMarks>$Marks) { $PassFailStat='0'; }
			else { $PassFailStat='1'; }
			$SqlInsertMarks="insert into `CtStuMarkEntry` (`MarksId`, `CgId`, `AfId`, `EfId`, `Marks`, `PassFailStat`, `EvalType`, `EntryFlag`, `EntryUser`, `EntryTime`) 
			VALUES ('$ExmInfo', '$EfCgId', '$AfId', '$EfId', '$Marks', '$PassFailStat', '$EvalType', 'E', '-1', '$CurrentTime')";
			$ResInsertMarks=fexecute($SqlInsertMarks);

			$ArrayOfEvaluations=['E1','E2','E3','E4'];
			foreach($ArrayOfEvaluations as $SingleEvalType)
			{
				$GetAllMarksArr[]=get_val("select Marks from CtStuMarkEntry where MarksId='$ExmInfo' and AfId='$AfId' and EvalType='$SingleEvalType' order by Id desc limit 1","Marks");
			}

			$FinalMarks=max($GetAllMarksArr);
			if($EsPassMarks>$FinalMarks) { $PassFailStat='0'; }
			else { $PassFailStat='1'; }

			//Function To Insert Student Marks...
			$ResInsCtStuMarkEntry=InsertMarks($SnNo, $SnSrNo, $ExmId, $ExmSrNo, $EmId, $EsId, $ChildEsId, $ChildSeq, $EfCgId, $EfRgId, $AfId, $EfId, $FinalMarks, $EsPassMarks, $EsMaxMarks, $Grace, $PassFailStat, '-1', $TimeStamp, $ThfMarks, $IsReval, 'Y', 'N');
			$GroupMasters=GroupDetails($SnNo,$ExmId,$ExmSrNo,$EmId);
			$ArrayOfSubIntExtId=SubjectIntExtId($EmId,'E');
			MarksCalculation($SnNo,$SnSrNo,$ExmId,$ExmSrNo,$EmId,$EsId,$EndOfSeq,$ChildEsId,$EfRgId,$AfId,$EfId,$EfCgId,$CurrentTime,'-1',$GroupMasters,'I',$ArrayOfSubIntExtId);
			
			if($ResInsertMarks and $ResInsCtStuMarkEntry)
			{
				//return True;
				$Status="True";
				$Error="Query Executed";
			}
			else
			{
				//return False;
				$Status="False";
				$Error="Query Execution Failed";
			}
		}
	}
	
    $HeaderName=GetHeaderName($ChildEsId,'0','1');
    $ReturnArray[]=$Status;
    $ReturnArray[]=$ExmId;
    $ReturnArray[]=$EsId;
    $ReturnArray[]=$ChildEsId;
    $ReturnArray[]=$EfRollNo;
    $ReturnArray[]=$HeaderName;
    $ReturnArray[]=$Error;
    $ReturnArray[]=$TimeStamp;
    echo json_encode($ReturnArray);
}
else
{
    $ReturnArray[]="False";
    $ReturnArray[]=$Barcode;
    $ReturnArray[]=$Marks;
    $ReturnArray[]=$EvalType;
    $ReturnArray[]=$TimeStamp;
	$ReturnArray[]=$defaultErrorMsg;
    echo json_encode($ReturnArray);
}
$LogString=array("Table"=>"CtStuMarksMaster",$ReturnArray);
$LogFileName="CheckAppMarksLogs.txt";
$Module="CheckAppMarks";
CreateErrorLog($LogFileName,$Module,$LogString);

if($ReturnArray[0]=='False')
{
	TEXT_MSG('9960663654','CheckApp Api Fail => '.json_encode($ReturnArray));
	TEXT_MSG('9769015921','CheckApp Api Fail => '.json_encode($ReturnArray));
	TEXT_MSG('9820294917','CheckApp Api Fail => '.json_encode($ReturnArray));
}
?>