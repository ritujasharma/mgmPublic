<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$TeacherId=$_SESSION['TeacherId'];
$TId=$_SESSION['TId'];
$FacId=get_val("select CfFacId from TeacherProfile where TId='$TId' and TeacherId='$TeacherId' limit 1","CfFacId");
?>
<html>
<head>
<script>
// function ajax_combo(ajax_php,form_name,element_id,spcl_value)
// {
// 	$.ajax({
// 		type:"post",
// 		url:ajax_php.concat("?spcl_value="+spcl_value),
// 		data:$(form_name).serialize(),
// 		success: function(response){
//             $("#res").show();
// 			$(element_id).html(response);
//             setTimeout(function() 
//             {
// 				$("#res").fadeOut("slow");
// 			}, 4000);
// 		}
// 	});
// }

function ajax_combo1(ajax_php,form_name,element_id,spcl_value,loader_class)
{
    $.ajax({
		type:"post",
		url:ajax_php.concat("?spcl_value="+spcl_value),
		data:$(form_name).serialize(),
        beforeSend: function() {
            $(loader_class).show();
        },
		success: function(response){
            //$("#res").show();
            $(loader_class).hide();
			$(element_id).show();
			$(element_id).html(response);
            // setTimeout(function() 
            // {
            //     $("#res").fadeOut("slow");
            // }, 4000);
		}
	});
}

function show_hide()
{
    $("#btns").css("display", "none");
    ajax_combo1('ajax_admin.php','#change_cred','#16','change_reqst_docs','.body_overlay');
    ajax_combo1('ajax_admin.php','#change_cred','#17','prev_change_reqst_docs','.body_overlay');
    $(".change-reqst").css("display", "none");
    var FieldName=document.change_cred.SelField.value;
    $("#"+FieldName).css("display", "block");
   
    if(FieldName!=""){
        $("#btns").css("display", "block");
    }
}

$(document).ready(function (e) {
	$("#change_cred").on('submit',(function(e) { 
		e.preventDefault();
		$.ajax({
        	url: "change_reqst_save.php",
			type: "POST",
			data:  new FormData(this),
			beforeSend: function() {
				//$('#div_doc_upd').fadeOut("slow");
                $('.body_overlay').show();
			},
			contentType: false,
    	    processData:false,
			success: function(response) {
                $('#16').hide();
                $(".change-reqst").css("display", "none");
                $('#17').hide();
                $('.body_overlay').hide();
                $('#res').show();
				$('#res').html(response);
                setTimeout(function() 
                {
                    $("#res").fadeOut("slow");
                }, 4000);
			}	        
	   	});
	}));
});

