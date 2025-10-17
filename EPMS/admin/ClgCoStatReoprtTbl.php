<html>
    <head>
    <style type="text/css">
    table tr tr {
    background-color:#d8d6d4;
    }
    table thead tr th
    {
        text-align: center;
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
    }
    </style>
    </head>
    <body> 
    <table id="myTable" width="100%" class="table mytable table-hover table-bordered">
        <thead>
        <tr>
            <th width="4%">Sr No</th>
            <th align="center">College Code</th>
            <th style="text-align: left">College Name</th>
            <th align="center">Intake</th>
            <th align="center">Admissions confirmed</th>
            <th align="center">Total Eligibility Processed</th>
            <th align="center">Eligibility not Processed</th>
            <th align="center">Invoice Generated</th>
            <th align="center">Invoice Processed</th>
            <th align="center">Invoice not processed</th>
            
        </tr>
        </thead>
        <tbody>
            <?
           $SqlClg="select distinct(a.CgCoBrKey), a.CCgCode, a.CfCgId, a.CfBrId, a.CfIntkLvl, a.CCoCode, a.CfCoId, a.Intake from cocolleges as a inner join Courses as b where a.CfCoId=b.CfCoId and b.CfFcId='$sel_faculty' and a.CfBrId in (select CfBrId from Exams where EmId='$EmId') and b.EntryStat='1'";
           $Result=fexecute($SqlClg);
           $sr_no=1;
           while($GetResult=farray_fetch($Result))
           {
                extract($GetResult);
                $clg_name=get_val("select CgName from Colleges where CgId='$CfCgId'","CgName");
                $AdmConfirm=get_val("select count(AfId) as AfIdCnt from CtAdmsnForm where SnNo='$sel_session' and ExmId='$ExmId' and CfCoId='$sel_course' and CgId='$CfCgId' and CfBrId='$sel_branch' and EmId='$EmId' limit 1","AfIdCnt");

                $TotEligible=get_val("select count(AfId) as Eligibl from CtAdmsnForm as a inner join icrregnforms as b on a.RgNo=b.RgNo where a.SnNo='$sel_session' and a.CgId='$CfCgId' and a.RgNo!='' and b.CfApprovStat='H' and a.CfBrId='$sel_branch' and a.EmId='$EmId'  limit 1","Eligibl");

                $NotEligible=$AdmConfirm-$TotEligible;

                $AdmFeesInvChIdGen="select AdmFeesInvChAppNo from AdmFeesInvoiceChild where AdmFeesInvMId in (select AdmFeesInvMId from AdmFeesInvoiceMaster where AdmFeesInvSnNo='$sel_session' and AdmFeesInvExmId='$ExmId' and AdmFeesInvEmId='$EmId' and AdmFeesInvCgId='$CfCgId' and AdmFeesInvGenStat='1')";
                $ResAdmFeesInvChId=fexecute($AdmFeesInvChIdGen);
                unset($AllArray);
                while($GetResAdmFeesInvChId=farray_fetch($ResAdmFeesInvChId))
                {
                    extract($GetResAdmFeesInvChId);

                    $ExplodeInvChAppNo = array_filter(explode('|',$GetResAdmFeesInvChId['AdmFeesInvChAppNo']));
                    foreach($ExplodeInvChAppNo as $SingleArray)
                    {
                        $AllArray[]=$SingleArray;
                    }


                }


                $AdmFeesInvChIdProcess="select AdmFeesInvChAppNo from AdmFeesInvoiceChild where AdmFeesInvMId in (select AdmFeesInvMId from AdmFeesInvoiceMaster where AdmFeesInvSnNo='$sel_session' and AdmFeesInvExmId='$ExmId' and AdmFeesInvEmId='$EmId' and AdmFeesInvCgId='$CfCgId' and AdmFeesInvGenStat='1' and AdmFeesInvPayStat='1')";
                $ResAdmFeesInvChIdProcess=fexecute($AdmFeesInvChIdProcess);
                unset($AllArrayProcess);
                while($GetResAdmFeesInvChIdProcess=farray_fetch($ResAdmFeesInvChIdProcess))
                {
                    extract($GetResAdmFeesInvChIdProcess);

                    $ExplodeInvChAppNoPr = array_filter(explode('|',$GetResAdmFeesInvChIdProcess['AdmFeesInvChAppNo']));
                    foreach($ExplodeInvChAppNoPr as $SingleArray1)
                    {
                        $AllArrayProcess[]=$SingleArray1;
                    }


                }


                $AdmFeesInvChIdNotProcess="select AdmFeesInvChAppNo from AdmFeesInvoiceChild where AdmFeesInvMId in (select AdmFeesInvMId from AdmFeesInvoiceMaster where AdmFeesInvSnNo='$sel_session' and AdmFeesInvExmId='$ExmId' and AdmFeesInvEmId='$EmId' and AdmFeesInvCgId='$CfCgId' and AdmFeesInvGenStat='1' and AdmFeesInvPayStat='0')";
                $ResAdmFeesInvChIdNotProcess=fexecute($AdmFeesInvChIdNotProcess);
                unset($AllArrayNotProcess);
                while($GetResAdmFeesInvChIdNotProcess=farray_fetch($ResAdmFeesInvChIdNotProcess))
                {
                    extract($GetResAdmFeesInvChIdNotProcess);

                    $ExplodeInvChAppNoNotPros = array_filter(explode('|',$GetResAdmFeesInvChIdNotProcess['AdmFeesInvChAppNo']));
                    foreach($ExplodeInvChAppNoNotPros as $SingleArray2)
                    {
                        $AllArrayNotProcess[]=$SingleArray2;
                    }


                }

                $InvoceGen=count($AllArray);
                $InvoceProcess=count($AllArrayProcess);
                $InvoceNotProcess=count($AllArrayNotProcess);
               
                ?>
                <tr>
                    <td  style="padding-left:15px;"><?php echo $sr_no++; ?></td>
                    <td align="center" style="padding-left:10px;"><?php echo $CCgCode; ?></td>
                    <td style="padding-left:10px;"><?php echo $clg_name; ?></td>
                    <td align="center" style="padding-left:30px;"><?php echo $Intake; ?></td>
                    <td align="center" style="padding-left:30px;"><?php echo $AdmConfirm; ?></td>
                    <td align="center" style="padding-left:30px;"><?php echo $TotEligible; ?></td>
                    <td align="center" style="padding-left:30px;"><?php echo $NotEligible; ?></td>
                    <td align="center" style="padding-left:30px;"><?php echo $InvoceGen; ?></td>
                    <td align="center" style="padding-left:30px;"><?php echo $InvoceProcess; ?></td>
                    <td align="center" style="padding-left:30px;"><?php echo $InvoceNotProcess; ?></td>
                </tr>
                <?
           }


            ?>
        </tbody>
    </table>
    </body>
</html>