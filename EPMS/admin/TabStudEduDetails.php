<?
    $SpclValue="TabStudEduDetails";
    require("TabStudPrevNext.php");
    $LabelForLevel="Course Level "; 
    $LabelForQualiName="Course Name";    
    $LabelForStream="Faculty"; 
    if (PARAM_CONFIG_MODE == 'RS') 
    {
        $LabelForUniversity="School / College Name";
        $LabelForSeatNumber="Roll No / ID";
    }
    else 
    {
        $LabelForUniversity="Board / University";
        $LabelForSeatNumber="Seat Number";
    }
    
    $StuAcadEmSrNo=GetEmSrNo($StuAcadEmId);
    $ConditionCouElg="ElgCoSnNo='$sel_session' and AdmCoId='$StuAcadCoId' and AdmBrId='$StuAcadBrId' and AdmEmSrNo='$StuAcadEmSrNo' and ElgCoStat='1' and EntryStat='E'";

    if(PARAM_CONFIG_MODE=='PAHSU') { $LabelForRgNo='Enter PRN No.'; }
    else { $LabelForRgNo='Mark List Registration No.'; }
    if(PARAM_CONFIG_MODE=="KKH"){ $HideDiv = "style='display:none;'"; }
   
?>
<!-- Panel Start -->
<div class="panel-group submitresume" id="PanelEduDets" style="display:none;">
    <div class="panel panel-default">
        <div class="panel-heading pull-left full_container mb10"><h4 class="panel-title pull-left"> <a>Qualification Details</a> </h4> </div>
        <div id="collapseOne">
            <div class="panel-body"><?
                ?>
                <div class="row" style="padding-top:6px; padding-bottom:6px;">
                    <div class="col-md-2 form-group " ID="Colvl">
                        <label ><? //secho $LabelForLevel;?></label><span style="color:red"> *</span>
                        <? select_level(" and LevelId in (select ElgCoLevel from `CoursesElg` where $ConditionCouElg) ","1","","","form-control input-sm",$disabled,"","StuQualLvl","StuQualLvl",'ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#DivQualName","",".body_overlay","QualName");',"","","","1","1"); ?>
                    </div>
                    <div class="col-md-3 form-group" id="DivQualName"> <?
                        if(SHOW_COURSE_FORMAT=='TEXT')
                        {
                            ?> <label ><? echo $LabelForQualiName;?></label><span style="color:red"> *</span>
                            <input type="text" name="StuQualName" id="StuQualName" value=""  class="form-control input-sm"><?
                        }
                        elseif(SHOW_COURSE_FORMAT=='COMBO')
                        {
                            Select_Course_Elg("and $ConditionCouElg and ElgCoLevel='$StuQualLvl' $QualiCondition",'1',$required,$size,"form-control input-sm add",$disabled,'ajax_combo3("QualiConfigSave.php","#AdmElg","#SaveMsg","",".body_overlay","ShowQuaLvl")',$LabelForQualiName,'StuQualName',$StuQualName,'1');
                        } ?>
                    </div>
                    
                    <div class="col-md-3 form-group" id="DivSubject" style='display:none;'>
                        <label style="padding-left:0;" class="control-label" id="LabelSubjectName" for="textinput">Subject Name</label><span style="color:red"> *</span>
                        <input type="text" name="TxtSubName" id="TxtSubName" value="" disabled class="form-control input-sm">
                    </div> 
                    <div class="col-md-2 col-sm-12 form-group">
                        <?  
                        SelectCodes($condition,'1','form-control input-sm',"StuQualResStat",'ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#SaveMsgEdu","",".body_overlay","ResultStatValidation")','1',"Result Status",'RESULTSTAT',$disabled,$multicheckbox,$CustomComboVal,$size);?>
                    </div>  
                    <div class="col-md-3 form-group" id="UnivBoardId">
                        <label id="LabelBoardUniversity" ><? echo $LabelForUniversity;?></label><span style="color:red"> *</span>
                        <?
                        if(SHOW_BOARD_OR_UNIVERSITY_FORMAT=='TEXT')
                        {?>
                            <input type="text" name="StuQualUni" id="StuQualUni" value=""  class="form-control input-sm"><?
                        }
                        elseif(SHOW_BOARD_OR_UNIVERSITY_FORMAT=='COMBO' and SHOW_COLLEGE_NAME=='1')
                        {
                            SelectBoardUniversity("and UnivBoardType='$StuQualLvl'","1","form-control input-sm","StuQualUni",'ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#ClgDiv","",".body_overlay","ShowClgs")');
                        }
                        elseif(SHOW_BOARD_OR_UNIVERSITY_FORMAT=='COMBO')
                        {
                            SelectBoardUniversity("and UnivBoardType='$StuQualLvl'","0","form-control input-sm","StuQualUni",'');
                        }
                        ?>
                    </div>
                    <?
                    if (PARAM_CONFIG_MODE == 'SSUHS') 
                    {
                        // Mamta
                        ?>
                        <div class="form-group col-md-2">
                            <label style="padding-left:0;" class="control-label" for="textinput">Type of Institute</label><span style="color:red"><b>*</b></span>
                            <select class="form-control input-sm" name="StuQualClgType" id="StuQualClgType">
                                <?php
                                unset($ArrClgTyp);
                                unset($ArrClgTypId);
                                $SqlClgType="select CTypeId, CoType from CtCoType where EntryStat='E' and CoTypeStat='1' order by CoSeq";
                                $ResClgType=fexecute($SqlClgType);
                                while($GetClgType=farray_fetch($ResClgType))
                                {
                                    extract($GetClgType);
                                    $ArrClgTyp[] = $CoType;
                                    $ArrClgTypId[] = $CTypeId;
                                }
                                ?><option value="">Select</option><?
                                foreach ($ArrClgTypId as $IndexCt => $ClgTypId) 
                                {
                                    $CoType = $ArrClgTyp[$IndexCt];
                                    ?><option value="<? echo $ClgTypId; ?>"><? echo $CoType; ?></option><?
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;"  class="control-label" for="textinput" id="LabelStuQualMediIns">Medium of Instruction<span style="color:red"><b>*</b></label>
                            <?php
                                $SqlLang="select LangId, LangName from LanguageMaster where LangStat='1' order by LangSeq";
                                sel_property("StuQualMediIns",$SqlLang,'LangId','LangName',$StuQualMediIns,'0','0','','form-control input-sm','');
                            ?>
                        </div>
                        <?php
                    }
                    if(SHOW_COLLEGE_NAME=='1') 
                    {
                        ?> 
                        <div class="col-md-4 col-sm-12 form-group" id="ClgDiv">
                            <label style="padding-left:0;" class="control-label"  for="textinput">College / School  Name</label>
                            <label id="LabelClgSch"></label>
                            <input class="form-control input-sm" type="text" id="StuQualClg" name="StuQualClg"  />
                        </div>
                        <?
                    }
                    ?>
                    <div class="col-md-2 col-sm-12 form-group" id="DivPassYr">
                       <?   $DefinedStrtYr=date("Y",strtotime($StuBirthDate));
                            $CustomEndYr=date("Y"); 
                            select_year('Year Of Passing','StuQualPassYr',$StuQualPassYr,$disabled,$session_start,'',$ArrSpclId[0],$required,'0', '',$CustomEndYr,$DefinedStrtYr); ?>
                    </div>
                    
                    <div class="col-md-2 col-sm-12 form-group" <?php echo $RgNoField; ?> id="RgNoDiv" <?php echo $HideDiv; ?> >
                        
                        <label style="padding-left:0;" class="control-label" for="textinput" id="LabelNameForRgNo"> <? echo $LabelForRgNo;?> </label><label id="LabelRegistrationNumber"></label>
                        <input class="form-control input-sm" type="text" id="StuQualRgNo" name="StuQualRgNo" />
                    </div>
                    <div class="col-md-2 col-sm-12 form-group" <?php echo $HideDiv; ?> >
                        <label style="padding-left:0;" class="control-label"  for="textinput"><?php echo $LabelForSeatNumber; ?></label>
                        <label id="LabelSeatNumber"></label>
                        <input class="form-control input-sm" type="text" id="StuQualSeatNo" name="StuQualSeatNo" />
                    </div>

                    <div class="col-md-2 col-sm-12 form-group">
                        <label style="padding-left:0;" class="control-label" id="" for="textinput">Obtained Marks</label>
                        <label id="LabelObtainedMarks"></label>
                        <input class="form-control input-sm" type="text" id="StuQualMarksObt" name="StuQualMarksObt" maxlength="6" onblur="return CalPercent();" />
                    </div>
                    <div class="col-md-2 col-sm-12 form-group">
                        <label style="padding-left:0;" class="control-label" id="" for="textinput">Total Marks</label>
                        <label id="LabelTotalMarks"></label>
                        <input class="form-control input-sm" type="text" id="StuQualMarksTot" name="StuQualMarksTot" maxlength="6" onblur="return CalPercent();" />
                    </div>
                    <div class="col-md-2 col-sm-12  form-group">
                        <label style="padding-left:0;" class="control-label" for="textinput">Percentage</label>
                        <label id="LabelPercentage"></label>
                        <input class="form-control input-sm" type="text" id="StuQualPercent" name="StuQualPercent" />
                    </div>
                    
                    
                    <div class="col-md-2 col-sm-12 form-group"> 
                        <label style="padding-left:0;" class="control-label" for="textinput">Grade</label>
                        <label id="LabelGrade"></label>
					<? 
                        SelectCodes($condition,$refresh,"form-control input-sm","StuQualGrade",$onclick,"","","GRD",$disabled,$multicheckbox); ?>
                    </div>
                    <div class="col-md-2 col-sm-12 form-group">
                        <label style="padding-left:0;" id="LabelCGPI" class="control-label" for="textinput">CGPI</label>
                        <input class="form-control input-sm" type="text" id="StuQualCgpi" name="StuQualCgpi" />
                    </div>
                    <div class=
                    "col-md-2 col-sm-12 form-group">
                        <label style="padding-left:0;" class="control-label" for="textinput">Class / Division</label>
                        <label id="LabelClass"></label>
						<? 
                        SelectCodes($condition,$refresh,"form-control input-sm","StuQualClass",$onclick,"","","ClTTPE",$disabled,$multicheckbox);?>
                    </div>
                    <div class="col-md-2 col-sm-12 form-group">
                        <label style="padding-left:0;" id="" class="control-label" for="textinput">Place</label>
                        <label id="LabelPlace"></label>
                        <input class="form-control input-sm" type="text" id="StuQualPlace" name="StuQualPlace" value="" onkeyup="this.value = this.value.toUpperCase();"/>
                    </div>
                    <!-- Rs -->
                    <?php 
                    if (PARAM_CONFIG_MODE == 'RS') 
                    {
                        ?>
                        <div class="col-md-2 col-sm-12 form-group">
                            <label class="control-label" for="textinput">State General Merit Score</label>
                            <input class="form-control input-sm" type="text" id="StuStatGenMerit" name="StuStatGenMerit" value="" >
                        </div>
                        <div class="col-md-2 col-sm-12 form-group" >
                            <label class="control-label" for="textinput">Whether passed/permitted</label>
                            <select class="form-control input-sm" id="StuSGMPassPer" name="StuSGMPassPer">
                                <option value="">Select</option>
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                        <div class="col-md-2 col-sm-12 form-group">
                            <label class="control-label" for="textinput">State General Merit No.</label>
                            <input class="form-control input-sm" type="text" id="StuSGMNo" name="StuSGMNo" value="" >
                        </div>
                        <div class="col-md-2 col-sm-12 form-group" >
                            <?
                                SelectCodes($condition,'0','form-control input-sm',"StuSGMFrom",'','',"Merit Score From",'SGM',$disabled,$multicheckbox,$CustomComboVal,$size);
                            ?>
                        </div>
                        <?php
                    }
                    ?>
                    <div class="col-md-3 col-sm-12 form-group" id="DivForAttMark" <?php echo $HideDiv; ?>>
                        <label style="padding-left:0;" id="" class="control-label" for="textinput">
                            Attach Board / Degree Marksheet </label>
                        <label id="LabelAttachDocument"></label>
                        <input class="form-control input-sm" type="file" id="StuQualDoc" name="StuQualDoc">
                        <input type="hidden" name="HidStuQualDoc" id="HidStuQualDoc" >
                    </div>
                    <div id="FileStuQualDoc" style="padding-top:30px;" class="col-md-1 form-group"> </div>
                    <div class="col-md-12" style="padding-top:6px; padding-bottom:6px;" id="ShowTblView"></div>
                </div>

                <div class="row" <?php echo $HideDiv; ?> >
                    <div class="col-md-12" style="color:red;">Note 1: Please Upload file Less Than 100 MB. Please Upload only png, jpg, jpeg or pdf file.</div>
                </div>
                <?php 
                if (PARAM_CONFIG_MODE=="HBSU") 
                {
                    echo "<p style='color:red'>Note 2: Kindly enter correct obtained marks, total marks and percentage as per marksheet, Merit will be generated on the basis of percentage.<br>
                    Note 3: In case student have multiple marksheet then zip it and upload it year wise</p>";
                }
                ?>
              
                <div class="row" style="padding-top:6px; padding-bottom:6px;">
                    <div class="col-md-2 col-sm-12">
                        <input type="button" class="btn btn-primary btn-sm" name="BtnPrevious" id="BtnPrevious" onclick="return NavigateTab('<? echo $PreviousValue; ?>');" value="Previous" style="width:100%; margin-top:25px;" <? echo $PrevDisable; ?> />
                    </div>
                    
                    <div class="col-md-2 col-sm-12 col-md-offset-2" >
                        <input type="button" class="ApprovDisable btn btn-primary btn-sm BtnEduDetails" name="BtnEduDetsSave" id="BtnEduDetsSave" onclick='return SaveEdu(0);' value="Save Qualification Details" style="width:100%; margin-top:25px;" />
                    </div>
                    
                    <div class="col-md-2 col-sm-12" >
                        <input type="button" class="ApprovDisable btn btn-primary btn-sm BtnEduDetails" name="BtnEduDetsSaveC" id="BtnEduDetsSaveC" onclick='return SaveEdu(1);' value="Save & Continue" style="width:100%; margin-top:25px;" />
                    </div>

                    <div class="col-md-2 col-sm-12 col-md-offset-2" >
                        <input type="button" class="NextEduTab btn btn-primary btn-sm" name="BtnNext" id="BtnNext" onclick="return NavigateTab('<? echo $NextValue; ?>');" value="Next" style="width:100%; margin-top:25px;" <? echo $NextDisable; ?> />
                    </div>
                </div>    
            </div>
        </div>
    </div>
    <br>
    <div class="row">
        <div class="col-md-12 table-responsive" id="DivEduTbl">
            <? require("TabStudEduDetailsTbl.php"); ?>
        </div>
    </div>
    <div id="SaveMsgEdu"></div>
    <input type="hidden" name="StuQualId" id="StuQualId" />
    <input type="hidden" name="ElgCoMust" id="ElgCoMust" />
    <input type="hidden" name="ElgCoMustJson" id="ElgCoMustJson" />
    <input type="hidden" name="NextTabEduDets" id="NextTabEduDets" value="<? echo $NextValue; ?>" />
</div>
<script type="text/javascript">
function SaveEdu(SaveContinue)
    {
        $.ajax({
            url: "TabStudEduDetailsSave.php?spcl_value=SaveEducationDetails&del_id="+SaveContinue,
            type: "POST",
            data:  new FormData($('#FormTabMenu')[0]),
            beforeSend: function() {
                $('.body_overlay').show();
            },
            contentType: false,
            processData:false,
            success: function(response) {
                $('#DivResponse').html(response);
                $('.body_overlay').hide();
            }           
        });
    }
function UpdateEdu(SaveContinue)
    {
        $.ajax({
            url: "TabStudEduDetailsSave.php?spcl_value=UpdateQualiDetails&del_id="+SaveContinue,
            type: "POST",
            data:  new FormData($('#FormTabMenu')[0]),
            beforeSend: function() {
                $('.body_overlay').show();
            },
            contentType: false,
            processData:false,
            success: function(response) {
                $('#DivResponse').html(response);
                $('.body_overlay').hide();
            }           
        });
    }
     $(document).on("click", ".ModalDocumentViewerEdu", function () {
            var Path = $(this).data('id');
            var DocumentName = $(this).data('prod-id');
            jQuery('embed#ShowEdu').attr('src', Path);
            $('p#TitleEdu').text(DocumentName)
        });  
    
    
    $(document).on("click", ".ModalDocumentViewerQuali", function () {
            var SpclPara = $(this).data('id');
            var DocumentName = '#'+$(this).data('prod-id');
            ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu",DocumentName,"",".body_overlay","ShowTblView",SpclPara);
        });
</script>
<?
if(PARAM_CONFIG_MODE=='SSUHS')
{
?>
<script>
    $("#StuQualMarksObt").val('0');
    $("#StuQualMarksTot").val('0');
    $("#StuQualPercent").val('0');
</script>
<?
}
?>