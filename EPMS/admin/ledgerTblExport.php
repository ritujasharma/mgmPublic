<?
$fp =fopen("outputfile.txt","w");

    //fwrite($fp, "Seat No. : 12344".$EfRollNo."  ");
    fwrite($fp, "     ".UNIVERSITY_NAME_HALLTICKET."  ");
    fwrite($fp,"\r\n\n"); fwrite($fp,"\r\n\n");
    fwrite($fp, "     Result Ledger For");
    fwrite($fp,"\r\n\n"); fwrite($fp,"\r\n\n");
    fwrite($fp, "     Faculty                     : ".$FcDesc);                     fwrite($fp,"\r\n\n");
    fwrite($fp, "     Course                      : ".$CoName);                     fwrite($fp,"\r\n\n");
    fwrite($fp, "     Course Code                 :                       ");       fwrite($fp,"\r\n\n");
    fwrite($fp, "     Mode of Learning            : ");                             fwrite($fp,"\r\n\n");
    fwrite($fp, "     Pattern                     : ".$SessionName);                fwrite($fp,"\r\n\n");
    fwrite($fp, "     Branch                      : ");                             fwrite($fp,"\r\n\n");
    fwrite($fp, "     Course Part                 : ".$EmName);                     fwrite($fp,"\r\n\n");
    fwrite($fp, "     Course Part Term            : ");                             fwrite($fp,"\r\n\n");
    fwrite($fp, "     Event                       : ".$ExmName);                    fwrite($fp,"\r\n\n"); fwrite($fp,"\r\n\n");

    fwrite($fp, "     Paper Level Details:-");                                      fwrite($fp,"\r\n\n"); fwrite($fp,"\r\n\n");
   // fwrite($fp, "     Subject Code      |");

   if(count(array_unique($ArrMsGroupName))=='1' and in_array('NG',array_unique($ArrMsGroupName)))
   {
        foreach($CopyOfArrMsGroupName as $key => $CopyGrpName)
        {
            $CheckShoTYp=$ArrMsShowType[$key];
            $MsHeadCode=array_filter(explode('|',$ArrMsHeadCode[$key]));
            if(!in_array($CheckShoTYp,$ArrNonDisplayHead) and count($MsHeadCode)=='1')
			{
                $GrpName=$ArrMsGroupName[$key];
                $MsWidth='';
                $MsAlign='';
                $MsWidth=$ArrMsWidth[$key];
                $ArrMsShowType[$key];$max='';
                if($CheckShoTYp=='EC')
                {
                    $lengths = array_map('strlen', $ArrOfMEsCode);
                    $max=max($lengths)+5;
                    
                }
                elseif($CheckShoTYp=='SN')
                {
                    $lengths = array_map('strlen', $ArrOfMEsName);
                    $max=max($lengths);
                   
                }
                elseif($ShowType=='SC')
                {
                    $lengths = array_map('strlen', $ArrExamSubEsCredit);
                   // $labelCount=count($ArrMsHeadName[$key]);
                   
                    $max=max($lengths,$labelCount);
                   
                }
                elseif($ShowType=='AM')
                {
                    $lengths = array_map('strlen', $ArrGetEsThPr);
                    $max=max($lengths);
                }
                else
                {
                    $max=10;
                }

                $MsHeight=$ArrMsHeight[$key];
                $MsAlign=$ArrMsAlign[$key]; unset($ArrForordercols);
                //print_r($ArrOfMEsCode); die();
                $ArrForordercols=array_filter(explode('|',$ArrMsOrder[$key]));
                if(in_array('Obt',$ArrForordercols) and $ArrMsShowType[$key]=='M')
                {
                    unset($ArrForordercols[array_search('Obt',$ArrForordercols)]);
                }
                $colspan=count($ArrForordercols);
                if($colspan=='1' and count(array_unique($ArrMsOrder))=='1')
                {  
                    $RowSpanForShowMks='1';
                }elseif($colspan=='1')
                {  
                    $RowSpanForShowMks='2';
                }
                else
                { 
                    $RowSpanForShowMks='1';
                } 
                /* 
                $lengths = array_map('strlen', $ArrMsHeadName);
               echo "hi".$max=max($lengths); die(); */
               $text="";
               $text = str_pad($ArrMsHeadName[$key], $max)."|"; 
               fwrite($fp, $text);
                //fwrite($fp, $ArrMsHeadName[$key]." |");      
                              
            }
        }
        fwrite($fp,"\r\n\n");
        fwrite($fp,"								       ");
        if(count(array_unique($ArrMsOrder))!='1')
        {
            foreach($CopyOfArrMsGroupName as $key => $GrpName1)
            {
                $CheckShoTYp=$ArrMsShowType[$key];
                $MsHeadCode=array_filter(explode('|',$ArrMsHeadCode[$key]));
                if(!in_array($CheckShoTYp,$ArrNonDisplayHead) and count($MsHeadCode)=='1')
                {
                    $GrpName=$ArrMsGroupName[$key];
                    $MsWidth='';
                    $MsAlign='';
                    $MsSubHeadArrays=array_filter(explode('|',$ArrMsOrder[$key]));
                    if(in_array('Obt',$MsSubHeadArrays))
                    {
                        unset($MsSubHeadArrays[array_search('Obt',$MsSubHeadArrays)]);
                    }
                    $CountArrMsOrder=count($MsSubHeadArrays);
                    $MsWidth=$ArrMsWidth[$key];
                    $MsHeight=$ArrMsHeight[$key];
                    $MsAlign=$ArrMsAlign[$key];
                    $max=5;
                    if($CountArrMsOrder!='1')
                    {
                        foreach($MsSubHeadArrays as $SingleSubHead)
                        {
                            $text="";
                            //$text = "|".str_pad($SingleSubHead, $max)."|"; 
                            $text = "|".str_pad($SingleSubHead, $max).""; 
                            fwrite($fp, $text);
                            //fwrite($fp, " |".$SingleSubHead."");
                        } 
                    }
                }
            }
        } 
   }//if close else{}
    fwrite($fp,"\r\n\n");
    fwrite($fp, "  -----------------------------------------------------------------------------------------------------------------------");
    $SrNo=0;
   
       
    foreach ($ArrOfMEsId as $IndexOfEsId => $SingleSubjectEsId)
    {
        fwrite($fp,"\r\n\n");
        $SubjectWiseChildArr=$ArrSubjeForChildEsIdValu[$IndexOfEsId]; 
        $SubjectWiseMsOrder=$ArrSubjeForMsOrder[$IndexOfEsId];
        $SubjectWiseMinMax=$ArrSubjeForMinMax[$IndexOfEsId];
        $EsThPr=$ArrGetEsThPr[$IndexOfEsId];
        $EsName=$ArrOfMEsName[$IndexOfEsId];
        $EsCode=$ArrOfMEsCode[$IndexOfEsId];


        
           

        $EsCredit=$ArrExamSubEsCredit[$IndexOfEsId];
        foreach ($SubjectWiseChildArr as $keychildId => $ChildId)
        {
            $ChildWiseOrder=array_filter(explode('|',$SubjectWiseMsOrder[$keychildId]));
            $ChildWiseMinMax=array_filter(explode('|',$SubjectWiseMinMax[$keychildId]));
            $ShowType=$ArrMsShowType[$keychildId];

            if(!in_array($ShowType,$ArrNonDisplayHead))
            {
                    
                if(in_array('Obt',$ChildWiseOrder) and $ShowType=='M')
                {
                    unset($ChildWiseOrder[array_search('Obt',$ChildWiseOrder)]);
                }
                
                foreach($ChildWiseOrder as $kk => $Order)
                {
                    $Marks='';
                    $max='';
                    if($ShowType=='M')
                    {
                        $max=5;
                        if($Order=='Min')
                        {
                            $Marks=$ChildWiseMinMax[2];
                        }
                        elseif($Order=='Max'){
                            $Marks=$ChildWiseMinMax[1];
                        }
                    }elseif($ShowType=='EC')
                    {
                        $lengths = array_map('strlen', $ArrOfMEsCode);
                        $max=max($lengths)+5;
                        $Marks='';  $Marks=$EsCode;
                    }
                    elseif($ShowType=='SN')
                    {
                        $lengths = array_map('strlen', $ArrOfMEsName);
                        $max=max($lengths);
                        $Marks='';$Marks=$EsName;
                    }
                    elseif($ShowType=='SC')
                    {
                        $lengths = array_map('strlen', $ArrExamSubEsCredit);
                        $max=max($lengths);
                        $Marks='';$Marks=$EsCredit;
                    }
                    elseif($ShowType=='AM')
                    {
                        $lengths = array_map('strlen', $ArrGetEsThPr);
                        $max=max($lengths);
                        $Marks='';$Marks=$EsThPr;
                    }
                    elseif($ShowType=='NO')
                    {
                        
                        $max=3;
                        $Marks='';$Marks=$SrNo;
                    }
                   // $Marks

                    $text="";
                   $text = str_pad($Marks, $max)."|"; 
                   fwrite($fp, $text);
                  // fwrite($fp, "    ".$Marks."   |");
                }
            }
        }
    }

    fwrite($fp,"\r\n\n"); fwrite($fp,"\r\n\n");
    fwrite($fp, "  -----------------------------------------------------------------------------------------------------------------------
    Grade Template Used: 
    -------------------------------------------------------------------------------------------------");  
    fwrite($fp,"\r\n\n"); fwrite($fp,"\r\n\n");
    fwrite($fp, "     Template Name         : ".$CoName);               fwrite($fp,"\r\n\n");
    fwrite($fp, "     Grade Scale           : 10 Point Grade Scale");   fwrite($fp,"\r\n\n");
    fwrite($fp, "     No. Of Intervals      : 7");                      fwrite($fp,"\r\n\n");
    fwrite($fp, "    -------------------------------------------------------------------------------------------------
    ");                      fwrite($fp,"\r\n\n"); fwrite($fp,"\r\n\n");

    fwrite($fp, "     Sr. No.| Grade Abbreviation | From (Marks) | To (Marks)  | GradePoint | Description");    fwrite($fp,"\r\n\n");
    fwrite($fp, "     -------------------------------------------------------------------------------------------------");    fwrite($fp,"\r\n\n");
     
    $ArrGradePointMaster=GradePointMaster($sel_faculty,$sel_course,$sel_branch,$EmId);
    $count=1;
    foreach($ArrGradePointMaster as $Grade)  
    {
        $max='';  $max1=''; $max2=''; $max3=''; $max4='';
        $max=10; $max1=25; $max2=10; $max3=10;   $max4=20;
        
        fwrite($fp, "     ".$count++."     |"); 
        $text1=""; $text=""; $text2=""; $text3=""; $text4="";
        $text1 = str_pad($Grade['GradeName'], $max1)."|"; 
        fwrite($fp, $text1);

        $text = str_pad($Grade['MarksFrom'], $max)."|"; 
        fwrite($fp, $text);

        $text2 = str_pad($Grade['MarksTo'], $max2)."|"; 
        fwrite($fp, $text2);

        $text3 = str_pad($Grade['GradePoints'], $max3)."|"; 
        fwrite($fp, $text3);

        $text4 = str_pad($Grade['GradeDesc'], $max4)."|"; 
        fwrite($fp, $text4);

        fwrite($fp,"\r\n\n");
    }
    fwrite($fp,"\r\n\n");
    fwrite($fp, "     -------------------------------------------------------------------------------------------------"); fwrite($fp,"\r\n\n");
    fwrite($fp, "    GPA TEMPLATE: ");                      fwrite($fp,"\r\n\n");
    fwrite($fp, "     -------------------------------------------------------------------------------------------------"); fwrite($fp,"\r\n\n");

    fwrite($fp,"\r\n\n"); fwrite($fp,"\r\n\n");
    fwrite($fp, "     Template Name         : 10 point Grade Scale");               fwrite($fp,"\r\n\n");
    fwrite($fp, "     Grade Scale           : 10 Point Grade Scale");   fwrite($fp,"\r\n\n");
    fwrite($fp, "     No. Of Intervals      : 7");                      fwrite($fp,"\r\n\n");
    fwrite($fp, "    -------------------------------------------------------------------------------------------------
    ");                      fwrite($fp,"\r\n\n"); fwrite($fp,"\r\n\n");

    fwrite($fp, "     Sr. No.| Grade Abbreviation | From (GPA) | To (GPA) | Description");    fwrite($fp,"\r\n\n");
    fwrite($fp, "    -------------------------------------------------------------------------------------------------
    ");                 fwrite($fp,"\r\n\n");

    $ArrGradePointMaster=CgpaGradePointMaster($sel_faculty,$sel_course,$sel_branch,$EmId);
    $c=1;
    foreach($ArrGradePointMaster as $Grade)  
    {
        $max='';  $max1=''; $max2=''; $max4='';
        $max=10; $max1=25; $max2=10;    $max4=20;
        $text1=""; $text=""; $text2="";  $text4="";

        fwrite($fp, "     ".$c++."     |"); 
       
        $text1 = str_pad($Grade['GradeName'], $max1)."|"; 
        fwrite($fp, $text1);

        $text = str_pad($Grade['MarksFrom'], $max)."|"; 
        fwrite($fp, $text);

        $text2 = str_pad($Grade['MarksTo'], $max2)."|"; 
        fwrite($fp, $text2);

        $text4 = str_pad($Grade['GradeDesc'], $max4)."|"; 
        fwrite($fp, $text4);

        fwrite($fp,"\r\n\n");
    }
    fwrite($fp, "    -------------------------------------------------------------------------------------------------
    ");   fwrite($fp,"\r\n\n"); fwrite($fp,"\r\n\n"); fwrite($fp,"\r\n\n");

    fwrite($fp, "    -------------------------------------------------------------------------------------------------
    ");  fwrite($fp,"\r\n\n");
    fwrite($fp, "    Abbreviations Used: ");                      fwrite($fp,"\r\n\n");
    fwrite($fp, "    -------------------------------------------------------------------------------------------------
    ");  fwrite($fp,"\r\n\n");

    $ArrAbbreCode=array('CA','UA','D','DV','IS','Or','Pr','PS','Th','TW','Vi','Cr','AM','AB');
    $ArrAbbreName=array('College Assessment','University Assessment','Descriptive','Dissertation and Viva','Internal Assessment','Oral','Practical','Project, Seminar','Theory','Term Work','Viva','Credit','Assessment Method',"Absent");
    $SqlOrdinanceMaster="SELECT OrdinanceSymbol,OrdinanceCode,OrdinanceName FROM `OrdinanceMaster`";
    $ResOrdinanceMaster=fexecute($SqlOrdinanceMaster);
    unset($ArrOrdinanceSymbol); unset($ArrOrdinanceName); unset($ArrOrdinanceCode);
    while($GetOrdinanceMaster=farray_fetch($ResOrdinanceMaster))
    {
        extract($GetOrdinanceMaster);
        $ArrOrdinanceSymbol[]=$OrdinanceSymbol;
        $ArrOrdinanceCode[]=$OrdinanceCode;
        $ArrOrdinanceName[]=$OrdinanceName;
        array_push($ArrAbbreCode,$OrdinanceSymbol);
        array_push($ArrAbbreName,$OrdinanceName);
    }

    $c=1;

    foreach($ArrAbbreCode as $CodeIndex => $Code)
    {
        fwrite($fp, "     ".$c++."     |");    
        fwrite($fp, "     ".$Code."    |");     
        fwrite($fp, "     ".$ArrAbbreName[$CodeIndex]."  ");     
        
        fwrite($fp,"\r\n\n");

    }
    fwrite($fp,"\r\n\n");
    fwrite($fp, "  -----------------------------------------------------------------------------------------------------------------------");
    fwrite($fp,"\r\n\n");

    if(in_array($RgNo,$ArrRevalRgNo))
    {
        fwrite($fp, "     Revaluated");    
    }

    fwrite($fp,"\r\n\n");
    fclose($fp);

    ?>