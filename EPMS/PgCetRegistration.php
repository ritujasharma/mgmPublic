<?php
require_once ("shared/config.php");
require_once ("shared/funclib/func_fetch.php");
require_once ("shared/funclib/func_combobox.php");
require_once ("shared/funclib/func_alert.php");
// require_once ("shared/table_config.php");
require_once ("shared/combo.php");
require_once ("shared/ParamConfig.php");
require_once ("shared/header_index.php");
$AM=base64_decode($_REQUEST['AM']);
$MaxDate=date("Y-m-d");
?>
<html>
<hr style="margin-top:0px; margin-bottom:20px; border:0; border-top:10px solid #b71515;">
<head>
<link rel="stylesheet" href="./css/styles.css">
<link rel="stylesheet" href="./jquery_confirm/dist/jquery-confirm.min.css">
<script src="./jquery_confirm/dist/jquery-confirm.min.js"></script>
<link rel="stylesheet" href="./font-awesome/4.5.0/css/font-awesome.min.css">
<script src="./js/choosen.js"></script>
<script src="./js/ajax_js.js"></script>
<script type="text/javascript" src="../js/moment.min.js"></script>
<style type="text/css">
    table thead tr {
        background-color:#d8d6d4;
    }
    table thead th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
	
</style>
<script type="text/javascript">
	function EnableDisable()
    {
		if($("#AcceptChkBox").prop("checked") == true)
        {
            $("#BtnProceed").prop("disabled",false);
        }
        else
        {
            $("#BtnProceed").prop("disabled",true);
        }
	}
</script>
</head>
<body>
<form method="post" name="PgCetRegistration" id="PgCetRegistration" autocomplete="off" class="form-group" action="BarcodeAtndSheetPdf.php">
<div class="body_overlay"><div><img src="./images/loading11.gif" width="80px" height="80px"/></div></div>
<div style="text-align:center;padding-top:70px; padding-bottom:6px;"><h3>Candidate Registration Form</h3></div>
<div class="container">
    <div class="panel panel-default" style="border-color: #b71515;">
        <div class="panel-body">
            <div class="row" style="padding-top:10px; padding-bottom:10px;">
	           
		            <?
                    if(PARAM_CONFIG_MODE=='SSUHS') 
                    {
                        $FirstNAmeLabel="Full Name";?>
                        <div class="col-md-6 col-sm-12">
                            <label><? echo $FirstNAmeLabel;?><font color='red' id="firstname">*</font></label>  
                            <div class="input-group">
                            <span class="input-group-addon">
                            <i class="glyphicon glyphicon-user"></i>
                            </span>
                            <input id="StuFullNameEng" name="StuFullNameEng" placeholder="" class="form-control input-sm" type="text" maxlength="250">
                            </div>
                        </div><?
                    }
                    else
                    {
                        $FirstNAmeLabel="First Name";?>
                        <div class="col-md-3 col-sm-12">
                            <label><? echo $FirstNAmeLabel;?><font color='red' id="firstname">*</font></label>  
                            <div class="input-group">
                            <span class="input-group-addon">
                            <i class="glyphicon glyphicon-user"></i>
                            </span>
                            <input id="StuFirstNameEng" name="StuFirstNameEng" placeholder="" class="form-control input-sm" type="text" maxlength="250">
                            </div>
                        </div><?
                    } ?>
                <div class="col-md-3 col-sm-12">
                    <?php 
                    if ((PARAM_CONFIG_MODE=='HBSU' AND $AM=='2') OR PARAM_CONFIG_MODE == 'KKH' ) 
                    {
                        ?>
                            <label>Middle Name</label> 
                        <?
                    }
                    elseif(PARAM_CONFIG_MODE=='SSUHS')
                    {
                        ?>
                        <label>Father Name <font color='red'>*</font></label> 
                        <?
                    }
                    else
                    {
                        ?>
                            <label>Middle / Husband / Guardian Name<font color='red'>*</font></label> 
                        <?
                    }
                    ?> 
					<div class="input-group">
					<span class="input-group-addon">
					<i class="glyphicon glyphicon-user"></i>
					</span>
		              <input id="StuMidNameEng" name="StuMidNameEng" placeholder="" class="form-control input-sm" type="text" maxlength="250">
		            </div>
                </div>
                <?php 
                if (PARAM_CONFIG_MODE!='SSUHS' ) { ?>
                    <div class="col-md-3 col-sm-12">
                        <label>Last Name<font color='red' id="lastname">*</font></label>  
                        <div class="input-group">
                        <span class="input-group-addon">
                        <i class="glyphicon glyphicon-user"></i>
                        </span>
                        <input id="StuLastNameEng" name="StuLastNameEng" placeholder="" class="form-control input-sm" type="text" maxlength="250">
                        </div>
                    </div>
                <?php } ?>
               
                    <div class="col-md-3 col-sm-12">
                        <label>Mother Name<font color='red' id="mothername">*</font></label> 
                        <div class="input-group">
                        <span class="input-group-addon">
                        <i class="glyphicon glyphicon-user"></i>
                        </span>
                        <input id="StuMothNameEng" name="StuMothNameEng" placeholder="" class="form-control input-sm" type="text" maxlength="250">
                        </div>
                    </div>
               
            </div>
            
            <div class="row" style="padding-top:10px; padding-bottom:10px;">
                <div class="col-md-3 col-sm-12">
                    <label style="padding-left:0;" class="control-label" for="textinput">Gender<font color='red'>*</font></label>	
                    <div class="input-group">
						<span class="input-group-addon">
							<i class="fa fa-intersex" style="font-size:16px;font-weight: bolder;"></i>
						</span>
						<? select_gender('','',0,"StuGender"); ?>
					</div>
                </div>

                <div class="col-md-3 col-sm-12">
                    <label style="padding-left:0;" class="control-label" for="textinput">Date of Birth<font color='red'>*</font></label>
                    <div class="input-group">
                    <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                    </span>
                    <input class="form-control input-sm" type="date" min="1980-01-01" max="<? echo $MaxDate; ?>" id="StuBirthDate" name="StuBirthDate" onchange="//return dates();" />
                	</div>
                </div>

                <div class="col-md-4 col-sm-12">
                    <label>Email Id<font color='red'>*</font></label>  
					<div class="input-group">
					<span class="input-group-addon"><i class="glyphicon glyphicon-envelope"></i></span>
		               <input class="form-control input-sm" type="email" id="StuEmailId" name="StuEmailId" />
		            </div>
                </div>
            
                <div class="col-md-2 col-sm-12">
                    <label style="padding-left:0;"  class="control-label" for="textinput">Mobile No.<font color='red'>*</font></label>
					<div class="input-group">
					<span class="input-group-addon"><i class="glyphicon glyphicon-phone"></i></span>
		            <input class="form-control input-sm" placeholder="xxxxxxxxxxxx" type="mobile" id="StuMobNo" name="StuMobNo" maxlength="10" />
		            </div>
                </div>
            </div>
            <div class="row" style="padding-top:10px; padding-bottom:10px;">
                <div class="col-md-12 col-sm-12">
                    <span style="color:red;font-weight: bold;text-align: center;font-size: 12px;">Please enter your e-mail ID correctly. All further communication regarding Marksheet, admit, results etc. will be communicated through this e-mail only.</span>
                </div>
            </div>
    
            <div class="row" style="padding-top:30px; padding-bottom:30px;">
                <div class="col-md-2 col-md-offset-5">
                    <input type="button" class="btn btn-success btn-sm" name="BtnReg" id="BtnReg" onclick='ajax_combo3("PgCetRegistrationSave.php","#PgCetRegistration","#MsgDiv","",".body_overlay","SaveRegistration","1");' value="Register" />
                    <?php
                        if (PARAM_CONFIG_MODE=="HBSU" AND $AM=="2") 
                        {
                            $BackHref = "ApplyPgCet.php?AM=".base64_encode($AM);//Merit Based Admission
                        }
                        else
                        {
                            $BackHref = "ApplyPgCet.php";
                        }
                    ?>
                    <input type="button" class="btn btn-danger btn-sm" name="BtnCancel" id="BtnCancel" onclick="window.location.assign('<?php echo $BackHref;?>');" value="Cancel"/>
                </div>
            </div> 
        </div>
    </div>
