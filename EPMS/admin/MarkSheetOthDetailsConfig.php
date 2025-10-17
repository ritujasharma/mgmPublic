<div class="container-fluid">
    <div class="panel panel-default">
        <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
            <div class="row">
                <div class="form-group col-md-11" style="margin-bottom:0px;">
                    <strong>Marksheet Other Details</strong>
                </div>
            </div>
        </div>
        <div class="row">
        <? 
        $Limit=10;
        $QuerycodesForNum="SELECT CdCode,CdDesc,CdId,CdSpFlag FROM `codes` WHERE CdType='MKS_CONFIG'";
        $TotalNumRecords=mysqli_num_rows(fexecute($QuerycodesForNum));
        $Loop=ceil($TotalNumRecords/ $Limit);
        $Start=0;
        $F=1;
        $DivSize=12;
        $ColMdVal=$DivSize/$Loop;
        for($j=1;$j<=$Loop;$j++) 
        { ?>
            <div class="form-group col-md-<? echo $ColMdVal;?>" style="padding-top:5px;">
                <table class="table table-bordered" id="myTable" style="font-size:13px;">
                    <thead>
                        <tr>
                            <th style="text-align:center">No.</th>
                            <th> Action </th>
                            <th style="text-align:center">Values</th>
                        </tr>
                    </thead>
                    <tbody><?
                    $Querycodes="SELECT CdCode,CdDesc,CdId,CdSpFlag FROM `codes` WHERE CdType='MKS_CONFIG' limit $Start,$Limit ";
                    $Start=$Start+$Limit;
                    $ResQueryCode=fexecute($Querycodes);
                    while($CodeData=farray_fetch($ResQueryCode))
                    {
                        extract($CodeData); ?>
                        <tr>
                            <td align="center"> <?php echo $F++; ?></td>
                            <td style="padding-left:10px !important;"> <?php echo $CdDesc;?></td>
                            <td align="center"> <?php 
                            SelectCodes("",$refresh,"",$CdCode,$onclick,'1','',$CdCode,'','','CdId','150');?> </td>
                        </tr><?
                        if(empty($MarkSheetId))
                        {
                            $DefaultValue=get_val("SELECT CdId FROM `codes` WHERE CdType='$CdCode' and CdSpFlag='D' limit 1","CdId");
                            ?><script> $('#<? echo $CdCode;?>').val('<? echo $DefaultValue;?>');</script><?
                        }
                    }?>
                    </tbody>
                </table>
            </div><?
        }?>
    </div>
    <div class="row">
            <? 
            $ArrForConfTyp=array("1"=>"Cumulative  Details","2"=>"Current Exam Marks Details","3"=>"Previous Exam Marks Details");
            $ArrForConfSplval=array("1"=>"CumuDetails","2"=>"CurrentExam","3"=>"PreviousExam");
            ?>
            <div class="form-group col-md-2">
                <label>Configuration Type</label>
                <select name="TypeOfConfig" id="TypeOfConfig" class="form-control input-sm" onchange='ajax_combo3("MarkSheetOthDetailsConfigSave.php","#MarksStatement","#SaveMsg","",".body_overlay","ChangeTypeOfConfig");'>
                    <option value="">Select</option>
                    <option value="1">Cumulative  Details</option>
                    <option value="2">Current Exam Marks Details</option>
                    <option value="3">Previous Exam Marks Details</option>
                    <option value="4">Marks Sheet Footer Details</option>
                </select>
            </div>
            <div class="form-group col-md-2">
                <label> No. of Row</label>
                <? selectRandomNumberCombo($refresh,$required,'100',"form-control input-sm",$disabled,"10",'ajax_combo3("MarkSheetOthDetailsConfigSave.php","#MarksStatement","#ResOfConfigType","",".body_overlay","ShowCummuConfig");',$compl,"RowNoForCType");?>
            </div>

            <div class="form-group col-md-2">
                <label> No. of Columns</label>
                <? selectRandomNumberCombo($refresh,$required,'100',"form-control input-sm",$disabled,"14",'ajax_combo3("MarkSheetOthDetailsConfigSave.php","#MarksStatement","#ResOfConfigType","",".body_overlay","ShowCummuConfig");',$compl,"ColumNoForCType");?>
            </div> 
            <div class="form-group col-md-2" style="padding-top:25px !important">
                <input type="button" class="btn btn-primary btn-sm" name="BtnAdd" id="BtnAdd" value="Add" onclick='return ajax_combo3("MarkSheetConfigSave.php","#MarksStatement","#SaveMsg","",".body_overlay","SaveHeaderConfig");'>
            </div>
            <div class="form-group col-md-2" id="DivMarkSchema">
                <label> Marksheet Schema</label>
                <?sel_property("ConfigTypSchemaId","SELECT MarkSheetId,MarkSheetName FROM `MarkSheetMaster` where MarkSheetStat='1' and MarkSheetExtra!=''","MarkSheetId","MarkSheetName",$HeaderSchemaId,$refresh,$required,$size,"form-control input-sm",$disabled,$onclick,$AllId,$AllLabel,$multicheckbox,$selectAllActive);?>
            </div>
            <div class="form-group col-md-2" style="padding-top:25px !important" id="DivCopyMarkSchema">
                <input type="button" class="btn btn-primary btn-sm" name="BtnAdd" id="BtnAdd" value="Copy Configuration Type" onclick='return ajax_combo3("MarkSheetOthDetailsConfigSave.php","#MarksStatement","#SaveMsg","",".body_overlay","CopyConfigTypeSchema");'>
            </div>
            <div class="form-group col-md-12" id="ResOfConfigType"></div>
            <div class="form-group col-md-12" id="ResOfConfigTypeTbl"></div>
    </div>
    <div class="row">
        <div class="col-md-4">
            <table class="table table-bordered"> 
            <thead><th colspan="2">Order Details For Configuration Type</th></thead>
            <?
            foreach($ArrForConfTyp as $KyTyp => $ConfTyp)
            {?>
                <tr>
                    <td>
                        <? echo $ConfTyp;?></td><td> <? selectRandomNumberCombo($refresh,$required,'100',"",$disabled,"4",'',$compl,"Order[$ArrForConfSplval[$KyTyp]]",$ArrForConfSplval[$KyTyp]);?>
                    </td>
                </tr><?
            }?>
            </table>
            <input type="hidden" name="JsonConfigurationType" value='<?echo json_encode($ArrForConfTyp);?>'>
        </div>
        <div class="col-md-4">
            <table class="table table-bordered"> 
            <thead><th colspan="2">Font Size For Configuration Type</th></thead>
            <?
            foreach($ArrForConfTyp as $KyTyp => $ConfTyp)
            {?>
                <tr>
                    <td> <? echo $ConfTyp;?> </td>
                    <td>
                    <select name="ConfigTypFontSize[<? echo $ArrForConfSplval[$KyTyp];?>]" id="FontSize<? echo $ArrForConfSplval[$KyTyp];?>" style="width:100px">
                        <option value="" >Select</option><?
                        foreach(range('1','100') as $v)
                        {
                            ?><option value="<? echo $v;?>" > <? echo $v;?> </option><? 
                        } ?>
                    </select>
                    </td>
                </tr><?
            }?>
            <tr>
                <td>Footer Details</td>
                <td>
                    <select name="ConfigTypFontSize[footer]" id="FontSizefooter" style="width:100px">
                        <option value="" >Select</option><?
                        foreach(range('1','100') as $v)
                        {
                            ?><option value="<? echo $v;?>" > <? echo $v;?> </option><? 
                        }?>
                    </select>
                </td>
            </tr>
            </table>
        </div>
    </div>
