<div class="row" id="abc">
    <div class="col-md-12 col-md-offset-0 table-responsive" style="border:0px;">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Guide Name</th>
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

            $SqlTHGuide="select * from ".TABLE_GUIDE_DETAILS." where  EmId='$EmId' and  EntryStat='1' order by ThesisId ASC ";
			
            $ResTHGuide=fexecute($SqlTHGuide);
            $count=$Complete=$Pending=0;
            while($DataTHGuide=farray_fetch($ResTHGuide))
            {
                extract($DataTHGuide);
                $FormNo=get_val("select FormNo from icrregnforms  where RgNo='$RgNo'","FormNo");
                $FullName=get_val("select FullName from ".TABLE_TPROFILE." where TeacherId='$TeacherId'","FullName");
                $Topic=get_val("select Topic from ".TABLE_THESIS." where RgNo='$RgNo' and StuId='$ThesisId' limit 1","Topic");
                $StuSnNo=get_val("select StuSnNo from ".TABLE_THESIS." where RgNo='$RgNo' and StuId='$ThesisId' limit 1","StuSnNo");
                $SnName=GetSnName($StuSnNo);
            ?>
                <tr>
                    <td><? echo ++$count; ?></td>
                    <td><? echo $FullName; ?></td>
                    <td>
                        <? echo "Manuscript:MST-".$SnName."-". $FormNo;?>
				        <br>
				        <? echo "Title:" .$Topic;?>
                    </td>
                    <td style="text-align: center;">
                        <?
                        if ($App_Stat!="N" )
                        {?> 
                            Assigned
                        <?}
                        else
                        {?>
                            <a href="THChangeAssGuide.php?A=<?echo base64_encode($ThesisId);?>" >Assign Guide</a>
                        <?}
                        ?>
                    <td>    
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