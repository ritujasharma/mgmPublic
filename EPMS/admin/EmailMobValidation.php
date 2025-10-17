<?php
$MobileVerify=$_SESSION['MobileVerify'];
if($MobileVerify=="")
{
    $MobileVerify=get_val("select MobileVerify from TeacherVerifiy where TeacherId='$StuUniqId' limit 1","MobileVerify");
    $MobileVerify='Y';
}
$EmailVerify=$_SESSION['EmailVerify'];
if($EmailVerify=="")
{
    $EmailVerify=get_val("select EmailVerify from TeacherVerifiy where TeacherId='$StuUniqId' limit 1","EmailVerify");
    $EmailVerify='Y';
}

if($MobileVerify!="Y" or $EmailVerify!="Y")
{
?>
    <script type="text/javascript">
        $(window).on('load',function(){
            $('#addBookDialog1').modal('show');
            $('#addBookDialog1').modal({backdrop: 'static', keyboard: false});
        });
    </script>
<?php
}
?>
<div class="modal fade" id="addBookDialog1" data-keyboard="false" data-backdrop="static">
    <div class="modal-dialog" style="left:auto !important; width:80% !important; height:80% !important;">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Mobile No. & Email Id Verification</center></b></h4>
            </div>
            <div class="modal-body">
                <form role="form" name="newModalForm1" id="newModalForm1" method="post">
                    <input type="hidden" name="StuUniqId" id="StuUniqId" value="<?echo $StuUniqId;?>" />
                    <div class="row">
                        <div class="col-md-3 col-md-offset-1">
                            <label>Mobile No.:</label>
                            <input type="text" name="Mobile" id="Mobile" value="<?echo $StuMobNo;?>" class="form-control input-sm" readonly />
                        </div>
                        <?if($MobileVerify!="Y"){?>
                        <div class="col-md-2">
                            <div style="margin-top:23px;">
                                <button type="button" name="btn_mobotp" id="btn_mobotp" class="btn btn-primary btn-sm form-control" onclick='ajax_combo3("ajax_admin.php","#newModalForm1","#div_mob","",".loader_mob","mobile_otp_stu");'>Send OTP</button>
                            </div>
                        </div>
                        <?}?>
                        <div class="col-md-3">
                            <label>Enter OTP: </label>
                            <input type="password" name="txt_mobotp" id="txt_mobotp" maxlength="6" class="form-control input-sm" />
                        </div>
                        <?if($MobileVerify!="Y"){?>
                        <div class="col-md-2">
                            <div style="margin-top:23px;">
                                <button type="button" name="btn_vmobotp" id="btn_vmobotp" class="btn btn-success btn-sm form-control" onclick='ajax_combo3("ajax_admin.php","#newModalForm1","#div_mob","",".loader_mob","ver_mobile_otp_stu");'>Verify Mobile No.</button>
                            </div>
                        </div>
                        <?}
                        elseif($MobileVerify=="Y"){?>
                            <div class="col-md-2">
                                <div style="margin-top:25px;">
                                    <span style="color:green;"><i class="fa fa-check" aria-hidden="true" style="color:green;font-size:30px;"></i> <b>VERIFIED</b></span>
                                </div>
                            </div>
                        <?}?>
                        <!-- -->
                            <div class="col-md-2" id="mob_check" style="display:none;">
                                <div>
                                    <span style="color:green;"><i class="fa fa-check" aria-hidden="true" style="color:green;font-size:30px;"></i> <b>VERIFIED</b></span>
                                </div>
                            </div>
                        <!-- -->
                    </div>
                    <div class="row" id="row_mob" style="height:10px;">
                        <div class="loader_mob col-md-10 col-md-offset-1" style="display:none;">
                            <img src="../images/loading.gif" alt="Loading..." width="40px" height="30px">
                        </div>
                        <div class="col-md-10 col-md-offset-1" id='div_mob'>
                        </div>
                    </div>
                    
                    <div class="row" style="margin-top:30px;">
                        <div class="col-md-3 col-md-offset-1">
                            <label>Email Id:</label>
                            <input type="text" name="EmailId" id="EmailId" value="<?echo $StuEmailId;?>" class="form-control input-sm" readonly />
                        </div>
                        <?if($EmailVerify!="Y"){?>
                        <div class="col-md-2">
                            <div style="margin-top:23px;">
                                <button type="button" name="btn_email" id="btn_email" class="btn btn-primary btn-sm form-control" onclick='ajax_combo3("ajax_admin.php","#newModalForm1","#div_email","",".loader_email","email_otp_stu");'>Send OTP</button>
                            </div>
                        </div>
                        <?}?>
                        <div class="col-md-3">
                            <label>Enter OTP: </label>
                            <input type="password" name="txt_email" id="txt_email" maxlength="6" class="form-control input-sm" />
                        </div>
                        <?if($EmailVerify!="Y"){?>
                        <div class="col-md-2">
                            <div style="margin-top:23px;">
                                <button type="button" name="btn_vemail" id="btn_vemail" class="btn btn-success btn-sm form-control" onclick='ajax_combo3("ajax_admin.php","#newModalForm1","#div_email","",".loader_email","ver_email_otp_stu");'>Verify Email Id</button>
                            </div>
                        </div>
                        <?}
                        elseif($EmailVerify=="Y"){?>
                            <div class="col-md-2">
                                <div style="margin-top:25px;">
                                    <span style="color:green;"><i class="fa fa-check" aria-hidden="true" style="color:green;font-size:30px;"></i> <b>VERIFIED</b></span>
                                </div>
                            </div>
                        <?}?>
                        <!-- -->
                            <div class="col-md-2" id="email_check" style="display:none;">
                                <div>
                                    <span style="color:green;"><i class="fa fa-check" aria-hidden="true" style="color:green;font-size:30px;"></i> <b>VERIFIED</b></span>
                                </div>
                            </div>
                        <!-- -->
                    </div>
                    <div class="row" id="row_email" style="height:10px;">
                        <div class="loader_email col-md-10 col-md-offset-1" style="display:none;">
                            <img src="../images/loading.gif" alt="Loading..." width="40px" height="30px">
                        </div>
                        <div class="col-md-10 col-md-offset-1" id='div_email'>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <a href="stu_home.php" class="btn btn-primary btn-sm"> Ok </a>
                <a href="../shared/logout.php?LoginType=R25" class="btn btn-danger btn-sm">Logout</a>
                
            </div>
        </div>
    </div>
</div>