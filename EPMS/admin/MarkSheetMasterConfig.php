<div class="container-fluid">
    <div class="panel panel-default">
        <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
            <div class="row">
                <div class="form-group col-md-11" style="margin-bottom:0px;">
                    <strong>Marksheet Master</strong>
                </div>
            </div>
        </div>
        <div class="panel-body" style="background-color:#eeeeee;">
            <div class="row">
                <div class="form-group col-md-2">
                    <label>Marksheet Type <font color='red'>*</font></label>
                    <?php  $sql="select CdId,CdDesc from codes where CdType='MARKSTYP' order by CdSeq";
                        sel_property("MarksheetType",$sql,"CdId","CdDesc",$MarksheetType,'1','1',$size,"form-control input-sm",$disabled,'ajax_combo3("MarkSheetConfigSave.php","#MarksStatement","#SaveMsg","",".body_overlay","ShowMarkType")',$AllId,$AllLabel,$multicheckbox,$selectAllActive);?>
                </div>
                <div class="col-md-2 form-group" id="td_session">
                    <?
                        select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("MarkSheetConfigSave.php","#MarksStatement","#td_esession","",".body_overlay","ShowExamination")','1'); ?>
                </div>
                <div class="col-md-2 form-group" id="td_esession">
                    <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("MarkSheetConfigSave.php","#MarksStatement","#td_faculty","",".body_overlay","cts_esession")','','1'); ?>
                </div>
                <div class="form-group col-md-2" id="td_faculty">
                    <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("MarkSheetConfigSave.php","#MarksStatement","#td_course","",".body_overlay","cts_faculty")',$label,$name,$value,'1'); ?>
                </div>
                <div class="form-group col-md-2" id="td_course">
                    <? select_course("","1","0","","form-control input-sm chosen",$disabled,'ajax_combo3("MarkSheetConfigSave.php","#MarksStatement","#WrkFlwStage","",".body_overlay","cts_course")',$label,$name,$value,'1'); ?>
                </div>
                <div class="form-group col-md-2" id="TdBranch">
                    <? select_branch("1","","","form-control input-sm",$disabled,$Condition,'ajax_combo3("MarkSheetConfigSave.php","#MarksStatement","#TdExam","",".body_overlay","Branch");',"",'1',"1",""); ?>
                </div>
                <div class="form-group col-md-2" id="TdExam">
                    <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ApprovMarkStatementSave.php","#MarkStatement","#StudentList","",".body_overlay","StuData")',$label,$value,$IsLabel,'1'); ?>
                </div>
                <div class="form-group col-md-2">
                    <label>Marksheet Name <font color='red'>*</font></label>
                    <input type="text" id="MarkSheetName" name="MarkSheetName" class="form-control input-sm">
                </div>
                <div class="form-group col-md-2">
                    <? select_orientation($condition,'0',$required,$size,"form-control input-sm",$disabled,'MarkSheetOrient','','1'); ?>
                </div>
                <div class="form-group col-md-4">
                    <label>Remark, If Any?</label>
                    <input type="text" id="MarkSheetRmk" name="MarkSheetRmk" class="form-control input-sm">
                </div>
                <div class="form-group col-md-2">
                    <label> Candidate Name Format</label>
                    <?php  $sql="select CdCode,CdDesc from codes where CdType='NAMEFORMAT' order by CdSeq";
                        sel_property("ShowCandiName",$sql,"CdCode","CdDesc",$ShowCandiName,$refresh,$required,$size,"form-control input-sm",$disabled,$onclick,$AllId,$AllLabel,$multicheckbox,$selectAllActive);?>
                </div>
                
                <div class="form-group col-md-4" id='DivMsGroupCode1'>
                    <label>Show Type <font color='red'>*</font></label>
                    <select id="MarksheetShowTyp" name="MarksheetShowTyp[]" class="multiselect-ui" multiple="multiple">
                        <? 
                        $SqlGR_TOT="SELECT CdId,CdDesc FROM `codes` where CdType='GR_TOT' and CdId='4'";
                        $ResSqlGR_TOT=fexecute($SqlGR_TOT);
                        while($GetGR_TOT=farray_fetch($ResSqlGR_TOT))
                        {
                            extract($GetGR_TOT);?>
                            <option value="GR_TOT<? echo $CdId;?>" ><? echo $CdDesc;?></option><?
                        }
                        ?>
                        <option value="SCUMMU" >Show Cummulative</option>
                        <option value="SAGGMKS" >Show Aggregate Marks</option>
                        <option value="TOTSUBCREDIT_MANUAL" >Show Total Subject Credit (Calculate Manually)</option>
                        <option value="GR_TOT2" >Show Total Marks and Obtinaed Marks Of Appear Subjects ( Exam Form )</option>
                        <option value="GR_TOT2_OBT" >Show Only Total Obtinaed Marks Of Appear Subjects ( Exam Form )</option>
                        <option value="ORDSYM_WITHGP" >Show Ordinance / Grace Symbol With Grade Point</option>
                        
                        <option value="SUB_EXCLUDED_GRANT_TOTAL" >Show Subjects Excluded in Grant Total (Decimal)</option>
                        <option value="SUB_EXCLUDED_GRANT_TOTAL_INTEGER" >Show Subjects Excluded in Grant Total (Integer)</option>
                        
                    </select> 
                </div>
              
                <!-- <div class="form-group col-md-2">
                    <label>Show Result Declared Date </label>
                    <select id="ShowResDeclDt" name="ShowResDeclDt" class="form-control input-sm">
                        <option value="" >Select</option>
                        <option value="SRDD" >Show Result Declared Date (Month Year) Format (With Label)</option>
                        <option value="SRDDN" >Show Result Declared Date (d-m-Y) Format (With Label)</option>
                        <option value="SRDD_NOLABEL" >Show Result Declared Date (Month Year) Format (Without Label)</option>
                        <option value="SRDDN_NOLABEL" >Show Result Declared Date (d-m-Y) Format (Without Label)</option>
                    </select>
                </div> -->
                <div class="form-group col-md-2">
                    <label>Marksheet Title</label>
                        <textarea id="MarkSheetTitle" name="MarkSheetTitle" class="form-control input-sm"> </textarea>
                </div>
                <div class="form-group col-md-2" >
                    <label>Header Font Size</label>
                    <select name="MarkSheetFontSize" id="MarkSheetFontSize" class="form-control input-sm" >
                        <option value="" >Select</option>
                        <?
                            foreach(range('1','100') as $v)
                            {
                                ?><option value="<? echo $v;?>" > <? echo $v;?> </option><? 
                            }
                        ?>
                    </select>
                </div>
                <!-- Set the header content line height Mamta-->
                <div class="form-group col-md-2" >
                    <label>Header Content Height</label>
                    <select name="MarksContHeight" id="MarksContHeight" class="form-control input-sm" >
                        <option value="">Select</option>
                        <?
                            foreach(range(1, 5, 0.1) as $v)
                            {
                                ?><option value="<? echo $v;?>" > <? echo $v;?> </option><? 
                            }
                        ?>
                    </select>
                </div>
                <!-- Set the header content line height -->
                <div class="form-group col-md-2" >
                    <label>Marks Content Size</label>
                    <select name="MarksContentFontSize" id="MarksContentFontSize" class="form-control input-sm" >
                        <option value="" >Select</option>
                        <?
                            foreach(range('1','100') as $v)
                            {
                                ?><option value="<? echo $v;?>" > <? echo $v;?> </option><? 
                            }
                        ?>
                    </select>
                </div>
            </div>
            <div class="row">
                <!-- Show/hide table border Mamta-->
                <div class="form-group col-md-2" >
                    <label>Show Marks Table Border</label>
                    <select name="MarksTblBorder" id="MarksTblBorder" class="form-control input-sm" >
                        <option value="">Select</option>
                        <option value="1" selected="selected">Yes</option>
                        <option value="0">No</option>
                    </select>
                </div>
                <!-- Show/hide table border -->

                <div class="form-group col-md-2">
                    <label> Show Header Detail In </label>
                    <select class="form-control input-sm" name="HeadContLcUc" id="HeadContLcUc">
                        <option value="LC" selected="selected">Lower Case</option>
                        <option value="UC">Upper Case</option>
                    </select>
                </div>   
                
                <div class="form-group col-md-2">
                    <label> Show Marksheet Pattern </label>
                    <select class="form-control input-sm" name="MarksPattern" id="MarksPattern">
                        <option value="1" selected="selected">Vertical Subjects Pattern</option>
                        <option value="2">Horizontal Subjects Pattern</option>
                    </select>
                </div> 

            </div>
        </div>
    </div>
</div>
