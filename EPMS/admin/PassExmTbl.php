<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th width="07%" style="text-align:center">Sr No.</th>
            <th width="30%">Passed Exam Name</th>
            <th width="30%">Passed Exam Short Name</th>
           <?if($ActionTyp=='2'){?><th width="10%" style="text-align:center"> Action</th> <? }?>
        </tr>
    </thead>
    
    <tbody id="myTableBody">
        <?
        if(!empty($sel_course))
        { 
            $condi=" and CfCoId='$sel_course'";
            $sql="SELECT * FROM CtAssignPassedExm where SnNo='$sel_session' and FacId='$sel_faculty' $condi order by PassEId desc";
            $res=fexecute($sql);
            while($row=farray_fetch($res)) {  $ArrPassEId[]=$row['PassEId']; }
        }
       
        
        $sql="select * from  CtPassExm order by PassEId desc"; 
           
            
        $res=fexecute($sql);
        $count=0;
        while($data=farray_fetch($res))
        {
            extract($data); ?>
            <tr>
                <td style="text-align:center"><?echo ++$count;?></td>
                <td><?echo $PassExm;?></td>
                <td><?echo $PassShName;?></td>
                <?if($ActionTyp=='2'){?>
                <td style="text-align:center"> 
                    <input type="checkbox" name="Chkarr[]" id="<?echo "111".$PassEId;?>" value="<? echo $PassEId;?>" <? if(in_array($PassEId, $ArrPassEId)){ echo "checked";}?> onclick="return checkthis(<?echo '111'.$PassEId;?>, <?echo $PassEId;?>, <?echo $ChkDocAssigned;?>);">  
                        <input type="hidden" name="PassEId" value="<? echo $PassEId;?>"> 
                </td><? }?>
            </tr><?
        }
            if($count==0)
            {?>
                <tr>
                    <td style="text-align:center;color:red" colspan="5">No Records Found...!</td>
                </tr> <?
            }?>
    </tbody>
</table>