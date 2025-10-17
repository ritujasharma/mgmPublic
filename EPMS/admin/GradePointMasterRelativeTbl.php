<style type="text/css">
    table thead tr {
        background-color:#d8d6d4;
    }
    table thead th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<font color='red'>Note : It is assumed that, marks entry and result processing is completed for all the candidates and colleges before running this process.</font>
<?php
$SqlCheckAllResultProcessed="select EfId from ExamForms where ExmId=$ExmId and EfEmId=$EmId and EfPayStat='E' and EfCent!=0 and (ResProStat=0 or EfResult='H') limit 1";
$ResCheckAllResultProcessed=fexecute($SqlCheckAllResultProcessed);
$GetCheckAllResultProcessed=farray_fetch($ResCheckAllResultProcessed);
extract($GetCheckAllResultProcessed);
if($EfId){
    new_alert('fa fa-warning', 'WARNING', 'Kindly Process Result Of All Candidates...!', 'Red', 'close','','','','');
    exit();
}

$SqlExamSub="select EsId, EsName, EsPassMarks, EsMaxMarks from ExamSub where EsEmId=$EmId and EntryStat=1 and EsType='S'";
$ResExamSub=fexecute($SqlExamSub);
while($GetExamSub=farray_fetch($ResExamSub)){
    extract($GetExamSub);
    $ArrOfSubjectMaster[]=array("EsId"=>$EsId,"EsName"=>$EsName,"EsPassMarks"=>$EsPassMarks,"EsMaxMarks"=>$EsMaxMarks);
}

