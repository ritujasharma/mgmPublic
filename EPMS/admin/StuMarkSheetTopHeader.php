<?php
// If student login then show header
$UserRole = $_SESSION['Role'];

// print_r($_SESSION);exit;
    if(!empty($EfExmHeldDt) and $EfExmHeldDt!='0000-00-00' and in_array('HELDDT_BOT',$FooterShowTyeVaue))
    {
        $temp = new DateTime($EfExmHeldDt.'-01');
        $ExaminationHeldDt = $temp->format('F Y');
    }
    elseif(!empty($EfExmHeldDt) and $EfExmHeldDt!='0000-00-00' and in_array('HELDDT_MNTYER',$FooterShowTyeVaue))
    {
        $date = $EfExmHeldDt;
        $ExaminationHeldDt=date('F, Y', strtotime($date)); 
    }
    else
    {
        $ExaminationHeldDt=$month." ".$year;
    }
    if($ModeType!='L' and PARAM_CONFIG_MODE=="SSUHS")
    { 
        ?>
            <table border="1" width="100%" style="border-collapse: collapse;font-style:Arial">
                <tbody>
                    <tr>
                        <td align="center"><img src="<? echo  "../".UNIVERSITY_LOGO_FRONT; ?>" height="08%" width="08%" /></td>
                        
                        <td align="center" colspan="3">
                        <h2 style="text-align: center;color:red">  <? echo UNIVERSITY_NAME_HALLTICKET;?>  <br> </h2>
                            <h4 style="text-align: center;color:green"> 
                                <? echo $StatementLabel;?>  <br>  <?echo $EmName;echo $ExmShrtName."," . $ExaminationHeldDt.' MARKS'; echo "<br> "; 
                                ?>
                            </h4> 
                           
                        </td>      
                    </tr>
                </tbody>
            </table>  
       <? 
    }
    elseif( (SHOW_MARKSHEET_HEADER!='0' OR $UserRole=='R25' ) and $ModeType!='L')
    {?>
        <table border="1" width="100%" style="border-collapse: collapse;font-style:Arial">
            <tbody>
                <tr>
                    <td align="center"><img src="<? echo  "../".UNIVERSITY_LOGO_FRONT; ?>" height="08%" width="08%" /></td>
                    
                    <td align="center" colspan="3">
                        <?php
                        if(PARAM_CONFIG_MODE=="MUHS")
                        { 
                            ?>
                            <h3 style="font-style:Arial"><? echo UNIVERSITY_NAME_HALLTICKET."<br> <h3>Statement of ".$StatementLabel."<br> ".$ExmShrtName."</h3>";?></h3>
                            <?php
                        }
                        elseif(PARAM_CONFIG_MODE=="BATU")
                        { 
                            ?>
                            <h3 style="font-style:Arial">
                                <?php echo UNIVERSITY_NAME_HALLTICKET; ?>
                            </h3><br>
                            <h4 style="text-transform:uppercase;">
                                semester grade report
                            </h4><br>
                            <?php
                        }
                        else
                        {
                            ?>
                            <h3 style="font-style:Arial"><? echo UNIVERSITY_NAME_HALLTICKET."<br> ( State Central University u/s 3 of UGC Act, 1956 ) <br> Accredited by NAAC with 'A' Grade <br><br><h3>Statement of ".$StatementLabel." For ".$CoName."<br> in ".$EmName. "<br> Examination ".$ExmShrtName."</h3>";?></h3><?
                        }
                        ?>

                    </td>      
                </tr>
            </tbody>
        </table>
        <?
    }
    elseif($ModeType!='L' and PARAM_CONFIG_MODE=="KKSU" )
    { ?>  
        <h4 style="text-align: center">
            Statement of <? echo $StatementLabel;?>  <? echo $CoName; ?> <?echo $EmName;?><br>Examination <?echo $ExmShrtName;?>
        </h4><?
    }
    elseif($ModeType!='L' and PARAM_CONFIG_MODE=="KKSU-ODL")
    { ?>
        <table border="0" width="100%" style="border-collapse: collapse;font-style:Arial">
            <tbody>
                <tr>
                   
                    <td align="center" colspan="3">
                    <h4 style="text-align: center">
                        <span style='font-family: mangal'>मुक्त-दूरस्थ-शिक्षणकेन्द्रम्</span>  <br>(Open & Distance Learning Center)
                        <br>Statement of <? echo $StatementLabel;?>  <? echo $CoName; ?> <?echo $EmName;?><br>Examination <?echo $ExmShrtName;?></h4>
                    </td>
                   <!--  <td align="center" width="8%"><img src="<? echo  "../".UNIVERSITY_LOGO_FRONT; ?>" height="06%" width="06%" /></td>   -->    
                </tr>
            </tbody>
        </table> <? 
    
    }
    elseif($ModeType!='L' and PARAM_CONFIG_MODE=="MGM"  )
    {?> 
        <h4 style="text-align: center">  <? echo $StatementLabel."<br>&nbsp;";echo $EmName.' '.$CoName;?><? echo " ".ucwords($Exmmonth).",".$Exmyear; ?></h4><?
    }
    elseif($ModeType!='L' and PARAM_CONFIG_MODE=="HBSU")
    { ?>  
        <h4 style="text-align: center"> <? echo $StatementLabel;?> Card <br> <? echo $CoName; ?><br> <?echo $EmName;echo " ".$ExmShrtName;?></h4><? 
    }
    elseif($ModeType!='L' and PARAM_CONFIG_MODE=="BATU")
    { 
        ?>  
      <!--   <h4 style="text-align: center"> 
            <? echo $StatementLabel;?>  <br> <?echo  $ExmShrtName;?>
        </h4> -->
        <? 
    }
   else
    { ?>  
        <h4 style="text-align: center"> 
            <? echo $StatementLabel;?> Card <br> <? echo $CoName; ?><br> <?echo $EmName;echo $ExmShrtName."," . $ExaminationHeldDt;?>
        </h4><? 
    }

    $ArrForLedgerTxtFormat=array("KKSU"=>"LedgerFormtTxt_MU.php","KKSU-ODL"=>"LedgerFormtTxt_MU.php","HBSU"=>"LedgerFormtTxt_MU.php","SSUHS"=>"LedgerFormtTxt_MU.php","GU"=>"LedgerFormtTxt_MU.php","MU"=>"LedgerFormtTxt_MU.php","MUHS"=>"LedgerFormtTxt_MUHS.php");

    $ArrForMarkSheet=array("KKSU"=>"StuMarkSheetPdf_GEN.php","KKSU-ODL"=>"StuMarkSheetPdf_GEN.php","HBSU"=>"StuMarkSheetPdf_GEN.php","SSUHS"=>"StuMarkSheetPdf_GEN.php","GU"=>"StuMarkSheetPdf_GU.php","MU"=>"StuMarkSheetPdf_MU.php","MUHS"=>"StuMarkSheetPdf_GEN.php");
    
    $ArrForLedgerPdfFormat=array("KKSU"=>"LedgerFormtTbl_KKSU.php","KKSU-ODL"=>"LedgerFormtTbl_KKSU.php","HBSU"=>"LedgerFormtTbl_HBSU.php","SSUHS"=>"LedgerFormtTbl_GU.php","GU"=>"LedgerFormtTbl_GU.php","MU"=>"LedgerFormtTbl_MU.php","MUHS"=>"LedgerFormtTbl_MU.php");
    include 'StuMarkSheetCalc.php';
    if($ExpTyp=='T')
    {
        $Include=$ArrForLedgerTxtFormat[PARAM_CONFIG_MODE];
        if(empty($Include)){ include 'LedgerFormtTxt_MU.php'; }else{ include $Include; }
        
    }
    elseif($ModeType=='L')
    {
        $Include=$ArrForLedgerPdfFormat[PARAM_CONFIG_MODE];
        if(empty($Include)){ include 'LedgerFormtTbl_MU.php'; }else{ include $Include; }
    }
    else
    {
        $Include=$ArrForMarkSheet[PARAM_CONFIG_MODE];
        if(empty($Include)){ include 'StuMarkSheetPdf_GEN.php'; }else{ include $Include; }
    } 
    
   ?>