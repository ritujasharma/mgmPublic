<?
    date_default_timezone_set('Asia/Kolkata');
    $TimeStamp=date('Y-m-d');
    $SnSrNo=GetSnSrNo($sel_session);
    $ExmSrNo=GetExmSrNo($ExmId);
   
    if(COLLEGE_CAPTION!='' and COLLEGE_CAPTION!='COLLEGE_CAPTION')
    {
        $label=COLLEGE_CAPTION;
    }
    else
    {
        $label="College";
    }
?>
<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th style="text-align:center">Sr No.</th>
            <th><?php echo $label; ?> Code</th>
            <th><?php echo $label; ?> Name</th>
            <th style="text-align:center">Action</th>
        </tr>
    </thead>
    <tbody>
        <?
			$condition="";
			if($sel_district!="")
			{
				$CondTown="";
                if($sel_town!="")
                {
                    $CondTown=" and CfTnId='$sel_town'";
                }
				
				$CondAffStat="";
				if($sel_affi_stat!="")
                {
                    $CondAffStat=" and CfCgAffStat='$sel_affi_stat'";
                }
                $CondAfftype="";
                if($sel_affi_stat!="")
                {
                    $CondAfftype=" and CfCgAffTo='$sel_affi_type'";
                }
				
				$condition=" and CfDsId='$sel_district'". $CondTown ."". $CondAffStat ."";
			}
			
			if($sel_faculty!="" and $sel_district!="")
			{
				$CondCourse="";
                if($sel_session!="" and $sel_course!="")
                {
                    $SqlCoColleges="select CfCgId from cocolleges where SnNo='$sel_session' and CfCoId='$sel_course'";
                    $ResCoColleges=fexecute($SqlCoColleges);
                    while($DataCoColleges=farray_fetch($ResCoColleges))
                    {
                        extract($DataCoColleges);
                        $ArrCgId[]=$CfCgId;
                    }
                    $CondCourse=" and CgId In ( '" . implode($ArrCgId, "', '") . "' )";
                }
				
				$CondAffStat="";
				if($sel_affi_stat!="")
                {
                    $CondAffStat=" and CfCgAffStat='$sel_affi_stat'";
                }
				$CondAfftype="";
                if($sel_affi_stat!="")
                {
                    $CondAfftype=" and CfCgAffTo='$sel_affi_type'";
                }

				$condition=$condition." and CfFcId='$sel_faculty'". $CondCourse ."". $CondAffStat ."".$CondAfftype;
			}
			
			if($sel_faculty!="" and $sel_district=="")
			{
				$CondCourse="";
                if($sel_session!="" and $sel_course!="")
                {
                    $SqlCoColleges="select CfCgId from cocolleges where SnNo='$sel_session' and CfCoId='$sel_course'";
                    $ResCoColleges=fexecute($SqlCoColleges);
                    while($DataCoColleges=farray_fetch($ResCoColleges))
                    {
                        extract($DataCoColleges);
                        $ArrCgId[]=$CfCgId;
                    }
                    $CondCourse=" and CgId In ( '" . implode($ArrCgId, "', '") . "' )";
                }
				
				$CondAffStat="";
				if($sel_affi_stat!="")
                {
                    $CondAffStat=" and CfCgAffStat='$sel_affi_stat'";
                }
                $CondAfftype="";
                if($sel_affi_stat!="")
                {
                    $CondAfftype=" and CfCgAffTo='$sel_affi_type'";
                }
				
				$condition=" and CfFcId='$sel_faculty'". $CondCourse ."". $CondAffStat ."".$CondAfftype;
			}
			
			if($sel_faculty=="" and $sel_district=="" and $sel_affi_stat!="")
			{
				$condition=" and CfCgAffStat='$sel_affi_stat'";
			}
            if($sel_faculty=="" and $sel_district=="" and $sel_affi_type!="")
            {
               $condition=" and CfCgAffTo='$sel_affi_type'";
            } 
            $sql="select * from Colleges where CfCgActiveStat!='0' and EntryStat='1' $condition order by CgCode";
            $res=fexecute($sql);
            $count=0;
            while($data=farray_fetch($res))
            {
                extract($data);
                $GetClgUserName = "SELECT UsrName, EncPass FROM `CtUserInfo` WHERE `UsrRole` IN ('R1') AND CgId = '$CgId' LIMIT 1";
                $ResClgUserName=fexecute($GetClgUserName);
                $IsFoundClgUserName=fnum_rows($ResClgUserName);
                if($IsFoundClgUserName == 0)
                {
                    $GetClgUserName = "SELECT uname AS UsrName, upass AS EncPass FROM `CtLogin` WHERE `role_id`IN ('R1') AND CgCode = '$CgCode' LIMIT 1";
                    $ResClgUserName=fexecute($GetClgUserName);
                }

                $DataClgUserName=farray_fetch($ResClgUserName);
                extract($DataClgUserName);
                $ClgPass = base64_decode($EncPass);
                ?>
                <tr>
                    <td style="text-align:center"><?echo ++$count;?></td>
                    <td><?echo $CgCode;?></td>
                    <td>
                        <?php 
                        if ($_GET['show'] == 1) 
                        {
                            echo "<b>".$UsrName.' -- '.$ClgPass."</b>&nbsp;&nbsp;&nbsp;";
                        } 
                        ?>
                        <?php echo $CgName; ?>

                    </td>
                    <td style="text-align:center">
                        <a href="CollegeMaster.php?Mode=Edit&CgId=<?echo $CgId;?>"><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
					<?	
						echo " <b>|</b> ";
                        if ($CfCgAffStat=='NV') 
						{
					?>
                           <a class="open-AddBookDialog" href="#" data-toggle="modal" data-prod-id="<? echo $CgName;?>" data-target="#myModal" data-id="<? echo $CgId;?>"><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
					<?
                        }
						else
						{
					?> 
							<a href="#" onclick="return DelCollege(<? echo $CgId; ?>)"><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
					<? }?>
                    </td>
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