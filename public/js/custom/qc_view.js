$(document).ready(function () {
    var tempcsrf = $("#csrf_token").val();
    console.log($.session.get("tabinvoicename"));
    console.log($.session.get("qcchecklisttab"));

    if (
        typeof $.session.get("tabinvoicename") === "undefined" &&
        typeof $.session.get("tabno") === "undefined"
    ) {
        $("#invoicename").text("INV-1");
        $(".tab_0").addClass("active");
    } else {
        $("#invoicename").text($.session.get("tabinvoicename"));
        $(".tab_" + $.session.get("tabno")).addClass("active");
    }

    if (typeof $.session.get("qcchecklisttab") != "undefined") {
        $("#third-tab2").tab("show");
    }

    $("#demoGauge1").simpleGauge({
        value: 10,
    });

    setTimeout(function () {
        var overallpercent =
            ((scannerpercentage + bmpercentage + fmpercentage + fcpercentage) /
                400) *
            100;
        $("#demoGauge1").simpleGauge({
            value: overallpercent,
            digital: {
                text: "{value.3}", // value with number of decimals
                style: "color: auto; font-size: 35px;",
            },
            bars: {
                scale1: 75,
                scale2: 80,
                style: "",
                colors: [
                    [0, "#0f0f0f", 0, 0],
                    [35, "#de321f", 0, 0],
                    [65, "#ffa500", 0, 0],
                    [80, "#3bbf21", 0, 0],
                ],
            },
        });
    }, 1000);

    $("#scanner_qc_mark").submit(function (e) {
        e.preventDefault();
        $.ajax({
            url: "scanner_qc_mark_post",
            type: "get",
            dataType: "json",
            data: $("#scanner_qc_mark").serialize(),
            success: function (res) {
                $("#scanner_qc_mark_submit").hide();
                $("#scanner_submit").append("<b>" + res + "</b>");
                window.location.reload();
            },
        });
    });
    $("#bm_qc_mark").submit(function (e) {
        e.preventDefault();
        $.ajax({
            url: "bm_qc_mark_post",
            type: "get",
            data: $("#bm_qc_mark").serialize(),
            success: function (res) {
                $("#bm_qc_mark_submit").hide();
                $("#bm_submit").append("<b>" + res + "</b>");
                window.location.reload();
            },
        });
    });
    $("#fmfc_qc_mark").submit(function (e) {
        e.preventDefault();
        $.ajax({
            url: "fmfc_qc_mark_post",
            type: "get",
            data: $("#fmfc_qc_mark").serialize(),
            success: function (res) {
                $("#fmfc_qc_mark_submit").hide();
                $("#fmfc_submit").append("<b>" + res + "</b>");
                window.location.reload();
            },
        });
    });
    $(".qc_mark").on("keyup", function () {
        $("b").hide();
        $("#scanner_qc_mark_submit").show();
        $("#bm_qc_mark_submit").show();
        $("#fmfc_qc_mark_submit").show();
    });
});

$("#qc_mark").keypress(function () {
    var ev = e || window.event;
    if (ev.charCode < 48 || ev.charCode > 57) {
        return false; // not a digit
    } else if (this.value * 10 + ev.charCode - 48 > this.max) {
        return false;
    } else {
        return true;
    }
});

$(document).ready(function () {
    $(".view_original_document").on("click", function () {
        var a = $(this).attr("custom-data");
        $("#myModal").modal("show");
        var ttt = "" + window.location.href;
        str = ttt.replace(/index.php.*$/, "");
        var uuu = "" + str + "" + a;
        $("iframe").attr("src", uuu);
    });
});

function submitcloseticket(channel, ticket_id) {
    var tempcsrf = $("#csrf_token").val();
    if (
        parseInt($("#obtainedmarksscanner").text()) != 0 &&
        parseInt($("#obtainedmarksbm").text()) &&
        parseInt($("#obtainedmarksfmfc").text())
    ) {
        if (channel == 2 && $("#ticket_qcremarks").val() == "") {
            Swal.fire({
                text: "Remarks are required !!!",
            });
        } else {
            Swal.fire({
                text: "Are you sure to Close this Invoice !",
                icon: "success",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, Close it!",
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        data: {
                            _token: tempcsrf,
                            ticket_id: ticket_id,
                            channel: channel,
                            ticket_qcremarks: $("#ticket_qcremarks").val(),
                            overallqcmarks: $("#overallqcobtainedmarks").text(),
                        },
                        url: "qc_completed",
                        type: "post",
                        success: function (data) {
                            console.log(data);
                            Swal.fire({
                                icon: "success",
                                text: "QC Marks Submitted Sucessfully👍",
                            }).then(function () {
                                location.reload();
                            });
                        },
                    });
                }
            });
        }
    } else {
        Swal.fire({
            text: "QC-Marks are required !!!",
        });
    }
}

