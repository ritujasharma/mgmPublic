<?
    $SpclValue="TabStudInsuranceGuardianDetails";
    require("TabStudPrevNext.php");
?>
<!-- Panel Start -->
<div class="panel-group submitresume" id="PanelInsuranceGuardianDetails" style="display:none;">
    <div class="panel panel-default">
        <div class="panel-heading pull-left full_container mb10">
            <h4 class="panel-title pull-left">
                <a>
                    <?php 
                    if (PARAM_CONFIG_MODE != 'RS') 
                    {
                        echo "Insurance / ";
                    }
                    ?>
                    Guardian Details
                </a>
            </h4>
        </div>
        <div id="collapseOne">
            <div class="panel-body">
                <!-- Line One Start -->
                <?php 
                if (PARAM_CONFIG_MODE != 'RS') 
                {
                    ?>
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        <div class="col-sm-12">
                            <h4>Insurance Details</h4>
                        </div>
                        <div class="col-md-3 col-sm-12">
                            <label style="padding-left:0;" class="control-label" for="textinput">Name Of Nominee</label>
                            <input class="form-control input-sm" type="text" id="StuNomineeName" name="StuNomineeName" />
                        </div>

                        <div class="col-md-3 col-sm-12">
                            <label style="padding-left:0;" class="control-label" for="textinput">DOB Of Nominee</label>
                            <input class="form-control input-sm" type="date" id="StuNomineeDOB" name="StuNomineeDOB" />
                        </div>

                        <div class="col-md-3 col-sm-12">
                            <label style="padding-left:0;" class="control-label" for="textinput">Relation  with applicant</label>
                            <input class="form-control input-sm" type="text" id="StuNomineeRelation" name="StuNomineeRelation" />
                        </div>
                    </div>
                    <?php 
                } 
                ?>
                    <br>
                    <!-- Guardian Detail -->
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        <div class="col-sm-12">
                            <h4>Guardian Details</h4>
                        </div>
                    </div>
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        <div class="col-md-3 col-sm-12">
                            <label style="padding-left:0;" class="control-label" for="textinput">Name Of Guardian</label>
                            <input class="form-control input-sm" type="text" id="StuGuardName" name="StuGuardName" />
                        </div>

                        <div class="col-md-3 col-sm-12">
                            <label style="padding-left:0;" class="control-label" for="textinput">Occupation Of Guardian</label>
                            <input class="form-control input-sm" type="text" id="StuGuardOccupation" name="StuGuardOccupation" />
                        </div>

                        <div class="col-md-3 col-sm-12">
                            <label style="padding-left:0;" class="control-label" for="textinput">Phone No. of Guardian</label>
                            <input class="form-control input-sm" type="text" id="StuGuardMob" name="StuGuardMob" />
                        </div>

                        <div class="col-md-3 col-sm-12">
                            <label style="padding-left:0;" class="control-label" for="textinput">Email Id of Guardian</label>
                            <input class="form-control input-sm" type="text" id="StuGuardEmail" name="StuGuardEmail" />
                        </div>
                    </div>
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        <div class="col-md-3 col-sm-12">
                            <label style="padding-left:0;" class="control-label" for="textinput">Relation  with applicant</label>
                            <input class="form-control input-sm" type="text" id="StuGuardRelation" name="StuGuardRelation" />
                        </div>
                    </div>
                    <!-- Guardian Detail -->

                    <!-- Family Detail -->
                    <?php 
                        if(PARAM_CONFIG_MODE == 'RS') {
                        $ComField = "<span class='compul'>*</span>";
                    ?>
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        <div class="col-sm-12">
                            <h4>Family Details</h4>
                        </div>
                    </div>

                        <div class="row" style="padding-top:6px; padding-bottom:6px;">
                            <!-- Father Detail -->
                            <div class="col-md-6 col-sm-12">
                                <div class="row" style="padding-top:6px; padding-bottom:6px;">
                                    <div class="col-md-6 col-sm-12">
                                        <label style="padding-left:0;" class="control-label" for="textinput">Father Name</label>
                                        <input class="form-control input-sm" type="text" id="StuFatherName" name="StuFatherName" />
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <label style="padding-left:0;" class="control-label" for="textinput">Father Aadhaar Card Number</label>
                                        <input class="form-control input-sm" type="number" id="StuFatherAdhar" name="StuFatherAdhar" />
                                    </div>
                                </div>
                                <div class="row" style="padding-top:6px; padding-bottom:6px;">
                                    <div class="col-md-6 col-sm-12">
                                        <label style="padding-left:0;" class="control-label" for="textinput">Father Mobile Number <?php echo $ComField; ?></label>
                                        <input class="form-control input-sm" type="number" id="StuFatherMobile" name="StuFatherMobile" />
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <label style="padding-left:0;" class="control-label" for="textinput">Father E-mail ID</label>
                                        <input class="form-control input-sm" type="email" id="StuFatherEmail" name="StuFatherEmail" />
                                    </div>
                                </div>
                                <div class="row" style="padding-top:6px; padding-bottom:6px;">
                                    <div class="col-md-6 col-sm-12">
                                        <label style="padding-left:0;" class="control-label" for="textinput">Father Designation</label>
                                        <input class="form-control input-sm" type="text" id="StuFatherDesi" name="StuFatherDesi" />
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <label style="padding-left:0;" class="control-label" for="textinput">Father Name of Organization</label>
                                        <input class="form-control input-sm" type="text" id="StuFatherOrg" name="StuFatherOrg" />
                                    </div>
                                </div>
                                <div class="row" style="padding-top:6px; padding-bottom:6px;">
                                    <div class="col-md-6 col-sm-12">
                                        <label style="padding-left:0;" class="control-label" for="textinput">Father Telephone Number (Office)</label>
                                        <input class="form-control input-sm" type="number" id="StuFatherOffTel" name="StuFatherOffTel" />
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <label style="padding-left:0;" class="control-label" for="textinput">Father Academic Qualification</label>
                                        <input class="form-control input-sm" type="text" id="StuFatherAcad" name="StuFatherAcad" />
                                    </div>
                                </div>
                                <div class="row" style="padding-top:6px; padding-bottom:6px;">
                                    <div class="col-md-6 col-sm-12">
                                        <label style="padding-left:0;" class="control-label" for="textinput">Father Annual Income (In Rupees) <?php echo $ComField; ?></label>
                                        <input class="form-control input-sm" type="number" id="StuFatherIncome" name="StuFatherIncome" />
                                    </div>
                                </div>
                            </div>

                            <!-- Mother Detail -->
                            <div class="col-md-6 col-sm-12">
                                <div class="row" style="padding-top:6px; padding-bottom:6px;">
                                    <div class="col-md-6 col-sm-12">
                                        <label style="padding-left:0;" class="control-label" for="textinput">Mother Name</label>
                                        <input class="form-control input-sm" type="text" id="StuMotherName" name="StuMotherName" />
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <label style="padding-left:0;" class="control-label" for="textinput">Mother Aadhaar Card Number</label>
                                        <input class="form-control input-sm" type="number" id="StuMotherAdhar" name="StuMotherAdhar" />
                                    </div>
                                </div>
                                <div class="row" style="padding-top:6px; padding-bottom:6px;">
                                    <div class="col-md-6 col-sm-12">
                                        <label style="padding-left:0;" class="control-label" for="textinput">Mother Mobile Number <?php echo $ComField; ?></label>
                                        <input class="form-control input-sm" type="number" id="StuMotherMobile" name="StuMotherMobile" />
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <label style="padding-left:0;" class="control-label" for="textinput">Mother E-mail ID</label>
                                        <input class="form-control input-sm" type="email" id="StuMotherEmail" name="StuMotherEmail" />
                                    </div>
                                </div>
                                <div class="row" style="padding-top:6px; padding-bottom:6px;">
                                    <div class="col-md-6 col-sm-12">
                                        <label style="padding-left:0;" class="control-label" for="textinput">Mother Designation</label>
                                        <input class="form-control input-sm" type="text" id="StuMotherDesi" name="StuMotherDesi" />
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <label style="padding-left:0;" class="control-label" for="textinput">Mother Name of Organization</label>
                                        <input class="form-control input-sm" type="text" id="StuMotherOrg" name="StuMotherOrg" />
                                    </div>
                                </div>
                                <div class="row" style="padding-top:6px; padding-bottom:6px;">
                                    <div class="col-md-6 col-sm-12">
                                        <label style="padding-left:0;" class="control-label" for="textinput">Mother Telephone Number (Office)</label>
                                        <input class="form-control input-sm" type="number" id="StuMotherOffTel" name="StuMotherOffTel" />
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <label style="padding-left:0;" class="control-label" for="textinput">Mother Academic Qualification</label>
                                        <input class="form-control input-sm" type="text" id="StuMotherAcad" name="StuMotherAcad" />
                                    </div>
                                </div>
                                <div class="row" style="padding-top:6px; padding-bottom:6px;">
                                    <div class="col-md-6 col-sm-12">
                                        <label style="padding-left:0;" class="control-label" for="textinput">Mother Annual Income (In Rupees) <?php echo $ComField; ?></label>
                                        <input class="form-control input-sm" type="number" id="StuMotherIncome" name="StuMotherIncome" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                    <!-- Family Detail -->

                    <!-- Line Three Start -->
                    <div class="row" style="padding-top:6px; padding-bottom:6px; margin-top: 15px;">
                        <div class="col-md-2 col-sm-12">
                            <input type="button" class="btn btn-primary btn-sm" name="BtnPrevious" id="BtnPrevious" onclick="return NavigateTab('<? echo $PreviousValue; ?>');" value="Previous" style="width:100%;" <? echo $PrevDisable; ?> />
                        </div>
                        
                        <div class="col-md-3 col-sm-12 col-md-offset-1" >
                            <input type="button" class="ApprovDisable btn btn-primary btn-sm BtnInsuranceGuardianDetails" name="BtnInsDetsSave" id="BtnInsDetsSave" onclick='ajax_combo3("TabStudInsuranceGuardianDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","SaveInsuranceGaurdianDetails","0");' value="Save Insurance / Guardian Details" style="width:100%;" />
                        </div>

                        <div class="col-md-2 col-sm-12">
                            <input type="button" class="ApprovDisable btn btn-primary btn-sm BtnInsuranceGuardianDetails" name="BtnInsDetsSaveC" id="BtnInsDetsSaveC" onclick='ajax_combo3("TabStudInsuranceGuardianDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","SaveInsuranceGaurdianDetails","1");' value="Save & Continue" style="width:100%; " />
                        </div>

                        <div class="col-md-2 col-sm-12 col-md-offset-2">
                            <input type="button" class="btn btn-primary btn-sm" name="BtnNext" id="BtnNext" onclick="return NavigateTab('<? echo $NextValue; ?>');" value="Next" style="width:100%;" <? echo $NextDisable; ?> />
                        </div>
						
                    </div>    
                    <!-- Line Three End -->

                </div>
                <!-- Panel Body End -->

                    </div>
            <!-- </form> -->
        </div>
    </div>
    <input type="hidden" name="StuGuardId" id="StuGuardId" />
    <input type="hidden" name="NextTabInsGuaDets" id="NextTabInsGuaDets" value="<? echo $NextValue; ?>" />

<!-- Panel End -->