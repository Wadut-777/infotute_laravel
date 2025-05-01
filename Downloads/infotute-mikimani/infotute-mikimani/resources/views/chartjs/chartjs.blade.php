<!DOCTYPE html>
<html>
<head>
    <title>Laravel ChartJS Chart Example - ItSolutionStuff.com</title>
</head>
<body>
<h1>Laravel ChartJS Chart Example - ItSolutionStuff.com</h1>
<canvas id="myChart" height="500px" width="500px"></canvas>
<canvas id="myChart2" height="500px" width="1000px"></canvas>
</body>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" ></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script type="text/javascript">
    var labels =  ['Literacy','Numeracy',"ICT Capability",'Critical and Creative thinking(Cat1)','Critical and Creative thinking(Cat1)',"Ethical understanding",'Problem Solving','Creative Thinking(Cat2)'];
    var users =  [4,5,3,4,5,2,5,4];
    const data = {

        labels: labels,

        datasets: [{

            label: 'My First dataset',

            //backgroundColor: 'rgb(255, 99, 132)',

            borderColor: 'rgb(255, 99, 132)',

            data: users,

        }]

    };



    const config = {

        type: 'radar',

        data: data,

        options: {
            responsive: false,
            indexAxis: 'y',
            scale: {
                min: 0,
                max: 5,
                callback: function (value) { if (Number.isInteger(value)) { return value; } },
                stepSize: 1
            },
            scales: {
                xAxes: [{
                    display: true,
                    scaleLabel: {
                        display: true,
                        labelString: 'Month',
                        callback: function (value) { if (Number.isInteger(value)) { return value; } },
                        stepSize: 1
                    }
                }],
                yAxes: [{
                    display: true,
                    ticks: {
                        beginAtZero: true,
                        callback: function (value) { if (Number.isInteger(value)) { return value; } },
                        steps: 10,
                        stepValue: 5,
                        min: 0,
                        max: 5,
                        precision: 0,
                        stepSize: 1
                    }
                }]
            },
        }

    };



    const myChart = new Chart(

        document.getElementById('myChart'),

        config

    );


    var labels2 =  ['English','General Science',"Mathematics",'Social Science','Assamese',"Computer Science",'Subject 7','Subject 8'];
    var users2 =  [40,50,30,94,59,72,75,44];
    const data2 = {

        labels: labels2,

        datasets: [{

            label: 'Subjects',

            backgroundColor: 'rgb(255, 99, 132)',

            borderColor: 'rgb(255, 99, 132)',

            data: users2,

        }]

    };



    const config2 = {

        type: 'bar',

        data: data2,

        options: {
            responsive: false,
            indexAxis: 'x',
            scale: {
                min: 0,
                max: 100,
                callback: function (value) { if (Number.isInteger(value)) { return value; } },
                stepSize: 1
            },
            scales: {
                xAxes: [{
                    display: true,
                    scaleLabel: {
                        display: true,
                        labelString: 'Month',
                        callback: function (value) { if (Number.isInteger(value)) { return value; } },
                        stepSize: 1
                    }
                }],
                yAxes: [{
                    display: true,
                    ticks: {
                        beginAtZero: true,
                        callback: function (value) { if (Number.isInteger(value)) { return value; } },
                        steps: 10,
                        stepValue: 5,
                        min: 0,
                        max: 5,
                        precision: 0,
                        stepSize: 1
                    }
                }]
            },
        }

    };



    const myChart2 = new Chart(

        document.getElementById('myChart2'),

        config2

    );



</script>

</html>
