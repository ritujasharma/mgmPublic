<?ob_start();
require_once("../shared/shared_files.php");
if(COURSE_CAPTION!='' and COURSE_CAPTION!='COURSE_CAPTION')
{
    $CourseMasterCaption=COURSE_CAPTION;
}
else {
    $CourseMasterCaption="Course";
}

$SqlUnivBoardMaster="SELECT UnivBoardName,UnivBoardAddr FROM `UnivBoardMaster` WHERE `UnivBoardCurrent` = 1 limit 1";
$resUnivBoardMaster=fexecute($SqlUnivBoardMaster);
$UnivBoardMasterData=farray_fetch($resUnivBoardMaster);
extract($UnivBoardMasterData);

$FacCondi='';
$CoLvlCondi='';
if(!empty($sel_faculty)){ $FacCondi=" and CfFacId='$sel_faculty' limit 1";}
if(!empty($CfLevelId)){ $CoLvlCondi=" and CfLevelId='$CfLevelId' ";}
unset($ArrCourseDetails);
$SqlFaculty="SELECT CfFacId,FcDesc FROM `Faculty` where EntryStat='1' $FacCondi";
$ResSqlFaculty=fexecute($SqlFaculty);
while($FacultyData=farray_fetch($ResSqlFaculty))
{
    extract($FacultyData);
    $SqlCourse="SELECT CfCoId,CoName,CoMarkList,CoPattern,CoMaxYr,CoYears FROM `Courses` where EntryStat='1' and CfFcId='$CfFacId' and CoStat='1' $CoLvlCondi order by CfLevelId asc";
    $ResCourse=fexecute($SqlCourse);
    //$BranchWiseExmDetails=array();
    while($CourseData=farray_fetch($ResCourse))
    {
        extract($CourseData);
        $SqlBranch="SELECT CfBrId, concat('Branch : ', branch_name,' - Pattern : ',pattern_name) as branch_name FROM `branch` where CfCoId='$CfCoId' and IsActive='1' and EntryStat='1'";
        $ResBranch=fexecute($SqlBranch);
        unset($ArrallChildHeades);
        while($BranchData=farray_fetch($ResBranch))
        {
            extract($BranchData);
            $CourseDetails="*".$CfFacId."*".$FcDesc."*".$CfCoId."*".$CoName."*".$CoMarkList."*".$CoPattern."*".$CoMaxYr."*".$CoYears."*".$CfBrId."*".$branch_name."*";
            unset($ArrExamDetails);
            $SqlExams="SELECT EmId,EmSrNo,EmName,EmMaxTot,EmMaxCr,EmPassPC FROM `Exams` where CfBrId='$CfBrId' and EntryStat='1'";
            $ResExams=fexecute($SqlExams);
            
            while($ExamsData=farray_fetch($ResExams))
            {
                extract($ExamsData);
                $ExamDetails="*".$EmId."*".$EmSrNo."*".$EmName."*".$EmMaxTot."*".$EmMaxCr."*".$EmPassPC."*";
                
                unset($ArrSubDetailsS);
                $SqlSubjectS="SELECT EsId,EsName,EsMaxMarks,EsPassMarks,EsThPr,EsType,EsCode,EsCredit FROM `ExamSub` where EsEmId='$EmId' and EsStrId='$CfBrId' and EntryStat='1' and EsType='S'";
                unset($SubDetailsS);
                $ResSubjectS=fexecute($SqlSubjectS);
                while($SubjetDataS=farray_fetch($ResSubjectS))
                {
                    extract($SubjetDataS);
                    $SEsThPr=$EsThPr;
                    $SubDetailsS="*".$EsType."*".$EsId."*".$EsName."*".$EsMaxMarks."*".$EsPassMarks."*".$EsThPr."*".$EsCode."*".$EsCredit."*|".$EsThPr."|*$";
                    $SqlSubE="SELECT EsId,EsName,EsMaxMarks,EsPassMarks,EsThPr,EsType,EsCode,EsCredit FROM `ExamSub` WHERE `EsParent`='$EsId' and EntryStat='1' and EsType='E' ";
                    $ResSubE=fexecute($SqlSubE);
                    while($SubjetDataE=farray_fetch($ResSubE))
                    {
                        extract($SubjetDataE);
                        $EEsThPr=$EsThPr;
                        $SubDetailsS=$SubDetailsS."*".$EsType."*".$EsId."*".$EsName."*".$EsMaxMarks."*".$EsPassMarks."*".$EsThPr."*".$EsCode."*".$EsCredit."*|".$SEsThPr."|".$EsThPr."|*$";
                        $SqlSubH="SELECT EsId,EsName,EsMaxMarks,EsPassMarks,EsThPr,EsType,EsCode,EsCredit FROM `ExamSub` WHERE `EsParent`='$EsId' and EntryStat='1' and EsType='H' ";
                        $ResSubH=fexecute($SqlSubH);
                        while($SubjetDataH=farray_fetch($ResSubH))
                        {
                            extract($SubjetDataH);
                            $SubDetailsS=$SubDetailsS."*".$EsType."*".$EsId."*".$EsName."*".$EsMaxMarks."*".$EsPassMarks."*".$EsThPr."*".$EsCode."*".$EsCredit."*|".$EEsThPr."|".$EsThPr."|*$";
                            $ArrallChildHeades[]="|".$EEsThPr."|".$EsThPr."|";
                        }
                    }
                    $ArrSubDetailsS[]=$SubDetailsS;
                }
                 $ExmWisSubDetailsS[$EmId]=$ArrSubDetailsS;
                
                $ArrExamDetails[]=$ExamDetails;
            }
            
            $BranchWiseExmDetails[$CfBrId]=$ArrExamDetails;
            $ArrallChildHeades=array_unique($ArrallChildHeades);
            $ArrCourseDetails[]=$CourseDetails.implode('#',$ArrallChildHeades)."*";
        }//branch closing
        
    }//course
}//faculty
$SqlCodes="SELECT CdId,CdDesc FROM `codes` WHERE `CdType`='VALU_TYP'";
$ResCodes=fexecute($SqlCodes);$ArrValuTyp=array();
while($CodesData=farray_fetch($ResCodes))
{
    extract($CodesData);
    $ArrValuTyp[$CdId]=$CdDesc;
}

