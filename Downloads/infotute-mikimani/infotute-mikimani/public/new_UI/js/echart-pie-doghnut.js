$(function() {
    "use strict";
    // ------------------------------
    // Basic pie chart
    // ------------------------------
    // based on prepared DOM, initialize echarts instance
        var basicpieChart = echarts.init(document.getElementById('basic-pie1'));
        var option = {
                // Add tooltip
                tooltip: {
                    trigger: 'item',
                    formatter: "{a} <br/>{b}: {c}"
                },

                // Add legend
                legend: {
                    orient: 'vertical',
                    x: 'left',
                    data: ['Available Books', 'Issued Books','Pending Books']
                },

                // Add custom colors
                color: ['#689f38', '#389f99', '#9f3882'],

                // Enable drag recalculate
                calculable: true,

                // Add series
                series: [{
                    name: 'Library',
                    type: 'pie',
                    radius: '70%',
                    center: ['60%', '50.5%'],
                    data: [
                       /* {value: 310, name: 'Available Books'},
                        {value: 234, name: 'Issued Books'},
                        {value: 234, name: 'Pending Books'}*/
                        {value: ('{{count($libraryAvailable)}}'), name: 'Available Books'},
                        {value: ("{{count($libraryIssue)}}"), name: 'Issued Books'},
                        {value: ("{{count($libraryPending)}}"), name: 'Pending Books'}
                    ]
                }]
        };

        basicpieChart.setOption(option);


    var basicpieChart = echarts.init(document.getElementById('basic-pie2'));
    var option = {
        // Add tooltip
        tooltip: {
            trigger: 'item',
            formatter: "{a} <br/>{b}: {c}"
        },

        // Add legend
        legend: {
            orient: 'vertical',
            x: 'left',
            data: ['Issued Books','Pending Books']
        },

        // Add custom colors
        color: ['#389f99', '#9f3882'],

        // Enable drag recalculate
        calculable: true,

        // Add series
        series: [{
            name: 'Library',
            type: 'pie',
            radius: '70%',
            center: ['60%', '50.5%'],
            data: [
                /* {value: 310, name: 'Available Books'},
                 {value: 234, name: 'Issued Books'},
                 {value: 234, name: 'Pending Books'}*/
                {value: ("{{count($libraryIssue)}}"), name: 'Issued Books'},
                {value: ("{{count($libraryPending)}}"), name: 'Pending Books'}
            ]
        }]
    };

    basicpieChart.setOption(option);

        //console.log(response.data);


        $(function () {

                // Resize chart on menu width change and window resize
                $(window).on('resize', resize);
                $(".sidebartoggler").on('click', resize);

                // Resize function
                function resize() {
                    setTimeout(function() {

                        // Resize chart
                        basicpieChart.resize();
                        basicdoughnutChart.resize();
                        customizedChart.resize();
                        nestedChart.resize();
                        poleChart.resize();
                    }, 200);
                }
            });
});
