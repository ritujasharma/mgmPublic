<?php
require_once("../shared/config.php");
require_once("../shared/header_menu2.php");
require_once("../shared/ParamConfig.php");

$login_id=$_SESSION['login_id'];
$Uname=get_val("SELECT 	uname FROM `CtLogin` WHERE `login_id` = '$login_id' limit 1","uname");
$FcId=get_val("SELECT FcId FROM `CtUserInfo` WHERE `UsrName`='$Uname' limit 1","FcId");
$ArrFcId=explode("|", $FcId);
?>
<html>

<body onload="changeHashOnLoad();">
<?php
 $rowCount = 1;

?>

  <div class="panel-group" id="accordion">

<?
    for($i=0; $i<sizeof($ArrayOfMenuAutoIds); $i++)
        {
            $HeadMenuCaption=$ArrayOfMenuCaption[$i];
            $HeadMenuAutoIds=$ArrayOfMenuAutoIds[$i];
            $HeadMenuIcons=$SArrayOfMenuIcons[$i];
            $HeadMenuColors=$SArrayOfMenuColors[$i];
        ?>            
    <div class="panel panel-default">
    	<a data-toggle="collapse" data-parent="#accordion" href="#collapse<?php echo $rowCount; ?>">
	      <div class="panel-heading">
	        <b><h4 class="panel-title"><?php echo $HeadMenuCaption;?> <span><i class="fa fa-angle-double-down"></i></span></h4></b>
	      </div>
	  	</a>
                
      <div id="collapse<?php echo $rowCount; ?>" class="panel-collapse collapse in tooltip-box">
        <div class="panel-body">
        		<div class="row">
        			<?
								$numOfCols = 6;
								$rowCount1 = 0;
								$bootstrapColWidth = 12 / $numOfCols;
        			?>
	        		<?
                    for($k=0; $k<sizeof($ArrayOfChildMenuAutoIds); $k++)
                        {
                            if($HeadMenuAutoIds==$ArrayOfChildMenuHeadIds[$k])
                            {
                              $ChildMenuCaption=$ArrayOfChildMenuCaption[$k];
                              $ChildMenuActions=$ArrayOfChildMenuActions[$k];
                              $ChildMenuIcons=$SArrayOfChildMenuIcons[$k];
                              $ChildMenuColors=$SArrayOfChildMenuColors[$k];

                              ?>     
	        					<a href="<?php echo $ChildMenuActions;?>" style="color: white;">
                      <div class="col-sm-<?php echo $bootstrapColWidth?>"  style="background-color: <? echo $ChildMenuColors; ?>" >
	        					          <i class="<? echo $ChildMenuIcons; ?>" style="color: white;"></i>
                              <p><?php echo $ChildMenuCaption;?></p>
							  <span class="tooltiptext" style="font-size:15px;"><?php echo $ChildMenuCaption;?></span>
                      </div>
                    </a>
                        <?

                            } 
                        } 
                ?>  
	        	  
            </div>
        </div>
      </div>
    </div>
    <?
    $rowCount++;
						    $rowCount1++;
						    if($rowCount1 % $numOfCols == 0) echo '</div><div class="row">';
    	}
?>
  </div> 

<script type="text/javascript">
	for (var i = 0; i <= 200; i++) {
		var r = Math.floor(Math.random()*255);
		var g = Math.floor(Math.random()*255);
		var b = Math.floor(Math.random()*255);
		var div = document.getElementsByClassName("color111")[i].style.backgroundColor = "rgb("+r+","+g+","+b+")";
}
</script>

<script>
$(document).ready(function(){
  $('[data-toggle="tooltip"]').tooltip();
});
</script>

</body>
<footer id="main">
<?php require_once("../shared/footer.php"); ?>
</footer>
</html>	