</div>
</div>
<?
$ArrForCustomCummuColumn1=array("NA"=>"Not Applicable","CummuTotCrd"=>"Show Total Credit","CummuTotEGP"=>"Show Total EGP","CummuResStatus"=>"Show Result Status","CummuGrdTot"=>"Show Grand Total","CummuOrdinance"=>"Show Ordinance","SCGPA"=>"Show CGPA","SGRADE"=>"Show Grade","SCGPAG" => "Show CGPA Grade","CumulativeSubCredit"=>"Cumulative Subject Credits","CumulativePrevEfGP_CR"=>"Cumulative Grade Points");

$ArrForCustomCummuColumn2=array(
    "NA"=>"Not Applicable",
    "EXMNAME"=>"Show Exam Name",
    "SRES"=>"Show Result",
    "SEGP"=>"Show Earned Grade Point",
    "STOTCREDIT"=>"Show Total Credit (Integer)",
    "STOTCREDIT_DECIMAL"=>"Show Total Credit (Decimal)",
    "SCGPA"=>"Show CGPA",
    "SGRADE"=>"Show Grade With Description",
    "SGRADEONLY"=>"Show Grade Only",
    "SORD"=>"Show Ordinance / Grace",
    "SCLASS"=>"Show Class",
    "SPERC"=>"Show Percentage",
    "SGT"=>"Show Grand Total",
    "SGTNTEXT"=>"Show Grand Total + Grand Total Text",
    "SGTITEXT"=>"Show Grand Total In Text",
    "SSGPA"=>"Show SGPA",
    "SCLASS_APPEARED_SUB"=>"Show Class (Appeared Subject)",
    "SPERC_APPEARED_SUB"=>"Show Percentage (Appeared Subject)",
    "SGT_APPEARED_SUB"=>"Show Grand Total of Appeared Subject",
    "SGTNTEXT_APPEARED_SUB"=>"Show Grand Total + Grand Total Text (Appeared Subject)",
    "SGTITEXT_APPEARED_SUB"=>"Show Grand Total In Text (Appeared Subject)",
    "SSGPA_APPEARED_SUB"=>"Show SGPA of Appeared Subject",
    "SHOW_FAIL_SUBNAME"=>"Show Failed Subjects Name",
    "SHOW_DISTINCT_PART_SUBNAME"=>"Show Part Level Distinction Subjects Name",
    "TotAttempt"=>"Total Attempts of Exam"); //current exam 

