var chart;

var timeFrom = (X) => {
    var dates = [];
    for (let I = 0; I < Math.abs(X); I++) {
        dates.push(new Date(new Date().getTime() - ((X >= 0 ? I : (I - I - I)) * 24 * 60 * 60 * 1000)).toLocaleString());
    }
    return dates;
}

var TanggalAgo = (days) => {
    var date = new Date();
    var last = new Date(date.getTime() - (days * 24 * 60 * 60 * 1000));
    var day = last.getDate();
    var month = last.getMonth() + 1;
    var year = last.getFullYear();

    return year + '-' + month + '-' + day;
}

function draw_chart(arr, Start, End) {

    var dataTransaksi = [];
    var arrStart = Start.split('-'); //[0]: Tahun ; [1]: Bulan ; [2]: Hari;

    for (i = 0; i < arr.length; i++) {
        dataTransaksi.push(arr[i]['Transaksi']);
    }

    var textT = Start + ' - ' + End;

    chart = new Highcharts.Chart({
        chart: {
            renderTo: 'myChart',
            type: 'line'
        },
        title: {
            text: 'Transaction',
        },
        subtitle: {
            text: textT,

        },
        credits: {
            enabled: false
        },
        legend: {
            enabled: false
        },
        xAxis: {
            type: 'datetime',
            showFirstLabel: true,
            showLastLabel: true,
            min: Date.UTC(arrStart[0], arrStart[1] - 1, arrStart[2]),
            // minRange: 24 * 3600 * 1000,
            dateTimeLabelFormats: {
                hour: '%H:%M',
            }
        },
        yAxis: {
            lineColor: '#999',
            lineWidth: 1,
            tickColor: '#666',
            tickWidth: 1,
            tickLength: 3,
            gridLineColor: '#ddd',
            title: {
                text: 'Number Transaction'
            },
        },
        series: [{
            pointInterval: 24 * 3600 * 1000, //Interval 1 hari
            pointStart: Date.UTC(arrStart[0], arrStart[1] - 1, arrStart[2]),
            data: dataTransaksi,
            name: 'Transaction'
        }]
    });
}

$(document).ready(function () {
    // After document ready run this function
    $('#counter-1').data('counter').start();
    $('#counter-2').data('counter').start();
    console.log(TanggalAgo(7));
    ($('#Start').data('calendarpicker')).val(TanggalAgo(7));

    var start = $('#Start').val();
    var end = $('#End').val();

    $.ajax({
        url: 'Home/getTransaction',
        type: "POST",
        dataType: "JSON",
        data: { Start: start, End: end },
        success: function (result) {
            draw_chart(result, start, end);

        },
        error: function (jqXHR, textStatus, errorThrown) {
            Swal.fire({
                position: 'top-end',
                icon: 'error',
                title: 'Tidak Diketahui, Hubungin Admin !!!',
                showConfirmButton: false,
                timer: 1000
            });
        }
    });

});

$('#cari').click(function () {
    var start = $('#Start').val();
    var end = $('#End').val();

    chart.destroy();
    $.ajax({
        url: 'Home/getTransaction',
        type: "POST",
        dataType: "JSON",
        data: { Start: start, End: end },
        success: function (result) {
            draw_chart(result, start, end);
        },
        error: function (jqXHR, textStatus, errorThrown) {
            Swal.fire({
                position: 'top-end',
                icon: 'error',
                title: 'Tidak Diketahui, Hubungin Admin !!!',
                showConfirmButton: false,
                timer: 1000
            });
        }
    });

    $.ajax({
        url: 'Home/getArray',
        type: "POST",
        dataType: "JSON",
        data: { Start: start, End: end },
        success: function (result) {
            $('#counter-3').attr('data-value', result.TotalTrans);
            $('#counter-4').attr('data-value', result.TotalProduk);

            $('#counter-3').data('counter').start();
            $('#counter-4').data('counter').start();
        },
        error: function (jqXHR, textStatus, errorThrown) {
            Swal.fire({
                position: 'top-end',
                icon: 'error',
                title: 'Tidak Diketahui, Hubungin Admin !!!',
                showConfirmButton: false,
                timer: 1000
            });
        }
    });
});


// $(document).on('change', '#Start', function (e) {
//     e.preventDefault();
//     console.log('change');
//     var cal = $('$End').data("calendarpicker");

// });
