<html>
<head>
<script>
function fun()
{
    var data = new FormData();
    jQuery.each(jQuery('#file')[0].files, function(i, file) {
        data.append('file-'+i, file);
    });
    jQuery.ajax({
        url: 'php/upload.php',
        data: data,
        cache: false,
        contentType: false,
        processData: false,
        method: 'POST',
        type: 'POST', // For jQuery < 1.9
        success: function(data){
            alert(data);
        }
    });
}
</script>
</head>
<body>
<form name="tprofile" id="tprofile" method="post" enctype="multipart/form-data" class="form-group" style="font-size:12.5px;">
<input type="file" name="test" id="test" />
<button name="btnn" id="btnn" onclick="return fun();">Upload</button>
</form>
</body></html>