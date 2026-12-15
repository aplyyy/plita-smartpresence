import 'package:flutter/material.dart';

import '../../core/config.dart';
import '../../models/kehadiran.dart';
import '../../services/api.dart';

enum _FilterRiwayat { semua, hadir, sakit, izin, alpa }

class RiwayatScreen extends StatefulWidget {
  const RiwayatScreen({super.key});

  @override
  State<RiwayatScreen> createState() => _RiwayatScreenState();
}

class _RiwayatScreenState extends State<RiwayatScreen> {
  DateTime _bulan = DateTime(DateTime.now().year, DateTime.now().month);
  List<Kehadiran> _daftar = const [];
  bool _memuat = true;
  String? _galat;
  _FilterRiwayat _filter = _FilterRiwayat.semua;

  String get _kunci => '${_bulan.year}-${_bulan.month.toString().padLeft(2, '0')}';

  @override
  void initState() {
    super.initState();
    _muat();
  }

  Future<void> _muat({bool tampilkanLoading = true}) async {
    final kunciDiminta = _kunci;
    if (tampilkanLoading && mounted) {
      setState(() {
        _memuat = true;
        _galat = null;
      });
    }
    try {
      final hasil = [
        for (final j in await Api.ambil('/siswa/riwayat?bulan=$kunciDiminta') as List)
          Kehadiran.dariJson(j as Map<String, dynamic>),
      ];
      if (!mounted || kunciDiminta != _kunci) return;
      setState(() {
        _daftar = hasil;
        _galat = null;
        _memuat = false;
      });
    } on GagalApi catch (e) {
      if (!mounted || kunciDiminta != _kunci) return;
      setState(() {
        _galat = e.pesan;
        _memuat = false;
      });
    } catch (_) {
      if (!mounted || kunciDiminta != _kunci) return;
      setState(() {
        _galat = 'Gagal memuat riwayat kehadiran.';
        _memuat = false;
      });
    }
  }

  void _geser(int langkah) {
    setState(() {
      _bulan = DateTime(_bulan.year, _bulan.month + langkah);
      _daftar = const [];
      _filter = _FilterRiwayat.semua;
    });
    _muat();
  }

  List<Kehadiran> get _tersaring {
    if (_filter == _FilterRiwayat.semua) return _daftar;
    final target = _filter.name;
    return _daftar.where((k) => k.status?.toLowerCase() == target).toList();
  }