foreach($ArrOfSubjectMaster as $SingleSubjectMaster){
    $CounterSrNo=0;
    unset($ArrOfObtainedMarks);
    $DEsId=$SingleSubjectMaster['EsId'];
    $DEsPassMarks=$SingleSubjectMaster['EsPassMarks'];
    $DEsMaxMarks=$SingleSubjectMaster['EsMaxMarks'];
    $DEsName=$SingleSubjectMaster['EsName'];
    $TenPercentOfDEsMaxMarks=($DEsMaxMarks*10)/100;
    $SqlMarksMaster="select ObtMarks, Grace from CtStuMarksMaster where SnNo=$sel_session and ExmId=$ExmId and EsId=$DEsId and ChildEsId like '|$DEsId|' and ObtMarks>=$TenPercentOfDEsMaxMarks and EntryFlag='E'";
    $ResMarksMaster=fexecute($SqlMarksMaster);
    while($GetMarksMaster=farray_fetch($ResMarksMaster)){
        extract($GetMarksMaster);
        $ArrOfObtainedMarks[]=$ObtMarks+$Grace;
    }

    $HM_Marks=max($ArrOfObtainedMarks);
    //$LM_Marks=min($ArrOfObtainedMarks);
    $AM_Marks=round(array_sum($ArrOfObtainedMarks)/sizeof($ArrOfObtainedMarks));

    //we need to convert this marks into 100 if max marks is greater than or less than 100
    $HM=round((100 * $HM_Marks)/$DEsMaxMarks);
    //$LM=round((100 * $LM_Marks)/$DEsMaxMarks);
    $AM=round((100 * $AM_Marks)/$DEsMaxMarks);
    $PM=round((100 * $DEsPassMarks)/$DEsMaxMarks); //passing marks
 
	$ExceptionalCase1=false;
    if($AM>=70){
        //case 1
        $UI=($HM-$AM)/4; //upper increment
        $LD=($AM-$PM)/8; //lower decrement
        $BPGrade='BB'; //breaking point grade
        $Case=1;
		if($AM>86 and $AM<90){
			$ExceptionalCase1=true;
		}
    }elseif($AM<70 and $AM>=60){
        //case 2
        $UI=($HM-$AM)/6; //upper increment
        $LD=($AM-$PM)/6; //lower decrement
        $BPGrade='CC'; //breaking point grade
        $Case=2;
    }elseif($AM<60){
        //case 3
        $UI=($HM-$AM)/7; //upper increment
        $LD=($AM-$PM)/5; //lower decrement
        $BPGrade='CD'; //breaking point grade
        $Case=3;
    }

    $UI=round($UI); //upper increment round off
    $LD=round($LD); //lower decrement round off
    $JsonData=json_encode(array('SnNo'=>$sel_session,'ExmId'=>$ExmId,'EmId'=>$EmId,'EsId'=>$DEsId,'HM'=>$HM,'AM'=>$AM,'PM%'=>$PM,'UI'=>$UI,'LD'=>$LD,'Case'=>$Case,'BPGrade'=>$BPGrade));
    ?>
    <input type="hidden" name="HiddenEsIdDetailsArr[]" value='<?php echo $DEsId; ?>'>
    <input type="hidden" name="HiddenEsDetailsArr[]" value='<?php echo $JsonData; ?>'>
    <?php
    
    $UIForCalculation=$UI-1;
    $LDForCalculation=$LD-1;

    if($UIForCalculation<0){
        $UIForCalculation=0;
    }

    if($LDForCalculation<0){
        $LDForCalculation=0;
    }

    $ArrOfRelativeGradePointMaster=['EX','AA','AB','BB','BC','CC','CD','DD','DE','EE','FF'];
    $ArrOfRelativeGradePointMasterFrom=['91','NA','NA','NA','NA','NA','NA','NA','NA',$PM,'0'];
    $ArrOfRelativeGradePointMasterTo=['100','90','NA','NA','NA','NA','NA','NA','NA','NA',$PM-1];
    $ArrOfRelativeGradePointMasterPoints=['10','9.5','9','8.5','8.0','7.5','7','6.5','6.0','5','0'];
	
	if($ExceptionalCase1){
		$ArrOfRelativeGradePointMasterFrom[1]=$AM+1;
		$ArrOfRelativeGradePointMasterTo[1]=90;
		
		unset($ArrOfRelativeGradePointMaster[2]);
		unset($ArrOfRelativeGradePointMasterFrom[2]);
		unset($ArrOfRelativeGradePointMasterTo[2]);
		unset($ArrOfRelativeGradePointMasterPoints[2]);
	}
	
    $BPMarks=$AM;
    $FindIndexOfBPGrade=array_search($BPGrade,$ArrOfRelativeGradePointMaster);

    //code to assign breaking point criteria on the basis of case 1,2 & 3 BPGrade and Average Marks
    $ArrOfRelativeGradePointMasterTo[$FindIndexOfBPGrade]=$BPMarks;
    $ArrOfRelativeGradePointMasterFrom[$FindIndexOfBPGrade]=$BPMarks-$LDForCalculation;

    $UpperIncrementIndex=0;
    for($i=$FindIndexOfBPGrade-1;$i>=0;$i--){
        if($UpperIncrementIndex==0){
            $GradePointMasterFrom=$BPMarks+1;
            $GradePointMasterTo=$BPMarks+1+$UIForCalculation;
        }
        else{
            $GradePointMasterFrom=$GradePointMasterTo+1;
            $GradePointMasterTo=$GradePointMasterFrom+$UIForCalculation;
        }

        if($ArrOfRelativeGradePointMasterFrom[$i]=='NA'){
            $ArrOfRelativeGradePointMasterFrom[$i]=$GradePointMasterFrom;
        }
        
        if($ArrOfRelativeGradePointMasterTo[$i]=='NA'){
            $ArrOfRelativeGradePointMasterTo[$i]=$GradePointMasterTo;
        }
        
        $UpperIncrementIndex++;
    }

    $LowerDecrementIndex=0;
    for($i=$FindIndexOfBPGrade+1;$i<=10;$i++){
        if($LowerDecrementIndex==0){
            $GradePointMasterTo=$BPMarks-$LDForCalculation-1;
            $GradePointMasterFrom=$GradePointMasterTo-$LDForCalculation;
        }
        else{
            $GradePointMasterTo=$GradePointMasterFrom-1;
            $GradePointMasterFrom=$GradePointMasterTo-$LDForCalculation;
        }

        if($ArrOfRelativeGradePointMasterFrom[$i]=='NA'){
            $ArrOfRelativeGradePointMasterFrom[$i]=$GradePointMasterFrom;
        }
        
        if($ArrOfRelativeGradePointMasterTo[$i]=='NA'){
            $ArrOfRelativeGradePointMasterTo[$i]=$GradePointMasterTo;
        }
        
        $LowerDecrementIndex++;
    }
    ?>
    <table class="table responsive">
        <thead>
            <tr>
                <th width="40%" style='text-align:left'>Subject : <?php echo $DEsName; ?></th>
                <th width="12%" style='text-align:left'>Passing Marks : <?php echo $PM; ?></th>
                <th width="12%" style='text-align:left'>Highest Marks : <?php echo $HM; ?></th>
                <th width="12%" style='text-align:left'>Average Marks : <?php echo $AM; ?></th>
                <!-- <th width="10%" style='text-align:left'>Lowest Marks : <?php //echo $LM; ?></th> -->
                <th width="12%" style='text-align:left'>Upper Increment : <?php echo $UI; ?></th>
                <th width="12%" style='text-align:left'>Lower Decrement : <?php echo $LD; ?></th>
            </tr>
        </thead>
    </table>
    <table class="table responsive" style="margin-top:-18px;margin-bottom:20px;">
        <thead>
            <tr>
                <th style='text-align:center'>Sr No.</th>
                <th style='text-align:center'>From Marks</th>
                <th style='text-align:center'>To Marks</th>
                <th style='text-align:center'>Grade Points</th>
                <th style='text-align:center'>Grade</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach($ArrOfRelativeGradePointMaster as $GrdPointIndex => $SingleGrade){
            ?>
            <tr>
                <td style='text-align:center'><?php echo ++$CounterSrNo; ?></td>
                <td style='text-align:center'><?php echo $MarksFrom=$ArrOfRelativeGradePointMasterFrom[$GrdPointIndex]; ?></td>
                <td style='text-align:center'><?php echo $MarksTo=$ArrOfRelativeGradePointMasterTo[$GrdPointIndex]; ?></td>
                <td style='text-align:center'><input type="text" name="HidGradePointArr[]" value="<?php echo $ArrOfRelativeGradePointMasterPoints[$GrdPointIndex]; ?>"></td>
                <td style='text-align:center'><input type="text" name="HidGradeArr[]" value="<?php echo $SingleGrade; ?>"></td>
                <input type="hidden" name="HidEsIdArr[]" value="<?php echo $DEsId; ?>">
                <input type="hidden" name="HidMarksFromArr[]" value="<?php echo $MarksFrom; ?>">
                <input type="hidden" name="HidMarksToArr[]" value="<?php echo $MarksTo; ?>">
                
            </tr>
            <?php
            }
            ?>
        </tbody>
</table>
    <?php
}
?>
<script>
    $("#btn_save_rg").prop("disabled",false);
</script>