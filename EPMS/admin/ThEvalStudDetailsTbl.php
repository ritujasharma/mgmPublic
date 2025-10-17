<script>
function UploadTcLc(Id){
   $.ajax({
	    url: "ThEvalStudDetailsSave.php?spcl_value=SaveFinalSub&Id="+Id,
        type: "POST",
        data:  new FormData(ThEvalStudDetails),
        contentType: false,
        processData:false,
        beforeSend: function() {
			$(".body_overlay").show();
		},
		success: function(response) {
			$("#SaveMsg").html(response);
			$(".body_overlay").hide();
		}	        
    });
}
</script>
<div class="row" id="abc">
    <div class="col-md-12 col-md-offset-0 table-responsive" style="border:0px;">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>PR No.</th>
                    <th>Thesis No./Title/Abstract</th>
                    <th style="text-align: center;">Remarks</th>
                    <th style="text-align: center;">Rating</th>
                    <th style="text-align: center;">Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
            if($_SESSION['CgId'])
            {
               $sel_college=$CgId;
            }
            $TeacherId= $_SESSION['TeacherId'];
            $TId= $_SESSION['TId'];
			?><script>$(".abc").show();</script><?
            
            $chkcntbank=get_val("select count(*) as cnt  from TeacherBank where TId='$TId' and TeacherId='$TeacherId' limit 1","cnt");

            if($chkcntbank > 0)
            {
                $SqlTH="select Topic,RgNo,StuId,StuSnNo from ".TABLE_THESIS." where  EmId='$EmId' and  StuId IN(select ThesisId from ".TABLE_THESIS_DETAILS." where ThesisId=StuId and TId='$TId' and TeacherId='$TeacherId') and RgNo IN (select RgNo from ".icrregnforms."  where RgNo=RgNo and CgId='$sel_college')   and EntryStat='1' order by StuId ASC ";
                
                $ResTH=fexecute($SqlTH);
                $count=$Complete=$Pending=0;
                while($DataTH=farray_fetch($ResTH))
                {
                    extract($DataTH);
                    $Id=get_val("select Id from ".TABLE_THESIS_DETAILS." where ThesisId='$StuId' and TId='$TId' and TeacherId='$TeacherId'","Id");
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
                        <td>
                            <? echo "Manuscript:MST-".$SnName."-". $FormNo;?>
                            <br>
                            <? echo "Title:" .$Topic;?>
                        </td>
                        <td style="text-align: center;">
                            <?
                            $Assign_Stat=get_val("select Assign_Stat from ".TABLE_THESIS_DETAILS." where ThesisId='$StuId' and TId='$TId' and TeacherId='$TeacherId' limit 1","Assign_Stat");
                            $FinalApprove=get_val("select FinalApprove from ".TABLE_THESIS_DETAILS." where ThesisId='$StuId' TId='$TId' and TeacherId='$TeacherId' limit 1","FinalApprove");
                            if($Assign_Stat=='Y' or $Assign_Stat=='R')
                            {?>
                                <a   href="THAddComments.php?A=<?echo base64_encode($StuId);?>" >Add Remarks</a>
                            <?}
                            else
                            {
                                if($Assign_Stat=='N')
                                {$disabled="disabled";}else{$disabled="";}
                                $SqlStatus="select code,name  from ".TABLE_NAMESPACE." where type='eval_status' ";
                                sel_property("chk_approve_".$StuId,$SqlStatus,"code","name",$Assign_Stat,'0','0',"combo","form-control input-sm",$disabled);
                            }
                            ?>
                        </td> 
                        <td style="text-align: center;">
                            <?
                            if ($Assign_Stat=="Yes" || $Assign_Stat=="N")
                            {?> 
                                Add Rating
                            <?}
                            elseif ($chk!=1 )
                            {?>
                                <a href="THAddRatings.php?A=<?echo base64_encode($StuId);?>" >Add Rating</a>
                            <?}
                            ?>
                        </td>
                        <td class="text-center" >
                        <? 
                        
                        if ($Assign_Stat=="Yes" || $Assign_Stat=="Y" || $Assign_Stat=="N")
                            {
                                $disabled="disabled";
                                ?><input style="width:100%;background-color:grey !important;color:white !important" type="button" name="BtnSave" id="BtnSave" value="Final Submit" class="btn  btn-sm" <?echo $disabled?> onclick='return UploadTcLc("<?echo $Id;?>");'  /> <?
                            }
                            elseif($Assign_Stat=="R" and $FinalApprove=='0')
                            {
                                $disabled="";
                                ?><input style="width:100%;background-color:grey !important;color:white !important" type="button" name="BtnSave" id="BtnSave" value="Final Submit" class="btn  btn-sm" <?echo $disabled?> onclick='return UploadTcLc("<?echo $Id;?>");'  /><?
                            }
                            elseif($FinalApprove=='1')
                            {
                                ?><font style="color: green;"><? echo "Final Submitted";?></font>  <?
                            }
                            ?>
                        </td>
                        <input type="hidden" name="StuId[]" value="<?echo $StuId;?>" >    
                    </tr>
                <?
                }
                if($count==0)
                    {?>
                        <tr>
                            <td style="text-align:center;color:red; vertical-align:middle;" colspan="11">No Records Found...!</td>
                    </tr>
                    <?}
            }
            else
            {
               ?>
                    <tr>
                        <td style="text-align:center;color:red; vertical-align:middle;" colspan="11">Please Fill Bank Details...!</td>
                </tr>
                <?
            }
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