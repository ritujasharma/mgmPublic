<?
if($LedgTyp=='W')
{
    $LedgerName="White";
} 
elseif($LedgTyp=='G')
{
    $LedgerName="Green";
}
set_time_limit(0);
$fp =fopen("LedgerFormatTxt.txt","w");

$ArrNonDisplayHead=array('G','C','CG','EXM','CM','GP','ST','REMARK','EXABFF_REM');
$LeftPaddingLen='5';

fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));//string padding
fwrite($fp, UNIVERSITY_NAME_HALLTICKET."  ");
fwrite($fp,"\r\n\n");

fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));//string padding
fwrite($fp, $LedgerName . "  Result Ledger For");
fwrite($fp,"\r\n\n");
$ArrAcadInfo=array('Faculty','Course','Course Code','Pattern','Branch','Course Part','Event');
$ArrAcadInfoVal=array($FacName,$CoName,$CoCode,$PatternName,$BrName,$EmName,$SnName." ". $ExmName);
$ArrAcadInfoLen =max(array_map('strlen', $ArrAcadInfo));
foreach($ArrAcadInfo as $KeyInfo => $AcadInfo)
{
    $text = str_pad($AcadInfo, $ArrAcadInfoLen+$ArrAcadInfoLen,' '). " : ".$ArrAcadInfoVal[$KeyInfo]; 
    fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));//string padding 
    fwrite($fp, $text);  fwrite($fp,"\r\n");
}

fwrite($fp,"\r\n\n");fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));//string padding
fwrite($fp, "Paper Level Details:-");fwrite($fp,"\r\n\n");

unset($AllIndivSubDetails);$C=0;

foreach ($ArrOfMEsId as $IndexOfEsId => $SingleSubjectEsId)
{
    unset($IndiviSubDetails);$C++;
    $SubjectWiseChildArr=$ArrSubjeForChildEsIdValu[$IndexOfEsId]; 
    $SubjectWiseMsOrder=$ArrSubjeForMsOrder[$IndexOfEsId];
    $SubjectWiseMinMax=$ArrSubjeForMinMax[$IndexOfEsId];
    $EsThPr=$ArrGetEsThPr[$IndexOfEsId];
    $EsName=$ArrOfMEsName[$IndexOfEsId];
    $EsCode=$ArrOfMEsCode[$IndexOfEsId];
    $OMRCode=$ArrOfOMRCode[$IndexOfEsId];
    $EsCredit=$ArrExamSubEsCredit[$IndexOfEsId];
    $ArrayShowType=$ArrSubjeForMsShowType[$IndexOfEsId];
    $SubjectWiseGrpName=$ArrSubjectGrpNameForMaster[$IndexOfEsId];

    foreach ($SubjectWiseChildArr as $keychildId => $ChildId)
    {

        $ChildWiseOrder=array_filter(explode('|',$SubjectWiseMsOrder[$keychildId]));
        //$ShowType=$ArrMsShowType[$keychildId]; // comment for ppr lvl changes 01-03-2021
        $ShowType=$ArrayShowType[$keychildId];
        $GrpName=$SubjectWiseGrpName[$keychildId];
		unset($ChildWiseMinMax);						
        if($GrpName!='G')
        {
            $ChildWiseMinMax=array_filter(explode('|',$SubjectWiseMinMax[$keychildId]));
        }
        else
        {
            $CtGroupMasterId=$GroupsAutoId[$ChildId];
            if(!empty($CtGroupMasterId))
            {
                $ChildWiseMinMax[1]=$GroupsMaxMks[$CtGroupMasterId];
                $ChildWiseMinMax[2]=$GroupsMinMks[$CtGroupMasterId];
            }
        }
        if(!in_array($ShowType,$ArrNonDisplayHead))
        {
            if(in_array('Obt',$ChildWiseOrder) and $ShowType=='M')
            {
             unset($ChildWiseOrder[array_search('Obt',$ChildWiseOrder)]);
            }
            if(empty($ChildWiseMinMax[2]) or $ChildWiseMinMax[2]=='0.00' ){ $ChildWiseMin='-';}else{$ChildWiseMin=$ChildWiseMinMax[2];}
            if(empty($ChildWiseMinMax[1]) or $ChildWiseMinMax[1]=='0.00' ){ $ChildWiseMax='-';}else{$ChildWiseMax=$ChildWiseMinMax[1];}
            if($EsCredit=='0.00'){$EsCredit='-';}
            $ShowTypWiseSubjDetails= array("EC"=>$EsCode, "SN"=>$EsName, "AM"=>$EsThPr, "SC"=>$EsCredit, "NO"=>$SrNo, "Min"=>$ChildWiseMin, "Max"=>$ChildWiseMax, "NO"=> $C,"ECANSEXMBC"=>$EsCode,"ECOMR"=>$OMRCode);

            foreach($ChildWiseOrder as $kk => $Order)
            {
                $Marks='';
                if($ShowType=='M')
                {
                    $Marks=$ShowTypWiseSubjDetails[$Order];
                }
                else{
                  $Marks=$ShowTypWiseSubjDetails[$ShowType];
                }
                if(empty($Marks)){$Marks=0.00;}
               $IndiviSubDetails[]=$Marks;
            }
        }
    }
    $AllIndivSubDetails[]=$IndiviSubDetails;
}

