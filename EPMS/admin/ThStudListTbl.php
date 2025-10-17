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
            
            //students list for assign evaluator//
           //echo $SqlTH="select * from ".TABLE_THESIS." where  EmId='$EmId'  and RgNo IN (select RgNo from ".icrregnforms."  where RgNo=RgNo and CgId='$sel_college') and App_Stat='R' or App_Stat='E'  order by StuId ASC ";
           $SqlTH="select * from ".TABLE_THESIS." where  EmId='$EmId'  and RgNo IN (select RgNo from ".icrregnforms."  where RgNo=RgNo and CgId='$sel_college') and App_Stat IN ('R','E') order by StuId ASC ";
			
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
                $Topic=get_val("select Topic from ".TABLE_THESIS." where RgNo='$RgNo' limit 1","Topic");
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
                        $chk=get_val("select count(ThesisId) as chkcnt from ".TABLE_GUIDE_DETAILS." where ThesisId='$StuId' and App_Stat='Y'","chkcnt");
                        if ($chk==0)
                        {?> 
                            Assign Evaluator
                        <?}
                        elseif ($chk!=0)
                        {?>
                            <a href="THAssignEval.php?A=<?echo base64_encode($StuId);?>&mode=admin" >Assign Evaluator</a>
                        <?}
                        ?>
                    <td>    
                </tr>
             <?
            }
                if($count==0){
                ?><tr>
                <td colspan="9" align="center"><p style="font-size:12px;color:red;">No Record Found..!</p></td><?}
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