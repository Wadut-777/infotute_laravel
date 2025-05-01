@extends('layouts.master1')

@section('title')
    Vuejs Charts
@endsection
@section('custom-style')

@endsection
@section('main-content')
    <div class="container">
        Demo TEXT
        <div id="idDivBlock">
            <div class="row">
                <div class="col-md-6 card-body">
                    <span style="font-weight: bold">Line</span>
                    {{--<my-line></my-line>--}}
                    <line-chart></line-chart>
                </div>
                <div class="col-md-6 card-body">
                    <span style="font-weight: bold">Bar</span>
                    <bar-chart></bar-chart>
                </div>
                <div class="col-md-6 card-body">
                    <span style="font-weight: bold">Doughnut</span>
                    <doughnut-chart></doughnut-chart>
                </div>
                <div class="col-md-6 card-body">
                    <span style="font-weight: bold">Pie</span>
                    <pie-chart></pie-chart>
                </div>
                <div class="col-md-6 card-body">
                    <span style="font-weight: bold">Radar</span>
                    <radar-chart></radar-chart>
                </div>
                <div class="col-md-6 card-body">
                    <span style="font-weight: bold">Polar</span>
                    <polararea-chart></polararea-chart>
                </div>
                <div class="col-md-6 card-body">
                    <span style="font-weight: bold">Bubble</span>
                    <bubble-chart></bubble-chart>
                </div>
                <div class="col-md-6 card-body">
                    <span style="font-weight: bold">Scatter</span>
                    <scatter-chart></scatter-chart>
                </div>
            </div>
        </div>

    </div>
@endsection

