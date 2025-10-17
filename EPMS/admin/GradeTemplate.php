<?  fwrite($fp,"Grade Template Used:");
    fwrite($fp,"\r\n\n");
    fwrite($fp,"-------------------------------------------------------------------------------------------------------------------------------"); 
    fwrite($fp,"\r\n\n"); fwrite($fp,"\r\n\n");
    fwrite($fp, "Template Name         : ".$CoName);               fwrite($fp,"\r\n\n");
    fwrite($fp, "Grade Scale           : 10 Point Grade Scale");   fwrite($fp,"\r\n\n");
    fwrite($fp, "No. Of Intervals      : 7");                      fwrite($fp,"\r\n\n");
    fwrite($fp,"-------------------------------------------------------------------------------------------------------------------------------");                     
    fwrite($fp,"\r\n\n"); 
    fwrite($fp,"\r\n\n");

    fwrite($fp, "Sr.No.| Grade Abbreviation |From(Marks)| To (Marks)| GradePoint| Description");    
    fwrite($fp,"\r\n\n");
    fwrite($fp, "-------------------------------------------------------------------------------------------------");    
    fwrite($fp,"\r\n\n");
     
    $ArrGradePointMaster=GradePointMaster($sel_faculty,$sel_course,$sel_branch,$EmId);
    $count=1;
    foreach($ArrGradePointMaster as $Grade)  
    {
        $max='';  $max1=''; $max2=''; $max3=''; $max4='';
        $max=11; $max1=20; $max2=11; $max3=11;   $max4=17;
        
        fwrite($fp,$count++."     |"); 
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
    fwrite($fp, "-------------------------------------------------------------------------------------------------"); fwrite($fp,"\r\n\n");
    fwrite($fp, "GPA TEMPLATE: ");                      fwrite($fp,"\r\n\n");
    fwrite($fp, "-------------------------------------------------------------------------------------------------"); fwrite($fp,"\r\n\n");

    fwrite($fp,"\r\n\n"); fwrite($fp,"\r\n\n");
    fwrite($fp, "Template Name         : 10 point Grade Scale");               fwrite($fp,"\r\n\n");
    fwrite($fp, "Grade Scale           : 10 Point Grade Scale");   fwrite($fp,"\r\n\n");
    fwrite($fp, "No. Of Intervals      : 7");                      fwrite($fp,"\r\n\n");
    fwrite($fp, "-------------------------------------------------------------------------------------------------
    ");                      fwrite($fp,"\r\n\n"); fwrite($fp,"\r\n\n");

    fwrite($fp, "Sr.No.|Grade Abbreviation |From (GPA)|To (GPA)|Description");    fwrite($fp,"\r\n\n");
    fwrite($fp, "-------------------------------------------------------------------------------------------------
    ");                 fwrite($fp,"\r\n\n");

    $ArrGradePointMaster=CgpaGradePointMaster($sel_faculty,$sel_course,$sel_branch,$EmId);
    $c=1;
    foreach($ArrGradePointMaster as $Grade)  
    {
        $max='';  $max1=''; $max2=''; $max4='';
        $max=9; $max1=19; $max2=9;    $max4=15;
        $text1=""; $text=""; $text2="";  $text4="";

        fwrite($fp, $c++."     |"); 
       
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
    fwrite($fp, "-------------------------------------------------------------------------------------------------
    ");   fwrite($fp,"\r\n\n"); fwrite($fp,"\r\n\n"); fwrite($fp,"\r\n\n");

    fwrite($fp, "-------------------------------------------------------------------------------------------------
    ");  fwrite($fp,"\r\n\n");
    fwrite($fp, "Abbreviations Used: ");                      fwrite($fp,"\r\n\n");
    fwrite($fp, "-------------------------------------------------------------------------------------------------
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
        $max='';  $max1=''; $max2=''; 
        $max=10; $max1=15; $max2=10; 
        $text1=""; $text=""; $text2="";
        
        $text1 = str_pad($c++, $max)."|"; 
        fwrite($fp, $text1);

        $text = str_pad("     ".$Code, $max1)."|"; 
        fwrite($fp, $text);
    
        fwrite($fp, "     ".$ArrAbbreName[$CodeIndex]."  ");     
        
        fwrite($fp,"\r\n\n");

    }
    fwrite($fp,"\r\n\n");
    fwrite($fp, "-----------------------------------------------------------------------------------------------------------------------");
    fwrite($fp,"\r\n\n");

    ?>