$Pattern=array("Y"=>"yearly","S"=>"semester","M"=>"monthly");
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,10,10,10,10);
    $mpdf->SetDisplayMode('fullpage');
    $mpdf->useSubstitutions = false; 
    $mpdf->simpleTables = true;
   

    $footer = '
    <table width="100%" style="border:0px !important;margin-top:15%;">
        <tr>
            <td  align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$TimeStamp.'</td>
            <td  align="center" style="font-size:11px !important; border:0px !important;">'.COPYRIGHT.'</td>
            <td  style="font-size:11px !important; border:0px !important;">Page {PAGENO} of {nb}</td>
        </tr>
    </table>';
    $mpdf->SetHTMLFooter($footer);
foreach($ArrCourseDetails as $IndexCouDet => $CourseDetails)
{
    $CourseDetails=explode('*',$CourseDetails);
   // $CfFacId=$CourseDetails[1];
    $CfCoId=$CourseDetails[3];
    $FcDesc=$CourseDetails[2];
    $CoName=$CourseDetails[4];
    $CoMarkList=$CourseDetails[5];
    $CoPattern=$CourseDetails[6];
    $CoMaxYr=$CourseDetails[7];
    $CoYears=$CourseDetails[8];
    $CfBrId=$CourseDetails[9];
    $branch_name=$CourseDetails[10];
    $SnNo=get_val("SELECT SnNo FROM `Sessions` where SnStatus='O' order by SnNo desc limit 1","SnNo");
    $seat=get_val("SELECT sum(Intake) as seat  FROM `cocolleges` where SnNo='$SnNo' and CfCoId='$CfCoId' and CfBrId='$CfBrId' and EntryStat='1'","seat");
    if(empty($seat))
    {
        $seat=get_val("SELECT sum(Intake) as seat  FROM `cocolleges` where SnNo='$SnNo' and CfCoId='$CfCoId' and EntryStat='1'","seat");
    }

    $ArrallChildHeades=explode('#',$CourseDetails[11]);
    sort($ArrallChildHeades);
    $header='';
    echo $header='
        <table border="0" width="100%" style="border-collapse: collapse;">
            <tbody>
                <tr>  <td align="center" ><img src="'.UNIVERSITY_LOGO.'" height="05%" width="15%" /></td> </tr>
                <tr><td align="center"><h2>'.$UnivBoardName.'</h2></td></tr>
                <tr><td align="center" style="font-family: mangal"><h2>'.$UnivBoardNameM.'</h2></td> </tr>
                <tr> <td align="center"> <h5>'. $UnivBoardAddr.'</h5></td> </tr>
                <tr> <td align="center"> <h2>'. $CoName.'</h2></td> </tr>
                <tr> <td align="center"> <h3>'. $ArrValuTyp[$CoMarkList].'</h3></td> </tr>
                <tr> <td align="center"> <br><br> </td> </tr>
                <tr> <td align="center"><h2>'.$CourseMasterCaption.' Curriculum (Syllabus)</h2></td> </tr>
            </tbody>
        </table>';?>

    <table width="70%" border="1" style="border-collapse: collapse;margin-top:30px;" align="center"><?
        $CouHead=array("Name of the ".$CourseMasterCaption,"Name of the Faculty","Name of the Department","Examination Type",$CourseMasterCaption."Duration");
        $CouHeadVal=array($CoName,$FcDesc,$branch_name,$Pattern[$CoPattern],intval($CoYears). " Years ( ". sprintf("%02d", $CoMaxYr). " Semesters ) ");
        foreach($CouHead as $KeyCouHead =>$head)
        {
            ?><tr> <td style="padding-left:15px;padding-top:6px;padding-bottom:6px;"><? echo $head;?></td> 
            <td style="padding-left:15px;padding-top:6px;padding-bottom:6px;"><? echo $CouHeadVal[$KeyCouHead];?></td> </tr><?
        } ?>
    </table><?
    $ArrBranchWiseExmDetails=$BranchWiseExmDetails[$CfBrId];?>
    <table width="70%" border="1" style="border-collapse: collapse;margin-top:30px;" align="center">
        <tr>
            <td style="padding-left:15px;padding-top:6px;padding-bottom:6px;" >Semester</td>
            <td align="center" colspan="2">External</td>
            <td align="center" colspan="2">Internal</td>
            <td align="center" colspan="2">Total</td>
            <td align="center">Credit</td>
            <td style="padding-left:15px;padding-top:6px;padding-bottom:6px;">Remark</td>
        </tr><?    
        foreach($ArrBranchWiseExmDetails as $KeyBrExm =>$BrWiseExm)
        {
            $BrWiseExm=explode('*',$BrWiseExm);
            $EmId=$BrWiseExm[1];
            $EmSrNo=$BrWiseExm[2];
            $EmName=$BrWiseExm[3];
            $EmMaxTot=$BrWiseExm[4];
            $EmMaxCr=$BrWiseExm[5];
            $EmPassPC=$BrWiseExm[6];
            $ArrExmWisSubDetailsS=$ExmWisSubDetailsS[$EmId];
            unset($ArrEXMaxMks);
            unset($ArrEXMinMks);
            unset($ArrINMaxMks);
            unset($ArrINMinMks);
            unset($ArrSMaxMks);
            unset($ArrSMinMks);
            foreach($ArrExmWisSubDetailsS as $ArrSubDet)
            {
                $ArrSubDet=explode('$',$ArrSubDet);
               $SubjectWiseEsThPr="#";
                foreach($ArrSubDet as $SubParts)
                {
                    unset($ArrSubParts);
                    $ArrSubParts=explode('*',$SubParts);
                    $EsThPr=$ArrSubParts[6];
                    $EsThPrCombi=$ArrSubParts[7];
                    $SubjectWiseEsThPr=$SubjectWiseEsThPr.$EsThPrCombi."#";
                    
                    if (strpos($SubParts, '*E*') !== false) 
                    {
                        $PartsMaxMks=$ArrSubParts[4];
                        $PartsMinMks=$ArrSubParts[5];
                        if($EsThPr=='EX')
                        {
                            $ArrEXMaxMks[]=$PartsMaxMks;
                            $ArrEXMinMks[]=$PartsMinMks;
                        }
                        elseif($EsThPr=='IN')
                        {
                            $ArrINMaxMks[]=$PartsMaxMks;
                            $ArrINMinMks[]=$PartsMinMks;
                        }
                    }
                    elseif (strpos($SubParts, '*S*') !== false) 
                    {
                        $PartsMaxMks=$ArrSubParts[4];
                        $PartsMinMks=$ArrSubParts[5];
                        if($EsThPr=='S')
                        {
                            $ArrSMaxMks[]=$PartsMaxMks;
                            $ArrSMinMks[]=$PartsMinMks;
                        }
                    }
                }
                $AllEsThpr[]=$SubjectWiseEsThPr;
            } ?>
            <tr>
                <td style="padding-left:15px;padding-top:6px;padding-bottom:6px;"><? echo $EmName?></td>
                <td align="center"><? echo array_sum($ArrEXMaxMks);?></td>
                <td align="center"><? echo array_sum($ArrEXMinMks);?></td>
                <td align="center"><? echo array_sum($ArrINMaxMks);?></td>
                <td align="center"><? echo array_sum($ArrINMinMks);?></td>
                <td align="center"><? echo array_sum($ArrSMaxMks);?></td>
                <td align="center"><? echo array_sum($ArrSMinMks);?></td>
                <td align="center"><? echo $EmMaxCr?></td>
                <td></td>
            </tr><?
        }?>
    </table>
    <pagebreak>
    <? 
    $INCount=0;$EXCount=0;
    unset($ArrInternalHeads);  unset($ArrExternalHeads);unset($ArrParts);unset($ArrExHead);unset($ArrInHead);
    foreach($ArrallChildHeades as $ChildHead)
    {
        if (strpos($ChildHead, '|EX|') !== false) 
        {
            $EXCount++;
            $ArrExHead=array_filter(explode('|',$ChildHead));
            $ArrExternalHeads[]=$ArrExHead[2];
        }
        elseif (strpos($ChildHead, '|IN|') !== false) 
        {
            $INCount++;
            $ArrInHead=array_filter(explode('|',$ChildHead));
            $ArrInternalHeads[]=$ArrInHead[2];
        }
        $ArrParts[]=$ArrExHead[1];
        $ArrParts[]=$ArrInHead[1];
    }
    $ArrParts=array_filter(array_unique($ArrParts));
    $ArrPartsName=array("EX"=>"External","IN"=>"Internal");
    //  print_r($ArrallChildHeades);
    //  print_r($ArrParts);
    ?>
    <table width="100%" border="1" style="border-collapse: collapse;margin-top:30px;" align="center">
        <tr>
            <td style="padding-left:15px;padding-top:6px;padding-bottom:6px;" rowspan="3">Course Code</td>
            <td align="center" rowspan="3">Course Title</td>
            <?
            foreach($ArrParts as $Parts)
            {
                if($Parts=='EX'){ $PartsCol=$EXCount*2;}elseif($Parts=='IN'){ $PartsCol=$INCount*2;}else{$PartsCol='';}
               ?> <td align="center" colspan="<? echo $PartsCol;?>"><? echo $ArrPartsName[$Parts];?></td><?
            }
            ?>
            <td align="center" rowspan="2" colspan="2">Total</td>
            <td align="center" rowspan="3">Credit</td>
        </tr>
        <tr>
           <?
           foreach($ArrExternalHeads as $ExHeads)
           {
                ?><td align="center" colspan="2"><? echo $ExHeads; ?> </td><? 
           }
           foreach($ArrInternalHeads as $InHeads)
           {
                ?><td align="center" colspan="2"><? echo $InHeads; ?> </td><? 
           }?>
        </tr>
        <tr>
           <?
           foreach($ArrExternalHeads as $ExHeads)
           {
                ?><td align="center">Max</td><td align="center">Passing</td><? 
           }
           foreach($ArrInternalHeads as $InHeads)
           {
            ?><td align="center">Max</td><td align="center">Passing</td><? 
           }
           ?>
           <td align="center">Max</td><td align="center">Passing</td>
        </tr>
        <?
        $ColspanForExam=($EXCount*2)+($INCount*2);
        foreach($ArrBranchWiseExmDetails as $KeyBrExm =>$BrWiseExm)
        {
            $BrWiseExm=explode('*',$BrWiseExm);
            $EmId=$BrWiseExm[1];
            $EmSrNo=$BrWiseExm[2];
            $EmName=$BrWiseExm[3];
            $EmMaxTot=$BrWiseExm[4];
            $EmMaxCr=$BrWiseExm[5];
            $EmPassPC=$BrWiseExm[6];
            $ArrExmWisSubDetailsS=$ExmWisSubDetailsS[$EmId];
          
            ?><tr><td style="padding-left:15px;padding-top:10px;padding-bottom:10px;" colspan="<? echo $ColspanForExam+5; ?>"><b><? echo $EmName?></b></td></tr><?
            foreach($ArrExmWisSubDetailsS as $ArrSubDet)
            {
                $ArrSubDet=explode('$',$ArrSubDet);
                $SubjectLvlDetails=array_filter(explode('*',$ArrSubDet[0]));
                $SubjectName=$SubjectLvlDetails[3];
                $SubjectCode=$SubjectLvlDetails[7];
                $SubjectTMax=$SubjectLvlDetails[4];
                $SubjectTMin=$SubjectLvlDetails[5];
                $SubjectCredit=$SubjectLvlDetails[8];  ?>
                <tr>
                    <td  style="padding-left:15px;padding-top:6px;padding-bottom:6px;"><? echo $SubjectName;?></td>
                    <td align="center"><? echo $SubjectCode;?></td> <?
                    $ArrHeadMinMax=array();
                    $NotApplicableHeads=array("|S|","|S|EX|","|S|IN|");
                    foreach($ArrSubDet as $Det)
                    {
                        $HeadLvlDetails=array_filter(explode('*',$Det));
                        foreach($ArrallChildHeades as $ChildHead)
                        {
                            if ($HeadLvlDetails[9]==$ChildHead)
                            {
                                $Max=$HeadLvlDetails[4];
                                $Min=$HeadLvlDetails[5];
                                $ArrHeadMinMax[$ChildHead]=array($Max,$Min);
                            }
                        }
                    }//print_r($ArrHeadMinMax);echo "<br>";
                    foreach($ArrallChildHeades as $ChildHead)
                    { 
                        ?><td align="center"><? echo $ArrHeadMinMax[$ChildHead][0];?></td>
                        <td  align="center"><? echo $ArrHeadMinMax[$ChildHead][1];?></td><?
                    }?>
                    <td align="center"><? echo $SubjectTMax;?></td>
                    <td  align="center"><? echo $SubjectTMin;?></td>
                    <td  align="center"><? echo $SubjectCredit;?></td>
                </tr> <?
            }
        } ?>
    </table>
    <table width="100%" border="1" style="border-collapse: collapse;margin-top:30px;" align="center">
        <tr>
            <td style="padding-left:15px;padding-top:6px;padding-bottom:6px;" rowspan="3">Exams</td>
            <?
            foreach($ArrParts as $Parts)
            {
                if($Parts=='EX'){ $PartsCol=$EXCount*2;}elseif($Parts=='IN'){ $PartsCol=$INCount*2;}else{$PartsCol='';}
               ?> <td align="center" colspan="<? echo $PartsCol;?>"><? echo $ArrPartsName[$Parts];?></td><?
            }
            ?>
            <td align="center" rowspan="2" colspan="2">Total</td>
            <td align="center" rowspan="3">Credit</td>
        </tr>
        <tr>
           <?
           foreach($ArrExternalHeads as $ExHeads)
           {
                ?><td align="center" colspan="2"><? echo $ExHeads; ?> </td><? 
           }
           foreach($ArrInternalHeads as $InHeads)
           {
                ?><td align="center" colspan="2"><? echo $InHeads; ?> </td><? 
           }?>
        </tr>
        <tr>
           <?
           foreach($ArrExternalHeads as $ExHeads)
           {
                ?><td align="center">Max</td><td align="center">Passing</td><? 
           }
           foreach($ArrInternalHeads as $InHeads)
           {
            ?><td align="center">Max</td><td align="center">Passing</td><? 
           }
           ?>
           <td align="center">Max</td><td align="center">Passing</td>
        </tr>
    <?
    foreach($ArrBranchWiseExmDetails as $KeyBrExm =>$BrWiseExm)
    {
        $BrWiseExm=explode('*',$BrWiseExm);
        $EmId=$BrWiseExm[1];
        $EmName=$BrWiseExm[3];
        $ArrExmWisSubDetailsS=$ExmWisSubDetailsS[$EmId];
        unset($ArrHeadMinMaxSummation);
        $NotApplicableHeads=array("|S|","|S|EX|","|S|IN|");
        foreach($ArrallChildHeades as $ChildHead)
        {
            unset($Max);
            unset($Min);unset($SMax);
            unset($SMin);
            unset($SCredit);
            foreach($ArrExmWisSubDetailsS as $ArrSubDet)
            {
                $ArrSubDet=explode('$',$ArrSubDet);
                foreach($ArrSubDet as $Det)
                {
                    $HeadLvlDetails=array_filter(explode('*',$Det));
                    if ($HeadLvlDetails[9]==$ChildHead)
                    {
                        $Max[]=$HeadLvlDetails[4];
                        $Min[]=$HeadLvlDetails[5];  
                    }
                    if ($HeadLvlDetails[9]=='|S|')
                    {
                        $SMax[]=$HeadLvlDetails[4];
                        $SMin[]=$HeadLvlDetails[5];  
                        $SCredit[]=$HeadLvlDetails[8];  
                    }
                }
            }
            $ArrHeadMinMaxSummation[$ChildHead]=array(array_sum($Max),array_sum($Min));
        }
        //print_r($ArrHeadMinMaxSummation); echo "<br>";
        ?>
        <tr>
            <td style="padding-left:15px;padding-top:6px;padding-bottom:6px;font-size:16px;"><?echo $EmName;?></td>
            <?
            foreach($ArrHeadMinMaxSummation as $MaxMinSumm)
            {
                ?><td align="center"><?echo $MaxMinSumm[0];?></td> <td align="center"><?echo $MaxMinSumm[1];?></td><?
            }
            ?>
            <td align="center"><?echo array_sum($SMax);?></td> 
            <td align="center"><?echo array_sum($SMin);?></td>
            <td align="center"><?echo array_sum($SCredit);?></td>
        </tr>
        <?
    }
    ?>
    </table>
    
    <pagebreak>
    <table width="100%" border="0" style="border-collapse: collapse;margin-top:30px;" align="center">
        <tr> <td style="padding-left:15px;padding-top:6px;padding-bottom:6px;font-size:16px;" align="Center"><? echo $FcDesc;?></td></tr>
        <tr> <td style="padding-left:15px;padding-top:6px;padding-bottom:6px;font-size:15px;" align="Center"><? echo $branch_name;?></td></tr>
        <tr> <td style="padding-left:15px;padding-top:6px;padding-bottom:6px;font-size:14px;" align="Center"><? echo $CoName;?></td></tr>
        <tr> <td style="padding-left:15px;padding-top:6px;padding-bottom:6px;font-size:14px;" height="10%"></td></tr>
        <tr> <td height="10%" style="padding-left:15px;padding-top:15px;padding-bottom:15px;font-size:14px;">Number of Seats :-  <? echo $seat;?></td> </tr>
        <tr> <td height="10%" style="padding-left:15px;padding-top:15px;padding-bottom:15px;font-size:14px;">Medium :- </td> </tr>
        <tr> <td height="10%" style="padding-left:15px;padding-top:15px;padding-bottom:15px;font-size:14px;">Duration :- <? echo intval($CoYears)." Years ( ". sprintf("%02d", $CoMaxYr). " Semesters ) ";?></td> </tr>
        <tr> <td height="10%" style="padding-left:15px;padding-top:15px;padding-bottom:15px;font-size:14px;">Examination Pattern :- <? echo $Pattern[$CoPattern];?></td> </tr>
    </table>
    <pagebreak><?
    

}
$html = ob_get_contents();
ob_end_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
$mpdf->WriteHTML($html);
$mpdf->Output(); 

    
