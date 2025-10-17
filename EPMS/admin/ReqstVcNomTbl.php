<?
    $WrkFlwId="1";
    $RoleId=$_SESSION['UsrRoleId'];
    $SqlCtWrkFlwProcess1="select WrkFlwRole from CtWrkFlwProcess where WrkFlwStatus='E'";
    $ResCtWrkFlwProcess1=fexecute($SqlCtWrkFlwProcess1);
    while($data=farray_fetch($ResCtWrkFlwProcess1))
    {
        extract($data);
        $ArrWrkFlwRole[]=$WrkFlwRole;
    }
?>
<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th style="text-align:center;">Sr. No.</th>
            <th>College Name</th>
            <th>College Type</th>
            <th style="text-align:center;">Interview Date</th>
            <th style="text-align:center;">Request Status</th>
            <th style="text-align:center;">Action</th>
        </tr>
    </thead>
    <tbody>
    <?
        //if($sel_college!=''){ $condition=" and CgId='$sel_college'";}
        $SqlAdvtList="select * from CtAdvtMaster where SnNo='$sel_session' and AprovStat='Y' and ReqstStat='Y' and CgId='$sel_college'";
        $ResAdvtList=fexecute($SqlAdvtList);
        while($DataAdvtList=farray_fetch($ResAdvtList))
        {
            extract($DataAdvtList);
            $CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
            $CgTypes=get_val("select CoType from CtCoType where CTypeId='$CgTypId' limit 1","CoType");
            $HrefView="ReqstVcNomList.php?a=".base64_encode($SnNo)."&b=".base64_encode($AdvtId)."&c=".base64_encode($sel_college)."";
            
            $Status=CheckStatus($WrkFlwId,$RoleId,$VcNomStat);
            $StatusN="Pending";
            if($Status=="1"){
                $StatusN="Approved";
            }
    ?>
        <tr>
            <td style="text-align:center;"><? echo ++$count; ?></td>
            <td><? echo $CgName;?></td>
            <td><? echo $CgTypes;?></td>
            <td style="text-align:center;"><? echo date('d-m-Y', strtotime($IntrvDt));?></td>
            <td style="text-align:center;"><?echo $StatusN;?></td>
            <td style="text-align:center;">
                <a href="<?echo $HrefView;?>" title="View Advertise"><i class="fa fa-eye" aria-hidden="true" style="color:black;font-size:18px;"></i></a>

            <?
                if(in_array($RoleId,$ArrWrkFlwRole)){
            ?>
                    <b> | </b>
                    <a href="<?echo $HrefViewAdd;?>" title="Add VC Nominee">Add VC Nominee</a>
            <?        
                }
            ?>
            </td>
        </tr>
    <?
        }
        if($count==0)
        {
    ?>
        <tr>
            <td style="text-align:center;color:red;" colspan="6">No Records Found...!</td>
        </tr>
    <?
        }
    ?>
    </tbody>
</table>
<?
function CheckStatus($WrkFlwId,$RoleId,$VcNomStat)
{
    $WrkOrdPid=get_val("select WrkFlwOrder from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwPId='$VcNomStat' limit 1","WrkFlwOrder");
    $WrkOrdRole=get_val("select WrkFlwOrder from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwRole='$RoleId' limit 1","WrkFlwOrder");

    $Status="0";
    if($WrkOrdPid>$WrkOrdRole)
    {
        $Status="1";
    }
    return $Status;
}
?>