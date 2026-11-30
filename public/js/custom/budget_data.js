
$(document).ready(function() {
    var tempcsrf = $('#csrf_token').val();
    $("#bh_amount_edit").on('click', function() {
        var tempcsrf = $('#csrf_token').val();
        var id = $(this).attr('custom-data');
        var checkbox_value1 = $(this).attr('custom-data2');
        $("#exampleModal").modal('show');
        $("#bh_budget_amount").val(checkbox_value1);
        $(".btn-close").click(function() {
            $("#exampleModal").modal('hide');
        })
        $("#btn-save").click(function() {
            $.ajax({
                url: 'bh_budget_process',
                data: {
                    "_token": tempcsrf,
                    "id": id,
                    "checkbox_value1": $("#bh_budget_amount").val()
                },
                method: 'post',
                success: function(res) {
                    $("#exampleModal").modal('hide');
                    location.reload();
                }
            })
        })
    })
})

document.getElementById('bh_budget_amount').onkeypress =
    function(e) {
        var ev = e || window.event;
        if (ev.charCode < 48 || ev.charCode > 57) {
            return false;
        } else if (this.value * 10 + ev.charCode - 48 > this.max) {
            return false;
        } else {
            return true;
        }
    }