$ArrForCustomCummuColumn3=array("NA"=>"Not Applicable","PrevEXMNAME"=>"Show Exam Name","Prev_EXMNAME_SEAT_EVENT"=>"Show Exam Name + Seat No + Exam Event","PrevTotCrd"=>"Show Credit(Integer)","PrevTotCrdDecimal"=>"Show Credit (Decimal)","PrevTotEGP"=>"Show EGP","PrevResStatus"=>"Show Result","PrevSGPA"=>"Show SGPA","Prev_SSGPA_APPEARED_SUB"=>"Show SGPA of Appeared Subject","PreTotAttempt"=>"Total Attempts of Exam");

$ArrForCustomCummuColumn4=array("NA"=>"Not Applicable","Label_Only" => "Show Label Only","Label_Only_Footer" => "Show Footer Label Only","HELDDT_BOT"=>"Show Exam Held Date( M-Y )","HELDDT_MNTYER"=>"Show Exam Held Date (Month Year) ","SSRNB"=>"Show Statement.No ","SRDD"=>"Show Result Declared Date (Month Year) Format","SRDDN"=>"Show Result Declared Date (d-m-Y) Format","SPLACE"=>"Show Place","COESIGN"=>"Show Signature of CONTROLLER OF EXAMINATIONS","DOESIGN"=>"Show Signature of Director of Examination","DEANSIGN"=>"Show Signature of Dean / Principal","SRES"=>"Show Result", "STOTCREDIT"=>"Credits (Integer) (Current Semester Performance)", "STOTCREDIT_DECIMAL"=>"Credits (Decimal) (Current Semester Performance)", "SEGP"=>"Grade Point ( Integer ) ( Current Semester Performance )", "SEGP_Decimal"=>"Grade Point ( Decimal ) ( Current Semester Performance )", "SSGPA"=>"SGPA ( Current Semester Performance )", "CummuTotCrd"=>"Credits ( Cumulative Performance )", "CumulativePrevEfGP_CR"=>"Grade Point ( Integer ) ( Cumulative Performance )", "CumulativePrevEfGP_CR_Decimal"=>"Grade Point ( Decimal ) ( Cumulative Performance )", "SCGPA"=>"CGPA ( Cumulative Performance )");


foreach($ArrForCustomCummuColumn1 as $IndexForCummuCol => $CummuColVal)
{
    ?>
    <input type="hidden" name="ArrForCustomCummuColumn1[<? echo $IndexForCummuCol;?>]" value="<? echo $CummuColVal;?>">
    <input type="hidden" name="AllCustomCummuColumn[<? echo $IndexForCummuCol;?>]" value="<? echo $CummuColVal;?>">
    <?php
}
foreach($ArrForCustomCummuColumn2 as $IndexForCummuCol => $CummuColVal)
{
    ?>
    <input type="hidden" name="ArrForCustomCummuColumn2[<? echo $IndexForCummuCol;?>]" value="<? echo $CummuColVal;?>">
    <input type="hidden" name="AllCustomCummuColumn[<? echo $IndexForCummuCol;?>]" value="<? echo $CummuColVal;?>">
    <?php
}
foreach($ArrForCustomCummuColumn3 as $IndexForCummuCol => $CummuColVal)
{
    ?>
    <input type="hidden" name="ArrForCustomCummuColumn3[<? echo $IndexForCummuCol;?>]" value="<? echo $CummuColVal;?>">
    <input type="hidden" name="AllCustomCummuColumn[<? echo $IndexForCummuCol;?>]" value="<? echo $CummuColVal;?>">
    <?php
}
foreach($ArrForCustomCummuColumn4 as $IndexForCummuCol => $CummuColVal)
{
    ?>
    <input type="hidden" name="ArrForCustomCummuColumn4[<? echo $IndexForCummuCol;?>]" value="<? echo $CummuColVal;?>">
    <input type="hidden" name="AllCustomCummuColumn[<? echo $IndexForCummuCol;?>]" value="<? echo $CummuColVal;?>">
    <?php
}


?>