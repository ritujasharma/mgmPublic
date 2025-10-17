<style>
    table thead tr {
        background-color:#d8d6d4;
    }
    table thead th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }
    .body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
    .body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>

<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th width="4%" style="text-align:center">Sr No.</th>
            <th width="10%" style="text-align:center">User Type</th>
            <th width="10%" style="text-align:center">Title</th>
            <th width="10%" style="text-align:center">Description</th>
            <th width="10%" style="text-align:center">Duration Date</th>
            <th width="10%" style="text-align:center">Order By</th>
            <th width="10%" style="text-align:center">Action</th>
        </tr>
    </thead>
    <tbody>
        <?
        $count=0;
        if ($UserType == '') {
            $SqlFetch="select * from HomeNotificationMaster where NotificationStatus='1'";
        }else{
            $SqlFetch="select * from HomeNotificationMaster where UserType='$UserType' and NotificationStatus='1'";
        }
        
        $ResFetch=fexecute($SqlFetch);
        while($GetFetch=farray_fetch($ResFetch))
        {
            extract($GetFetch);
            $GetUserType=get_val("select CdDesc from codes WHERE `CdType`='UserType' and CdId='$UserType' limit 1","CdDesc");
            ?>
            <tr>
                <td style="text-align:center"><?echo ++$count;?></td>
                <td style="text-align:center"><?echo $GetUserType;?></td> 
                <td style="text-align:center"><?echo $Title;?></td>
                <td style="text-align:center"><?echo $Body;?></td>
                <td style="text-align:center"><?echo $FromDate ." - ". $ToDate;?></td>
                <td style="text-align:center"><?echo $OrderBy;?></td>
                <td style="text-align:center">
                    <a href="#" onclick='return ajax_combo3("HomeNotificationMasterSave.php","#HomeNotificationMaster","#ShowList","",".body_overlay","edit","<? echo $Id; ?>")'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
                    <b>|</b>
                    <a href="#" onclick='return ajax_combo3("HomeNotificationMasterSave.php","#HomeNotificationMaster","#ShowList","",".body_overlay","delete","<? echo $Id; ?>")'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
                </td>
            </tr>
      <?
  }
  ?>
</tbody>
</table>
