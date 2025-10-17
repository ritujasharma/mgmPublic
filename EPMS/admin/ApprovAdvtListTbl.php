<?
    date_default_timezone_set('Asia/Kolkata');
    $Today=date('Y-m-d');
?>
<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th style="text-align:center">Sr No.</th>
            <th>College Name</th>
            <th>College Type</th>
            <th style="text-align:center">Interview Date</th>
            <th>Status</th>
            <th style="text-align:right"></th>
            <th style="text-align:center">Action</th>
        </tr>
    </thead>
    <tbody>
        <?
            $condition="";
            if($sel_session!=""){$condition=$condition." and SnNo='$sel_session'";}
            if($IntrvDt!=""){$condition=$condition." and IntrvDt='$IntrvDt'";}
            $sql="select * from ". TABLE_ADVERTISE ." where CgId='$CgId' $condition";
            $res=fexecute($sql);
            $count=0;
            while($data=farray_fetch($res))
            {
                extract($data);
                $CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
                $CoType=get_val("select CoType from CtCoType where CTypeId='$CgTypId' limit 1","CoType");
                $Status="Approved";
                $RqstValue="Request Sent For VC Nominee";
                $RqstClass="btn-success";
                $RqstOnclick="";
                if($ReqstStat=="N")
                {
                    $RqstValue="Request For VC Nominee";
                    $RqstClass="btn-primary";
                    $RqstOnclick='ajax_combo3("ApprovAdvtListSave.php","#AdvertiseList","#SaveMsg","",".body_overlay","NomineeRequest","'.$AdvtId.'")';
                }
                $Request="<input name='RequestBtn".$AdvtId."' id='RequestBtn".$AdvtId."' type='button' class='btn ".$RqstClass." btn-xs' value='".$RqstValue."' onclick='".$RqstOnclick."' />";
                if($AprovStat!="Y"){$Status="Pending";$Request="";}
                $HrefView="#";
                $HrefAddC="#";
                $Style="cursor: not-allowed";
                if($AprovStat=="Y")
                {
                    $Style="cursor: pointer";
                    $HrefView="ApprovAdvt.php?sel_session=".$SnNo."&AdvtId=".$AdvtId."";
                    $HrefAddC="EnrollIntrviwComit.php?AdvtId=".$AdvtId."";
                }

                $ChkChld=get_val("select RecId from ". TABLE_RECRUIT ." where AdvtId='$AdvtId' limit 1","RecId");
                if($ChkChld=="" and $AprovStat!="Y")
                {
                    
                }
                ?>
                <tr>
                    <td style="text-align:center"><?echo ++$count;?></td>
                    <td><?echo $CgName;?></td>
                    <td><?echo $CoType;?></td>
                    <td style="text-align:center">
                        <input name="Date<?echo $AdvtId;?>" id="Date<?echo $AdvtId;?>" style="width:80%; height:30px;" type="date" class="form-control input-sm" value="<?echo $IntrvDt;?>" <?echo $Readonly;?> min="<?echo $Today;?>" />
                    </td> <? //if($IntrvDt!=""){ echo date('d-m-Y', strtotime($IntrvDt)); } ?>
                    <td><?echo $Status;?></td>
                    <td style="text-align:right"><?echo $Request;?></td>


                    <td style="text-align:center">
                        <a style="<?echo $Style;?>" href="<?echo $HrefView;?>" title="View Advertise"><i class="fa fa-eye" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
                        <? echo " <b>|</b> ";?>
                        <a style="<?echo $Style;?>" href="<?echo $HrefAddC;?>" title="Add Selection Committee"><i class="fa fa-plus" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
                    </td>
                </tr>
                <input type="hidden" name="ArrAdvtId[]" id="ArrAdvtId[]" value="<?echo $AdvtId;?>" />
        <?
            }
            if($count==0)
            {
        ?>
                <tr>
                    <td style="text-align:center;color:red" colspan="6">No Records Found...!</td>
                </tr>
        <?
            }
        ?>
    </tbody>
</table>