$(document).ready(function () {

    if (CKEDITOR.env.ie && CKEDITOR.env.version < 9)
        CKEDITOR.tools.enableHtml5Elements(document);

    // The trick to keep the editor in the sample quite small
    // unless user specified own height.
    CKEDITOR.config.height = 150;
    CKEDITOR.config.width = 'auto';
    // CKEDITOR.editorConfig = function (config)
    // {
    // config.enterMode = CKEDITOR.ENTER_BR;
    // }
    var initSample = (function () {
        var wysiwygareaAvailable = isWysiwygareaAvailable(),
            isBBCodeBuiltIn = !!CKEDITOR.plugins.get('bbcode');

        return function () {
            var editorElement = CKEDITOR.document.getById('supporttextarea');

            // :(((
            if (isBBCodeBuiltIn) {
                editorElement.setHtml();
            }

            // Depending on the wysiwygarea plugin availability initialize classic or inline editor.
            if (wysiwygareaAvailable) {
                CKEDITOR.replace('supporttextarea');
            } else {
                editorElement.setAttribute('contenteditable', 'true');
                CKEDITOR.inline('supporttextarea');

                // TODO we can consider displaying some info box that
                // without wysiwygarea the classic editor may not work.
            }
        };

        function isWysiwygareaAvailable() {
            // If in development mode, then the wysiwygarea must be available.
            // Split REV into two strings so builder does not replace it :D.
            if (CKEDITOR.revision == ('%RE' + 'V%')) {
                return true;
            }

            return !!CKEDITOR.plugins.get('wysiwygarea');
        }
    })();
    initSample();

});
// $(document).ready(function() {
//     alert("ready!");
// });
var h = $('.flag').width();
for (var i = 0; i < h; i++) {
    var flagElement = $("<div class='flag-element'>");
    flagElement.css('background-position', -i + "px 0");
    flagElement.css('-webkit-animation-delay', i * 10 + 'ms');
    flagElement.css('-moz-animation-delay', i * 10 + 'ms');
    flagElement.css('-ms-animation-delay', i * 10 + 'ms');
    flagElement.css('animation-delay', i * 10 + 'ms');
    $('.flag').append(flagElement);
}

$("#fixed-form-container .body").hide();
$("#fixed-form-container").show();
$("#fixed-form-container .button").click(function () {
    $(this).next("#fixed-form-container div").slideToggle(400);
    $(this).toggleClass("expanded");
});

//     $(document).on('click', '#completed_btn', function() {
//     var value = $('.dataTables_filter input').val('completed').keyup();
// });
$(document).on('click', '#pending_btn', function () {
    var value = $('.dataTables_filter input').val('processing').keyup();
});
// $(document).on('click', '#total_btn', function() {
//     var value = $('.dataTables_filter input').val('').keyup();
// });
$(document).on('click', '#reject_btn', function () {
    var value = $('.dataTables_filter input').val('Rejected').keyup();
});
// Pass in the id of an element
let confetti = new Confetti('suggestion');

// Edit given parameters
confetti.setCount(75);
confetti.setSize(1);
confetti.setPower(25);
confetti.setFade(false);
confetti.destroyTarget(false);

$('#supportsubmit').submit(function (e) {
    e.preventDefault();
    var tempcsrf = $('#csrf_token').val();
    var Content = CKEDITOR.instances['supporttextarea'].getData();
    CKEDITOR.instances['supporttextarea'].setData('');
    var get_data = $('#supportsubmit').serialize() + '&content=' + Content;
    console.log(get_data);
    $.ajax({
        method: "post",
        url: "supportemail",
        data: get_data,
        success: function (data) {       
            $('.body').css('display','none');
            
            Swal.fire({
                icon: 'success',
                text: "Mail sent Successfully👍",
                
            })
        }
    });

});