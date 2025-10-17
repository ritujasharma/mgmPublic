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

            //echo "select * from ".TABLE_THESIS." where  EmId='$EmId' "
			//$SqlICR="select * from icrregnforms where  CgId='$CgId' and EmId='$EmId' and RgNo IN (select RgNo from ".TABLE_THESIS." where RgNo=RgNo and ='1' and EntryStat='1') order by Mobile desc";
			$SqlTH="select * from ".TABLE_THESIS." where  EmId='$EmId' and RgNo IN (select RgNo from ".icrregnforms."  where RgNo=RgNo and CgId='$CgId')  order by StuId ASC ";
			
            $ResTH=fexecute($SqlTH);
            $count=$Complete=$Pending=0;
            while($DataTH=farray_fetch($ResTH))
            {
                extract($DataTH);
                $SnName=GetSnName($StuSnNo);
                //for stud name//
                $SqlICR="select Name,Father,FormNo from icrregnforms where RgNo='$RgNo'";
                $ResICR=fexecute($SqlICR);
                $DataICR=farray_fetch($ResICR);
                extract($DataICR);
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
              //  $Topic=get_val("select Topic from ".TABLE_THESIS." where RgNo='$RgNo'  limit 1","Topic");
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
                        <?
                        
                        //$chk=get_val("select count(*) as chkcnt from ".TABLE_GUIDE_DETAILS." where ThesisId='$StuId' and EntryStat='1'","chkcnt");
                        $chk=get_val("select count(ThesisId) as chkcnt from ".TABLE_GUIDE_DETAILS." where ThesisId='$StuId' and EntryStat='1'","chkcnt");
                        //if ($chk!=0)
                        if ($chk!=0)
                        {?> 
                            Assigned
                        <?}
                        //elseif ($chk==1 )
                        else
                        {?>
                            <a href="THAssignGuide.php?A=<?echo base64_encode($StuId);?>&mode=admin" >Assign Guide</a>
                        <?}
                        ?>
                    <td>    
                </tr>
            <?
            }
            if($count==0)
            {?>
                <tr>
                    <td style="text-align:center;color:red; vertical-align:middle;" colspan="11">No Records Found...!</td>
                   
                </tr>
            <?}
            ?>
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