  @override
  Widget build(BuildContext context) {
    final labelBulan = _namaBulan(_bulan);
    final hitung = _hitungRingkasan(_daftar);
    final tampil = _tersaring;

    return RefreshIndicator(
      color: merah,
      onRefresh: () => _muat(tampilkanLoading: false),
      child: ListView(
        physics: const AlwaysScrollableScrollPhysics(),
        padding: const EdgeInsets.fromLTRB(16, 16, 16, 28),
        children: [
          _HeaderBulanHero(
            labelBulan: labelBulan,
            hitung: hitung,
            total: _daftar.length,
            memuat: _memuat,
            onSebelumnya: () => _geser(-1),
            onBerikutnya: () => _geser(1),
            onSegarkan: () => _muat(tampilkanLoading: false),
          ),
          const SizedBox(height: 14),
          if (_memuat)
            const Padding(
              padding: EdgeInsets.symmetric(vertical: 64),
              child: Center(child: CircularProgressIndicator(color: merah)),
            )
          else if (_galat != null && _daftar.isEmpty)
            Padding(
              padding: const EdgeInsets.symmetric(vertical: 48, horizontal: 16),
              child: Column(
                children: [
                  Icon(Icons.cloud_off_outlined, size: 48, color: Colors.grey.shade500),
                  const SizedBox(height: 12),
                  Text(
                    _galat!,
                    textAlign: TextAlign.center,
                    style: const TextStyle(fontSize: 15),
                  ),
                  const SizedBox(height: 16),
                  FilledButton.icon(
                    style: FilledButton.styleFrom(backgroundColor: merah),
                    onPressed: _muat,
                    icon: const Icon(Icons.refresh),
                    label: const Text('Coba Lagi'),
                  ),
                ],
              ),
            )
          else ...[
            _KartuRingkasanBulan(hitung: hitung),
            const SizedBox(height: 12),
            SingleChildScrollView(
              scrollDirection: Axis.horizontal,
              child: Row(
                children: [
                  for (final item in const [
                    (_FilterRiwayat.semua, 'Semua'),
                    (_FilterRiwayat.hadir, 'Hadir'),
                    (_FilterRiwayat.sakit, 'Sakit'),
                    (_FilterRiwayat.izin, 'Izin'),
                    (_FilterRiwayat.alpa, 'Alpa'),
                  ])
                    Padding(
                      padding: const EdgeInsets.only(right: 8),
                      child: ChoiceChip(
                        label: Text(item.$2),
                        selected: _filter == item.$1,
                        selectedColor: merah.withValues(alpha: 0.14),
                        backgroundColor: Colors.white,
                        side: BorderSide(
                          color: _filter == item.$1 ? merah : const Color(0xFFDAD4CB),
                        ),
                        labelStyle: TextStyle(
                          color: _filter == item.$1 ? merah : Colors.black87,
                          fontWeight: _filter == item.$1 ? FontWeight.w700 : FontWeight.w500,
                        ),
                        showCheckmark: false,
                        onSelected: (_) => setState(() => _filter = item.$1),
                      ),
                    ),
                ],
              ),
            ),
            const SizedBox(height: 12),
            if (_daftar.isEmpty)
              Container(
                padding: const EdgeInsets.symmetric(vertical: 44, horizontal: 20),
                decoration: BoxDecoration(
                  color: Colors.white,
                  borderRadius: BorderRadius.circular(18),
                  border: Border.all(color: const Color(0xFFE0DBD3)),
                ),
                child: Column(
                  children: [
                    Icon(Icons.event_note_outlined, size: 44, color: Colors.grey.shade400),
                    const SizedBox(height: 10),
                    Text(
                      'Belum ada data kehadiran di $labelBulan.',
                      textAlign: TextAlign.center,
                      style: const TextStyle(color: Colors.black54, fontSize: 14),
                    ),
                  ],
                ),
              )
            else if (tampil.isEmpty)
              Container(
                padding: const EdgeInsets.symmetric(vertical: 36, horizontal: 20),
                decoration: BoxDecoration(
                  color: Colors.white,
                  borderRadius: BorderRadius.circular(18),
                  border: Border.all(color: const Color(0xFFE0DBD3)),
                ),
                child: const Text(
                  'Tidak ada catatan kehadiran untuk status ini.',
                  textAlign: TextAlign.center,
                  style: TextStyle(color: Colors.black54, fontSize: 14),
                ),
              )
            else
              for (final k in tampil) ...[
                _KartuRiwayat(kehadiran: k),
                const SizedBox(height: 10),
              ],
          ],
        ],
      ),
    );
  }
}

class _HeaderBulanHero extends StatelessWidget {
  const _HeaderBulanHero({
    required this.labelBulan,
    required this.hitung,
    required this.total,
    required this.memuat,
    required this.onSebelumnya,
    required this.onBerikutnya,
    required this.onSegarkan,
  });

  final String labelBulan;
  final _RingkasanBulan hitung;
  final int total;
  final bool memuat;
  final VoidCallback onSebelumnya;
  final VoidCallback onBerikutnya;
  final VoidCallback onSegarkan;

