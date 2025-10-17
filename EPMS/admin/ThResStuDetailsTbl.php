<div class="row" id="abc">
    <div class="col-md-12 col-md-offset-0 table-responsive" style="border:0px;">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>PR No.</th>
                    <th>Student Name</th>
                    <th>Thesis No./Title/Abstract</th>
                    <th style="text-align: center;">Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
            if($_SESSION['CgId'])
            {
               $sel_college=$CgId;
            }
            
			?><script>$(".abc").show();</script><?
            //$mob=substr($Uname,"1");
            if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }
            $SqlTHGuideDet="select * from ".TABLE_THESIS." where   EmId='$EmId' and RgNo IN (select RgNo from ".icrregnforms."  where RgNo=RgNo and CgId='$sel_college') and  App_Stat IN('G','R','E') and  EntryStat='1' order by StuId ASC ";
			
            $ResTHGuideDet=fexecute($SqlTHGuideDet);
            $count=$Complete=$Pending=0;
            while($DataTHGuideDet=farray_fetch($ResTHGuideDet))
            {
                extract($DataTHGuideDet);
               
                //for stud name//
                $SqlICR="select Name,Father,CfSnSrNo,FormNo from icrregnforms where RgNo='$RgNo'";
                $ResICR=fexecute($SqlICR);
                $DataICR=farray_fetch($ResICR);
                extract($DataICR);
                $SnName=GetSnName($CfSnSrNo);
				$StudName=$CfLastName." ".$Name." ".$Father;
				$password=base64_decode($password);
				if(PARAM_CONFIG_MODE=='MGM')
				{
					$StudName=$Name;
					
				}
				elseif(PARAM_CONFIG_MODE=='MUHS')
				{
					$StudName=$FullName;
				}
				$time = date("H:i:s");
                if($Sex=="F"){ $Sex="Female"; }
                elseif($Sex=="M"){ $Sex="Male"; }
                if($Mobile==''){ $Pending++; $Mobile="<font color='red'>Registration Pending</font>";}
                elseif($Mobile!=''){ $Complete++; }
                //$Topic=get_val("select Topic from ".TABLE_THESIS." where RgNo='$RgNo' limit 1","Topic");
            ?>
                <tr>
                    <td><? echo ++$count; ?></td>
                    <td><? echo $RgNo; ?></td>
                    <td><? echo $StudName; ?></td>
                    <td>
                        <? echo "Manuscript:MST-".$SnName."-". $FormNo;?>
				        <br>
				        <? echo "Title:" .$Topic;?>
                    </td>
                    <td style="text-align: center;">
                        <a href="THResStudViewDoc.php?A=<?echo base64_encode($StuId);?>" >View Documents</a>
                    <td>    
                    <input type="hidden" name="ThesisId[]" value="<?echo $ThesisId;?>" >
                </tr>
            <?
            }
             		
			if($count==0)
            {?>
                <tr>
                    <td style="text-align:center;color:red; vertical-align:middle;" colspan="11">No Records Found...!</td>
                </tr>
            <?}?>
            </tbody>
        </table>
    </div>
    <div class="col-md-12">
    <table id="myTable" class="table table-hover">
        <tr>
            <th >Total No. Of Candidates: <? echo $count; ?></th>
        </tr>
    </table>
    </div>
    <br><br>
</div>