$ShowTypCodeLen=array();
if(PARAM_CONFIG_MODE=="MUHS")
{
    $DefaultyMksLength="27";
} 
else
{
    $DefaultyMksLength="51";
}
foreach($ArrMsShowType as $KeyCode => $ShowCode)
{
    if($ShowCode=='EC')
    {
        $ShowLen =max(max(array_map('strlen', $ArrOfMEsCode)),strlen($ArrMsHeadName[$KeyCode]));
    }
    elseif($ShowCode=='SN')
    {
        $ShowLen =max(max(array_map('strlen', $ArrOfMEsName)),strlen($ArrMsHeadName[$KeyCode]));
    }
    elseif($ShowCode=='AM')
    {
        $ShowLen =max(max(array_map('strlen', $ArrGetEsThPr)),strlen($ArrMsHeadName[$KeyCode]));
    }
    elseif($ShowCode=='SC')
    {
        $ShowLen =max('6',strlen($ArrMsHeadName[$KeyCode]));
    }
    elseif($ShowCode=='ECANSEXMBC')
    {
        $ShowLen =max('60',strlen($ArrMsHeadName[$KeyCode]));
    }
    elseif($ShowCode=='M')
    {
        $ShowLen=max($DefaultyMksLength,strlen($ArrMsHeadName[$KeyCode])+strlen($ArrMsGroupName[$KeyCode])+6);
    }
    elseif($ShowCode=='NO')
    {
        $ShowLen=max('6',strlen($ArrMsHeadName[$KeyCode])+strlen($ArrMsGroupName[$KeyCode])+2);
    } 
    else{
        $ShowLen =max('6',strlen($ArrMsHeadName[$KeyCode]));
    }
    $ShowTypCodeLen[$ShowCode]=$ShowLen;
}

$HeadNametext='';
$MsOrderText='';
$DashText='';
$GrpNametext='';

$COunt=0;
$ExtraSpace=1;
unset($ArrMsGroupNameNew);

foreach($ArrMsGroupName as $key => $value)
{
  if($value=='G')
  {
        $ArrMsGroupNameNew[]='NG';
  }
  else{
    $ArrMsGroupNameNew[]=$value;
  }
}
$ArrMsGroupName=$ArrMsGroupNameNew;unset($TotShowTypWiseLen);
foreach($ArrMsHeadCode as $HeadCode)
{
    $ArrOfCombination=explode("-",$HeadCode);
    $ArrForNonPaperEntry=explode("|",$HeadCode);
    if(sizeof($ArrOfCombination)=='3'  and sizeof($ArrForNonPaperEntry)=='1')
    {
        $PaperLevlMarks[]='true';
    }else
    {
        $PaperLevlMarks[]='false';
    }
}