  @override
  Widget build(BuildContext context) {
    final rasio = total == 0 ? 0.0 : hitung.hadir / total;
    final persen = (rasio * 100).round();

    return Container(
      decoration: BoxDecoration(
        gradient: const LinearGradient(
          colors: [merah, Color(0xFF8B0608)],
          begin: Alignment.topLeft,
          end: Alignment.bottomRight,
        ),
        borderRadius: BorderRadius.circular(20),
        boxShadow: [
          BoxShadow(
            color: merah.withValues(alpha: 0.24),
            blurRadius: 16,
            offset: const Offset(0, 6),
          ),
        ],
      ),
      clipBehavior: Clip.antiAlias,
      child: Stack(
        children: [
          Positioned(
            right: -28,
            top: -28,
            child: Container(
              width: 110,
              height: 110,
              decoration: BoxDecoration(
                shape: BoxShape.circle,
                color: Colors.white.withValues(alpha: 0.08),
              ),
            ),
          ),
          Padding(
            padding: const EdgeInsets.fromLTRB(16, 14, 16, 18),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  children: [
                    _TombolBulan(ikon: Icons.chevron_left, tooltip: 'Bulan sebelumnya', onTap: onSebelumnya),
                    Expanded(
                      child: Text(
                        labelBulan,
                        textAlign: TextAlign.center,
                        style: const TextStyle(
                          color: Colors.white,
                          fontSize: 16,
                          fontWeight: FontWeight.w700,
                        ),
                      ),
                    ),
                    _TombolBulan(ikon: Icons.chevron_right, tooltip: 'Bulan berikutnya', onTap: onBerikutnya),
                    const SizedBox(width: 6),
                    _TombolBulan(ikon: Icons.refresh_rounded, tooltip: 'Muat ulang', onTap: onSegarkan),
                  ],
                ),
                const SizedBox(height: 16),
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Text(
                      memuat
                          ? 'Memuat ringkasan...'
                          : total == 0
                              ? 'Belum ada catatan bulan ini'
                              : 'Hadir ${hitung.hadir} dari $total hari tercatat',
                      style: const TextStyle(color: Colors.white, fontSize: 13),
                    ),
                    if (!memuat && total > 0)
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 3),
                        decoration: BoxDecoration(
                          color: Colors.white.withValues(alpha: 0.2),
                          borderRadius: BorderRadius.circular(999),
                        ),
                        child: Text(
                          '$persen%',
                          style: const TextStyle(
                            color: Colors.white,
                            fontSize: 12,
                            fontWeight: FontWeight.w700,
                          ),
                        ),
                      ),
                  ],
                ),
                const SizedBox(height: 8),
                ClipRRect(
                  borderRadius: BorderRadius.circular(999),
                  child: LinearProgressIndicator(
                    value: memuat ? null : rasio,
                    minHeight: 7,
                    backgroundColor: Colors.white.withValues(alpha: 0.22),
                    valueColor: const AlwaysStoppedAnimation<Color>(Colors.white),
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}

class _TombolBulan extends StatelessWidget {
  const _TombolBulan({required this.ikon, required this.tooltip, required this.onTap});

  final IconData ikon;
  final String tooltip;
  final VoidCallback onTap;

  @override
  Widget build(BuildContext context) {
    return Material(
      color: Colors.white.withValues(alpha: 0.16),
      borderRadius: BorderRadius.circular(10),
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(10),
        child: Tooltip(
          message: tooltip,
          child: SizedBox(
            width: 34,
            height: 34,
            child: Icon(ikon, color: Colors.white, size: 20),
          ),
        ),
      ),
    );
  }
}

class _RingkasanBulan {
  const _RingkasanBulan({
    required this.hadir,
    required this.sakit,
    required this.izin,
    required this.alpa,
  });

  final int hadir;
  final int sakit;
  final int izin;
  final int alpa;
}

_RingkasanBulan _hitungRingkasan(List<Kehadiran> daftar) {
  var hadir = 0;
  var sakit = 0;
  var izin = 0;
  var alpa = 0;

  for (final k in daftar) {
    switch (k.status?.toLowerCase()) {
      case 'hadir':
        hadir++;
      case 'sakit':
        sakit++;
      case 'izin':
        izin++;
      case 'alpa':
        alpa++;
    }
  }
  return _RingkasanBulan(hadir: hadir, sakit: sakit, izin: izin, alpa: alpa);
}

class _KartuRingkasanBulan extends StatelessWidget {
  const _KartuRingkasanBulan({required this.hitung});

