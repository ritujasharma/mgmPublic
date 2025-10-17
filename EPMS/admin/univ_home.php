<!-- Mamta -->
<script src="../js/jquery.min.js"></script>
<?php
$ShowHeader='1';
require_once("../shared/config.php");
require_once("../shared/shared_files.php");
require_once("../shared/header_menu2.php");
require_once("../shared/ParamConfig.php");

$login_id=$_SESSION['login_id'];
if($_SESSION['login_id']=='')
{
    header('Location: ../index.php');
    ?><script>window.location.href="../index.php";</script><?php
	exit();
}

$Uname=get_val("SELECT 	uname FROM `CtLogin` WHERE `login_id` = '$login_id' limit 1","uname");
$FcId=get_val("SELECT FcId FROM `CtUserInfo` WHERE `UsrName`='$Uname' limit 1","FcId");
$ArrFcId=explode("|", $FcId);
// echo "<pre>"; print_r($_SESSION); echo "</pre>";
?>
<html>
<body onload="changeHashOnLoad();">
<?php
//if(PARAM_CONFIG_MODE!='MUHS')
{
    $rowCount = 1;
?>
<div class="panel-group" id="accordion">
<?php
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
            <?php
            $numOfCols = 6;
            $rowCount1 = 0;
            $bootstrapColWidth = 12 / $numOfCols;
            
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
    <?php
    $rowCount++;
    $rowCount1++;
    if($rowCount1 % $numOfCols == 0) echo '</div><div class="row">';
    }
    ?>
    </div> 
    <script type="text/javascript">
        // commented by mamta
    // for (var i = 0; i <= 200; i++) 
    // {
    //     var r = Math.floor(Math.random()*255);
    //     var g = Math.floor(Math.random()*255);
    //     var b = Math.floor(Math.random()*255);
    //     var div = document.getElementsByClassName("color111")[i].style.backgroundColor = "rgb("+r+","+g+","+b+")";
    // }

    $(document).ready(function(){
    $('[data-toggle="tooltip"]').tooltip();
    });
    </script>
<?php
}
?>
</body>
<footer id="main">
<?php require_once("../shared/footer.php"); ?>
</footer>
</html>	