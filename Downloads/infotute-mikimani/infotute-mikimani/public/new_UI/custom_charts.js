// Academic Charts

var ctx = document.getElementById('academic-chart-1');
var myChart = new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Department', 'Course', 'Specialization', 'Class', 'Section', 'Subject'],
        datasets: [{
            label: '# of Votes',
            data: [12, 19, 3, 5, 2, 3],
            backgroundColor: [
                'rgba(255, 99, 132)',
                'rgba(54, 162, 235)',
                'rgba(255, 206, 86)',
                'rgba(75, 192, 192)',
                'rgba(153, 102, 255)',
                'rgba(255, 159, 64)'
            ],
            hoverOffset: 4
        }]
    }
});

var ctx1 = document.getElementById('academic-chart-2');
var myChart1 = new Chart(ctx1, {
    type: 'pie',
    data: {
        labels: ['Student', 'Teacher', 'Staff', 'Parent'],
        datasets: [{
            label: '# of Votes',
            data: [12, 19, 3, 5],
            backgroundColor: [
                'rgba(255, 99, 132)',
                'rgba(54, 162, 235)',
                'rgba(255, 206, 86)',
                'rgba(75, 192, 192)',
            ],
            hoverOffset: 4
        }]
    }
});

var ctx2 = document.getElementById('academic-chart-3');
var myChart2 = new Chart(ctx2, {
    type: 'bar',
    data: {
        labels: ['Class 1', 'Class 2', 'Class 3', 'Class 4', 'Class 5', 'Class 6'],
        datasets: [{
            label: 'Subject',
            data: [12, 19, 3, 5, 2, 4],
            backgroundColor: [
                'rgba(255, 99, 132)',
                'rgba(255, 159, 64)',
                'rgba(255, 205, 86)',
                'rgba(75, 192, 192)',
                'rgba(54, 162, 235)',
                'rgba(153, 102, 255)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        }
    },
});

const data1 = {
    datasets: [{
        label: 'Subject',
        data: [{
            x: 20,
            y: 30,
            r: 15
          }, {
            x: 40,
            y: 10,
            r: 10
          }, {
            x: 25,
            y: 35,
            r: 10
          }
        ],
        backgroundColor: 'rgb(255, 99, 132)'
    }],
};
var ctx3 = document.getElementById('academic-chart-4');
var myChart3 = new Chart(ctx3, {
    type: 'bubble',
    data: data1,
    options: {
        scales: {
            x: {
                type: 'linear',
                position: 'bottom'
            }
        }
    }
});

var ctx4 = document.getElementById('academic-chart-5');
var myChart4 = new Chart(ctx4, {
    type: 'bubble',
    data: data1,
    options: {
        scales: {
            x: {
                type: 'linear',
                position: 'bottom'
            }
        }
    }
});

var ctx5 = document.getElementById('academic-chart-6');
var myChart5 = new Chart(ctx5, {
    type: 'bubble',
    data: data1,
    options: {
        scales: {
            x: {
                type: 'linear',
                position: 'bottom'
            }
        }
    }
});

var ctx6 = document.getElementById('academic-chart-7');
var myChart6 = new Chart(ctx6, {
    type: 'bubble',
    data: data1,
    options: {
        scales: {
            x: {
                type: 'linear',
                position: 'bottom'
            }
        }
    }
});

var ctx7 = document.getElementById('academic-chart-8');
var myChart7 = new Chart(ctx7, {
    type: 'bubble',
    data: data1,
    options: {
        scales: {
            x: {
                type: 'linear',
                position: 'bottom'
            }
        }
    }
});

var ctx8 = document.getElementById('academic-chart-9');
var myChart8 = new Chart(ctx8, {
    type: 'bubble',
    data: data1,
    options: {
        scales: {
            x: {
                type: 'linear',
                position: 'bottom'
            }
        }
    }
});

var ctx9 = document.getElementById('academic-chart-10');
var myChart9 = new Chart(ctx9, {
    type: 'bubble',
    data: data1,
    options: {
        scales: {
            x: {
                type: 'linear',
                position: 'bottom'
            }
        }
    }
});


var ctx10 = document.getElementById('academic-chart-11');
var myChart10 = new Chart(ctx10, {
    type: 'bar',
    data: {
        labels: ['Class 1', 'Class 2', 'Class 3', 'Class 4', 'Class 5', 'Class 6'],
        datasets: [{
            label: 'Subject',
            data: [12, 19, 3, 5, 2, 4],
            backgroundColor: [
                'rgba(255, 99, 132)',
                'rgba(255, 159, 64)',
                'rgba(255, 205, 86)',
                'rgba(75, 192, 192)',
                'rgba(54, 162, 235)',
                'rgba(153, 102, 255)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        }
    },
});

var ctx11 = document.getElementById('academic-chart-12');
var myChart11 = new Chart(ctx11, {
    type: 'bubble',
    data: data1,
    options: {
        scales: {
            x: {
                type: 'linear',
                position: 'bottom'
            }
        }
    }
});

var ctx12 = document.getElementById('academic-chart-13');
var myChart12 = new Chart(ctx12, {
    type: 'bubble',
    data: data1,
    options: {
        scales: {
            x: {
                type: 'linear',
                position: 'bottom'
            }
        }
    }
});

var ctx13 = document.getElementById('academic-chart-14');
var myChart13 = new Chart(ctx13, {
    type: 'bubble',
    data: data1,
    options: {
        scales: {
            x: {
                type: 'linear',
                position: 'bottom'
            }
        }
    }
});

// Pre-Admission Charts
var ctx14 = document.getElementById('pre-admission-chart-1');
var myChart14 = new Chart(ctx14, {
    type: 'doughnut',
    data: {
        labels: ['Pending', 'Accepted', 'Admission Offered', 'Enroll'],
        datasets: [{
            label: '# of Votes',
            data: [12, 19, 3, 5],
            backgroundColor: [
                'rgba(255, 99, 132)',
                'rgba(54, 162, 235)',
                'rgba(255, 206, 86)',
                'rgba(75, 192, 192)',
            ],
            hoverOffset: 4
        }]
    }
});

// Assessments Charts

// Category vs Assessment
var ctx15 = document.getElementById('assessments-chart-1');
var myChart15 = new Chart(ctx15, {
    type: 'bar',
    data: {
        labels: ['Assignment', 'Attendance', 'Homework', 'Unit test', 'Written Examination'],
        datasets: [{
            label: 'Assessment',
            data: [12, 19, 3, 5, 2],
            backgroundColor: [
                'rgba(255, 99, 132)',
                'rgba(255, 159, 64)',
                'rgba(255, 205, 86)',
                'rgba(75, 192, 192)',
                'rgba(54, 162, 235)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        }
    },
});

// Grade Period vs Assessment
var ctx16 = document.getElementById('assessments-chart-2');
var myChart16 = new Chart(ctx16, {
    type: 'bar',
    data: {
        labels: ['Annual Exam', 'Half Yearly'],
        datasets: [{
            label: 'Assessment',
            data: [12, 19],
            backgroundColor: [
                'rgba(255, 99, 132)',
                'rgba(255, 159, 64)',
            ],
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        }
    },
});

// Hostel Charts
var ctx17 = document.getElementById('hostel-chart-1');
var myChart17 = new Chart(ctx17, {
    type: 'bar',
    data: {
        labels: ['Total Seats', 'Allocated Seats', 'Avilable Seats'],
        datasets: [{
            label: 'K.B. Hazarika Boys Hostel (Boys)',
            data: [12, 19, 20],
            backgroundColor: [
                'rgba(255, 99, 132)',
                'rgba(255, 159, 64)',
                'rgba(75, 192, 192)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            x: {
                beginAtZero: true
            },
            y: {
                beginAtZero: true
            }
        }
    }
});

// Attendance Charts
var ctx18 = document.getElementById('attendance-chart-1');
var myChart18 = new Chart(ctx18, {
    type: 'bar',
    data: {
        labels: ['Class 1', 'Class 2', 'Class 3', 'Class 4'],
        datasets: [{
            type: 'bar',
            label: 'Late',
            data: [10, 20, 30, 40],
            borderColor: 'rgb(255, 99, 132)',
            backgroundColor: 'rgba(255, 99, 132)'
        }, {
            type: 'bar',
            label: 'Present',
            data: [50, 50, 50, 50],
            borderColor: 'rgb(255, 159, 64)',
            backgroundColor: 'rgba(255, 159, 64)'
        }, {
            type: 'bar',
            label: 'Absent',
            data: [50, 50, 50, 50],
            borderColor: 'rgb(255, 205, 86)',
            backgroundColor: 'rgba(255, 205, 86)',
        }, {
            type: 'bar',
            label: 'Sick Leave',
            data: [50, 50, 50, 50],
            borderColor: 'rgb(75, 192, 192)',
            backgroundColor: 'rgba(75, 192, 192)',
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

var ctx19 = document.getElementById('attendance-chart-2');
var myChart19 = new Chart(ctx19, {
    type: 'bar',
    data: {
        labels: ['Teacher 1', 'Teacher 2', 'Teacher 3', 'Teacher 4'],
        datasets: [{
            type: 'bar',
            label: 'Present',
            data: [10, 20, 30, 40],
            borderColor: 'rgb(255, 99, 132)',
            backgroundColor: 'rgba(255, 99, 132)'
        }, {
            type: 'bar',
            label: 'Absent',
            data: [50, 50, 50, 50],
            borderColor: 'rgb(255, 159, 64)',
            backgroundColor: 'rgba(255, 159, 64)'
        }, {
            type: 'bar',
            label: 'Holiday',
            data: [50, 50, 50, 50],
            borderColor: 'rgb(255, 205, 86)',
            backgroundColor: 'rgba(255, 205, 86)',
        }, {
            type: 'bar',
            label: 'Halfday',
            data: [50, 50, 50, 50],
            borderColor: 'rgb(75, 192, 192)',
            backgroundColor: 'rgba(75, 192, 192)',
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});


var ctx20 = document.getElementById('attendance-chart-3');
var myChart20 = new Chart(ctx20, {
    type: 'bar',
    data: {
        labels: ['Teacher 1', 'Teacher 2'],
        datasets: [{
            type: 'bar',
            label: 'Staff Present',
            data: [10, 20],
            borderColor: 'rgb(255, 99, 132)',
            backgroundColor: 'rgba(255, 99, 132)'
        }, {
            type: 'bar',
            label: 'Staff Absent',
            data: [50, 50],
            borderColor: 'rgb(255, 159, 64)',
            backgroundColor: 'rgba(255, 159, 64)'
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

// LMS Chart
var ctx21 = document.getElementById('lms-chart-1');
var myChart21 = new Chart(ctx21, {
    type: 'bar',
    data: {
        labels: ['Advance Computer', 'Art and Craft', 'English', 'General Knowledge','Hindi', 'Science' , 'Tutorial Class'],
        datasets: [{
            type: 'bar',
            label: 'Category',
            data: [10, 20, 40 , 90 , 50 , 32 ,78],
            borderColor: 'rgb(255, 99, 132)',
            backgroundColor: 'rgba(255, 99, 132)'
        }, {
            type: 'bar',
            label: 'Question',
            data: [50, 50 , 50 , 50 ,50, 83 ,125 ],
            borderColor: 'rgb(255, 159, 64)',
            backgroundColor: 'rgba(255, 159, 64)'
        },{
            type: 'bar',
            label: 'Quiz',
            data: [50, 50, 47 , 35 ,15, 66 , 77],
            borderColor: 'rgb(165, 159, 64)',
            backgroundColor: 'rgba(165, 159, 64)'
        },{
            type: 'bar',
            label: 'Assignment',
            data: [50, 50 , 38, 25, 71 , 99 ,100],
            borderColor: 'rgb(189, 159, 64)',
            backgroundColor: 'rgba(189, 159, 64)'
        },{
            type: 'bar',
            label: 'Workshop',
            data: [50, 50 , 46, 87, 100 , 14, 61],
            borderColor: 'rgb(78, 159, 64)',
            backgroundColor: 'rgba(78, 159, 64)'
        }
    ]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});