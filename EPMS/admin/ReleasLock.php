<?php

require("../shared/shared_files.php");

if($_REQUEST['spcl_value']=='Update')
{
    print_r($ArrCounterfor);
    $del_id=$_REQUEST['del_id'];
    echo $SqlUpdate="update counter set CounterLock='0' where  CSnNo!='0' and CounterLock!='0' and CId='$del_id' limit 1";
    $ResUpdate=fexecute($SqlUpdate);
    if($ResUpdate)
    {
        /* echo $GetCounter=get_val("select CounterLock from counter  CSnNo!='0' and CId='$del_id'","CounterLock");
        ?><script>$("#abc").html("<?echo $GetCounter;?>");</script><? */
        include("CounterLockTbl.php");
        new_alert('fa fa-success', 'Success', 'Lock Released Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else {
        include("CounterLockTbl.php");
        new_alert('fa fa-warning', 'WARNING', 'Unable To Released...!', 'Red', 'close','','','','');
        exit();
    }
    
    //ajax_combo3("ReleasLock.php","#myform","#CounterLock","",".body_overlay","ShowTable");
   
}
?>
