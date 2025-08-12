<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - SIMGANG</title>
    <link rel="stylesheet" href="{{ asset('css/register.css') }}" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="icon" href="favicon.ico" type="image/x-icon" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f5f7ff;
            margin: 0;
        }
        
        .login-container {
            display: flex;
            width: 90%;
            max-width: 1100px;
            height: 85%;
            max-height: 700px;
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
        }
        
        .left-box {
            width: 50%;
            background: linear-gradient(135deg, #4568dc, #6157ff);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .left-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><rect fill="none" width="100" height="100"/><path fill="rgba(255,255,255,0.03)" d="M0 0L100 0 100 100 0 100Z"/></svg>');
            opacity: 0.1;
        }
        
        .left-box h2 {
            margin-bottom: 24px;
            font-size: 28px;
            font-weight: 600;
            position: relative;
        }
        
        .left-box h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 40px;
            height: 3px;
            background-color: rgba(255, 255, 255, 0.6);
            border-radius: 2px;
        }
        
        .left-box p {
            font-size: 15px;
            line-height: 1.6;
            font-weight: 300;
            margin-bottom: 30px;
            max-width: 85%;
        }
        
        .chart-container {
            width: 100%;
            height: 300px;
            margin-top: 20px;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            backdrop-filter: blur(5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.08);
        }
        
        .form-box-container {
            width: 50%;
            padding: 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background-color: #ffffff;
        }
        
        .logo {
            width: 110px;
            margin-bottom: 30px;
            transition: transform 0.3s ease;
        }
        
        .logo:hover {
            transform: scale(1.05);
        }
        
        .form-box-container h2 {
            font-size: 26px;
            margin-bottom: 30px;
            color: #333;
            font-weight: 600;
        }
        
        .input-box {
            width: 100%;
            margin-bottom: 25px;
        }
        
        .input-box label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            color: #555;
            font-weight: 500;
        }
        
        .input-box input, 
        .input-box select {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #e1e5ee;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s;
            color: #333;
            background-color: #f9fafc;
            font-family: 'Poppins', sans-serif;
        }
        
        .input-box input:focus, 
        .input-box select:focus {
            outline: none;
            border-color: #4568dc;
            box-shadow: 0 0 0 3px rgba(69, 104, 220, 0.1);
            background-color: #fff;
        }
        
        .input-box input::placeholder {
            color: #aab2c8;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #4568dc, #6157ff);
            color: white;
            padding: 14px 28px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 16px;
            font-weight: 500;
            letter-spacing: 0.5px;
            width: 100%;
            margin-top: 15px;
            box-shadow: 0 4px 15px rgba(69, 104, 220, 0.2);
            font-family: 'Poppins', sans-serif;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #3755c7, #5048e5);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(69, 104, 220, 0.3);
        }
        
        .btn-primary:active {
            transform: translateY(0);
            box-shadow: 0 2px 10px rgba(69, 104, 220, 0.2);
        }
        
        .register-link {
            margin-top: 20px;
            font-size: 14px;
            color: #666;
            text-align: center;
        }
        
        .register-link a {
            color: #4568dc;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .register-link a:hover {
            color: #3755c7;
            text-decoration: underline;
        }
        
        /* Responsive Design */
        @media (max-width: 992px) {
            .login-container {
                flex-direction: column;
                height: auto;
                max-height: none;
            }
            .left-box, .form-box-container {
                width: 100%;
                padding: 30px;
            }
            .left-box {
                padding-top: 40px;
                padding-bottom: 40px;
            }
            .chart-container {
                height: 250px;
            }
        }
        
        @media (max-width: 576px) {
            .login-container {
                width: 95%;
                border-radius: 15px;
            }
            .left-box, .form-box-container {
                padding: 25px 20px;
            }
            .left-box h2 {
                font-size: 22px;
            }
            .form-box-container h2 {
                font-size: 22px;
                margin-bottom: 20px;
            }
            .chart-container {
                height: 200px;
            }
        }
            .university-logos {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px; /* Jarak antar logo */
            margin-top: 20px; /* Jarak dari kolom login */
            padding-top: 10px;
            
        }

        .uni-logo {
            max-width: 50px; /* Ukuran maksimal logo */
            height: auto;
        }
        .created-by {
            margin-top: 20px; /* Jarak dari logo universitas */
            font-size: 0.9rem;
            color: #777;
            text-align: center;
        }

    </style>
