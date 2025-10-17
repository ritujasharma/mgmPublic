<?
    date_default_timezone_set('Asia/Kolkata');
    $TimeStamp=date('Y-m-d');
    $SnSrNo=GetSnSrNo($sel_session);
    $ExmSrNo=GetExmSrNo($ExmId);
?>
<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th style="text-align:center">Sr No.</th>
            <th>College Code</th>
            <th>College Name</th>
            <!--<th style="text-align:center">Action</th>-->
        </tr>
    </thead>
    <tbody>
        <?
            $sql="select * from Colleges where CfCgActiveStat!='0' and CfFcId='$sel_faculty' order by CgCode";
            $res=fexecute($sql);
            $count=0;
            while($data=farray_fetch($res))
            {
                extract($data);
        ?>
                <tr>
                    <td style="text-align:center"><?echo ++$count;?></td>
                    <td><?echo $CgCode;?></td>
                    <td><?echo $CgName;?></td>
                    <!--<td style="text-align:center">
                        <a href="CollegeMaster.php?Mode=Edit&CgId=<?echo $CgId;?>"><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
					   <?	echo " <b>|</b> ";  ?> 
						<a href="#" onclick="return DelCollege(<? echo $CgId; ?>)"><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
                    </td>-->
                </tr>
        <?
            }
            if($count==0)
            {
        ?>
                <tr>
                    <td style="text-align:center;color:red" colspan="4">No Records Found...!</td>
                </tr>
        <?
            }
        ?>
    </tbody>
</table>