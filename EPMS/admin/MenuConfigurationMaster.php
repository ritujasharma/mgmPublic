<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<html>
<head>
<style type="text/css">
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<script>
	function isNumberKey(evt)
      {
         var charCode = (evt.which) ? evt.which : event.keyCode
         if (charCode > 31 && (charCode < 48 || charCode > 57))
            return false;

         return true;
      }
</script>
<body>
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="MenuConfigurationMaster" id="MenuConfigurationMaster" method="post" autocomplete="off">
		<div class="container-fluid">
			<div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Menu Configuration Master</strong></div>
				<div class="panel-body" style="background-color:#eeeeee; font-size:14px !important;">
					<div class="row">
                        <div class="col-md-2 form-group" id="td_type">
							<? SelectCodes("","1","form-control input-sm","MenuType",'ajax_combo3("MenuConfigurationMasterSave.php","#MenuConfigurationMaster","#td_menu","",".body_overlay","MenuType")',"1","Menu Type","MenuType",$disabled);?>
						</div>
						<div class="col-md-2 form-group" id="td_menu">
							<? 
								$condition=" where is_heading='$MenuType'";
								SelectMenu("1",$required,$size,"form-control input-sm","MenuId",$disabled,$condition,'ajax_combo3("MenuConfigurationMasterSave.php","#MenuConfigurationMaster","#ShowTbl","",".body_overlay","ShowTbl")',$compl);
								$condition="";
							?>
						</div>
						<div class="form-group col-md-3" >
							<label>Menu Caption<span style="color:red">*</span></label>
							<input type="text" name="menu_caption" id="menu_caption" class="form-control input-sm" value="<?echo $menu_caption;?>"/>
						</div>
						<div class="col-md-3 form-group">
							<label>Action<span style="color:red">*</span></label>
							<input type="text" name="Menu_action" id="Menu_action" class="form-control input-sm" value="<?echo $Menu_action;?>" />
						</div>
						<div class="col-md-2 form-group">
							<? select_yesno("Is Active?","StateStat",$StateStat,$disabled,$onclick,"","","1"); ?>
						</div>
						<div class="col-md-12 form-group">
							<label>Related Pages</label>
							<input type="text" name="related_pages" id="related_pages" class="form-control input-sm" value="<?echo $related_pages;?>" />
						</div>
						<div class="col-md-2 form-group">
							<label>Menu Order<span style="color:red">*</span></label>
							<input type="text" name="menu_order" id="menu_order" class="form-control input-sm" value="<?echo $menu_order;?>" onkeypress="return isNumberKey(event)" maxlength="10"/>
						</div>
						<div class="col-md-2 form-group">
							<label>Quick Access</label>
							<input type="text" name="Quick_access" id="Quick_access" class="form-control input-sm" value="<?echo $Quick_access;?>" />
						</div>
						<div class="col-md-2 form-group">
							<label>Icon<span style="color:red">*</span></label>
							<input type="text" name="menu_icon" id="menu_icon" class="form-control input-sm" value="<?echo $menu_icon;?>" />
						</div>
						<div class="col-md-2 form-group">
							<label>Color<span style="color:red">*</span></label>
							<input type="text" name="menu_color" id="menu_color" class="form-control input-sm" value="<?echo $menu_color;?>" />
						</div>
						
                        
                        <div class="col-md-1">
                            <input style="margin-top:22px;width:100%;" type="button" name="BtnSave" id="BtnSave" value="Save" class="btn btn-primary btn-sm" onclick='ajax_combo3("MenuConfigurationMasterSave.php","#MenuConfigurationMaster","#State_display","",".body_overlay","SaveMenu");'  />
                        </div>
                       <div class="col-md-1">
                            <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                        </div>
					</div>
					<input type="hidden" name="del_id1" id="del_id1" />
				</div>
			</div>
			<div id="State_display">
			</div>
			<div id="ShowTbl">
			</div>
            <div id="Calcualtion">
			</div>
		</div>
	</form>
</body>
</html>