</div>
<div id="MsgDiv">
</div>
<input type='hidden' name='StuAdmMode' id='StuAdmMode' value='<? echo $AM; ?>'>
<script type="text/javascript">
function checkPasswordMatch() {
    var password = $("#StuPassword").val();
    var confirmPassword = $("#StuCPassword").val();

    if(password != confirmPassword){
        $("#divCheckPasswordMatch").html("Password Do Not Match...!");
    }
    else{
        $("#divCheckPasswordMatch").html("Password Match...!");
        // $("#StuCPassword").css("border-color", "green");
    } 
}

$(document).ready(function () {
   $("#StuCPassword").keyup(checkPasswordMatch);
});

$('#StuFirstNameEng').keyup(function(){
    this.value = this.value.toUpperCase();
});
$('#StuMidNameEng').keyup(function(){
    this.value = this.value.toUpperCase();
});
$('#StuFullNameEng').keyup(function(){
    this.value = this.value.toUpperCase();
});
$('#StuLastNameEng').keyup(function(){
    this.value = this.value.toUpperCase();
});
$('#StuMothNameEng').keyup(function(){
    this.value = this.value.toUpperCase();
});
/* $('#StuEmailId').keyup(function(){
    this.value = this.value.toUpperCase();
}); */
<?php 
if (PARAM_CONFIG_MODE == 'KKH') 
{
    ?>
    $("#lastname").css('display','none');
    $("#mothername").css('display','none');
    <?php
}
?>
function dates() {

    var d = new Date('YYYY-MM-DD');
    var cur_yr = d.getFullYear();
    
    var startDate = document.PgCetRegistration.StuBirthDate.value; 
    var endDate = moment(d, "DD-MM-YYYY"); // Conditional Date...
    //var endDate = d;
  
    var result = endDate.diff(startDate, 'years'); //Current Age Of Student

    var compareDat = 14;
  
    if (parseInt(result) < compareDat) {
        $("#StuBirthDate").val('');
        //alert("Please Select Proper Date Of Birth. You Are Not "+compareDat+" Years Old On "+ cond_date +"...!");
        alert("Your Age is less than " + compareDat + " Years");
        return false;
    }


}
</script>
</form>
</div>
<?php require_once("./shared/footer.php"); ?>
</html>