@section('custom-script')
    <script>
        //*import LineChart from '../../../public/static1/js/vue/linechart'*/
    </script>
    <script type="module" src="{{ URL::asset('/static1/js/vue-chartjs.js')}}"></script>

    <script>

        $(function () {
            /*var myLine  = {
                extends: VueChartJs.Line,
                mounted() {
                    this.renderChart({
                        labels: ['January', 'February', 'March', 'April', 'May', 'June', 'July'],
                        datasets: [
                            {
                                label: 'Data One',
                                borderColor: 'rgba(50, 115, 220, 0.5)',
                                backgroundColor: 'rgba(50, 115, 220, 0.1)',
                                data: [40, 39, 10, 40, 39, 80, 40],
                                //borderWidth: 1,
                                fill: false,
                            },
                            {
                                label: 'Data Two',
                                borderColor: 'rgba(255, 56, 96, 0.5)',
                                backgroundColor: 'rgba(255, 56, 96, 0.1)',
                                data: [20, 60, 13, 35, 30, 60, 30],
                                //borderWidth: 1,
                                fill: false,
                            }
                        ]
                    }, {responsive: true, maintainAspectRatio: false})
                }
            };*/

            Vue.component('line-chart', {
                extends: VueChartJs.Line,
                mounted() {
                    this.renderChart({
                        labels: ['January', 'February', 'March', 'April', 'May', 'June', 'July'],
                        datasets: [
                            {
                                label: 'Data One',
                                borderColor: 'rgba(50, 115, 220, 0.5)',
                                backgroundColor: 'rgba(50, 115, 220, 0.1)',
                                data: [40, 39, 10, 40, 39, 80, 40],
                                //borderWidth: 1,
                                fill: false,
                            },
                            {
                                label: 'Data Two',
                                borderColor: 'rgba(255, 56, 96, 0.5)',
                                backgroundColor: 'rgba(255, 56, 96, 0.1)',
                                data: [20, 60, 13, 35, 30, 60, 30],
                                //borderWidth: 1,
                                fill: false,
                            }
                        ]
                    }, {responsive: true, maintainAspectRatio: false})
                }
            });

            Vue.component('bar-chart', {
                extends: VueChartJs.Bar,
                mounted () {
                    this.renderChart({
                        labels: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
                        datasets: [
                            {
                                label: 'GitHub Commits',
                                backgroundColor: '#f87979',
                                data: [40, 20, 12, 39, 10, 40, 39, 50, 40, 20, 12, 11]
                            },
                            {
                                label: 'Bitbucket Commits',
                                backgroundColor: 'rgba(255, 56, 96, 0.1)',
                                data: [20, 20, 12, 39, 10, 40, 39, 50, 40, 20, 12, 11]
                            }
                        ]
                    }, {responsive: true, maintainAspectRatio: false})
                }

            });
            Vue.component('doughnut-chart', {
                extends: VueChartJs.Doughnut,
                mounted () {
                    this.renderChart({
                        labels: ['January', 'February', 'March', 'April'],
                        datasets: [
                            {
                                label: 'GitHub Commits',
                                data: [40, 20, 12, 39],
                                backgroundColor: ['rgba(255, 99, 132, 0.2)', '#f443368c', '#3f51b570', '#00968896'],
                                borderColor: ['#2196f38c', '#f443368c', '#3f51b570', '#00968896'],
                                borderWidth: 1
                            }
                        ]
                    }, {responsive: true, maintainAspectRatio: false})
                }

            });
            Vue.component('pie-chart', {
                extends: VueChartJs.Pie,
                mounted () {
                    this.renderChart({
                        labels: ['January', 'February', 'March', 'April', 'May', 'June'],
                        datasets: [
                            {
                                label: 'GitHub Commits',
                                backgroundColor: [
                                    'rgba(255, 99, 132, 0.2)',
                                    'rgba(54, 162, 235, 0.2)',
                                    'rgba(255, 206, 86, 0.2)',
                                    'rgba(75, 192, 192, 0.2)',
                                    'rgba(153, 102, 255, 0.2)',
                                    'rgba(255, 159, 64, 0.2)'
                                ],
                                data: [40, 20, 12, 39]
                            }
                        ]
                    }, {responsive: true, maintainAspectRatio: false})
                }

            });
            Vue.component('radar-chart', {
                extends: VueChartJs.Radar,
                mounted () {
                    this.renderChart({
                        labels: ['January', 'February', 'March', 'April', 'May', 'June', 'July'],
                        datasets: [
                            {
                                label: 'GitHub Commits',
                                backgroundColor: '#f87979',
                                data: [65, 59, 80, 81, 56, 55, 40]
                            }
                        ]
                    }, {responsive: true, maintainAspectRatio: false})
                }

            });
            Vue.component('polararea-chart', {
                extends: VueChartJs.PolarArea,
                mounted () {
                    this.renderChart({
                        labels: ['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
                        datasets: [{
                            label: '# of Votes',
                            data: [12, 19, 10, 7, 5, 3],
                            backgroundColor: [
                                'rgba(255, 99, 132, 0.2)',
                                'rgba(54, 162, 235, 0.2)',
                                'rgba(255, 206, 86, 0.2)',
                                'rgba(75, 192, 192, 0.2)',
                                'rgba(153, 102, 255, 0.2)',
                                'rgba(255, 159, 64, 0.2)'
                            ],
                            borderColor: [
                                'rgba(255, 99, 132, 1)',
                                'rgba(54, 162, 235, 1)',
                                'rgba(255, 206, 86, 1)',
                                'rgba(75, 192, 192, 1)',
                                'rgba(153, 102, 255, 1)',
                                'rgba(255, 159, 64, 1)'
                            ],
                            borderWidth: 1
                        }]
                    }, {responsive: true, maintainAspectRatio: false})
                }

            });
            Vue.component('bubble-chart', {
                extends: VueChartJs.Bubble,
                data: function () {
                    return {
                        datacollection: {
                            labels: ['Data'],
                            datasets: [
                                {
                                    label: 'Data One',
                                    backgroundColor: '#f87979',
                                    pointBackgroundColor: 'white',
                                    borderWidth: 1,
                                    pointBorderColor: '#249EBF',
                                    data: [
                                        {x: 100, y: 0, r: 10},
                                        {x: 60, y: 30, r: 20},
                                        {x: 40, y: 60, r: 25},
                                        {x: 80, y: 80, r: 50},
                                        {x: 20, y: 30, r: 25},
                                        {x: 0, y: 100, r: 5}
                                    ]
                                }
                            ]
                        },
                        options: {
                            scales: {
                                yAxes: [{
                                    ticks: {
                                        beginAtZero: true
                                    },
                                    gridLines: {
                                        display: true
                                    }
                                }],
                                xAxes: [{
                                    ticks: {
                                        beginAtZero: true
                                    },
                                    gridLines: {
                                        display: false
                                    }
                                }]
                            },
                            legend: {
                                display: false
                            },
                            tooltips: {
                                enabled: true,
                                mode: 'single',
                                callbacks: {
                                    label: function(tooltipItems, data) {
                                        return '$' + tooltipItems.yLabel;
                                    }
                                }
                            },
                            responsive: true,
                            maintainAspectRatio: false,
                            height: 200
                        }
                    }
                },
                mounted () {
                    // this.chartData is created in the mixin
                    this.renderChart(this.datacollection, this.options)
                }
            })
            Vue.component('scatter-chart', {
                extends: VueChartJs.Scatter,
                mounted () {
                    this.renderChart({
                        datasets: [{
                            label: 'Population Data',
                            borderWidth: 1,
                            borderColor: '#2554FF',
                            backgroundColor: '#2554FF',
                            data: [
                                {x: 6, y: 3, r: 15},
                                {x: 3, y: 12, r: 4},
                                {x: 5, y: 15, r: 10},
                                {x: 3, y: 12, r: 8},
                                {x: 4, y: 5, r: 20},
                                {x: 2, y: 6, r: 3},
                                {x: 4, y: 9, r: 11},
                                {x: 5, y: 10, r: 6}
                            ]
                        }]
                    }, {responsive: true, maintainAspectRatio: false})
                }

            });

            let idDiv = new Vue({
                el : '#idDivBlock',
                //extends: VueChartJs.Line,
                components:{
                    // 'my-line' : VueChartJs.Line,
                    //'my-line' : myLine
                    //LineChart
                },
                data () {
                    return {
                    }
                },
                methods: {
                },
                mounted(){
                    // Overwriting base render method with actual data.
                    /*this.renderChart({
                        labels: ['January', 'February', 'March', 'April', 'May', 'June', 'July'],
                        datasets: [
                            {
                                label: 'Data One',
                                borderColor: 'rgba(50, 115, 220, 0.5)',
                                backgroundColor: 'rgba(50, 115, 220, 0.1)',
                                data: [40, 39, 10, 40, 39, 80, 40],
                                //borderWidth: 1,
                                fill: false,
                            },
                            {
                                label: 'Data Two',
                                borderColor: 'rgba(255, 56, 96, 0.5)',
                                backgroundColor: 'rgba(255, 56, 96, 0.1)',
                                data: [20, 60, 13, 35, 30, 60, 30],
                                //borderWidth: 1,
                                fill: false,
                            }
                        ]
                    }, {responsive: true, maintainAspectRatio: false})*/
                }
            });
        });
    </script>
@endsection