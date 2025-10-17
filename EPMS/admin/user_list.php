<?php 
ini_set("display_errors","0");
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/table_config.php");
require_once("../shared/header_menu2.php");
require_once("../shared/combo.php");
$_SESSION['CgId'];
?>
<html>
<head>
<style>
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
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script>
	function DelUser(Id)
	{
		$.confirm({
			icon: 'fa fa-trash',
			title: 'Delete',
			content: 'Are You Sure?',
			type: 'red',
			typeAnimated: true,
			buttons: {
				yes: function () {
					ajax_combo3('view_user_list.php','#user_list','#SaveMsg','','.body_overlay','DelUser',Id);
				},
				cancel: function () {
					
				}
			}
		});	
	}
</script>
<script src="../js/ajax_js.js"></script>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<script>
$(document).ready(function()
{
    changeHashOnLoad();
	$("#sel_faculty" ).prop( "disabled", true );
	$("#sel_college" ).prop( "disabled", true );
	$('#btn_msg').hide();
    $("#user_type").change(function(){
		$('.abc').hide();
		$('#btn_msg').hide();
        $("#sel_faculty").val('');
        $("#sel_college").val('');
    });
	
    $("#user_type").change(function(){
		$('.abc').hide();
		$('#btn_msg').hide();
		var user_type=document.getElementById('user_type').value;
		if(user_type!='R1' && user_type!='R2' && user_type!='R3')
		{
			ajax_combo3("view_user_list.php","#user_list","#show_list","",".body_overlay","show_list");
		}
    });

    $("#sel_faculty").change(function(){
		$('.abc').hide();
		$('#btn_msg').hide();
        var user_type=document.getElementById('user_type').value;
        if(user_type=='R1' || user_type=='R5')
        {
			ajax_combo3("view_user_list.php","#user_list","#colleges","",".body_overlay","colleges");
			ajax_combo3("view_user_list.php","#user_list","#show_list","",".body_overlay","show_list");
        }
		else if(user_type=='R2' || user_type=='R3')
        {
			ajax_combo3("view_user_list.php","#user_list","#show_list","",".body_overlay","show_list");
        }
    });
	
	$("#sel_college").change(function(){
		$('.abc').hide();
		$('#btn_msg').hide();
		ajax_combo3("view_user_list.php","#user_list","#show_list","",".body_overlay","show_list");
    });
});

function ajax_en_dis(ajax_php,form_name,element_id,spcl_value)
{
	var user_type=document.getElementById('user_type').value;
	if(user_type=='R2' || user_type=='R3')
	{
		$("#sel_faculty" ).prop( "disabled", false );
	    $("#sel_college" ).prop( "disabled", true );
	}
    else if(user_type=='R1')
	{
		$("#sel_faculty" ).prop( "disabled", false );
	    $("#sel_college" ).prop( "disabled", false );
	}
	else if(user_type=='R5')
	{
		$("#sel_faculty" ).prop( "disabled", false );
	    $("#sel_college" ).prop( "disabled", false );
	}
    else
    {
        $("#sel_faculty" ).prop( "disabled", true );
	    $("#sel_college" ).prop( "disabled", true );
    }
	ajax_combo3("view_user_list.php","#user_list","#show_list","",".body_overlay","show_list");
}

function SelectAll()
{
	var checkboxes = document.getElementsByName('usr_id[]');
	var button = document.getElementById('toggle');

	if(button.value == 'Select All'){
		for (var i in checkboxes){
			checkboxes[i].checked = 'FALSE';
		}
		button.value = 'Deselect All'
	}
	else{
		for (var i in checkboxes){
			checkboxes[i].checked = '';
		}
		button.value = 'Select All';
	}
}

$(document).ready(function(){
  $("#myInput").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $("#myTable tr").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });
});
</script>
</head>
<body onload="return disable();">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="user_list" id="user_list" method="post" autocomplete="off">
<div class="container-fluid">
	<form name="usr_list" id="usr_list" method="POST" autocomplete="off">
	<div class="col-md-12">
		<div class="form-group col-md-2">
			<? if ($_SESSION['CgId']) {
				$condition=" and id='31'";
				}
			select_login_type('1',$required,$size,$m_bootstrap_css,$disabled,$condition,'ajax_en_dis("","#change_cred","#res","")');?>
		</div>
		<? if (!$_SESSION['CgId']) { ?>
		<div class="form-group col-md-2">
			<? select_faculty("","","","","form-control input-sm",'',''); ?>
		</div>
		<div class="form-group col-md-3" id="colleges">
			<? select_college("","","","form-control input-sm chosen",""," where CgId=''","",""); ?>
		</div><? }?>
		<div class="col-md-2" style="padding-top:24px;">
            <input id="myInput" class="form-control input-sm" type="text" placeholder="Enter To Search...">
        </div><? if (!$_SESSION['CgId']) { ?>
		<div class="form-group col-md-3" style="margin-top:23px;">
			<button class="btn btn-primary btn-sm" type="button" name="btn_msg" id="btn_msg" onclick='ajax_combo3("view_user_list.php","#user_list","#show_list","",".body_overlay","send_msg");'>Send Message</button>
			<button class="btn btn-success btn-sm" type="button" name="btn_cncl" id="btn_cncl" onclick="window.location.assign('create_user.php');">Create New User</button>
        </div><? }?>
	</div>
	<div class="" id="show_list">
	</div>
	</form>
</div>
<div id="SaveMsg"></div>
</form>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
</body>
<?php require_once("../shared/footer.php"); ?>
</html>