function revertticket(ticket_id) {
    var tempcsrf = $("#csrf_token").val();
    // alert(channel);
    // if (channel == 2 && $("#ticket_qcremarks").val() == "") {
    //     Swal.fire({
    //         text: "Remarks are required !!!",
    //     });
    // } else {
    if ($("#ticket_qcremarks").val() == "") {
        swal.fire({
            text: "please fill the reason !!!",
        });
    } else {
        Swal.fire({
            text: "Are you sure to Revert this Invoice !",
            icon: "success",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, Revert it!",
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    data: {
                        _token: tempcsrf,
                        ticket_id: ticket_id,
                        ticket_qcremarks: $("#ticket_qcremarks").val(),
                        overallqcmarks: $("#overallqcobtainedmarks").text(),
                        channel: 3,
                    },
                    url: "qc_revertticket",
                    type: "post",
                    success: function (data) {
                        if (data == 1) {
                            Swal.fire({
                                icon: "success",
                                text: "Ticket Reverted to FM Sucessfully👍",
                            }).then(function () {
                                window.location =  window.location.href.split("qc_view")[0] + "home";

                            });

                        }
                    },
                });
            }
        });
    }

    // }
}

function overallcloseticket(ticket_id) {
    var tempcsrf = $("#csrf_token").val();
    Swal.fire({
        text: "Are you sure to Close this Invoice !",
        icon: "success",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, All Ticket Close it!",
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "qc_overallclosed",
                type: "post",
                data: {
                    _token: tempcsrf,
                    ticket_id: $("#invoicetick_id").val(),
                    overallqcmarks: $("#overallqcobtainedmarks").text(),
                },
                success: function (res) {
                    console.log(res);
                    if (res == 0) {
                        Swal.fire("Incompleted form - Invalid !!!");
                    } else {
                        Swal.fire({
                            icon: "success",
                            text: "QC Marks Submited Successfully👍",
                        });

                        window.location =
                            window.location.href.split("qc_view")[0] + "home";
                    }
                },
            });
        }
    });
}

function view_other_document(id) {
    var tempcsrf = $("#csrf_token").val();
    $.ajax({
        data: {
            _token: tempcsrf,
            invoice_id: id,
        },
        url: "get_other_documents_table",
        type: "get",
        success: function (data) {
            $(".other_tbody").html(data);
            $("#view_other_documents").modal("show");
        },
    });
    // $("#view_other_documents").modal('show');
}

var scannerctx = document.getElementById("scannergaugeview").getContext("2d");
var bmctx = document.getElementById("bmgaugeview").getContext("2d");
var fmctx = document.getElementById("fmgaugeview").getContext("2d");
var fcctx = document.getElementById("fcgaugeview").getContext("2d");

var scannerpercentage =
    (parseFloat($("#obtainedmarksscanner").text()) /
        parseFloat($("#scannertotmarks").text())) *
    100;
var bmpercentage =
    (parseFloat($("#obtainedmarksbm").text()) /
        parseFloat($("#bmtotmarks").text())) *
    100;
var fmpercentage =
    (parseFloat($("#obtainedmarksfmfc").text()) /
        parseFloat($("#fmfctotmarks").text())) *
    100;
var fcpercentage =
    (parseFloat($("#obtainedmarksfmfc").text()) /
        parseFloat($("#fmfctotmarks").text())) *
    100;

var al = 0;
var a2 = 0;
var a3 = 0;
var a4 = 0;

var start = 4.72;
var cwsc = scannerctx.canvas.width;
var chsc = scannerctx.canvas.height;
var cwbm = bmctx.canvas.width;
var chbm = bmctx.canvas.height;
var cwfm = fmctx.canvas.width;
var chfm = fmctx.canvas.height;
var cwfc = fcctx.canvas.width;
var chfc = fcctx.canvas.height;
var diff;
$("#scannertot").text($("#scannerobtmarks").text());
$("#businessmakertot").text($("#bmobtmarks").text());
$("#financemangertot").text($("#fmobtmarks").text());
$("#financecheckertot").text($("#fcobtmarks").text());

function progressScanner() {
    var scannerpercentage =
        (parseFloat($("#obtainedmarksscanner").text()) /
            parseFloat($("#scannertotmarks").text())) *
        100;

    var color;
    if (scannerpercentage >= 80 && scannerpercentage <= 100) {
        var color = "#11d646";
    } else if (scannerpercentage >= 65 && scannerpercentage <= 79) {
        var color = "#eb9b13";
    } else if (scannerpercentage >= 35 && scannerpercentage <= 64) {
        var color = "#eb131e";
    } else {
        var color = "#0a0a0a";
    }
    diff = ((al / 100) * Math.PI * 2 * 10).toFixed(2);
    scannerctx.clearRect(0, 0, cwsc, chsc);
    scannerctx.lineWidth = 17;
    scannerctx.fillStyle = "#780e9e";
    scannerctx.strokeStyle = color;
    scannerctx.textAlign = "center";
    scannerctx.font = "28px monospace";
    scannerctx.fillText(al + "%", cwsc * 0.52, chsc * 0.5 + 5, cwsc + 12);
    scannerctx.beginPath();
    scannerctx.arc(100, 100, 75, start, diff / 10 + start, false);
    scannerctx.stroke();
    if (al >= scannerpercentage) {
        clearTimeout(scannersim);
    }
    al++;
}

