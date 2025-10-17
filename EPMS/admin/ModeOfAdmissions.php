<?php
//code to check whether admission is open in current academic year or not?, if not then to block all the below code
$SqlSnMaster="select SnNo from Sessions where SnStatus='O' and SnAdmStat='1'";
$ResSnMaster=fexecute($SqlSnMaster);
while($GetSnMaster=farray_fetch($ResSnMaster))
{
    extract($GetSnMaster);
    $ArrOfSnNo[]=$SnNo;
}

if(sizeof($ArrOfSnNo)=='0' or sizeof($ArrOfSnNo)>1)
{
    echo "<center><h3><font color='red'>Dear Candidate, Enrollment / Registration is Not Opened By University Yet.</font></h3></center>";
}
else 
{
    $SqlShowModes="select AdmModeType from AdmModeConfig where AdmModeStat='1' and EntryStat='E' and AdmModeId IN (select SnCalAdmModeId from PreAdmSnCalChild where SnCalSnNo='$ArrOfSnNo[0]' and SnCalAdmStat='1' and EntryStat='E')";
    $ResShowModes=fexecute($SqlShowModes);
    while($GetShowModes=farray_fetch($ResShowModes))
    {
        extract($GetShowModes);
        $ArrAdmModeType[]=$AdmModeType;
    }

    foreach($ArrAdmModeType as $SingleAdmModeType)
    {
        $SqlSessionCalendar="select PreAdmSnCalId, PreAdmSnCalAction from PreAdmSnCalMaster where PreAdmSnCalFor like '%|$SingleAdmModeType|%' and PreAdmSnCalStat='1'";
        $ResSessionCalendar=fexecute($SqlSessionCalendar);
        while($GetSessionCalendar=farray_fetch($ResSessionCalendar))
        {
            extract($GetSessionCalendar);
            $ArrOfPreAdmSnCalId[]=$PreAdmSnCalId;
            $ArrOfPreAdmSnCalPg[]=$PreAdmSnCalAction;
            $ArrOfPreAdmSnModes[]=$SingleAdmModeType;
            $ArrOfPreAdmSnCombi[]=$SingleAdmModeType."_".$PreAdmSnCalAction;
        }
    }

    $ArrOfModeOfAdmissionsIdss[]="NA";
    $ArrOfModeOfAdmissionsPhps[]="TabStudRegForm.php";
    $ArrOfModeOfAdmissionsDesc[]="Step 1 - Fill Candidate Personal Profile";
    ?>
    <div class="row">
    <div class="panel-body">
    <?php
    foreach($ArrOfModeOfAdmissionsIdss as $Index1 => $SingleAdmModeId)
    {
        $SArrayOfChildRelatedPage[]=$ArrOfModeOfAdmissionsAction[$Index1];
        ?>
            <a href="<?php echo $ArrOfModeOfAdmissionsPhps[$Index1]."?DD=".base64_encode($ReqStuId);?>" style="color: white;">
                <div class="col-sm-4"  style="background-color:#91cf76" >
                <i class="fa fa-file-text" style="color: white;"></i>
                <p><?php echo $ArrOfModeOfAdmissionsDesc[$Index1];;?></p>
                </div>
            </a>
        <?php
    }
    ?>
    </div>
    </div>
    <div class="row">
    <div class="panel-group" id="accordion">
    <?php
    $SqlAdmModes="select CdId, CdDesc from codes where CdId!='1' and CdType='ADM_TYPE' and CdId IN ( '" . implode($ArrAdmModeType, "', '") . "' )";
    $ResAdmModes=fexecute($SqlAdmModes);
    while($GetAdmModes=farray_fetch($ResAdmModes))
    {
        extract($GetAdmModes);
        ?>
        <div class="panel panel-default">
            <a data-toggle="collapse" data-parent="#accordion" href="#">
                <div class="panel-heading">
                <b><h4 class="panel-title"><?php echo $CdDesc;?> <span><i class="fa fa-angle-double-down"></i></span></h4></b>
                </div>
            </a>
            <div id="collapse<?php echo $CdId; ?>" class="panel-collapse collapse in tooltip-box">
            <div class="panel-body">
            <div class="row">
            <?php 
            $SqlAdmModeMenu="select MenuAction, MenuPages, MenuIcon, MenuName, MenuColor from AdmModeMenuMaster where AdmMode='$CdId' and MenuStat='1' order by MenuSeq";
            $ResAdmModeMenu=fexecute($SqlAdmModeMenu);
            while($GetAdmModeMenu=farray_fetch($ResAdmModeMenu))
            {
                extract($GetAdmModeMenu);
                
                $SArrayOfChildRelatedPage[]=$MenuAction;
                $ArrOfMenuPages=explode(',',$MenuPages);

                $SnCalChildId='';
                $IndexOfSessionCalId='';

                $IndexOfSessionCalId=array_search($CdId.'_'.$MenuAction,$ArrOfPreAdmSnCombi);
                $SnCalForId=$ArrOfPreAdmSnCalId[$IndexOfSessionCalId];
                
                $SqlCheckOpenOrClose="select SnCalChildId from PreAdmSnCalChild where SnCalSnNo='$ArrOfSnNo[0]' and SnCalForId='$SnCalForId' and SnCalAdmFrmDt<='$CurrentDate' limit 1";
                $ResCheckOpenOrClose=fexecute($SqlCheckOpenOrClose);
                $GetCheckOpenOrClose=farray_fetch($ResCheckOpenOrClose);
                extract($GetCheckOpenOrClose);
                
                if($SnCalChildId!='' and $IndexOfSessionCalId!='')
                {
                    foreach($ArrOfMenuPages as $SinglePhpPage)
                    {
                        $SArrayOfChildRelatedPage[]=$SinglePhpPage;
                    }
                    ?>
                    <a href="<?php echo $MenuAction;?>" style="color: white;">
                        <div class="col-sm-4"  style="background-color: <? echo $MenuColor; ?>" >
                        <i class="<? echo $MenuIcon; ?>" style="color: white;"></i>
                        <p><?php echo $MenuName;?></p>
                        <span class="tooltiptext" style="font-size:15px;"><?php echo $MenuName;?></span>
                        </div>
                    </a>
                    <?php 
                }
            } ?>
        </div>
        </div>
        <?php
    }
    $_SESSION['SArrayOfChildRelatedPage']=$SArrayOfChildRelatedPage;
    ?>
    </div>
    </div>
    <script type="text/javascript">
    for (var i = 0; i <= 200; i++) 
    {
        var r = Math.floor(Math.random()*255);
        var g = Math.floor(Math.random()*255);
        var b = Math.floor(Math.random()*255);
        var div = document.getElementsByClassName("color111")[i].style.backgroundColor = "rgb("+r+","+g+","+b+")";
    }

    $(document).ready(function(){
    $('[data-toggle="tooltip"]').tooltip();
    });
    </script>
<?php } ?>