foreach($ArrMsGroupName as $KeyGrp =>$GrpName)
{
    $ShowTyp=$ArrMsShowType[$KeyGrp];
    $PprLvl=$PaperLevlMarks[$KeyGrp];
    $HeadCode=$ArrMsHeadCode[$KeyGrp];
   
    if(!in_array($ShowTyp,$ArrNonDisplayHead))
    {
        if($PprLvl=='true')
        {
            $PprLoop=$TotalNoOfPapers[$HeadCode];
        }
        else 
        {
            $PprLoop=1;
        }
        $HeadNameLen=$ShowTypWiseLen='';
        
        $ShowTypWiseLen=$ShowTypCodeLen[$ShowTyp];
        $TotShowTypWiseLen[]=$ShowTypWiseLen+1;
        $MsOrder=array_filter(explode('|',$ArrMsOrder[$KeyGrp]));
       
        unset($MsOrder[array_search('Obt',$MsOrder)]);
        if(empty($MsOrder))
        {
            $MsOrder[]=Obt;
        }
        $orderLen='';
        $orderLen=($ShowTypWiseLen)/count($MsOrder);
       
        for($i=1;$i<=$PprLoop;$i++)
        {
            $HeadName='';
            $HeadName=$ArrMsHeadName[$KeyGrp];
            if($GrpName!='NG')
            {
                $HeadName=$GrpName." ".$HeadName;
            }
            else 
            {
                $HeadName=$HeadName." ".$PaperEsName[$HeadCode."_".$i];
            }
            $HeadName = htmlspecialchars(trim(strip_tags($HeadName)));
            $HeadNametext = $HeadNametext.str_pad($HeadName, $ShowTypWiseLen,chr(32))."|";
            $DashText=$DashText.str_pad('', $ShowTypWiseLen,'-')."|";
            foreach($MsOrder as $MsOrderIndex => $order)
            {
                if($order=='Obt'){    $order='';    }
                $SubDtlsorderLen[]=$orderLen;
                $MsOrderText = $MsOrderText.str_pad($order,$orderLen,chr(32));
                $MsOrderText = $MsOrderText."|";
            }
        }
    } 
}

fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));//string padding
fwrite($fp,'|');fwrite($fp, $DashText);fwrite($fp,"\r\n"); fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));//string padding
fwrite($fp,'|');fwrite($fp, $HeadNametext);fwrite($fp,"\r\n");  

fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));fwrite($fp,'|');//string padding

fwrite($fp, $DashText);fwrite($fp,"\r\n"); 

fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));fwrite($fp,'|');//string padding

fwrite($fp, $MsOrderText); fwrite($fp,"\r\n"); 

fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));fwrite($fp,'|');//string padding
 
fwrite($fp, $DashText); fwrite($fp,"\r\n"); 