  final _RingkasanBulan hitung;

  @override
  Widget build(BuildContext context) {
    final item = [
      ('Hadir', hitung.hadir, Colors.green.shade700, Colors.green.shade50),
      ('Sakit', hitung.sakit, Colors.orange.shade800, Colors.orange.shade50),
      ('Izin', hitung.izin, Colors.blue.shade700, Colors.blue.shade50),
      ('Alpa', hitung.alpa, merah, merah.withValues(alpha: 0.10)),
    ];

    return Row(
      children: [
        for (var i = 0; i < item.length; i++) ...[
          Expanded(
            child: Container(
              padding: const EdgeInsets.symmetric(vertical: 12, horizontal: 6),
              decoration: BoxDecoration(
                color: Colors.white,
                borderRadius: BorderRadius.circular(14),
                border: Border.all(color: const Color(0xFFE0DBD3)),
              ),
              child: Column(
                mainAxisSize: MainAxisSize.min,
                children: [
                  Container(
                    padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 3),
                    decoration: BoxDecoration(
                      color: item[i].$4,
                      borderRadius: BorderRadius.circular(999),
                    ),
                    child: Text(
                      '${item[i].$2}',
                      style: TextStyle(
                        fontSize: 17,
                        fontWeight: FontWeight.w800,
                        color: item[i].$3,
                      ),
                    ),
                  ),
                  const SizedBox(height: 5),
                  Text(
                    item[i].$1,
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                    style: const TextStyle(
                      fontSize: 11.5,
                      fontWeight: FontWeight.w600,
                      color: Colors.black54,
                    ),
                  ),
                ],
              ),
            ),
          ),
          if (i < item.length - 1) const SizedBox(width: 8),
        ],
      ],
    );
  }
}

class _KartuRiwayat extends StatelessWidget {
  const _KartuRiwayat({required this.kehadiran});

  final Kehadiran kehadiran;

