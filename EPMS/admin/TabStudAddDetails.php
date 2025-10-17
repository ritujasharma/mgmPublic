<?
    $SpclValue="TabStudAddDetails";
    require("TabStudPrevNext.php");

?>
<!-- Panel Start -->
<div class="panel-group submitresume" id="PanelAddDets" style="display:none;">
    <div class="panel panel-default">
        <div class="panel-heading pull-left full_container mb10">
            <h4 class="panel-title pull-left">
                <a>Additional Details</a>
            </h4>
        </div>
        <div id="collapseOne">
            <!-- <form class="form-horizontal applyform" id="StudAddDetailsF" name="StudAddDetailsF" method="post" enctype="multipart/form-data"> -->
                <!-- Panel Body Start -->
                <div class="panel-body">
                    <!-- Line One Start -->
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        <div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;" class="control-label" id="LabelVoterId" for="textinput">Voter Id</label>
                            <input class="form-control input-sm" type="text" id="StuVoteId" name="StuVoteId" />
                        </div>

                        <div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;" class="control-label" id="LabelAadhaarNumber" for="textinput">Aadhaar Number</label>
                            <input class="form-control input-sm" type="text" id="StuAadhaarNo" name="StuAadhaarNo" />
                        </div>

                        <div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;" class="control-label" id="LabelPANNumber" 
                            for="textinput">PAN Number</label>
                            <input class="form-control input-sm" type="text" id="StuPanNo" name="StuPanNo" />
                        </div>

                        <div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;" class="control-label" for="textinput" 
                            id="lblpassprt">Passport Number </label>
                            <input class="form-control input-sm" type="text" id="StuPassPort" name="StuPassPort" />
                        </div>
						<div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;" class="control-label" for="textinput"
                             id="lblFrmdt">Passport Valid From </label>
                              <input class="form-control input-sm" type="date" id="StuFromDate" name="StuFromDate" />
                        </div>
						
						<div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;" class="control-label" for="textinput" id="lblTodt">Passport Valid Till </label>
                              <input class="form-control input-sm" type="date" id="StuToDate" name="StuToDate" />
                        </div>
                    </div>

                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        <!-- Mamta -->
                        <?php $HidEle = 'style="display:none;"' ?>
                        <div class="col-md-2 col-sm-12" id="PassIssueCountry" <?=$HidEle;?> >
                            <label style="padding-left:0;"  class="control-label" for="textinput">Country</label><span style="color:red"> *</span>
                            <? select_country("","0","1","","form-control input-sm","disabled","",$compl,"PassIssueCountry"); ?>
                        </div>
                        <div class="col-md-2 col-sm-12" id="visanumber" <?=$HidEle;?>>
                            <label style="padding-left:0;" class="control-label" for="textinput">Visa Number <span style="color:red">*</span></label>
                            <input class="form-control input-sm" type="text" id="StuVisa" name="StuVisa" value="<?=$StuVisa;?>" />
                        </div>
                        <div class="col-md-2 col-sm-12" id="visafromdate" <?=$HidEle;?>>
                            <label style="padding-left:0;" class="control-label" for="textinput">VISA Valid From<span style="color:red">*</span>
                            </label>
                              <input class="form-control input-sm" type="date" id="StuVisaFromDate" name="StuVisaFromDate" />
                        </div>
                        <div class="col-md-2 col-sm-12" id="visatodate" <?=$HidEle;?>>
                            <label style="padding-left:0;" class="control-label" for="textinput">VISA Valid Till<span style="color:red">*</span>
                            </label>
                              <input class="form-control input-sm" type="date" id="StuVisaToDate" name="StuVisaToDate" />
                        </div>
                        <!-- mamta -->
                        <div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;" class="control-label" id="LabelDonateOrgan" for="textinput">Donate Organ?</label>
                            <? select_yesno("","StuOrgDonate","StuOrgDonate",$disabled,$onclick);?>
                        </div>
                        
						<div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;" class="control-label" 
                            id="LabelHostelAccommodation" for="textinput">Hostel Accommodation?</label>
                            <? select_yesno("","StuHostelAccod","StuHostelAccod",$disabled,$onclick); ?>
                        </div>

                        <div class="col-md-2 col-sm-12" id="ScholarshipDiv">
                            <label style="padding-left:0;" class="control-label" 
                            id="LabelHostelAccommodation" for="textinput">Avail Scholarship?</label>
                            <? select_yesno("","StuAvailScholarship","StuAvailScholarship",$disabled,$onclick); ?>
                        </div>

                        <div class="col-md-2 col-sm-12 extra-space">
                            <label style="padding-left:0;" class="control-label" id="LabelDrivingLicenseNumber" for="textinput">Driving License Number</label>
                            <input class="form-control input-sm" type="text" id="StuDriLiceNo" name="StuDriLiceNo" />
                        </div>
                        <div class="col-md-2 col-sm-12 extra-space">
                            <label style="padding-left:0;" class="control-label" id="LabelFamilyIncome" for="textinput">Family Income </label>
                            <input class="form-control input-sm" type="text" id="StuFmlyInc" name="StuFmlyInc" />
                        </div>
                        <?php if (PARAM_CONFIG_MODE=='KKH'){ ?>
                        <div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;" class="control-label" id="LabelStudyMaterial">Receive SLM from</label><span style="color:red"> *</span>
                            <div id="StudyMaterial">
                            <?php
                                SelectCodes("","0","form-control input-sm","SLM","",$compl,"","RECIV_SLM");  
                            ?>
                            </div>
                        </div>
                        <?php } ?>
                    </div>

                    <!-- Line Three Start -->
                    <div class="row" style="padding-top:6px; padding-bottom:6px; margin-top: 15px;">
                        <div class="col-md-2 col-sm-12">
                            <input type="button" class="btn btn-primary btn-sm" name="BtnPrevious" id="BtnPrevious" onclick="return NavigateTab('<? echo $PreviousValue; ?>');" value="Previous" style="width:100%;" <? echo $PrevDisable; ?> />
                        </div>
                        
                        <div class="col-md-2 col-sm-12 col-md-offset-2" >
                            <input type="button" class="ApprovDisable btn btn-primary btn-sm BtnAddDetails" name="BtnAddDetsSave" id="BtnAddDetsSave" onclick='ajax_combo3("TabStudAddDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","SaveAdditionalDetails","0");' value="Save Additional Details" style="width:100%;" />
                        </div>

                        <div class="col-md-2 col-sm-12" >
                            <input type="button" class="ApprovDisable btn btn-primary btn-sm BtnAddDetails" name="BtnResDetsSaveC" id="BtnResDetsSaveC" onclick='ajax_combo3("TabStudAddDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","SaveAdditionalDetails","1");' value="Save & Continue" style="width:100%; " />
                        </div>

                        <div class="col-md-2 col-sm-12 col-md-offset-2" >
                            <input type="button" class="NextExtraTab btn btn-primary btn-sm" name="BtnNext" id="BtnNext" onclick="return NavigateTab('<? echo $NextValue; ?>');" value="Next" style="width:100%;" <? echo $NextDisable; ?> />
                        </div>
                    </div>    
                    <!-- Line Three End -->

                </div>
                <!-- Panel Body End -->

                    </div>
            <!-- </form> -->
        </div>
    </div>
    <input type="hidden" name="StuExtraId" id="StuExtraId" />
    <input type="hidden" name="NextTabAddDets" id="NextTabAddDets" value="<? echo $NextValue; ?>" />
</div>
<!-- Panel End -->