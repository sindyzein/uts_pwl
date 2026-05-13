<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Data Mahasiswa</title>
    <!-- Load jQuery dari CDN -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <style>
        /* CSS Aesthetic Brutalism */
        :root {
            --bg-color: #e0e0e0;
            --text-color: #111;
            --border-color: #111;
            --accent-color: #ff3c00; 
        }

        body {
            font-family: system-ui, -apple-system, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            margin: 0;
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .container {
            width: 100%;
            max-width: 800px;
        }

        .massive-title {
            font-size: clamp(3rem, 8vw, 5rem);
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: -2px;
            line-height: 0.9;
            margin: 0 0 30px 0;
            text-align: left;
            border-bottom: 8px solid var(--border-color);
            padding-bottom: 10px;
        }

        .card {
            background: #fff;
            border: 4px solid var(--border-color);
            box-shadow: 12px 12px 0px var(--border-color);
            padding: 40px;
            margin-bottom: 60px;
        }

        .card h2 {
            font-size: 2rem;
            font-weight: 800;
            text-transform: uppercase;
            margin-top: 0;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            font-weight: 800;
            font-size: 1.1rem;
            text-transform: uppercase;
            display: block;
            margin-bottom: 8px;
        }

        input[type="text"] {
            width: 100%;
            padding: 16px;
            font-size: 1.2rem;
            font-family: monospace;
            border: 3px solid var(--border-color);
            box-sizing: border-box;
            background-color: #f4f4f4;
            transition: all 0.2s;
        }

        input[type="text"]:focus {
            outline: none;
            background-color: #fff;
            box-shadow: 4px 4px 0px var(--accent-color);
            border-color: var(--accent-color);
        }

        button#btnSimpan {
            background-color: var(--accent-color);
            color: #fff;
            font-size: 1.4rem;
            font-weight: 900;
            text-transform: uppercase;
            padding: 18px 30px;
            border: 4px solid var(--border-color);
            box-shadow: 8px 8px 0px var(--border-color);
            cursor: pointer;
            width: 100%;
            transition: transform 0.1s, box-shadow 0.1s;
        }

        button#btnSimpan:active {
            transform: translate(8px, 8px);
            box-shadow: 0px 0px 0px var(--border-color);
        }

        /* Tabel Styling */
        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border: 4px solid var(--border-color);
            background-color: #fff;
        }

        th, td {
            padding: 18px;
            text-align: left;
            border: 3px solid var(--border-color);
            font-size: 1.1rem;
        }

        th {
            background-color: var(--border-color);
            color: #fff;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        tr:nth-child(even) td {
            background-color: #f4f4f4;
        }
        
        tr:hover td {
            background-color: #fff0eb;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1 class="massive-title">Data<br>Mahasiswa.</h1>

        <div class="card">
            <h2>+ Input Baru</h2>
            <div class="form-group">
                <label>Nama Mahasiswa</label>
                <input type="text" id="nama" autocomplete="off" placeholder="MASUKKAN NAMA LENGKAP">
            </div>

            <div class="form-group">
                <label>Program Studi</label>
                <input type="text" id="prodi" autocomplete="off" placeholder="MASUKKAN PROGRAM STUDI">
            </div>

            <button id="btnSimpan">Simpan Data</button>
        </div>

        <div class="card">
            <h2>> Direktori Data</h2>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th width="10%">ID</th>
                            <th width="45%">Nama</th>
                            <th width="45%">Program Studi</th>
                        </tr>
                    </thead>
                    <tbody id="tbody">
                        <!-- Data dari database akan diload ke sini oleh AJAX -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
    $(document).ready(function() {
        
        // Panggil fungsi loadData() saat halaman pertama kali dibuka
        loadData();

        // --- Fungsi GET Data ---
        function loadData() {
            $.ajax({
                url: "<?= base_url('mahasiswa/getData') ?>",
                method: "GET",
                dataType: "json",
                success: function(response) {
                    let html = "";
                    response.forEach(function(row) {
                        html += "<tr>";
                        html += "<td><strong>#" + row.id + "</strong></td>";
                        html += "<td>" + row.nama + "</td>";
                        html += "<td>" + row.prodi + "</td>";
                        html += "</tr>";
                    });
                    $("#tbody").html(html);
                }
            });
        }

        // --- Fungsi SIMPAN Data ---
        $("#btnSimpan").click(function() {
            let namaVal = $("#nama").val();
            let prodiVal = $("#prodi").val();

            if (namaVal == "" || prodiVal == "") {
                alert("NAMA DAN PRODI HARUS DIISI!");
                return;
            }

            $.ajax({
                url: "<?= base_url('mahasiswa/simpan') ?>",
                method: "POST",
                data: {
                    nama: namaVal,
                    prodi: prodiVal
                },
                success: function(res) {
                    if (res.status === "success") {
                        // Animasi tombol sebentar untuk UX
                        let btn = $("#btnSimpan");
                        let originalText = btn.text();
                        btn.text("BERHASIL!");
                        btn.css("background-color", "#000");
                        
                        setTimeout(function() {
                            btn.text(originalText);
                            btn.css("background-color", "var(--accent-color)");
                        }, 1500);

                        loadData(); 
                        
                        $("#nama").val("").focus();
                        $("#prodi").val("");
                    }
                }
            });
        });

    });
    </script>

</body>
</html>