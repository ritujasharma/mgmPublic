<?
    $SpclValue="TabStudPhotoDetails";
    require("TabStudPrevNext.php");

    $SizeDesc="100 KB";
    if(PARAM_CONFIG_MODE=='SUK')
    {
        $SizeDesc="100 KB";
    }
?>

<!-- Panel Start -->
<div class="panel-group submitresume" id="PanelPhotoDets" style="display:none;">
    <div class="panel panel-default">
        <div class="panel-heading pull-left full_container mb20">
            <h4 class="panel-title pull-left">
                <a>Photo & Signature</a>
            </h4>
        </div>
        <div id="collapseOne">
            <!-- <form class="form-horizontal applyform" id="StudPhotoDetailsF" name="StudPhotoDetailsF" method="post" enctype="multipart/form-data"> -->
                <!-- Panel Body Start -->
                <div class="panel-body">
                    <!-- Line One Start -->
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        <div class="col-md-3 col-sm-12" style="padding-bottom:30px;">
                            <label style="padding-left:0;" class="control-label" for="textinput" id="LabelProfilePicture">&nbsp;&nbsp;&nbsp;&nbsp;Upload Photo</label><span style="color:red"> *</span>
                            <br>
                            <div class="col-md-6 col-sm-12">
                                <div id="TStuProfFile" style="margin-bottom:15px;" onmousedown="return false">
                                    <img src="../resources/img/camera_icon.png" alt="Profile Picture" width="150px" height="135px" id="ImgStuProfFile">
                                </div>
                                <input type="hidden" name="HidStuProfFile"  id="HidStuProfFile" value="<? echo $StuProfFile;?>" >
                                <?php if(PARAM_CONFIG_MODE=="GU" OR PARAM_CONFIG_MODE=="PAHSU" OR PARAM_CONFIG_MODE=="SRTMU"){?>
                                    <input type="hidden" name="StuProfFile" id="StuProfFile" />
                                    <button type="button" class="open-AddBookDialog btn btn-primary view_data" style=" padding: 5px;font-size: 11px;border-radius: 0px;">Click Here to Upload Photo</button>
                                <?}else{?>
                                <input type="file" name="StuProfFile" id="StuProfFile" onchange="showPreviewProfile(this);" />
                                <?}?>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-12">
                            <label style="padding-left:0;" class="control-label" for="textinput" id="LabelSignaturePicture">&nbsp;&nbsp;&nbsp;&nbsp;Upload Signature</label><span style="color:red"> *</span>
                            <br>
                            <div class="col-md-6 col-sm-12">
                                <div id="TStuSignFile" style="margin-bottom:15px;" onmousedown="return false">
                                    <img src="../resources/img/camera_icon.png" alt="Signature Picture"  width="150px" height="135px" id="ImgStuSignFile">
                                </div>
                                <input type="hidden" name="HidStuSignFile"  id="HidStuSignFile" value="<? echo $StuSignFile;?>" >
                                <?php if (PARAM_CONFIG_MODE=="GU" OR PARAM_CONFIG_MODE=="PAHSU" OR PARAM_CONFIG_MODE=="SRTMU") {?>
                                    <input type="hidden" name="StuSignFile" id="StuSignFile" />
                                    <button type="button" class="open-AddBookDialog btn btn-primary view_data_sign" style=" padding: 5px;font-size: 11px;border-radius: 0px;">Click Here to Upload Signature</button>
                                <?}else{?>
                                <input type="file" name="StuSignFile" id="StuSignFile" onchange="showPreviewSign(this);" />
                                <?}?>
                            </div>
                        </div>
                    </div>
                    <!-- Line One End -->
                    <div>
                        <span style="color:red;font-size: 12px;padding: 5px;">Upload Profile Picture & Signature Less Than <? echo $SizeDesc; ?>...!</span>
                    </div>
                    <!-- Line Two Start -->
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        <div class="col-md-2 col-sm-12">
                            <input type="button" class="btn btn-primary btn-sm" name="BtnPrevious" id="BtnPrevious" onclick="return NavigateTab('<? echo $PreviousValue; ?>');" value="Previous" style="width:100%; margin-top:25px;" <? echo $PrevDisable; ?> />
                        </div>
                        
                        <div class="col-md-2 col-sm-12 col-md-offset-2" >
                            <input type="button" class="ApprovDisable btn btn-primary btn-sm BtnPhotoDetails" name="BtnPhotoDetsSave" id="BtnPhotoDetsSave" onclick='return SaveProfSign(0);' value="Save Photo Details" style="width:100%; margin-top:25px;" />
                        </div>

                        <div class="col-md-2 col-sm-12" >
                            <input type="button" class="ApprovDisable btn btn-primary btn-sm BtnPhotoDetails" name="BtnPhotoDetsSaveC" id="BtnPhotoDetsSaveC" onclick='return SaveProfSign(1);' value="Save & Continue" style="width:100%; margin-top:25px;" />
                        </div>

                        <div class="col-md-2 col-sm-12 col-md-offset-2" >
                            <input type="button" class="NextPhotoTab btn btn-primary btn-sm" name="BtnNext" id="BtnNext" onclick="return NavigateTab('<? echo $NextValue; ?>');" value="Next" style="width:100%; margin-top:25px;" <? echo $NextDisable; ?> />
                        </div>
                    </div>    
                    <!-- Line Two End -->
                </div>
                <!-- Panel Body End -->
            <!-- </form> -->
        </div>
    </div>
    <input type="hidden" name="StuProfId" id="StuProfId" />
    <input type="hidden" name="NextTabPhotoDets" id="NextTabPhotoDets" value="<? echo $NextValue; ?>" />
    <?if(PARAM_CONFIG_MODE=="GU" OR PARAM_CONFIG_MODE=="PAHSU" OR PARAM_CONFIG_MODE=="SRTMU"){?>
        <div id="dataModal" class="modal fade">  
            <div class="modal-dialog" style="left:0%!important;width:80%!important;">  
                <div class="modal-content">  
                    <div class="modal-header" style="padding: 10px;">  
                        <h4 class="modal-title">Profile Details</h4>  
                        <button type="button" class="close" data-dismiss="modal" style="margin-top: -25px;"><i class="fa fa-close"></i></button>  
                    </div>  
                    <div class="modal-body" id="document_detail" style="padding: 10px;"></div>  
                    <div class="modal-footer" style="padding: 10px;margin-top: 0px;">  
                        <button type="button" id="ModalDanger" class="btn btn-danger" data-dismiss="modal">Close</button>  
                    </div>  
                </div>  
            </div>  
        </div>
        <script>

            $("#ModalDanger").on('click', function(){ 
                var ias = $('#thumbnail').imgAreaSelect({instance:true});
                if(ias){
                    ias.cancelSelection();
                    ias.remove();
                }
                //$('.imgareaselect-selection').hide();
                /*$('div.imgareaselect-selection').detach(); 
                $('div.imgareaselect-border1').detach();
                $('div.imgareaselect-border2').detach();
                $('div.imgareaselect-border3').detach();
                $('div.imgareaselect-border4').detach();
                $('div.imgareaselect-handle').detach();
                $('div.imgareaselect-outer').detach();*/
            });

            $(document).on('click', '.view_data', function() 
            {     
                $("#dataModal").modal({
                    backdrop: 'static',
                    keyboard: false
                });
                /*var StuId = $(this).attr("id");
                if (StuId != '') 
                {*/
                    $.ajax({
                    url: "UploadPhoto.php",
                    method: "POST",
                    data: {
                    },
                    success: function(data) 
                    {
                        $('#document_detail').html(data);
                        $('#dataModal').modal('show');
                    }
                    });
              /*  }*/
            });

            $(document).on('click', '.view_data_sign', function() 
            {
                $("#dataModal").modal({
                    backdrop: 'static',
                    keyboard: false
                });
                $.ajax({
                    url: "UploadSign.php",
                    method: "POST",
                    data: {
                    },
                    success: function(data) 
                    {
                        $('#document_detail').html(data);
                        $('#dataModal').modal('show');
                    }
                });
              
            });
        </script>
    <?}?>
    <script>
        //To Display Profile Image On Change Of Browse...
        function showPreviewProfile(objFileInput)
        {
            if(objFileInput.files[0]) {
                var fileReader = new FileReader();
                fileReader.onload = function (e) {
                    
                    $("#TStuProfFile").html('<img alt="Profile Picture" width="150px" height="135px" id="ImgStuProfFile" src="'+e.target.result+'" />');
                    $("#TStuProfFile").css('opacity','0.7');
                    $(".icon-choose-image").css('opacity','0.5');
                }
                fileReader.readAsDataURL(objFileInput.files[0]);
            }
        }

        //To Display Signature Image On Change Of Browse...
        function showPreviewSign(objFileInput)
        {
            if(objFileInput.files[0]) {
                var fileReader = new FileReader();
                fileReader.onload = function (e) {
                    $("#TStuSignFile").html('<img alt="Signature Picture"  width="150px" height="135px" id="ImgStuSignFile" src="'+e.target.result+'" />');
                    $("#TStuSignFile").css('opacity','0.7');
                    $(".icon-choose-image").css('opacity','0.5');
                }
                fileReader.readAsDataURL(objFileInput.files[0]);
            }
        }

        function SaveProfSign(SaveContinue)
        {
            $.ajax({
                url: "TabStudPhotoDetailsSave.php?spcl_value=SavePhotoDetails&del_id="+SaveContinue,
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

