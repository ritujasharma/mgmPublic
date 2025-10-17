<?
//echo "<br>".$ThfMode;
//echo "<br>".$ThfMarks;
//echo "<br>".$ThfEsCount;
//echo "<br>".$ThfSubjectMaster;
//echo "<br>".$ThfMarksComb;
//echo "<br>".$ThfId;

//Exploding array of THF EsId and EsId of External Theory
$ArrOfThfExtEsIds=explode("*",$ThfSubjectMaster);

//Exploding array of pipe separated EsId and pipe separated External Theory
$ArrOfThfSubEsId=array_filter(explode("@",$ArrOfThfExtEsIds[0])); // Array of Subject EsId
$ArrOfThfExtEsId=array_filter(explode("@",$ArrOfThfExtEsIds[1])); //Array of External Theory Auto Id
$ArrOfThfExtChildEsId=array_filter(explode("@",$ArrOfThfExtEsIds[2])); //Array of ChildEsId to update or add the marks 
$ArrOfThfMarksCombRaw=explode("|",$ThfMarksComb); //Array fo THF Marks Combination

//To filter blank space from array
foreach($ArrOfThfMarksCombRaw as $SingleThfMarks)
{
    if($SingleThfMarks!='')
    {
        $ArrOfThfMarks[]=$SingleThfMarks;
    }
}

//print_r($ArrOfThfSubEsId);
//print_r($ArrOfThfExtEsId);
//print_r($ArrOfThfMarks);
//print_r($ArrOfThfExtChildEsId);
$ArrayIndex=0;
$ThfProcess=0;
foreach($ArrayOfAdmEsId as $SingleThfAdmEsId)
{
    $ThfMarks=$ArrOfThfMarks[$ArrayIndex]; //Thf Marks applied to subject
    $ArrayIndex++;
    
    if(in_array($SingleThfAdmEsId,$ArrayOfEfAprEsId) and $ThfMarks!='' and $ThfMarks!='0')
    {
        $SingleThfAdmEsId; //EsId to which THF is applicable
        $ThfMarks; //THF marks applicable to EsId
        $IndexOfThfSubject=array_search($SingleThfAdmEsId,$ArrOfThfSubEsId); //Index of subject in THF subject array to get the external theory id which we have passed to function
        $GetThExtId=$ArrOfThfExtEsId[$IndexOfThfSubject]; //By using index retrieved above, we are fetching EsId of external theory head to apply the THF
        $ChildEsId=$ArrOfThfExtChildEsId[$IndexOfThfSubject]; //By using index retrieved above, we are fetching EsId of external theory head to apply the THF

        $SqlExtThMarks="select SnNo, SnSrNo, ExmId, EmId, EsId, ObtMarks, PassMarks, MaxMarks from CtStuMarksMaster where ExmId='$ExmId' and EsId = '$SingleThfAdmEsId' and ChildEsId='$ChildEsId' order by MarksId desc limit 1";
        $ResExtThMarks=fexecute($SqlExtThMarks);
        $GetExtThMarks=farray_fetch($ResExtThMarks);
        extract($GetExtThMarks);
        
        $FinalMarks=$ObtMarks+$ThfMarks;
        if($MaxMarks>=$FinalMarks)
        {
            $ThfProcess=1;
            if($PassMarks>$FinalMarks) { $PassFailStat='0'; }
            else { $PassFailStat='1'; }

            //Function To Insert Student Marks...
            $ResInsCtStuMarkEntry=InsertMarks($SnNo, $SnSrNo, $ExmId, $ExmSrNo, $EmId, $EsId, $ChildEsId, $ChildSeq, $EfCgId, $EfRgId, $AfId, $EfId, $FinalMarks, $PassMarks, $MaxMarks, $Grace, $PassFailStat, '-1', $CurrentTime,$ThfMarks);
            
            //Function to club the marks to upper head
            MarksCalculation($SnNo,$SnSrNo,$ExmId,$ExmSrNo,$EmId,$EsId,$GetThExtId,$ChildEsId,$EfRgId,$AfId,$EfId,$EfCgId,$CurrentTime,'-1',$GroupMasters,'I',$ArrayOfSubIntExtId);
        }
    }
}

//Update ExamForms
//echo "<br>".$SqlUpdExmForm="update ExamForms set EfThfFlag='$ThfId' where EfId='$EfId' limit 1";
//$ResUpdExmForm=fexecute($SqlUpdExmForm);
?>