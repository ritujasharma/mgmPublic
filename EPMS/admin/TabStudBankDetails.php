<?
    $SpclValue="TabStudBankDetails";
    require("TabStudPrevNext.php");
?>
<!-- Panel Start -->
<div class="panel-group submitresume" id="PanelBankDets" style="display:none;">
    <div class="panel panel-default">
        <div class="panel-heading pull-left full_container mb10">
            <h4 class="panel-title pull-left">
                <a>Bank Details</a>
            </h4>
        </div>
        <div id="collapseOne">
            <div class="panel-body">
                <div class="row" style="padding-top:6px; padding-bottom:6px;">
                    <div class="col-md-3 col-sm-12">
                        <label style="padding-left:0;" class="control-label" for="textinput">Account Number<span style="color:red"> *</span></label>
                        <input class="form-control input-sm"  type="text" id="StuBankAcntNo" name="StuBankAcntNo" />
                    </div>
                    <div class="col-md-2 col-sm-12">
                        <label style="padding-left:0;" class="control-label" for="textinput">IFSC Code<span style="color:red"> *</span></label>
                        <input class="form-control input-sm" type="text" id="StuBankIfsc" name="StuBankIfsc" />
                    </div>
                    <div class="col-md-2 col-sm-12">
                        <? select_acnt_type('0','0','',"StuBankAcntType");?>
                    </div>
                    <div class="col-md-5 col-sm-12">
                        <label style="padding-left:0;" class="control-label" for="textinput">Address</label>
                        <input class="form-control input-sm" type="text" id="StuBankAddr" name="StuBankAddr" />
                    </div>
                </div>
               
                <div class="row" style="padding-top:6px; padding-bottom:6px;">
                <div class="col-md-3 col-sm-12">
                        <label style="padding-left:0;" class="control-label" for="textinput">Bank Name<span style="color:red"> *</span></label>
                        <input class="form-control input-sm" type="text" id="StuBankName" name="StuBankName" />
                    </div>
                    <div class="col-md-3 col-sm-12">
                        <label style="padding-left:0;" class="control-label" for="textinput">Branch Name<span style="color:red"> *</span></label>
                        <input class="form-control input-sm" type="text" id="StuBankBrName" name="StuBankBrName" />
                    </div>
                    <div class="col-md-2 col-sm-12">
                        <label style="padding-left:0;" class="control-label" for="textinput">MICR Code</label>
                        <input class="form-control input-sm" type="text" id="StuBankMIcr" name="StuBankMIcr" />
                    </div>
                    <div class="col-md-2 col-sm-12">
                        <label style="padding-left:0;" class="control-label" for="textinput">PAN Number</label>
                        <input class="form-control input-sm" type="text" id="StuBankPanNo" name="StuBankPanNo" />
                    </div>
                    <div class="col-md-2 col-sm-12">
                        <label style="padding-left:0;" class="control-label" for="textinput">Account Holder Name<span style="color:red"> *</span></label>
                        <input class="form-control input-sm" type="text" id="StuBankAcntHoldName" name="StuBankAcntHoldName" />
                    </div>
                </div>
               
                <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        <div class="col-md-3 col-sm-12">
                            <label style="padding-left:0;" class="control-label" for="textinput">&nbsp;&nbsp;&nbsp;&nbsp;Upload Passbook</label>
                            <br>
                            <div class="col-md-6 col-sm-12">
                                <div id="TStuBankPassBookFile" style="margin-bottom:15px;" onmousedown="return false">
                                    <img src="../resources/img/camera_icon.png" alt="Passbook" width="150px" height="135px" id="ImgStuBankPassBookFile" >
                                </div>
                                <input type="file" name="StuBankPassBookFile" id="StuBankPassBookFile" onchange="showPreviewPassbook(this);" />
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-12">
                            <label style="padding-left:0;" class="control-label" for="textinput">&nbsp;&nbsp;&nbsp;&nbsp;Upload Checkbook</label>
                            <br>
                            <div class="col-md-6 col-sm-12">
                                <div id="TStuBankCheqBookFile" style="margin-bottom:15px;" onmousedown="return false">
                                    <img src="../resources/img/camera_icon.png" alt="Checkbook"  width="150px" height="135px" id="ImgStuBankCheqBookFile">
                                </div>
                                <input type="file" name="StuBankCheqBookFile" id="StuBankCheqBookFile" onchange="showPreviewChkbook(this);" />
                            </div>
                        </div>
                    </div>

                <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        <div class="col-md-2 col-sm-12">
                            <input type="button" class="btn btn-primary btn-sm" name="BtnPrevious" id="BtnPrevious" onclick="return NavigateTab('<? echo $PreviousValue; ?>');" value="Previous" style="width:100%; margin-top:25px;" <? echo $PrevDisable; ?> />
                        </div>
                        
                        <div class="col-md-2 col-sm-12 col-md-offset-2">
                            <input type="button" class="ApprovDisable btn btn-primary btn-sm BtnBankDetails" name="BtnBnkDetsSave" id="BtnBnkDetsSave" onclick='return UploadDoc(0);' value="Save Bank Details" style="width:100%; margin-top:25px;" />
                        </div>

                        <div class="col-md-2 col-sm-12">
                            <input type="button" class="ApprovDisable btn btn-primary btn-sm BtnBankDetails" name="BtnBnkDetsSaveC" id="BtnBnkDetsSaveC" onclick='return UploadDoc(1);' value="Save & Continue" style="width:100%; margin-top:25px;" />
                        </div>

                        <div class="col-md-2 col-sm-12 col-md-offset-2">
                            <input type="button" class="btn btn-primary btn-sm" name="BtnNext" id="BtnNext" onclick="return NavigateTab('<? echo $NextValue; ?>');" value="Next" style="width:100%; margin-top:25px;" <? echo $NextDisable; ?> />
                        </div>
                </div>  
            </div>
        </div>
    </div>
    <input type="hidden" name="StuBankId" id="StuBankId" />
    <input type="hidden" name="NextTabBankDets" id="NextTabBankDets" value="<? echo $NextValue; ?>" />
    <script>
        function showPreviewPassbook(objFileInput)
        {
            if(objFileInput.files[0]) {
                var fileReader = new FileReader();
                fileReader.onload = function (e) {
                    
                    $("#TStuBankPassBookFile").html('<img alt="PassBook" width="150px" height="135px" id="ImgStuBankPassBookFile" src="'+e.target.result+'" />');
                    $("#TStuBankPassBookFile").css('opacity','0.7');
                    $(".icon-choose-image").css('opacity','0.5');
                }
                fileReader.readAsDataURL(objFileInput.files[0]);
            }
        }

        function showPreviewChkbook(objFileInput)
        {
            if(objFileInput.files[0])
            {
                var fileReader = new FileReader();
                fileReader.onload = function (e) {
                    $("#TStuBankCheqBookFile").html('<img alt="Checkbook"  width="150px" height="135px" id="ImgStuBankCheqBookFile" src="'+e.target.result+'" />');
                    $("#TStuBankCheqBookFile").css('opacity','0.7');
                    $(".icon-choose-image").css('opacity','0.5');
                }
                fileReader.readAsDataURL(objFileInput.files[0]);
            }
        }
        function UploadDoc(SaveContinue)
        {
            $.ajax({
                url: "TabStudBankDetailsSave.php?spcl_value=SaveBankDetails&del_id="+SaveContinue,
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
</div>
<!-- Panel End -->