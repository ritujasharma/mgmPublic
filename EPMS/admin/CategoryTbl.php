<style>
table thead tr {
    background-color:#d8d6d4;
}
table thead th {
    font-size:12px;
    padding:3px !important;
    padding-left:05px !important;
}
table tbody td {
    font-size:12px;
    padding:2px !important;
    padding-left:05px !important;
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th width="10%" style="text-align:center">No.</th>
                    <th width="10%">Category Code</th>
                    <th width="20%">Category Name</th>
                    <?if($ActionTyp=='1')/////cate master
                    {
                        $SqlCate="SELECT * FROM `CtCatMaster` where CatType='$ActionTyp' ";
                        $colspan="6";
                    }else
                    { 
                        if(!empty($CdId)){ $condi=" and PCatId='$CdId'";}$colspan="8";
                        $SqlCate="SELECT * FROM `CtCatMaster` where CatType='$ActionTyp' $condi ";?>
                        <th width="10%">Sub-Category Code</th>
                        <th width="20%">Sub-Category Name</th><?
                    }?>
                    <th width="10%" style="text-align:center">Category Order No</th>
                    <th width="10%" style="text-align:center">Status</th>
                    <th width="10%" style="text-align:center">Action</th>

                </tr>
            </thead>
            <tbody>
            <?
                //$SqlSubCate="select * from CtCatMaster where CdId='$CdId'"; 
                //$SqlSubCate;
                $ResCate=fexecute($SqlCate);
                $count=0;
                while($DataCate=farray_fetch($ResCate))
                {
                   extract($DataCate);
            ?>
                    <tr>
                        <td style="text-align:center"><?echo ++$count;?></td>
                        <?if($ActionTyp=='2')
                        { 
                          
                            $PCatCode=get_val("SELECT CatCode FROM `CtCatMaster`  where CatType='1' and CatId='$PCatId' limit 1","CatCode");?>
                            <td><?echo $PCatCode;?></td>
                            <td><?echo $PCatCode;?></td><?
                        }?> 
                        <td><?echo $CatCode;?></td>
                        <td><?echo $CatName;?></td>
                        <td style="text-align:center"><?echo $CatSeq;?></td>
                        <td style="text-align:center"><?echo $IsActiveStatus=get_val("select CdDesc from " . TABLE_CODES . " WHERE CdType='AIAS' and CdId='$IsActive' limit 1","CdDesc");?></td>
                        
                        <td style="text-align:center">
                           
                            <a href="#" onclick='return ajax_combo3("CategorySave.php","#Category","#CateList","",".body_overlay","Editsubcate","<? echo $CatId; ?>");'><i class="fa fa-pencil" aria-hidden="true" style="color:black;font-size:15px;"></i></a>
                        </td> 
                    </tr>
            <?
                }
                if($count==0)
                {
            ?>
                    <tr>
                        <td style="text-align:center;color:red" colspan="<? echo $colspan;?>">No Records Found...!</td>
                    </tr>
            <?
                }
            ?>
            </tbody>
        </table>
<!--     </div>
</div> -->