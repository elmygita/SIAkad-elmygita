<!DOCTYPE html>
<html>
<head>
    <title>Dashboard SIAKAD</title>

    <!-- CHART JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>

        body{
            font-family: Arial;
            padding: 30px;
            background-color: #f5f5f5;
        }

        h1{
            text-align: center;
            margin-bottom: 40px;
        }

        .container{
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
        }

        .chart-box{
            background: white;
            padding: 20px;
            border-radius: 10px;
            width: 500px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

    </style>

</head>
<body>

    <h1>Dashboard SIAKAD</h1>

    <div class="container">

        <!-- BAR CHART PRODI -->
        <div class="chart-box">

            <h3>
                Jumlah Mahasiswa Tiap Prodi
            </h3>

            <canvas id="chartProdi"></canvas>

        </div>

        <!-- PIE CHART TAMBAHAN -->
        <div class="chart-box">

            <h3>
                Status Mahasiswa
            </h3>

            <canvas id="chartStatusS"></canvas>

        </div>

    </div>

<script>

    // BAR CHART PRODI
    new Chart(document.getElementById('chartProdi'), {

        type: 'bar',

        data: {

            labels: [
                'Informatika',
                'Sistem Informasi',
                'Teknik Industri',
                'Data Sains'
            ],

            datasets: [{

                label: 'Jumlah Mahasiswa',

                data: [120, 90, 75, 60],

                borderWidth: 1

            }]
        },

        options: {
            responsive: true
        }

    });

    // PIE CHART STATUS
    new Chart(document.getElementById('chartStatus'), {

        type: 'pie',

        data: {

            labels: @json($statusLabels),

            datasets: [{

                label: 'Status Mahasiswa',

                data: @json($statusTotals)

            }]
        },

        options: {
            responsive: true
        }

    });
    
</script>

</body>
</html>