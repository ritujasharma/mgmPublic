<div class="col-md-12 col-md-offset abc" style="margin-top:10px">
	<div class="wrap">
		<div class="inner_table">
        <table id="myTable" class="table table-hover abc">
            <?
            if(empty($sel_course)){ $sel_course='0';}
            $SqlCtCourseFees="SELECT CatId,Fees,FeeType FROM `CtCourseFees` where SnNo='$sel_session' and SnSrNo='$GetSnSrNo' and LevelId='$sel_level' and FcId='$sel_faculty' and QuotaId='$sel_quota' and ClgTypId='$sel_cgtype' and StudTypId='$sel_stutype' and Currency='$sel_crncy' and CfCoId='$sel_course' and EntryStat='1' limit 1";
            $ResCtCourseFees =fexecute($SqlCtCourseFees); unset($ArrCatId);unset($ArrFees);unset($ArrFeeType);
            while($DataCtCourseFees=farray_fetch($ResCtCourseFees))
            {
                extract($DataCtCourseFees);
                $ArrCatId=array_filter(explode("|",$CatId));
                $ArrFees=array_filter(explode("|",$Fees),'strlen');
                $ArrFeeType=array_filter(explode("|",$FeeType));
            }


            $SqlCtCatMaster="SELECT CatId,CatName FROM `CtCatMaster` where IsStuCate='1' and IsActive='1' and CatType='1'";
            $ResCtCatMaster =fexecute($SqlCtCatMaster);
            $m_cnt=1;?>
            <thead>
                <tr>
                    <th >Sr.No</th>
                    <th >Student Category</th>
                    <th >Registration Fees</th>
                    <th >Eligibility Fees</th>
                </tr>
            </thead>
            <tbody><?
                while($DataCtCatMaster=farray_fetch($ResCtCatMaster))
                {
                    extract($DataCtCatMaster);
                    $ArrIndexOfCat= array_keys($ArrCatId, $CatId);
                    $RegFees='0';
                    $ElgFees='0';
                    foreach ($ArrIndexOfCat as $key => $KeyIndexOfCat) 
                    {
                        
                        $FeeTyp=$ArrFeeType[$KeyIndexOfCat];
                        if($FeeTyp=='1')
                        {
                            $RegFees=$ArrFees[$KeyIndexOfCat];
                        }
                        elseif($FeeTyp=='2')
                        {
                            $ElgFees=$ArrFees[$KeyIndexOfCat];
                        }
                    } ?>
                    <tr>
                        <td ><? echo $m_cnt++?> </td>
                        <td ><? echo $CatName?> </td>
                        <td>
                            <input type="text" class="form-control input-sm" placeholder="Registration Fees" name="RegFees[]" id="RegFees" value="<? echo $RegFees;?>" onkeypress="return isNumber(event)">
                        </td>
                        <td>
                            <input type="text" class="form-control input-sm" placeholder="Eligibility Fees" name="ElgFees[]" value="<? echo $ElgFees;?>" onkeypress="return isNumber(event)">
                        </td>
                        <input type="hidden" name="ArrCatId[]" value="<? echo $CatId;?>">
                        <input type="hidden" name="ArrRegFeeTyp[]" value="1">
                        <input type="hidden" name="ArrElgFeeTyp[]" value="2">
                    </tr><?
                }?>
            </tbody>
            </table>
        </div>
    </div>
</div>