</head>
<body>
    <div class="login-container">
        <div class="left-box">
            <h2>Selamat Datang di SIMGANG</h2>
            <p>Sistem Informasi Magang (SIMGANG) adalah platform untuk menilai kinerja siswa atau mahasiswa selama magang secara efektif dan efisien. Sistem ini menyediakan alat yang akurat, mudah digunakan, dan membantu pembimbing serta institusi dalam proses evaluasi secara transparan dan terstruktur.</p>
            <div class="chart-container">
                <canvas id="myBarChart"></canvas>
            </div>
        </div>
        <div class="form-box-container">
            <img src="{{ asset('images/logo-kominfo.png') }}" alt="Logo Perusahaan" class="logo">
            <h2>Login</h2>
            <form method="POST" id="login-form" action="{{ route('login.process') }}">
                @csrf
                <div class="input-box">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Masukkan username Anda" required />
                </div>
                <div class="input-box">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Masukkan password Anda" required />
                </div>
                <button type="submit" class="btn-primary">Login</button>
                <p class="register-link">
                    Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
                </p>
            </form>
            <!-- Bagian baru untuk keterangan "Dibuat oleh" -->
            <div class="university-logos">
            <div class="created-by">
                <p>Created by : </p>
            </div>
             <!-- Bagian untuk logo universitas -->

                <img src="{{ asset('images/Logo-PNC.png') }}" alt="Logo Politeknik Negeri Cilacap" class="uni-logo">
                <img src="{{ asset('images/logo unnes.png') }}" alt="Logo Universitas Negeri Semarang" class="uni-logo">
                <img src="{{ asset('images/Logo_Telkom_University_potrait.png') }}" alt="Logo Telkom University" class="uni-logo">
            </div>
        </div>
    </div>
</body>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('myBarChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($chartData['labels']); ?>,
                datasets: [{
                    label: <?php echo json_encode($chartData['title']); ?>,
                    data: <?php echo json_encode($chartData['data']); ?>,
                    backgroundColor: generateColors(<?php echo count($chartData['labels']); ?>, 0.6),
                    borderColor: generateColors(<?php echo count($chartData['labels']); ?>, 1),
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            color: '#fff'
                        }
                    }
                },
                scales: {
                    y: { 
                        beginAtZero: true,
                        ticks: {
                            color: 'rgba(255, 255, 255, 0.8)'
                        },
                        grid: {
                            color: 'rgba(255, 255, 255, 0.1)'
                        }
                    },
                    x: {
                        ticks: {
                            color: 'rgba(255, 255, 255, 0.8)'
                        },
                        grid: {
                            color: 'rgba(255, 255, 255, 0.1)'
                        }
                    }
                }
            }
        });

        function generateColors(count, opacity) {
            const colors = [
                'rgba(255, 255, 255, ' + opacity + ')',  // White
                'rgba(173, 216, 230, ' + opacity + ')',  // Light Blue
                'rgba(135, 206, 250, ' + opacity + ')',  // Sky Blue
                'rgba(176, 224, 230, ' + opacity + ')',  // Powder Blue
                'rgba(173, 216, 230, ' + opacity + ')',  // Light Blue
                'rgba(240, 248, 255, ' + opacity + ')',  // Alice Blue
                'rgba(224, 255, 255, ' + opacity + ')',  // Light Cyan
                'rgba(175, 238, 238, ' + opacity + ')'   // Pale Turquoise
            ];
            let generatedColors = [];
            for (let i = 0; i < count; i++) {
                generatedColors.push(colors[i % colors.length]);
            }
            return generatedColors;
        }
    </script>
</body>
</html>