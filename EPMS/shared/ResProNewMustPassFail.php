<?php
//$ArrOfAllMarks[]="*".$MarksEsType."*".$MarksId."*".$EsId."*".$ChildEsId."*".$ObtMarks."*".$MaxMarks."*".$PassMarks."*".$PassFailStat."*".$MarksExmId."*".$MarksEsThPr."*".$MarksDist."*".$EsCredit."*".$PipeChildEsThPr."*".$ChildSeq."*".$EsPSubId."*".$Grace."*".$SGrace."*".$ThfMarks."*";

//If student has passed must pass subjects then only he is able to pass respective subject. Else, status of respective subject is set to fail and credits also set to zero.
$BenefitOfMustPassFail=false;
foreach($ArrOfChildEsType as $PFIndex => $PFStatChildEsType)
{
    $UpdateStatusAsFailForRespectiveSub='False';
    if($PFStatChildEsType=='S' and $ArrOfEsMustPassEsId[$PFIndex]!='')
    {
        //EsId whose status of PassFail is decided
        $MainEsId=$ArrOfAutoEsId[$PFIndex];
        foreach($ArrOfAllMarks as $PFIndexOfMarksString => $PFStatSingleMarks)
        {
            //if it is a subject and it is a subject level child es id then lookup for that record
            if(strpos($PFStatSingleMarks,'*'.$MainEsId.'*|'.$MainEsId.'|*'))
            {
                $ArrOfPFStatSingleMarks=explode("*",$PFStatSingleMarks);
                
                //lookup to check whether respective subject is passed. If failed then no need to check must pass subject status
                $PassFailStatOfRespectiveSubject=$ArrOfPFStatSingleMarks[8];
                $IndexOfRespectiveSubjectMarks=$PFIndexOfMarksString;
				//echo "<br>".$MainEsId."--->".$PassFailStatOfRespectiveSubject;
            }
            // else{
			// 	$IndexOfRespectiveSubjectMarks=-11;
			// 	$PassFailStatOfRespectiveSubject=0;
			// }
        }
        
        //if candidate is passed then lookup for dependent subject to decide the pass fail status
        if($PassFailStatOfRespectiveSubject=='1')
        {
            //EsId combination on who the PassFail status is depending
            $NeedToCheckPFStatEsIdComb=$ArrOfEsMustPassEsId[$PFIndex];
            $ArrOfNeedToCheckPFStatEsIdComb=array_filter(explode('|',$NeedToCheckPFStatEsIdComb));

            foreach($ArrOfNeedToCheckPFStatEsIdComb as $SingleNeedToCheckPFStatEsId)
            {
                foreach($ArrOfAllMarks as $NeedToCheckPFIndexOfMarksString => $NeedToCheckPFStatSingleMarks)
                {
                    //looking passfail status of decision making subjects
                    if(strpos($NeedToCheckPFStatSingleMarks,'*'.$SingleNeedToCheckPFStatEsId.'*|'.$SingleNeedToCheckPFStatEsId.'|*'))
                    {
                        //conversion of marks string into the array
                        $ArrOfNeedToCheckPFStatSingleMarks=explode("*",$NeedToCheckPFStatSingleMarks);

                        $NeedToCheckPassFailStat=$ArrOfNeedToCheckPFStatSingleMarks[8];
                        if($NeedToCheckPassFailStat=='0' and $UpdateStatusAsFailForRespectiveSub=='False')
                        {
                            //if student is failed in decision making subjects then pass fail status of subject should be updated fail
                            $UpdateStatusAsFailForRespectiveSub='True';
                        }
                    }
                }
            }
        }

        //if student is failed in dependet subject, then update status of respective subject in AllMarks array and database
        if($UpdateStatusAsFailForRespectiveSub=='True')
        {
            $BenefitOfMustPassFail=true;
            $StringWhoseWeNeedToUpdateStatus=$ArrOfAllMarks[$IndexOfRespectiveSubjectMarks];
            $ArrStringWhoseWeNeedToUpdateStatus=explode("*",$StringWhoseWeNeedToUpdateStatus);

            //query to update fail status of respective subject
            $SqlUpdatePFStat="update CtStuMarksMaster set PassFailStat='0' where MarksId='$ArrStringWhoseWeNeedToUpdateStatus[2]' limit 1";
            $ResUpdatePFStat=fexecute($SqlUpdatePFStat);

            //update pass fail status in marks array
            $ArrStringWhoseWeNeedToUpdateStatus[8]=0;
            $UpdatedMarksString=implode("*",$ArrStringWhoseWeNeedToUpdateStatus);
            $ArrOfAllMarks[$IndexOfRespectiveSubjectMarks]=$UpdatedMarksString;
        }
    }
}
?>