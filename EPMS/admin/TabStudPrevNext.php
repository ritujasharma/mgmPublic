<?
    $Position=array_search($SpclValue,$ArrSpclVal);

    $PreviousPos=$Position-1;
    $PreviousValue=$ArrSpclVal[$PreviousPos];
    $PrevDisable="";
    if($PreviousValue==''){ $PrevDisable="disabled"; }

    $NextPos=$Position+1;
    $NextValue=$ArrSpclVal[$NextPos];
    $NextDisable="";
    if($NextValue==''){ $NextDisable="disabled"; }
?>