foreach($AllIndivSubDetails as $KeySubDeta =>$IndiviSubDtls)
{
    $SubDtlsText='';
    foreach($IndiviSubDtls as $KeySubDtls =>$SubDtls)
    { 
        $SubDtlsText = $SubDtlsText.str_pad($SubDtls,$SubDtlsorderLen[$KeySubDtls],chr(32))."|";
        
    } 
    fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));fwrite($fp,'|');
    fwrite($fp, $SubDtlsText); fwrite($fp,"\r\n"); 
    fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));fwrite($fp,'|');
    fwrite($fp, $DashText);fwrite($fp,"\r\n"); 
   
}
$GradeLabel="Grade Template Used:";
$GradeLabelLen=(array_sum($TotShowTypWiseLen))-strlen($GradeLabel);
if($CoMarkList=='2')
{
    
    foreach ($ArrOfMEsId as $IndexOfEsId => $SingleSubjectEsId)
    {
        $RelGradeText=$RelGadeDashText=$RelGradeval=$RelGradeTbltex='';
        $EsName=$ArrOfMEsName[$IndexOfEsId];
        $Variable='RG_'.$EmId.'_'.$SingleSubjectEsId;
         $SqlAmHm="select activity from CtChangeLog where activity_for='$Variable' and activity_id=$ExmId";
        $ResAmHm=fexecute($SqlAmHm);
        $GetAmHm=farray_fetch($ResAmHm);
        extract($GetAmHm);
        $activity = json_decode($activity, true);
       
        $RelGradeTextLen=15;
        $ArrRelGrade=array("HM"=>$activity['HM'],'AM'=>$activity['AM'],'Case'=>$activity['Case'],'UI'=>$activity['UI'],'LD'=>$activity['LD']);
        $ArrRelGrade2=array("HM"=>"Sr No.",'AM'=>'From Marks','Case'=>'To Marks','UI'=>'Grade Points','LD'=>'Grade');
        print_r($ArrRelGrade);
        //die();
        foreach($ArrRelGrade as $key=> $RelGrade)
        {
            $RelGadeDashText=$RelGadeDashText.str_pad('',$RelGradeTextLen,chr(45))."|";
            $RelGradeText=$RelGradeText.str_pad($key,$RelGradeTextLen,chr(32))."|";
            $RelGradeval=$RelGradeval.str_pad($RelGrade,$RelGradeTextLen,chr(32))."|";
            $RelGradeTbltex=$RelGradeTbltex.str_pad($ArrRelGrade2[$key],$RelGradeTextLen,chr(32))."|";
        }
        
        
    
      //  die();
      
        fwrite($fp,"\r\n");  fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));fwrite($fp,"|"); fwrite($fp, $RelGadeDashText);
        fwrite($fp,"\r\n");  fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));fwrite($fp,"|"); fwrite($fp, $EsName); 

        fwrite($fp,"\r\n");  fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));fwrite($fp,"|"); fwrite($fp, $RelGadeDashText);
        fwrite($fp,"\r\n");  fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));fwrite($fp,"|"); fwrite($fp, $RelGradeText); 
        
        fwrite($fp,"\r\n");  fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));fwrite($fp,"|"); fwrite($fp, $RelGadeDashText);
        fwrite($fp,"\r\n");  fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));fwrite($fp,"|"); fwrite($fp, $RelGradeval);

        fwrite($fp,"\r\n");  fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));fwrite($fp,"|"); fwrite($fp, $RelGadeDashText);
        fwrite($fp,"\r\n");  fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));fwrite($fp,"|"); fwrite($fp, $RelGradeTbltex);
        $SqlGrdPoints="select MarksFrom, MarksTo, GradePoints, GradeName from GradePointMaster where LevelMaster='5' and GradeType='3' and ExmId=$ExmId and EmId=$EmId and EsId=$SingleSubjectEsId and EntryStat=1 order by EsId";
        $ResGrdPoints=fexecute($SqlGrdPoints);
        $Counter=1;
        $RelGradeTblVAL='';
        while($GetGrdPoints=farray_fetch($ResGrdPoints))
        {
            $RelGradeTblVAL='';
            extract($GetGrdPoints);
            fwrite($fp,"\r\n");  fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));fwrite($fp,"|"); fwrite($fp, $RelGadeDashText);
            $RelGradeTblVAL=$RelGradeTblVAL.str_pad($Counter++,$RelGradeTextLen,chr(32))."|";
            $RelGradeTblVAL=$RelGradeTblVAL.str_pad($MarksFrom,$RelGradeTextLen,chr(32))."|";
            $RelGradeTblVAL=$RelGradeTblVAL.str_pad($MarksTo,$RelGradeTextLen,chr(32))."|";
            $RelGradeTblVAL=$RelGradeTblVAL.str_pad($GradePoints,$RelGradeTextLen,chr(32))."|";
            $RelGradeTblVAL=$RelGradeTblVAL.str_pad($GradeName,$RelGradeTextLen,chr(32))."|";
            fwrite($fp,"\r\n");  fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));fwrite($fp,"|"); fwrite($fp, $RelGradeTblVAL);
        }
      
    }
  // die();
    $ArrGradeMasterLen=array('8','20','20','20','20','40');  
    $GradeLabel=str_pad($GradeLabel,$GradeLabelLen,chr(45),STR_PAD_BOTH )."";
   
    $ArrGradePointMaster=GradePointMaster($sel_faculty,$sel_course,$sel_branch,$EmId);
    $ArrGradeMaster=array('Sr. No.','Grade Abbreviation','From (Marks)','To (Marks)','GradePoint','Description');
    if(sizeof($ArrGradePointMaster) > 0)
    {
        fwrite($fp,"\r\n"); fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));//string padding
        fwrite($fp, $GradeLabel);
    
        fwrite($fp,"\r\n");  fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));//string padding
        fwrite($fp, "Template Name    : ".$CoName."");
    
        fwrite($fp,"\r\n"); fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));//string padding
        fwrite($fp, "Grade Scale      : 10 Point Grade Scale");
    
        fwrite($fp,"\r\n"); fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));//string padding
        fwrite($fp, "No. Of Intervals : 7");
    
        $GradeText='';$GadeDashText='';
        foreach($ArrGradeMaster AS $KeyGrade => $GradeMaster)
        {
            $GradeLen=$ArrGradeMasterLen[$KeyGrade];
            $GradeText=$GradeText.str_pad($GradeMaster,$GradeLen,chr(32))."|";
            $GadeDashText=$GadeDashText.str_pad('',$GradeLen,chr(45))."|";
        }
        fwrite($fp,"\r\n");  fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));//string padding
        fwrite($fp,"|"); fwrite($fp, $GadeDashText);
        fwrite($fp,"\r\n");   fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));//string padding
        fwrite($fp,"|"); fwrite($fp, $GradeText); fwrite($fp,"\r\n");  fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));//string padding
        fwrite($fp,"|");fwrite($fp, $GadeDashText);fwrite($fp,"\r\n");
    }
 
    $c=1;
    foreach($ArrGradePointMaster as $KeyGrPt => $Grade)
    {
        $GpText='';$GadeDashText='';
        $ArrGradeMasterval=array($c++,$Grade['GradeName'],$Grade['MarksFrom'],$Grade['MarksTo'],$Grade['GradePoints'],$Grade['GradeDesc']);
        foreach($ArrGradeMasterval AS $KeyGrVal => $Grval)
        {
            $GradeLen=$ArrGradeMasterLen[$KeyGrVal];
            $GpText=$GpText. str_pad($Grval,$GradeLen,chr(32))."|";
            $GadeDashText=$GadeDashText. str_pad('',$GradeLen,chr(45))."|";
        }
        fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));  fwrite($fp,"|");
        fwrite($fp, $GpText); fwrite($fp,"\r\n");  
        
        fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));  fwrite($fp,"|");
        fwrite($fp, $GadeDashText);fwrite($fp,"\r\n"); 
    }
    $ArrGradeMasterLen=array('8','20','20','20','60');
    $GradeLabel=str_pad("GPA TEMPLATE:",$GradeLabelLen,chr(45),STR_PAD_BOTH )."";
    fwrite($fp,"\r\n");fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));//string padding
    fwrite($fp, $GradeLabel);

    fwrite($fp,"\r\n"); fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));//string padding
    fwrite($fp, "Template Name    : 10 point Grade Scale");

    fwrite($fp,"\r\n");fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));//string padding
    fwrite($fp, "Grade Scale      : 10 Point Grade Scale");

    fwrite($fp,"\r\n");fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));//string padding
    fwrite($fp, "No. Of Intervals : 7");

    $ArrGradePointMaster=CgpaGradePointMaster($sel_faculty,$sel_course,$sel_branch,$EmId);
    $ArrGradeMaster=array('Sr. No.','Grade Abbreviation','From (GPA)','To (GPA)','Description');
    
    $GradeText='';$GadeDashText='';
    foreach($ArrGradeMaster AS $KeyGrade => $GradeMaster)
    {
        $GradeLen=$ArrGradeMasterLen[$KeyGrade];
        $GradeText=$GradeText.str_pad($GradeMaster,$GradeLen,chr(32))."|";
        $GadeDashText=$GadeDashText.str_pad('',$GradeLen,chr(45))."|";
    }
    fwrite($fp,"\r\n"); fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT)); fwrite($fp,"|");//string padding
    fwrite($fp, $GadeDashText);

    fwrite($fp,"\r\n");  fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT)); fwrite($fp,"|");//string padding
    fwrite($fp, $GradeText);
    
    fwrite($fp,"\r\n"); fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT)); fwrite($fp,"|");//string padding
    fwrite($fp, $GadeDashText);
    
    fwrite($fp,"\r\n"); fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT)); fwrite($fp,"|");//string padding
    $P=1;
    foreach($ArrGradePointMaster as $KeyGrPt => $Grade)
    {
        $GpText='';$GadeDashText='';
        $ArrGradeMasterval=array($P++,$Grade['GradeName'],$Grade['MarksFrom'],$Grade['MarksTo'],$Grade['GradeDesc']);
        foreach($ArrGradeMasterval AS $KeyGrVal => $Grval)
        {
            $GradeLen=$ArrGradeMasterLen[$KeyGrVal];
            $GpText=$GpText. str_pad($Grval,$GradeLen,chr(32))."|";
            $GadeDashText=$GadeDashText. str_pad('',$GradeLen,chr(45))."|";
        }
        fwrite($fp, $GpText); 
        fwrite($fp,"\r\n"); fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT)); fwrite($fp,"|");//string padding
        
        fwrite($fp, $GadeDashText);
        fwrite($fp,"\r\n");  fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT)); fwrite($fp,"|");//string padding
    }
}
elseif($CoMarkList=='1')
{
    $ArrSrNo=array('Sr No.','1','2','3','4');
    $ArrDesc=array('Class Description','Fail','Third Division','Second Division','First Division');
    $ArrFrom=array('From (% Marks)','0.00',$CombineClass[SC],$CombineClass[HSC],$CombineClass[FC]);
    $ArrTo=array('To (% Marks)',$CombineClass[SC] - 0.01,$CombineClass[HSC] - 0.01,$CombineClass[FC] - 0.01,'100');
    $ArrDescLen =max(array_map('strlen', $ArrDesc));
    $ClassLabel=str_pad("Class TEMPLATE:",$GradeLabelLen,chr(45),STR_PAD_BOTH )."";
    fwrite($fp,"\r\n");fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));
    
    fwrite($fp, $ClassLabel);fwrite($fp,"\r\n");fwrite($fp,"\r\n");
   
    $ClassDash=str_pad('',$ArrDescLen+47,chr(45))."|";

    fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT)); fwrite($fp,"|");//string padding

    fwrite($fp, $ClassDash);fwrite($fp,"\r\n");
    foreach($ArrDesc as $IndexCls => $ClassDesc)
    {
        $ClassText=str_pad(''.$ArrSrNo[$IndexCls],10,chr(32))."|".str_pad($ClassDesc,$ArrDescLen,chr(32))."|".str_pad($ArrFrom[$IndexCls],$ArrDescLen,chr(32))."|".str_pad($ArrTo[$IndexCls],$ArrDescLen,chr(32))."|";
        
        fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT)); fwrite($fp,"|");//string padding
        fwrite($fp, $ClassText); fwrite($fp,"\r\n"); 

        fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));  fwrite($fp,"|");//string padding
        fwrite($fp, $ClassDash);fwrite($fp,"\r\n");
    }
}



