<style type="text/css">
table tr tr {
background-color:#d8d6d4;
}
table tr th {
font-size:12px;
padding:3px !important;
padding-left:05px !important;
}
table tbody td {
font-size:12px;
padding:2px !important;
padding-left:05px !important;
vertical-align: middle!important;
}
.th-subhead{
    background: #21315e !important;
    color: #fff;
    height: 10px;
}
.th-subhead:hover{
   background: #21315e !important;
}
.btn-pay{padding: 2px 4px!important;font-size: 12px;}
</style>
<!----------Student Offline Payment Details Table------------>
<div class="col-md-12">
    <table id="abc" class="table table-hover" border="1" style="width:100%!important;">
    <thead>
        <tr>
            <th style="text-align:center;vertical-align: middle;width:5px;" colspan="8">Unpaid Fees Student List</th>
        </tr>
        <tr>
            <th style="text-align:center;vertical-align: middle;width:5px;">SrNo</th>
            <!-- <th style="text-align:center;vertical-align: middle;width:5px;">FeesChildId</th> -->
            <th style="text-align:left;vertical-align: middle;">Form No</th>
            <th style="text-align:left;vertical-align: middle;">Student Name</th>
            <th style="text-align:center;vertical-align: middle;" colspan="2">Total Fees Amount</th>
            <th style="text-align:center;vertical-align: middle;" colspan="2">Due Fees Amount</th>
            <th style="text-align:center;vertical-align: middle;">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if ($FeeFormType=="1") /// Admission Form Fees
        {
            if($sel_college!='')
            {
                $ColgCondi = " and StuAdmFeesCgId='$sel_college'";
            }
            if($sel_course!='')
            {
                $EmIdCondi = " and StuAdmFeesEmId IN(SELECT EmId FROM `Exams` WHERE `CfCoId` = '$sel_course' and EntryStat='1' )";
            }
            if ($AppNumberSearch!='') 
            {
                $SearchCondi = " and StuAdmFeesAppNo='$AppNumberSearch'";
            }
            $FeeParentSql = "SELECT * from StuAdmFeesParent where StuAdmFeesSnNo='$sel_session' and  StuAdmFeesDue>'0' and  StuAdmFeesStat='1' and EntryStat='E' $ColgCondi $EmIdCondi $SearchCondi";
            $ResFeeParent = fexecute($FeeParentSql);
            while($GetFeeParent=farray_fetch($ResFeeParent))
            {
                $FeeParentId = $GetFeeParent['StuAdmFeesId'];
                $StuAdmFeesAppNo = $GetFeeParent['StuAdmFeesAppNo'];
                $StuAdmFeesCurr = $GetFeeParent['StuAdmFeesCurr'];
                $AdmCurrency = CurrencyType($StuAdmFeesCurr);
                $StuAdmFeesTot = $GetFeeParent['StuAdmFeesTot'];
                $ExpodeTotalFees = array_filter(explode('|', $StuAdmFeesTot));
                $TotalFees='';
                foreach ($ExpodeTotalFees as $key => $Fees) 
                {
                    $TotalFees+= $Fees;
                }
                $DueFees = $GetFeeParent['StuAdmFeesDue'];
                /*$ExpodeDueFees = array_filter(explode('|', $StuAdmFeesDue));
                $DueFees='';
                foreach ($ExpodeDueFees as $key => $Fees) 
                {
                    $DueFees+= $Fees;
                }*/

               /* $FeeChildSql ="SELECT * FROM `StuAdmFeesChild` where StuAdmFeesId='$FeeParentId' and StuAdmFeesHeadUnPaid>'0' and StuAdmFeesHeadPayType='2'  and StuAdmFeesHeadStat='1'   and EntryStat='E'";
                $ResFeeChild = fexecute($FeeChildSql);

                while($GetFeeChild=farray_fetch($ResFeeChild))
                {
                    extract($GetFeeChild);*/
                    $StudName = get_val("SELECT concat(StuFirstNameEng,' ',StuMidNameEng,' ',StuLastNameEng) as FullName from  TabStuPersonal where StuAppNo='$StuAdmFeesAppNo' limit 1","FullName");
            ?>
                <tr>
                    <td><?echo ++$Count1;?></td>
                    <!-- <td><?echo $FeeParentId;?></td> -->
                    <td><?echo $StuAdmFeesAppNo;?></td>
                    <td><?echo $StudName;?></td>
                    <td align="right" style="border-right: 0px!important;width:100px;">
                        <?php echo $AdmCurrency;?>
                    </td>
                    <td align="left" style="border-left: 0px!important;">
                        <?echo $TotalFees;?>
                    </td>
                    <td align="right" style="border-right: 0px!important;width:100px;">
                        <?php echo $AdmCurrency;?>
                    </td>
                    <td align="left" style="border-left: 0px!important;">
                        <?echo $DueFees;?>
                    </td>
                    <td align="center">
                        <a href="AdmFeesOfflinePaymentDetails.php?A=<?php echo base64_encode($StuAdmFeesAppNo);?>&B=<?php echo base64_encode($sel_faculty); ?>&C=<?php echo base64_encode($sel_course);?>&D=<?php echo base64_encode($FeeParentId)?>&E=<?php echo base64_encode($ExmId)?>&F=<?echo base64_encode($HiddFeeFormType)?>" ><i class="fa fa-plus"></i> Add Payment Details</a>
                    </td>
                </tr>
        <?     /* }*/
            }
        }
       
            if ($Count1==0) 
            {
        ?>
            <tr>
                <td style="text-align:center;color:red" colspan="8">No Records Found...!</td>
            </tr>
        <?
            }
        ?>
    </tbody>
    </table>
</div>
