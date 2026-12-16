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

  String get jam => 'Datang ${pendek(jamDatang)} · Pulang ${pendek(jamPulang)}';

  /// "06:48:00" menjadi "06.48"; kosong menjadi tanda pisah.
  static String pendek(String? j) =>
      j == null || j.length < 5 ? '—' : j.substring(0, 5).replaceFirst(':', '.');
}