//Abbrevation
$ArrAbbreCode=array('CA','UA','D','DV','IS','Or','Pr','PS','Th','TW','Vi','Cr','AM','AB','PO');
$ArrAbbreName=array('College Assessment','University Assessment','Descriptive','Dissertation and Viva','Internal Assessment','Oral','Practical','Project, Seminar','Theory','Term Work','Viva','Credit','Assessment Method',"Absent",'Project');
$ArrAbbreCode=array_merge($ArrAbbreCode, $ArrOrdinanceSymbol);
$ArrAbbreName=array_merge($ArrAbbreName, $ArrOrdinanceName);

$c=1;
$ArrAbbreNameLen =max(array_map('strlen', $ArrAbbreName));
$AbbreText='';$AbbreDash='';
$AbbreText=str_pad("Abbreviations Used: ",$ArrAbbreNameLen+22,chr(32))."|";
$AbbreDash=str_pad('',$ArrAbbreNameLen+22,chr(45))."|";
fwrite($fp,"\r\n"); fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT)); fwrite($fp,"|");//string padding
fwrite($fp, $AbbreDash);

fwrite($fp,"\r\n"); fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT)); fwrite($fp,"|");//string padding
fwrite($fp, $AbbreText); fwrite($fp,"\r\n"); 

fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT)); fwrite($fp,"|");//string padding
fwrite($fp, $AbbreDash);fwrite($fp,"\r\n"); 

foreach($ArrAbbreCode as $CodeIndex => $Code)
{
    if(!empty($Code))
    {
         fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT)); fwrite($fp,"|");//string padding
        $AbbreText=str_pad($c++,10,chr(32))."|".str_pad($Code ." :",10,chr(32))."|".str_pad($ArrAbbreName[$CodeIndex],$ArrAbbreNameLen,chr(32))."|";
        fwrite($fp, $AbbreText); fwrite($fp,"\r\n"); 

        fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT)); fwrite($fp,"|");//string padding
        fwrite($fp, $AbbreDash);fwrite($fp,"\r\n"); 

       
    }
} 

$HeaderCounter=1;