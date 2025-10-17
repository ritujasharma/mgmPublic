<?
    $SpclValue="TabStudPubDetails";
    require("TabStudPrevNext.php");
?>
<!-- Panel Start -->
<div class="panel-group submitresume" id="PanelPubDets" style="display:none;">
    <div class="panel panel-default">
        <div class="panel-heading pull-left full_container mb10">
            <div class="row">
                <div class="col-md-10">
                    <h4 class="panel-title pull-left">
                        <a>Publication Details</a> 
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
                        <div class="col-md-12 col-sm-12">
                            <label style="padding-left:0;"  class="control-label" for="textinput">Title of the Paper / Book</label><span style="color:red"> *</span>
                            <input class="form-control input-sm" type="text" id="StuPubTitle" 
                            name="StuPubTitle" /> <!-- onkeyup="this.value = this.value.toUpperCase();" -->
                        </div>
                    </div>
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        <div class="col-md-4 col-sm-12">
                            <label style="padding-left:0;"  class="control-label" for="textinput">Name of the / Journal / Publisher</label><span style="color:red"> *</span>
                            <input class="form-control input-sm" type="text" id="StuPubJournal" name="StuPubJournal" />
                        </div>

                        <div class="col-md-3 col-sm-12">
                            <label style="padding-left:0;"  class="control-label" for="textinput">Place of Publication</label><span style="color:red"> *</span>
                            <input class="form-control input-sm" type="text" id="StuPubPlace" name="StuPubPlace"  />
                        </div>

                        <div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;"  class="control-label" for="textinput">Year of Publication</label><span style="color:red"> *</span>
                            <input class="form-control input-sm" type="date" id="StuPubYear" name="StuPubYear" />
                        </div>
                        <div class="col-md-3 col-sm-12">
                            <label style="padding-left:0;"  class="control-label" for="textinput">Attach Softcopy of the Publications</label><span style="color:red"> *</span>
                            <input class="form-control input-sm" type="file" id="StuPubFile" name="StuPubFile" />
                        </div>  
                    </div> 
                    
                    <!-- Line Six Start -->
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        
                        <div class="col-md-2 col-sm-12">
                            <input type="button" class="btn btn-primary btn-sm" name="BtnPrevious" id="BtnPrevious" onclick="return NavigateTab('<? echo $PreviousValue; ?>');" value="Previous" style="width:100%; margin-top:25px;" <? echo $PrevDisable; ?> />
                        </div>
                        
                        <div class="col-md-2 col-sm-12 col-md-offset-2" >  <!-- style="<? //echo $Display; ?>" -->
                            <input type="button" class="ApprovDisable btn btn-primary btn-sm BtnPubDetails" name="BtnPubDetsSave" id="BtnPubDetsSave" onclick='return SavePub(0);' value="Save Publication Details" style="width:100%; margin-top:25px;" />
                        </div>

                        <div class="col-md-2 col-sm-12" >   <!-- style="<?//echo $ColmdSvBtn; ?>" -->
                            <input type="button" class="ApprovDisable btn btn-primary btn-sm BtnPubDetails" name="BtnPubDetsSaveC" id="BtnPubDetsSaveC" onclick='return SavePub(1);' value="Save & Continue" style="width:100%; margin-top:25px;" />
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
        <div class="col-md-12 table-responsive" id="DivPubTbl">
            <? require("TabStudPubDetailsTbl.php"); ?>
        </div>
    </div>
    <input type="hidden" name="StudPubId" id="StudPubId" />
    <input type="hidden" name="StuAdmMode" id="StuAdmMode" />
    <input type="hidden" name="NextTabPubDets" id="NextTabPubDets" value="<? echo $NextValue; ?>" />
</div>
<!-- Panel End -->

<script type="text/javascript">
function SavePub(SaveContinue)
    {
        $.ajax({
            url: "TabStudPubDetailsSave.php?spcl_value=SavePubDetails&del_id="+SaveContinue,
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
