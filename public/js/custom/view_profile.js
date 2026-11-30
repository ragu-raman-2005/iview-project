
$(document).ready(function() {
    var tempcsrf = $('#csrf_token').val();
    $("#singleupload").uploadFile({
        url: "upload_profilepic",
        formData: {
            action: 'upload_profilepic',
            _token: tempcsrf,
        },
        multiple: false,
        dragDrop: false,
        maxFileCount: 1,
        fileName: "myfile",
        onSuccess: function(files, data, xhr, pd) {
            location.reload();
        },
    });
});
