<?php
    // Fetch Data For Personal Details Tab...
   // $EfId=base64_decode($_REQUEST['A']);
   
    $ArrStuPersonalFields=['Topic', 'TypOfDissertation'];
    $SqlTabStuPersonal="SELECT `" . implode($ArrStuPersonalFields, "`, `") . "`  FROM " . TABLE_THESIS . "  WHERE `AfId`='$AfId' and EntryStat='1' LIMIT 1";
    $ResSqlTabStuPersonal=fexecute($SqlTabStuPersonal);
    $StuPersonalNumRows=mysqli_num_rows($ResSqlTabStuPersonal);
    $RowSqlTabStuPersonal=farray_fetch($ResSqlTabStuPersonal);
    
    extract($RowSqlTabStuPersonal);
     ?>
    <script>
    setTimeout(function(){
        $("#Topic").val("<? echo $Topic; ?>");
        $("#sel_dissertation").val("<? echo $TypOfDissertation; ?>");
    }, 0);
    </script>
    <?
