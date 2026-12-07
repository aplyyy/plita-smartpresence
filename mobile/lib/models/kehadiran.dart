class Kehadiran {
  Kehadiran.dariJson(Map<String, dynamic> j)
      : idSiswa = j['id_siswa'] as int?,
        nama = j['nama'] as String?,
        tanggal = j['tanggal'] as String?,
        status = j['status'] as String?,
        jamDatang = j['jam_datang'] as String?,
        jamPulang = j['jam_pulang'] as String?;

  final int? idSiswa;
  final String? nama, tanggal, status, jamDatang, jamPulang;

  String get jam => 'Datang ${jamDatang ?? '-'}  ·  Pulang ${jamPulang ?? '-'}';
}