function progressBm() {
    var bmpercentage =
        (parseFloat($("#obtainedmarksbm").text()) /
            parseFloat($("#bmtotmarks").text())) *
        100;

    var color;
    if (bmpercentage >= 80 && bmpercentage <= 100) {
        var color = "#11d646";
    } else if (bmpercentage >= 65 && bmpercentage <= 79) {
        var color = "#eb9b13";
    } else if (bmpercentage >= 35 && bmpercentage <= 64) {
        var color = "#eb131e";
    } else {
        var color = "#0a0a0a";
    }
    diff = ((a2 / 100) * Math.PI * 2 * 10).toFixed(2);
    bmctx.clearRect(0, 0, cwbm, chbm);
    bmctx.lineWidth = 17;
    bmctx.fillStyle = "#780e9e";
    bmctx.strokeStyle = color;
    bmctx.textAlign = "center";
    bmctx.font = "28px monospace";
    bmctx.fillText(a2 + "%", cwbm * 0.52, chbm * 0.5 + 5, cwbm + 12);
    bmctx.beginPath();
    bmctx.arc(100, 100, 75, start, diff / 10 + start, false);
    bmctx.stroke();
    if (a2 >= bmpercentage) {
        clearTimeout(bmsim);
    }
    a2++;
}

function progressFm() {
    var fmpercentage =
        (parseFloat($("#obtainedmarksfmfc").text()) /
            parseFloat($("#fmfctotmarks").text())) *
        100;
    var color;
    if (fmpercentage >= 80 && fmpercentage <= 100) {
        var color = "#11d646";
    } else if (fmpercentage >= 65 && fmpercentage <= 79) {
        var color = "#eb9b13";
    } else if (fmpercentage >= 35 && fmpercentage <= 64) {
        var color = "#eb131e";
    } else {
        var color = "#0a0a0a";
    }
    diff = ((a3 / 100) * Math.PI * 2 * 10).toFixed(2);
    fmctx.clearRect(0, 0, cwfm, chfm);
    fmctx.lineWidth = 17;
    fmctx.fillStyle = "#780e9e";
    fmctx.strokeStyle = color;
    fmctx.textAlign = "center";
    fmctx.font = "28px monospace";
    fmctx.fillText(a3 + "%", cwfm * 0.52, chfm * 0.5 + 5, cwfm + 12);
    fmctx.beginPath();
    fmctx.arc(100, 100, 75, start, diff / 10 + start, false);
    fmctx.stroke();
    if (a3 >= fmpercentage) {
        clearTimeout(fmsim);
    }
    a3++;
}

function progressFc() {
    var fcpercentage =
        (parseFloat($("#obtainedmarksfmfc").text()) /
            parseFloat($("#fmfctotmarks").text())) *
        100;

    var color;
    if (fcpercentage >= 80 && fcpercentage <= 100) {
        var color = "#11d646";
    } else if (fcpercentage >= 65 && fcpercentage <= 79) {
        var color = "#eb9b13";
    } else if (fcpercentage >= 35 && fcpercentage <= 64) {
        var color = "#eb131e";
    } else {
        var color = "#0a0a0a";
    }
    diff = ((a4 / 100) * Math.PI * 2 * 10).toFixed(2);
    fcctx.clearRect(0, 0, cwfc, chfc);
    fcctx.lineWidth = 17;
    fcctx.fillStyle = "#780e9e";
    fcctx.strokeStyle = color;
    fcctx.textAlign = "center";
    fcctx.font = "28px monospace";
    fcctx.fillText(a4 + "%", cwfc * 0.52, chfc * 0.5 + 5, cwfc + 12);
    fcctx.beginPath();
    fcctx.arc(100, 100, 75, start, diff / 10 + start, false);
    fcctx.stroke();
    if (a4 >= fcpercentage) {
        clearTimeout(fcsim);
    }
    a4++;
}

var scannersim = setInterval(progressScanner, 50);
var bmsim = setInterval(progressBm, 50);
var fmsim = setInterval(progressFm, 50);
var fcsim = setInterval(progressFc, 50);


$("#tabclick3").on("click", function (e) {
    e.preventDefault();
    $.session.set("qcchecklisttab", "tabclick3");
    window.location.reload();
});

function tabclick(id, id1, id2) {
    $.session.set("tabno", id1);
    $.session.set("tabinvoicename", id2);
    window.location.href = "qc_view?invoice_id=" + id;
}

function show_feedback(id) {
    $("#feedback_comments").modal("show");
    var tempcsrf = $("#js_csrf_token").val();
    $.ajax({
        data: {
            _token: tempcsrf,
            invoice_id: id,
        },
        url: "feedbacks",
        type: "get",
        success: function (data) {
            $("#feedbacktbody").html(data);
        },
    });
}

function view_invoice(arg) {
    $("iframe").attr("src", '');
    window.resolveFileUrl(arg).then(function(url) {
        $("#myModal").modal('show');
        $("iframe").attr("src", url);
    });
}
