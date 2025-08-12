<!DOCTYPE html>
<html>

<head>
    <title>Cetak Gabungan</title>
    <style>
        /* Define page breaks between sections */
        .page-break {
            page-break-after: always;
        }
        
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
    </style>
</head>

<body>
    <!-- First page: Certificate -->
    <div class="certificate-page">
        @include('mentor.cetak', ['sertifikat' => $sertifikat])
    </div>
    
    <!-- Page break -->
    <div class="page-break"></div>
    
    <!-- Second page: Evaluation -->
    <div class="evaluation-page">
        @include('penilaian.cetak', ['sertifikat' => $sertifikat, 'penilaians' => $penilaians])
    </div>
</body>

</html>