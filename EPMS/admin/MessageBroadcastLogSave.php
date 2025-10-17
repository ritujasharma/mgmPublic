<?php
require_once("../shared/shared_files.php");
extract($_POST);

if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['login_id'])){ $EntryBy=$_SESSION['login_id']; }

if($_REQUEST['spcl_value']=='ShowLog'){
    $ArrOfValidation=['BroadCastId','FromDate','ToDate'];
    foreach($ArrOfValidation as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }

    ?>
    <table id="myTable" class="table table-hover">
        <thead>
            <tr>
                <th width="05%" style="text-align:center;">Sr. No.</th>
                <th width="65%" style="text-align:left;">Broadcast Data</th>
                <th width="15%" style="text-align:center;">Broadcast Time</th>
                <th width="15%" style="text-align:center;">Broadcast By</th>
            </tr>
        </thead>
        <tbody>
    <?php
    $count=0;
    $SqlBroadcastLog="select * from BroadcastInformationLog where BroadCastId=$BroadCastId and BroadCastTime>='$FromDate' and BroadCastTime<='$ToDate'";
    $ResBroadcastLog=fexecute($SqlBroadcastLog);
    while($GetBroadcastLog=farray_fetch($ResBroadcastLog))
    {
        extract($GetBroadcastLog);

        if(!in_array($BroadCastBy,$AlreadyFetchedUser)){
            $ArrOfUserName[$BroadCastBy] = get_val("SELECT uname FROM CtLogin WHERE login_id='$BroadCastBy'","uname");
            $AlreadyFetchedUser[]=$BroadCastBy;
        }

        ?>
        <tr>
            <td style="text-align:center;"><?php echo ++$count; ?></td>
            <td style="text-align:left;"><?php echo $BroadCastTo; ?></td>
            <td style="text-align:center;"><?php echo $BroadCastTime; ?></td>
            <td style="text-align:center;"><?php  echo $ArrOfUserName[$BroadCastBy]; ?></td>
        </tr>
        <?
    }
}
?>
    </tbody>
</table>