</script>
<style>
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body onload="return disable();">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="change_cred" id="change_cred" method="post">
<div class="container">
	<div class="col-md-10 col-md-offset-1">
		<div class="well" style="height:540px; padding-top:05px;"><legend class="text-center font-weight-bold"><font size="5">Profile Change Request</font></legend>
			<form name="change_pass" id="change_pass" method="POST" autocomplete="off">
                <div class="row">
                    <div class="form-group col-md-4">
                        <label for="Username">Select Field</label>
                        <?	$sql_field="select Id, FieldName from CtChngReqstField where IsActive='Y'";
                        sel_property("SelField",$sql_field,"Id","FieldName", $SelField,"1",$required,$size,"form-control input-sm",$disabled,"return show_hide();"); ?>
                    </div>
                    <div class="change-reqst form-group col-md-8" id="1"  style="display:none">
                        <label>Enter New Adhaar No.</label>
                        <input type="number" name="TextAdhaar" id="TextAdhaar" class="form-control input-sm">
                    </div>

                    <div class="change-reqst form-group col-md-8" id="2"  style="display:none">
                        <label>Enter New Pin Code</label>
                        <input type="number" name="TextPin" id="TextPin" class="form-control input-sm">
                    </div>
                    
                    <div class="change-reqst form-group col-md-8" id="3"  style="display:none">
                        <?
                            $condition=" where CfFcId='$FacId'"; 
                            select_college('','','','form-control input-sm',$disabled,$condition,'New Working College');
                            $condition="";
                        ?>
                    </div>

                    <div class="change-reqst form-group col-md-8" id="4"  style="display:none">
                        <? input_type('Full Name','text','FullName','FullName',$FullName,'form-control input-sm','','','','',$disabled,'','','','',$style); ?>
                    </div>

                    <div class="change-reqst form-group col-md-8" id="5"  style="display:none">
                        <? input_type('Date of Birth','date','tdob','tdob',$tdob,'form-control input-sm','','','','',$disabled,'','','','',$style); ?>
                    </div>

                    <div class="change-reqst form-group col-md-8" id="6"  style="display:none">
                        <? select_gender(); ?>
                    </div>

                    <div class="change-reqst form-group col-md-8" id="7"  style="display:none">
                        <? input_type('Mobile Number','number','tmobile','tmobile',$tmobile,'form-control input-sm','','10','','',$disabled,'','','','',$style); ?>
                    </div>

                    <div class="change-reqst form-group col-md-8" id="8"  style="display:none">
                        <? input_type('Email ID','email','temail','temail',$temail,'form-control input-sm','','','','',$disabled,'','','','',$style); ?>
                    </div>

                    <div class="change-reqst form-group col-md-8" id="9"  style="display:none">
                        <?
                            $sql_CtAssignDesig="select DesId from CtAssignDesig where CfFacId='$FacId'";
                            $res_CtAssignDesig=fexecute($sql_CtAssignDesig);
                            while($data_CtAssignDesig=farray_fetch($res_CtAssignDesig))
                            {
                                $Arr_DesId[]=$data_CtAssignDesig['DesId'];
                            }
                            $condition=" and DesId IN ( '" . implode($Arr_DesId, "', '") . "' )"; 
                            select_designation($condition,'','','','form-control input-sm',$disabled,'Designation','sel_curr_desig','sel_curr_desig');
                            $condition="";
                        ?>
                    </div>
                    
                    <div class="change-reqst form-group col-md-8" id="10"  style="display:none">
                        <?
                            $sql_CtAssignDesig="select DesId from CtAssignDesig where CfFacId='$FacId'";
                            $res_CtAssignDesig=fexecute($sql_CtAssignDesig);
                            while($data_CtAssignDesig=farray_fetch($res_CtAssignDesig))
                            {
                                $Arr_DesId[]=$data_CtAssignDesig['DesId'];
                            }
                            $condition=" and DesId IN ( '" . implode($Arr_DesId, "', '") . "' )"; 
                            select_designation($condition,'','','','form-control input-sm',$disabled,'Designation','sel_curr_desigpg','sel_curr_desig');
                            $condition="";
                        ?>
                    </div>

                    <div class="change-reqst form-group col-md-8" id="11"  style="display:none">
                        <? $condition=" where DeptFac='$FacId'";
                            select_dept($condition,'','','','form-control input-sm',$disabled); 
                            $condition="";?>
                    </div>

                    <div class="change-reqst form-group col-md-8" id="12"  style="display:none">
                        <? select_post($condition,'','','','form-control input-sm',$disabled); ?>
                    </div>

                    <div class="change-reqst form-group col-md-8" id="13"  style="display:none">
                        <? select_appoint($condition,'','','','form-control input-sm',$disabled,'University Approval Status','sel_appr_type','sel_appr_type'); ?>
                    </div>

                    <div class="change-reqst form-group col-md-8" id="14"  style="display:none">
                        <? input_type('Approval Till Date','date','temp_appr_date','temp_appr_date',$temp_appr_date,'form-control input-sm','','','','',$disabled,'','','','',$style); ?>
                    </div>

                    <div class="change-reqst form-group col-md-8" id="15"  style="display:none">
                        <label>Enter New PAN No.</label>
                        <input type="text" name="TextPan" id="TextPan" class="form-control input-sm">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12" id="16"></div>
                </div>
                <div class="row" style="height:5px;">
                    <div class="col-md-12" id="res1">
                        <span id="res"></span>
                    </div>
                </div>
				<div class="row" id="btns" style="display:none;">
                    <div class="col-md-6 col-md-offset-6" style="margin-top:23px; text-align:right;">
                        <button class="btn btn-primary btn-sm" type="submit" name="btn_save">Submit</button>
                        <button class="btn btn-danger btn-sm" type="button" name="btn_cncl" onclick="window.location.assign('teacher_dashboard.php');">Cancel</button>
                    </div>
                </div>
                <div class="row" style="margin-top:10px;">
                    <div class="col-md-12" id="17"></div>
                </div>
			</form>
		</div>
	</div>
</div>
</form>
</body>
<?php require_once("../shared/footer.php"); ?>
</html>