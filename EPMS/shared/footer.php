
<style>
footer#main{
	left:0;
	bottom:0px;
	text-align:center;
	font:normal 11px/14px Arial, Helvetica, sans-serif;
	width:100%;
	padding-top: 5px;
	background-color: #131d38;
	position: fixed;
	z-index: 11111;
}
</style>
<script type="text/javascript">
	/* $(document).bind("contextmenu",function(e) {
		e.preventDefault();//prevent right click
	});

	$(document).keydown(function(event){
		if(event.keyCode == 123){
			return false; //Prevent from F12
		}else if(event.ctrlKey && event.keyCode == 85){
			return false; //Prevent from ctrl + U
		}else if(event.ctrlKey && event.shiftKey && event.keyCode == 73){
			return false; //Prevent from ctrl + shift + I
		}else if(event.ctrlKey && event.shiftKey && event.keyCode == 67){
			return false; //Prevent from ctrl + shift + C
		}else if(event.ctrlKey && event.shiftKey && event.keyCode == 81){
			return false; //Prevent from ctrl + shift + Q
		}else if(event.ctrlKey && event.shiftKey && event.keyCode == 75){
			return false; //Prevent from ctrl + shift + K
		}else if(event.shiftKey && event.keyCode == 116){
			return false; //Prevent from shift + F5
		}else if(event.shiftKey && event.keyCode == 118){
			return false; //Prevent from shift + F7
		}else if(event.ctrlKey && event.keyCode == 80){
			return false; //Prevent from ctrl + P
		}
	}); */
</script>
<?php 
// Condition added by mamta
	if (!basename($_SERVER['PHP_SELF']) == 'index.php')
	{ ?>
		<script type="text/javascript" src="../sidebar/js/sidebar.js"></script>
		<?php
	} 
	?>

<? if(FOOTER_MODE=='CMI')
{
?>
<footer id="main">
	<div class="container">
		<p class="text-muted" align="center" style="color:white;margin: 0px 0 2px;">Powered by Campus Management International. This application is best viewed in Google Chrome</p>
	</div>
</footer>
<?
}
elseif(FOOTER_MODE=='SMB')
{
?>
<footer id="main">
	<div class="container">
		<p class="text-muted" align="center" style="color:white;margin: 0px 0 2px;">Powered by SMB Systems Pvt. Ltd. (SMB Group). This application is best viewed in Google Chrome</p>
	</div>
</footer>
<?
}
?>