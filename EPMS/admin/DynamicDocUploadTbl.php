<?
   // $SqlDoc="select ";
   extract($_POST);
?>
<div class="table-responsive">
    <table id="dynamic" class="table document_table">
        <thead>
            <tr>
                <!-- <th>Document File</th>
                <th>Document Name</th>
                <th>Action</th> -->
                <th style="text-align:center">Sr No.</th>
                <th>Document Name</th>
                <th >Documents File</th>
            </tr>
        </thead>
        <?
            
            if($TcLc_Type=="41" || $TcLc_Type=="42"){$condi="and DocId IN ('81','82')";}
            elseif($TcLc_Type=="43" )
            {  
                if (in_array("4", $ExCfCgStat))  //4 means affiliated college
                {
                    $condi="";
                }
                elseif (in_array("1", $ExCfCgStat)) // 1 means university college
                {
                    $condi="and DocId IN ('81','82','84')";
                }
            }
            $SqlDocument="select * from ".TABLE_DOCUMENT." where DocTypCode='TC' $condi and EntryStat='1'";
		    $ResSqlDocument=fexecute($SqlDocument);
            while($DataDocMaster =farray_fetch($ResSqlDocument))
            {
                extract($DataDocMaster);
            ?>
            <tr>
                <td style="text-align:center">
                <? echo ++$Count; ?>
                </td>
                <td>
                    <?if($DocId=="81"){$max_size=" * (Max Size 1MB)";}elseif($DocId!="81"){$max_size="* (Max Size 200KB)";}?>
                    <?echo $DocName;?> <span style="color:red;"><?php echo $max_size;?></span>
                </td>
                <td>
                    <input type="file" id="MultiDocFile[]" name="MultiDocFile[]" class="form-control input-sm" />
                </td>
            </tr>
            <input type="hidden" id="DocId[]"name="DocId[]"  value="<?php echo $DocId;?>">
            <input type="hidden" id="DocName[]"name="DocName[]"  value="<?php echo $DocName;?>">
            <?}?>
            
        </tbody>
    </table>
   
</div>

<script>

// $(document).on('click', '.add_row', function () {
//     var rowCount = $('.document_table tr').length;
//     console.log('rowCount => ', rowCount);

//     $(this).closest('tr').parent().append('<tr>\n' +
//         '    <td>\n' +
//         '        <input type="file" id="MultiDocFile[]" name="MultiDocFile[]" class="form-control input-sm">\n' +
//         '    </td>\n' +
//         '    <td>\n' +
//         '        <input type="text" name="MultiDocName[]" id="MultiDocName[]" class="form-control input-sm">\n' +
//         '    </td>\n' +
//         '    <td valign="middle">\n' +
//         '        <button type="button" class="btn btn-danger btn-xs remove_row" style="width:100%;">Remove</button>' +
//         '   </td>\n' +
//         '</tr>');
// });

// $(document).on('click', '.remove_row', function () {
//     $(this).closest('tr').remove();
// });

</script>