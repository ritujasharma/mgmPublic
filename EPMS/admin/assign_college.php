<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$m_mode=$_REQUEST['mode'];
$id=$_REQUEST['id'];
$th_sr_no=$_REQUEST['th_sr_no'];
if (SHOW_DIV_DISTRICT=="False")
{
	$DivDisDisplay="display:none;";
	$AjaxCall='ajax_combo3("assign_coll_save.php","#assign_center","#td_faculty","",".body_overlay","faculty")';
}
else
{
	$DivDisDisplay="";
	$AjaxCall='ajax_combo3("assign_coll_save.php","#assign_center","#td_division","",".body_overlay","division")';
}
?>
<!DOCTYPE html>
<html>
<head>
	<script src="../js/jquery.min.js"></script>
	<script src="../js/ajax_js.js"></script>
	<link rel="stylesheet" href="../css/styles.css">
	<script src="../js/choosen.js"></script>
<style>
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}

</style>
<script>
function do_this(){
	var checkboxes = document.getElementsByName('assign[]');
	var dis_boxes= document.getElementsByName('disabled_arr[]');
	var button = document.getElementById('toggle');

	if(button.value == 'Select All'){
		for (var i in checkboxes){

			checkboxes[i].checked = 'FALSE';
		}
		button.value = 'Deselect'
	}else{
		for (var i in checkboxes){
			checkboxes[i].checked = '';
		}
		button.value = 'Select All';
	}
}
function del_sess(Id)
{
	$.confirm({
		icon: 'fa fa-trash',
		title: 'Delete',
		content: 'Are You Sure?',
		type: 'red',
		typeAnimated: true,
		buttons: {
			yes: function () {
				ajax_combo3("assign_coll_save.php","#assign_center","#td_courselist","",".body_overlay","DeletCap",Id);
			},
			cancel: function () {
			}
		}
	});
}
</script>
</head>
<body>
<form name="assign_center" id="assign_center" method="POST" autocomplete="off">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Defining Center For Theory Exam</strong></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			
			<div class="row">
				<div class="col-md-2 form-group" id="td_session">
				<?select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("assign_coll_save.php","#assign_center","#td_exam","",".body_overlay","session")'); ?>
				</div>
				<div class="col-md-2 form-group" id="td_exam">
				<? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,$AjaxCall); ?>
				</div>
				<div class="col-md-2 form-group" id="td_division" style="<? echo $DivDisDisplay; ?>">
				<? select_division("1","0","","form-control input-sm chosen",$disabled,'','ajax_combo3("assign_coll_save.php","#assign_center","#td_district","",".body_overlay","district")'); ?>
				</div>
				
				<div class="col-md-2 form-group" id="td_district" style="<? echo $DivDisDisplay; ?>">
				<? select_district("1","0","","form-control input-sm chosen",$disabled,'','ajax_combo3("assign_coll_save.php","#assign_center","#td_faculty","",".body_overlay","faculty")'); ?>
				</div>
				<div class="col-md-2 form-group" id="td_faculty">
				<? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("assign_coll_save.php","#assign_center","#td_courselist","",".body_overlay","show")'); ?>
				</div>
				
				<div class="col-md-2" style="margin-top:25px;">
						<button class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" onclick='return ajax_combo3("assign_coll_save.php","#assign_center","#td_courselist","",".body_overlay","Btn_save")'>Save</button>
					<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" /></a>
				</div>
				
				
				</div>
				
		</div>	
	</div>
</div>
	<div id="DelMsg"></div>
	<div id="td_courselist" class="table_responsive abc">

	</div>	
</form>
<footer id="main">
<?include("../shared/footer.php");?>	
</footer>
<script type="text/javascript">
	function isNumber(evt) {
        var iKeyCode = (evt.which) ? evt.which : evt.keyCode
        if (iKeyCode != 46 && iKeyCode > 31 && (iKeyCode < 48 || iKeyCode > 57) && iKeyCode != 9){
      alert("Please enter numbers only");
            return false;
      }

        return true;
    }
function myFunction(value,id,name,self_id,ExmId) 
{
 
  $('#loadimage').show();
  var data=$('#assign_center').serialize();

  if($("form")[0].checkValidity())
 	{
	  $.ajax({
		type: "POST",
		url: 'assign_college_ajax.php' ,
		data:data+"&value="+value+"&self_id="+self_id+"&id="+id+"&name="+name+"&ExmId="+ExmId,
		cache: false,
		success: function(res) 
		{
			$('#loadimage').hide();
			if(res !='')
			{	
			 	$(id).html(res);
			}
			else
			{
				alert("Please try again..!");
			}
	     	exit();
		} 
		});
	}
	 else 
    {
	  $('#loadimage').hide();
	  alert("Please Fill All The Fields");  
	  exit();
	}
}

$(".chosen").chosen();
</script>
</body>
</html>