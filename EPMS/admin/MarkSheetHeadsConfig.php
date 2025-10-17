    <div class="container-fluid">   
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-11" style="margin-bottom:0px;">
                        <strong>Marksheet Heads</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
               
                    <div class="form-group col-md-2" id='DivMsGroupCode'>
                        <label>Group <font color='red'>*</font></label>
                        <select id="MsGroupCode" name="MsGroupCode" class="form-control input-sm" onchange='ajax_combo3("MarkSheetConfigSave.php","#MarksStatement","#DivGrpName","",".body_overlay","AddGrpName")'>
                            <option value="" >Select</option>
                            <option value="N" >Add New</option>
                            <option value="NG" >No Group</option>
                            <option value="G" >Subjects Group</option>
                            <? 
                            $SqlMarkSheetHead="SELECT distinct MsGroupName FROM `MarkSheetHead` where MsGroupName is not NULL and MsHeadStat='1'";
                            $ResSqlMarkSheetHead=fexecute($SqlMarkSheetHead);
                            while($DataResSqlMarkSheetHead=farray_fetch($ResSqlMarkSheetHead))
                            {
                                extract($DataResSqlMarkSheetHead); ?>
                                <option value="<? echo $MsGroupName; ?>" ><? echo $MsGroupName; ?></option><? 
                            }?>
                        </select> 

                        <label style="margin-top:15px;">Add Sequence No. <font color='red'>*</font></label>
                        <input type="text" name="MsSeqNo" id="MsSeqNo" value="<? echo 0;?>"  onkeypress="return isNumber(event)" maxlength="2"  class="form-control input-sm">
                        
                        <label style="margin-top:15px;">Height <font color='red'>*</font></label>
                        <input type="text" name="MsHeight" id="MsHeight" value="0" class="form-control input-sm" onkeypress="return isNumber(event)" maxlength="2" >
                    </div>

                    <div class="form-group col-md-2" id="DivGrpName">
                        <label>Add Group Name <font color='red'>*</font></label>
                        <input type="text" name="TextGrpName" id="TextGrpName" value="" class="form-control input-sm" disabled>

                        <label style="margin-top:15px;">Width <font color='red'>*</font></label>
                        <input type="text" name="MsWidth" id="MsWidth" value="0" class="form-control input-sm" onkeypress="return isNumber(event)" maxlength="2" >

                        <!-- <input type="checkbox" checked data-toggle="toggle" data-on="Head Active" data-off="Head In-Active" name="MsHeadActive" id="MsHeadActive" > -->
                        <label style="margin-top:15px;">Head Active / In-Active <font color='red'>*</font></label>
                        <select id="MsHeadActive" name="MsHeadActive" class="form-control input-sm">
                            <option value="" >Select</option>
                            <option value="on" >Head Active</option>
                            <option value="off" >Head In-Active</option>
                        </select>
                    </div>

                    <div class="form-group col-md-2">
                        <label>Heading Name <font color='red'>*</font></label>
                        <input type="text" id="MsHeadName" name="MsHeadName" class="form-control input-sm">
                        
                        <label style="margin-top:15px;">Alignment <font color='red'>*</font></label>
                        <select id="MsAlign" name="MsAlign" class="form-control input-sm">
                            <option value="" >Select</option>
                            <option value="Left" >Left Alignment</option>
                            <option value="Right" >Right Alignment</option>
                            <option value="Center" selected >Center Alignment</option>    
                        </select>

                        <label style="margin-top:15px;">Apply For  <font color='red'>*</font></label>
                        <select id="MsApplyFor" name="MsApplyFor" class="form-control input-sm">
                            <option value="" >Select</option>
                            <option value="1" >Marksheet</option>
                            <option value="2" >Ledger</option>
                            <option value="3" selected>Both Ledger & Marksheet</option>    
                        </select>  
                        
                    </div>

                    <div class="form-group col-md-2" id='DivMsGroupCode'>
                        <label>Show Type <font color='red'>*</font></label>
                        <select id="ShowTyp" name="ShowTyp" class="form-control input-sm " >
                            <option value="" >Select</option>
                            <option value="NO" >Show Sr No.</option>
                            <option value="EC" >Show Subjects Code</option>
                            <option value="ECOMR" >Show Subjects Code (OMR)</option>
                            <option value="ECANSEXMBC" >Show Subjects Code With Answersheet Examiner Barcode</option>
                            <option value="SN" >Show Subjects Name</option>
                            <option value="AM" >Show Assessment Method</option>
                            <option value="SC" >Show Subjects Credit</option>
                            <option value="M" >Show Marks</option>
                            <option value="EXM" >Show Exempted Status</option>
                            <option value="C" >Show Credit (Automatically)</option>
                            <option value="CM" >Show Credit (Manually)</option>
                            <option value="G" >Show Grade</option>
                            <option value="GP" >Show Grade Points</option>
                            <option value="CG" >Show C*G</option>
                            <option value="REMARK" >Show Remark</option>
                            <option value="EXABFF_REM" >Show Remark(Exempted / Absent / Fail / Pass )</option>
                            <option value="ST" >Show Total C*G/Subjects Credit/Marks</option>
                        </select>
                        <div style="margin-top:18px;">
                            <label>Is Bold </label>
                            <select id="IsBold" name="IsBold" class="form-control input-sm">
                                <option value="">select</option>
                                <option value="1">Yes</option>
                                <option value="0" selected >No</option>
                            </select>
                        </div> 
                        <input type="checkbox" name="MsSummation_min" id="MsSummation_min" value="1" style="margin-top:40px;">&nbsp;&nbsp;<b>Is Summation (Min) </b><br>
                        <input type="checkbox" name="MsSummation_max" id="MsSummation_max" value="1" >&nbsp;&nbsp;<b>Is Summation(Max) </b><br>
                        <input type="checkbox" name="MsSummation_obt" id="MsSummation_obt" value="1" >&nbsp;&nbsp;<b>Is Summation (Obt)</b>
                        
                       
                    </div>
                    <div class="form-group col-md-2" id="td_part_typ">
                        <span id="ShowHeadId">
                            <label>Add Heads <font color='red'>*</font></label>
                            <select id="MsHeadCode" name="MsHeadCode[]" class="form-control input-sm multiselect-ui" size='6' multiple="multiple"  >
                                <option value="NA-NA" >None</option>
                                <? 
                                foreach($ArrHeadingCode as $Index3 => $HeadingCodes){
                                $HeadingNames=$ArrHeadingName[$Index3];    
                                ?>
                                <option value="<? echo $HeadingCodes; ?>" ><? echo $HeadingNames; ?></option>
                                <? } ?>
                                <option value="TOT-TOT" >Subject Level Total</option>
                            </select>
                        </span>
                        <div style="margin-top:25px;">
                        <label>Marks Mode </label>
                            <select id="MarksMode" name="MarksMode" class="form-control input-sm">
                                <option value="">select</option>
                                <option value="INT">Integer</option>
                                <option value="DECI" selected >Decimal</option>
                            </select>
                        </div>
                        <div style="margin-top:25px;">
                            <input type="button" style="width:100%;" disabled class="btn btn-primary btn-sm" type="button" name="BtnSaveHead" id="BtnSaveHead" value="Define Marksheet Heads" onclick='ajax_combo3("MarkSheetConfigSave.php","#MarksStatement","#HeadsRes","",".body_overlay","DefineMarksheetHeads")'>
                        </div>
					</div>
                    <input type="hidden" name="HidArrHeadingName[]" id="HidArrHeadingName[]" value="Subject Level Total">
                    <input type="hidden" name="HidArrHeadingCode[]" id="HidArrHeadingCode[]" value="TOT-TOT">
                   
                    <div class="form-group col-md-2">
                        <label>Max Marks Order <font color='red'>*</font></label><input type="text" name="MaxOrder" id="MaxOrder" value="<? echo 0;?>" onkeypress="return isNumber(event)" maxlength="2" class="form-control input-sm">
                        
                        <label>Min Marks Order <font color='red'>*</font></label><input type="text" name="MinOrder" id="MinOrder" value="<? echo 0;?>"  onkeypress="return isNumber(event)" maxlength="2" class="form-control input-sm"> 
                        
                        <label>Obt Marks Order <font color='red'>*</font></label><input type="text" name="ObtOrder" id="ObtOrder" value="<? echo 0;?>"onkeypress="return isNumber(event)" maxlength="2" class="form-control input-sm" >
                    </div>
                </div>
            </div>
        </div>
    </div> 
    <div id="HeadsRes"></div>