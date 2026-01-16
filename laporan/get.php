<?php
require_once "../config/database.php";
require_once "../response.php";

$sql = "
SELECT 
        p.perawatan_id,
        p.tanggal_perawatan,
        p.jenis_perawatan,
        p.keterangan,
        h.id_hewan,
        h.nama_hewan,
        d.nama_dokter
FROM perawatan p
JOIN hewan h ON p.id_hewan = h.id_hewan
JOIN dokter d ON p.dokter_id = d.dokter_id
ORDER BY p.tanggal_perawatan DESC
";

$result = mysqli_query($conn, $sql);

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
}

response(true, "Data laporan perawatan", $data);