  @override
  Widget build(BuildContext context) {
    final gaya = _gayaStatus(kehadiran.status);
    final dt = kehadiran.tanggal == null ? null : DateTime.tryParse(kehadiran.tanggal!);

    return Container(
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        border: Border.all(color: const Color(0xFFE0DBD3)),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.03),
            blurRadius: 8,
            offset: const Offset(0, 3),
          ),
        ],
      ),
      child: Row(
        children: [
          Container(
            width: 50,
            padding: const EdgeInsets.symmetric(vertical: 8),
            decoration: BoxDecoration(
              color: gaya.latar,
              borderRadius: BorderRadius.circular(12),
            ),
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                Text(
                  dt != null ? '${dt.day}' : '-',
                  style: TextStyle(
                    fontSize: 18,
                    fontWeight: FontWeight.w800,
                    color: gaya.teks,
                    height: 1.1,
                  ),
                ),
                const SizedBox(height: 2),
                Text(
                  dt != null ? _daftarBulanSingkat[dt.month - 1].toUpperCase() : '',
                  style: TextStyle(
                    fontSize: 10.5,
                    fontWeight: FontWeight.w700,
                    color: gaya.teks.withValues(alpha: 0.85),
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  _formatTanggal(kehadiran.tanggal),
                  style: const TextStyle(
                    fontSize: 14.5,
                    fontWeight: FontWeight.w700,
                    color: Color(0xFF1F1B18),
                  ),
                ),
                const SizedBox(height: 6),
                Wrap(
                  spacing: 12,
                  runSpacing: 4,
                  children: [
                    _JamInfo(
                      ikon: Icons.login_rounded,
                      label: 'Datang ${_ringkasJam(kehadiran.jamDatang)}',
                    ),
                    _JamInfo(
                      ikon: Icons.logout_rounded,
                      label: 'Pulang ${_ringkasJam(kehadiran.jamPulang)}',
                    ),
                  ],
                ),
              ],
            ),
          ),
          const SizedBox(width: 8),
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
            decoration: BoxDecoration(
              color: gaya.latar,
              borderRadius: BorderRadius.circular(999),
            ),
            child: Row(
              mainAxisSize: MainAxisSize.min,
              children: [
                Icon(gaya.ikon, size: 13, color: gaya.teks),
                const SizedBox(width: 4),
                Text(
                  gaya.label,
                  style: TextStyle(
                    fontSize: 12,
                    fontWeight: FontWeight.w700,
                    color: gaya.teks,
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}

class _JamInfo extends StatelessWidget {
  const _JamInfo({required this.ikon, required this.label});

  final IconData ikon;
  final String label;

  @override
  Widget build(BuildContext context) {
    return Row(
      mainAxisSize: MainAxisSize.min,
      children: [
        Icon(ikon, size: 14, color: Colors.black45),
        const SizedBox(width: 4),
        Text(
          label,
          style: const TextStyle(fontSize: 12.5, color: Colors.black54),
        ),
      ],
    );
  }
}

class _GayaStatus {
  const _GayaStatus({
    required this.label,
    required this.teks,
    required this.latar,
    required this.ikon,
  });

  final String label;
  final Color teks;
  final Color latar;
  final IconData ikon;
}

_GayaStatus _gayaStatus(String? status) => switch (status?.toLowerCase()) {
      'hadir' => _GayaStatus(
          label: 'Hadir',
          teks: Colors.green.shade800,
          latar: Colors.green.shade50,
          ikon: Icons.check_circle_outline_rounded,
        ),
      'sakit' => _GayaStatus(
          label: 'Sakit',
          teks: Colors.orange.shade900,
          latar: Colors.orange.shade50,
          ikon: Icons.healing_outlined,
        ),
      'izin' => _GayaStatus(
          label: 'Izin',
          teks: Colors.blue.shade800,
          latar: Colors.blue.shade50,
          ikon: Icons.event_available_outlined,
        ),
      'alpa' => _GayaStatus(
          label: 'Alpa',
          teks: merah,
          latar: merah.withValues(alpha: 0.12),
          ikon: Icons.cancel_outlined,
        ),
      _ => _GayaStatus(
          label: status ?? '-',
          teks: Colors.grey.shade800,
          latar: Colors.grey.shade200,
          ikon: Icons.help_outline_rounded,
        ),
    };

const _daftarBulan = [
  'Januari',
  'Februari',
  'Maret',
  'April',
  'Mei',
  'Juni',
  'Juli',
  'Agustus',
  'September',
  'Oktober',
  'November',
  'Desember',
];

const _daftarBulanSingkat = [
  'Jan',
  'Feb',
  'Mar',
  'Apr',
  'Mei',
  'Jun',
  'Jul',
  'Agu',
  'Sep',
  'Okt',
  'Nov',
  'Des',
];

const _daftarHari = [
  'Senin',
  'Selasa',
  'Rabu',
  'Kamis',
  'Jumat',
  'Sabtu',
  'Minggu',
];

String _namaBulan(DateTime dt) => '${_daftarBulan[dt.month - 1]} ${dt.year}';

String _formatTanggal(String? mentah) {
  if (mentah == null || mentah.isEmpty) return '-';
  final dt = DateTime.tryParse(mentah);
  if (dt == null) return mentah;
  final hari = _daftarHari[dt.weekday - 1];
  final bulan = _daftarBulanSingkat[dt.month - 1];
  return '$hari, ${dt.day} $bulan ${dt.year}';
}

String _ringkasJam(String? jam) {
  if (jam == null || jam.isEmpty) return '-';
  return jam.length >= 5 ? jam.substring(0, 5) : jam;
}
