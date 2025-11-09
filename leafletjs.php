<?php
$conn = mysqli_connect("localhost", "root", "", "pgweb9");

$q = mysqli_query($conn, "SELECT * FROM penduduk");
$data = [];
while ($row = mysqli_fetch_assoc($q)) {
    $data[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Web GIS - Kecamatan Yogyakarta</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <style>
        :root {
            --tosca: #40E0D0;
            --bg: #f6fbfb;
            --card: #ffffff;
            --muted: #6b7280;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Poppins", "Segoe UI", Roboto, Arial, sans-serif;
            background: var(--bg);
            color: #1f2937;
            -webkit-font-smoothing: antialiased;
        }

        header {
            background: linear-gradient(135deg, rgba(64, 224, 208, 0.95), rgba(6, 182, 169, 0.95));
            color: #06343a;
            padding: 18px 22px;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: 0 4px 20px rgba(6, 42, 44, 0.08);
        }

        header .brand {
            display: flex;
            flex-direction: column;
            line-height: 1;
        }

        header h1 {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
            color: #022d2b;
        }

        header p {
            margin: 0;
            font-size: 13px;
            color: rgba(2, 45, 43, 0.9);
            opacity: 0.9;
        }

        .table-container {
            margin-top: 10px;
            height: 600px;
            overflow-y: scroll;
            border-radius: 18px;
            background: white;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        }

        #map {
            margin-top: 10px;
            width: 100%;
            height: 600px;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);   
        }

        .container {
            display: flex;
            gap: 20px;
            padding: 22px;
            align-items: flex-start;
            justify-content: space-between;
        }

        .table-card {
            flex: 1 1 420px;
            max-width: 46%;
            background: var(--card);
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(8, 15, 16, 0.06);
            padding: 14px;
            height: 600px;
            overflow: auto;
        }

        .table-card h2 {
            margin: 0 0 10px 0;
            font-size: 16px;
            color: #073233;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        th,
        td {
            padding: 10px 8px;
            text-align: center;
            border-bottom: 1px solid #eef6f5;
        }

        th {
            position: sticky;
            top: 0;
            background: linear-gradient(0deg, #e8fffb, #ffffff);
            color: #0b4b47;
            font-weight: 600;
            z-index: 2;
        }

        tr:hover td {
            background: #f1fbfa;
        }

        .map-card {
            flex: 1 1 520px;
            max-width: 52%;
            height: 600px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 18px rgba(8, 15, 16, 0.06);
            background: #e6f9f6;
            position: relative;
        }

        footer {
            text-align: center;
            padding: 14px;
            color: var(--muted);
            font-size: 13px;
        }

        @media (max-width: 1000px) {
            .container {
                flex-direction: column;
                padding: 14px;
            }

            .table-card,
            .map-card {
                max-width: 100%;
                width: 100%;
            }

            .table-card {
                height: 360px;
            }

            .map-card {
                height: 420px;
            }
        }

        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.18);
            font-weight: 600;
            color: #043231;
            box-shadow: 0 2px 8px rgba(2, 40, 38, 0.06);
        }

    </style>
</head>

<header>
    <div
        style="width:46px;height:46px;border-radius:10px;background:#ffffff33;display:flex;align-items:center;justify-content:center;">

        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" style="transform:translateY(1px)">
            <rect x="2" y="3" width="20" height="14" rx="2" fill="#fff" opacity="0.13" />
            <path d="M3 17l3-3 4 4 6-6 5 5" stroke="#fff" stroke-width="1.2" stroke-linecap="round"
                stroke-linejoin="round" />
        </svg>
    </div>
    <div class="brand">
        <h1>Web GIS — Kecamatan Yogyakarta</h1>
        <p class="badge">Sumber data: database <strong>penduduk</strong></p>
    </div>
</header>

<body>
    <div class="container-fluid">
        <div class="row g-4">

            <div class="col-md-5">
                <div class="table-container bg-white shadow-sm p-3">
                    <h5 class="mb-3 fw-bold">Daftar Kecamatan & Koordinat</h5>
                    <table class="table table-bordered table-hover align-middle">
                        <thead>
                            <tr class="text-center">
                                <th>No</th>
                                <th>Kecamatan</th>
                                <th>Latitude</th>
                                <th>Longitude</th>
                                <th>Luas</th>
                                <th>Penduduk</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($data as $d): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= $d['kecamatan']; ?></td>
                                    <td><?= $d['latitude']; ?></td>
                                    <td><?= $d['longitude']; ?></td>
                                    <td><?= $d['luas']; ?> km²</td>
                                    <td><?= $d['jumlah_penduduk']; ?> jiwa</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-md-7">
                <div id="map" class="shadow-sm"></div>
            </div>

        </div>
    </div>

    <footer>
        &copy;Rahajeng Sekar Kinanhti | NIM 24/544783/SV/25529
    </footer>

    <script>
        var data = <?php echo json_encode($data); ?>;

        var map = L.map('map').setView([-7.8014, 110.3640], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19
        }).addTo(map);

        var bounds = [];
        data.forEach(function (item) {
            var lat = parseFloat(item.latitude);
            var lon = parseFloat(item.longitude);

            var marker = L.marker([lat, lon]).addTo(map);

            var popupContent = `
    <div class="card shadow-sm" style="min-width:200px; border-radius:10px;">
        <div class="card-body p-2">
            <h6 class="card-title mb-1 fw-bold text-center" style="color:#00a99d;">${item.kecamatan}</h6>
            <hr class="my-2">
            <p class="mb-1" style="font-size:13px;">🌐 Koordinat: <strong>${lat.toFixed(4)}, ${lon.toFixed(4)}</strong></p>
            <p class="mb-1" style="font-size:13px;">🗺️ Luas: <strong>${item.luas} km²</strong></p>
            <p class="mb-0" style="font-size:13px;">👥 Penduduk: <strong>${item.jumlah_penduduk} jiwa</strong></p>
        </div>
    </div>`;

            marker.bindPopup(popupContent);

            marker.on('mouseover', () => marker.openPopup());
            marker.on('mouseout', () => marker.closePopup());

            bounds.push([lat, lon]);
        });

        map.fitBounds(bounds);
    </script>

</body>

</html>