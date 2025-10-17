<?
    $SpclValue="TabStudExpDetails";
    require("TabStudPrevNext.php");
?>
<!-- Panel Start -->
<div class="panel-group submitresume" id="PanelExpDets" style="display:none;">
    <div class="panel panel-default">
        <div class="panel-heading pull-left full_container mb10">
            <div class="row">
                <div class="col-md-10">
                    <h4 class="panel-title pull-left">
                        <a>Experience Details</a> 
                    </h4>
                </div>
                
            </div>
        </div>
        <div id="collapseOne">
            <!-- <form class="form-horizontal applyform" id="StudPersDetailsF" name="StudPersDetailsF" method="post" enctype="multipart/form-data"> -->
                <!-- Panel Body Start -->
                <div class="panel-body">
                    
                    <!-- Line One Start -->
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        <div class="col-md-2 col-sm-12">
                            <?
                            SelectCodes($condition,"1","form-control input-sm","StuExpType",'ajax_combo3("TabStudExpDetailsSave.php","#FormTabMenu","#DivExpTbl","",".body_overlay","TeachType")',"1","Experience Type","EXP_TYPE",$disabled,$multicheckbox);
                            ?>
                        </div>
                        <div class="col-md-3 col-sm-12">
                            <label style="padding-left:0;"  class="control-label" for="textinput">Designation</label>
                            <input type="text" name="StuExpDesignation" id="StuExpDesignation" class="form-control input-sm">
                        </div>
                        <div class="col-md-3 col-sm-12" id="OrgClg">
                            <label style="padding-left:0;" id="Desigclg" class="control-label" for="textinput">Organization / College Name</label>
                            <input type="text" name="StuExpOrgName" id="StuExpOrgName" class="form-control input-sm">
                        </div>
                        <div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;"  class="control-label" for="textinput">From Date</label>
                            <input class="form-control input-sm" type="date" id="StuExpFromDate" name="StuExpFromDate" />
                        </div>
                        <div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;"  class="control-label" for="textinput">End Date</label>
                            <input class="form-control input-sm" type="date" id="StuExpToDate" name="StuExpToDate" onchange='ajax_combo3("TabStudExpDetailsSave.php","#FormTabMenu","#ExpTotal","",".body_overlay","TotalDate");'/> 
                        </div>
                    </div>
                    <!-- Line One End -->
                    
                    <!-- Line Two Start -->
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        <div class="col-md-2 col-sm-12" id="DivCountryExp">
                            <label style="padding-left:0;"  class="control-label" for="textinput">Country</label>
                            <? select_country("","1","","","form-control input-sm",$disabled,"",$compl,"StuExpCountry",'ajax_combo3("TabStudExpDetailsSave.php","#FormTabMenu","#DivStateExp","",".body_overlay","CountryExp");'); ?>
                        </div>

                        <div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;"  class="control-label" for="textinput">State</label>
                            <div id="DivStateExp">
                            <?
                                if ($StuExpId=='') 
                                {   
                                    $condition=" where CountryId='77'";
                                }
                                else
                                {
                                    $condition=" where CountryId='$StuExpCountry'";
                                }
                                select_state("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("TabStudExpDetailsSave.php","#FormTabMenu","#DivDistrictExp","",".body_overlay","StateExp");',"StuExpState","0");
                                $condition="";
                            ?>
                            </div>
                        </div>

                        <div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;"  class="control-label" for="textinput">District</label><!--<span style="color:red"> *</span>-->
                            <div id="DivDistrictExp">
                                <? select_district("1",$required,$size,"form-control input-sm",$disabled,"",'',"","StuExpDist","",$StuExpState,"0"); ?>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-12">
                            <label style="padding-left:0;" class="control-label" for="textinput">Subjects Taken</label>
                            <input type="text" name="StuExpSubject" id="StuExpSubject" class="form-control input-sm">
                        </div>
                        <div class="col-md-3 col-sm-12">
                            <label style="padding-left:0;" class="control-label" for="textinput">Year and Month</label>
                            <div id="ExpTotal">
                                <input type="text" name="StuExpTot" id="StuExpTot" class="form-control input-sm" readonly="">
                            </div>
                        </div>
                       
                    </div>
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        <div class="col-md-3 col-sm-12">
                            <label style="padding-left:0;"  class="control-label" for="textinput">Click here to Attach</label>
                            <input class="form-control input-sm" type="file" id="StuExpFile" name="StuExpFile" />
                        </div>
                    </div>
                    <!-- Line Six Start -->
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        
                        <div class="col-md-2 col-sm-12">
                            <input type="button" class="btn btn-primary btn-sm" name="BtnPrevious" id="BtnPrevious" onclick="return NavigateTab('<? echo $PreviousValue; ?>');" value="Previous" style="width:100%; margin-top:25px;" <? echo $PrevDisable; ?> />
                        </div>
                        
                        <div class="col-md-2 col-sm-12 col-md-offset-2" >  <!-- style="<? //echo $Display; ?>" -->
                            <input type="button" class="ApprovDisable btn btn-primary btn-sm BtnExpDetails" name="BtnPubDetsSave" id="BtnPubDetsSave" onclick='return SaveExp(0);' value="Save Experience Details" style="width:100%; margin-top:25px;" />
                        </div>

                        <div class="col-md-2 col-sm-12" >   <!-- style="<?//echo $ColmdSvBtn; ?>" -->
                            <input type="button" class="ApprovDisable btn btn-primary btn-sm BtnExpDetails" name="BtnPubDetsSaveC" id="BtnPubDetsSaveC" onclick='return SaveExp(1);' value="Save & Continue" style="width:100%; margin-top:25px;" />
                        </div>

                        <div class="col-md-2 col-sm-12 col-md-offset-2" >  <!-- style="<? //echo $Display; ?>" -->
                            <!-- <a href="#" class="btn btn-primary btn-sm" name="BtnNext" id="BtnNext" onclick="return NavigateTab('<? echo $NextValue; ?>');" style="width:100%; margin-top:25px; text-decoration:none;" <? echo $NextDisable; ?>> <i class="fa fa-long-arrow-right"></i> </a> -->
                            <input type="button" class="btn btn-primary btn-sm" name="BtnNext" id="BtnNext" onclick="return NavigateTab('<? echo $NextValue; ?>');" value="Next" style="width:100%; margin-top:25px;" <? echo $NextDisable; ?> />
                        </div>
                    </div>    
                    <!-- Line Six End -->

                </div>
                <!-- Panel Body End -->
            <!-- </form> -->
        </div>
    </div>

    <br>
    <div class="row">
        <div class="col-md-12 table-responsive" id="DivExpTbl">
            <? require("TabStudExpDetailsTbl.php"); ?>
        </div>
    </div>
    
    <input type="hidden" name="StudExpId" id="StudExpId" />
    <input type="hidden" name="StuAdmMode" id="StuAdmMode" />
    <input type="hidden" name="NextTabExpDets" id="NextTabExpDets" value="<? echo $NextValue; ?>" />
</div>
<!-- Panel End -->

<script type="text/javascript">
function SaveExp(SaveContinue)
    {
        $.ajax({
            url: "TabStudExpDetailsSave.php?spcl_value=SaveExpDetails&del_id="+SaveContinue,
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
</script>
