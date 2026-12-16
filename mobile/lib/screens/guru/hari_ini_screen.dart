import 'package:flutter/material.dart';

import '../../core/config.dart';
import '../../models/kehadiran.dart';
import '../../services/api.dart';

enum _FilterStatus { semua, belumAbsen, hadir, sakitIzinAlpa }

class HariIniScreen extends StatefulWidget {
  const HariIniScreen({super.key});

  @override
  State<HariIniScreen> createState() => _HariIniScreenState();
}

class _HariIniScreenState extends State<HariIniScreen> {
  final _cari = TextEditingController();
  List<Kehadiran> _daftar = const [];
  bool _memuat = true;
  String? _galat;
  String _kataKunci = '';
  _FilterStatus _filter = _FilterStatus.semua;

  @override
  void initState() {
    super.initState();
    _muat();
  }

  @override
  void dispose() {
    _cari.dispose();
    super.dispose();
  }

  Future<void> _muat({bool tampilkanLoading = true}) async {
    if (tampilkanLoading && mounted) {
      setState(() {
        _memuat = true;
        _galat = null;
      });
    }
    try {
      final hasil = [
        for (final j in await Api.ambil('/kehadiran/hari-ini') as List)
          Kehadiran.dariJson(j as Map<String, dynamic>),
      ];
      if (!mounted) return;
      setState(() {
        _daftar = hasil;
        _galat = null;
        _memuat = false;
      });
    } on GagalApi catch (e) {
      if (!mounted) return;
      setState(() {
        _galat = e.pesan;
        _memuat = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _galat = 'Gagal memuat data kehadiran.';
        _memuat = false;
      });
    }
  }

  List<Kehadiran> get _tersaring {
    final kunci = _kataKunci.trim().toLowerCase();
    return _daftar.where((k) {
      final cocokNama =
          kunci.isEmpty || (k.nama ?? '').toLowerCase().contains(kunci);
      if (!cocokNama) return false;

      final st = k.status?.toLowerCase();
      return switch (_filter) {
        _FilterStatus.semua => true,
        _FilterStatus.belumAbsen => st == null || st.isEmpty,
        _FilterStatus.hadir => st == 'hadir',
        _FilterStatus.sakitIzinAlpa =>
          st == 'sakit' || st == 'izin' || st == 'alpa',
      };
    }).toList();
  }

  Future<void> _bukaUbahStatus(Kehadiran k) async {
    final idSiswa = k.idSiswa;
    if (idSiswa == null) return;

    final berhasil = await showModalBottomSheet<bool>(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.white,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (_) => _SheetUbahStatus(kehadiran: k, idSiswa: idSiswa),
    );

    if (berhasil == true && mounted) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Status ${k.nama ?? 'siswa'} berhasil diperbarui.')),
      );
      await _muat(tampilkanLoading: false);
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_memuat) {
      return const Center(child: CircularProgressIndicator(color: merah));
    }

    if (_galat != null && _daftar.isEmpty) {
      return RefreshIndicator(
        color: merah,
        onRefresh: () => _muat(tampilkanLoading: false),
        child: ListView(
          physics: const AlwaysScrollableScrollPhysics(),
          padding: const EdgeInsets.all(24),
          children: [
            const SizedBox(height: 80),
            Icon(Icons.cloud_off_outlined, size: 48, color: Colors.grey.shade500),
            const SizedBox(height: 12),
            Text(
              _galat!,
              textAlign: TextAlign.center,
              style: const TextStyle(fontSize: 15),
            ),
            const SizedBox(height: 16),
            Center(
              child: FilledButton.icon(
                style: FilledButton.styleFrom(backgroundColor: merah),
                onPressed: _muat,
                icon: const Icon(Icons.refresh),
                label: const Text('Coba Lagi'),
              ),
            ),
          ],
        ),
      );
    }

    final hitung = _hitungRingkasan(_daftar);
    final tampil = _tersaring;

    return RefreshIndicator(
      color: merah,
      onRefresh: () => _muat(tampilkanLoading: false),
      child: ListView(
        physics: const AlwaysScrollableScrollPhysics(),
        padding: const EdgeInsets.fromLTRB(16, 16, 16, 24),
        children: [
          _KartuRingkasan(hitung: hitung),
          const SizedBox(height: 12),
          TextField(
            controller: _cari,
            onChanged: (v) => setState(() => _kataKunci = v),
            decoration: InputDecoration(
              hintText: 'Cari nama siswa...',
              prefixIcon: const Icon(Icons.search),
              suffixIcon: _kataKunci.isEmpty
                  ? null
                  : IconButton(
                      onPressed: () {
                        _cari.clear();
                        setState(() => _kataKunci = '');
                      },
                      icon: const Icon(Icons.close),
                    ),
              filled: true,
              fillColor: Colors.white,
              contentPadding: const EdgeInsets.symmetric(vertical: 12),
              border: OutlineInputBorder(
                borderRadius: BorderRadius.circular(12),
                borderSide: const BorderSide(color: Color(0xFFE0DBD3)),
              ),
              enabledBorder: OutlineInputBorder(
                borderRadius: BorderRadius.circular(12),
                borderSide: const BorderSide(color: Color(0xFFE0DBD3)),
              ),
              focusedBorder: OutlineInputBorder(
                borderRadius: BorderRadius.circular(12),
                borderSide: const BorderSide(color: merah, width: 1.5),
              ),
            ),
          ),
          const SizedBox(height: 10),
          SingleChildScrollView(
            scrollDirection: Axis.horizontal,
            child: Row(
              children: [
                for (final item in const [
                  (_FilterStatus.semua, 'Semua'),
                  (_FilterStatus.belumAbsen, 'Belum Absen'),
                  (_FilterStatus.hadir, 'Hadir'),
                  (_FilterStatus.sakitIzinAlpa, 'Sakit/Izin/Alpa'),
                ])
                  Padding(
                    padding: const EdgeInsets.only(right: 8),
                    child: ChoiceChip(
                      label: Text(item.$2),
                      selected: _filter == item.$1,
                      selectedColor: merah.withValues(alpha: 0.14),
                      backgroundColor: Colors.white,
                      side: BorderSide(
                        color: _filter == item.$1
                            ? merah
                            : const Color(0xFFDAD4CB),
                      ),
                      labelStyle: TextStyle(
                        color: _filter == item.$1 ? merah : Colors.black87,
                        fontWeight: _filter == item.$1
                            ? FontWeight.w600
                            : FontWeight.normal,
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
            const Padding(
              padding: EdgeInsets.symmetric(vertical: 48),
              child: Center(
                child: Text(
                  'Belum ada siswa di kelas Anda.',
                  style: TextStyle(color: Colors.black54),
                ),
              ),
            )
          else if (tampil.isEmpty)
            const Padding(
              padding: EdgeInsets.symmetric(vertical: 48),
              child: Center(
                child: Text(
                  'Tidak ada siswa yang sesuai filter.',
                  style: TextStyle(color: Colors.black54),
                ),
              ),
            )
          else
            for (final k in tampil) ...[
              _KartuSiswa(kehadiran: k, onTap: () => _bukaUbahStatus(k)),
              const SizedBox(height: 8),
            ],
        ],
      ),
    );
  }
}

class _RingkasanData {
  const _RingkasanData({
    required this.hadir,
    required this.sakit,
    required this.izin,
    required this.alpa,
    required this.belumAbsen,
  });

  final int hadir;
  final int sakit;
  final int izin;
  final int alpa;
  final int belumAbsen;
}

_RingkasanData _hitungRingkasan(List<Kehadiran> daftar) {
  var hadir = 0;
  var sakit = 0;
  var izin = 0;
  var alpa = 0;
  var belumAbsen = 0;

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
      default:
        belumAbsen++;
    }
  }
  return _RingkasanData(
    hadir: hadir,
    sakit: sakit,
    izin: izin,
    alpa: alpa,
    belumAbsen: belumAbsen,
  );
}

class _KartuRingkasan extends StatelessWidget {
  const _KartuRingkasan({required this.hitung});

  final _RingkasanData hitung;

  @override
  Widget build(BuildContext context) {
    final item = [
      ('Hadir', hitung.hadir, Colors.green.shade700),
      ('Sakit', hitung.sakit, Colors.orange.shade800),
      ('Izin', hitung.izin, Colors.blue.shade700),
      ('Alpa', hitung.alpa, merah),
      ('Belum', hitung.belumAbsen, Colors.grey.shade700),
    ];

    return Container(
      padding: const EdgeInsets.symmetric(vertical: 12, horizontal: 8),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(14),
        border: Border.all(color: const Color(0xFFE0DBD3)),
      ),
      child: Row(
        children: [
          for (final d in item)
            Expanded(
              child: Column(
                mainAxisSize: MainAxisSize.min,
                children: [
                  Text(
                    '${d.$2}',
                    style: TextStyle(
                      fontSize: 18,
                      fontWeight: FontWeight.bold,
                      color: d.$3,
                    ),
                  ),
                  const SizedBox(height: 2),
                  Text(
                    d.$1,
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                    style: const TextStyle(fontSize: 12, color: Colors.black54),
                  ),
                ],
              ),
            ),
        ],
      ),
    );
  }
}

class _KartuSiswa extends StatelessWidget {
  const _KartuSiswa({required this.kehadiran, required this.onTap});

  final Kehadiran kehadiran;
  final VoidCallback onTap;

  @override
  Widget build(BuildContext context) {
    final gaya = _gayaStatus(kehadiran.status);
    return Material(
      color: Colors.white,
      borderRadius: BorderRadius.circular(14),
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(14),
        child: Container(
          padding: const EdgeInsets.all(14),
          decoration: BoxDecoration(
            borderRadius: BorderRadius.circular(14),
            border: Border.all(color: const Color(0xFFE0DBD3)),
          ),
          child: Row(
            children: [
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      kehadiran.nama ?? '-',
                      style: const TextStyle(
                        fontSize: 15,
                        fontWeight: FontWeight.w600,
                      ),
                    ),
                    const SizedBox(height: 6),
                    Wrap(
                      spacing: 12,
                      runSpacing: 4,
                      children: [
                        _JamInfo(
                          ikon: Icons.login_rounded,
                          label: 'Datang ${kehadiran.jamDatang ?? '-'}',
                        ),
                        _JamInfo(
                          ikon: Icons.logout_rounded,
                          label: 'Pulang ${kehadiran.jamPulang ?? '-'}',
                        ),
                      ],
                    ),
                  ],
                ),
              ),
              const SizedBox(width: 10),
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
                decoration: BoxDecoration(
                  color: gaya.latar,
                  borderRadius: BorderRadius.circular(999),
                ),
                child: Text(
                  gaya.label,
                  style: TextStyle(
                    fontSize: 12,
                    fontWeight: FontWeight.w600,
                    color: gaya.teks,
                  ),
                ),
              ),
              const SizedBox(width: 4),
              const Icon(Icons.chevron_right, color: Colors.black38, size: 20),
            ],
          ),
        ),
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
  });

  final String label;
  final Color teks;
  final Color latar;
}

_GayaStatus _gayaStatus(String? status) {
  return switch (status?.toLowerCase()) {
    'hadir' => _GayaStatus(
        label: 'Hadir',
        teks: Colors.green.shade800,
        latar: Colors.green.shade50,
      ),
    'sakit' => _GayaStatus(
        label: 'Sakit',
        teks: Colors.orange.shade900,
        latar: Colors.orange.shade50,
      ),
    'izin' => _GayaStatus(
        label: 'Izin',
        teks: Colors.blue.shade800,
        latar: Colors.blue.shade50,
      ),
    'alpa' => _GayaStatus(
        label: 'Alpa',
        teks: merah,
        latar: merah.withValues(alpha: 0.1),
      ),
    _ => _GayaStatus(
        label: 'Belum Absen',
        teks: Colors.grey.shade700,
        latar: Colors.grey.shade200,
      ),
  };
}

class _SheetUbahStatus extends StatefulWidget {
  const _SheetUbahStatus({required this.kehadiran, required this.idSiswa});

  final Kehadiran kehadiran;
  final int idSiswa;

  @override
  State<_SheetUbahStatus> createState() => _SheetUbahStatusState();
}

class _SheetUbahStatusState extends State<_SheetUbahStatus> {
  static const _pilihan = ['hadir', 'sakit', 'izin', 'alpa'];

  late String _status = _pilihan.contains(widget.kehadiran.status?.toLowerCase())
      ? widget.kehadiran.status!.toLowerCase()
      : 'hadir';
  final _keterangan = TextEditingController();
  bool _menyimpan = false;
  String? _galat;

  @override
  void dispose() {
    _keterangan.dispose();
    super.dispose();
  }

  Future<void> _simpan() async {
    setState(() {
      _menyimpan = true;
      _galat = null;
    });
    try {
      await Api.ubahStatus(widget.idSiswa, _status);
      if (!mounted) return;
      Navigator.pop(context, true);
    } on GagalApi catch (e) {
      if (!mounted) return;
      setState(() {
        _galat = e.pesan;
        _menyimpan = false;
      });
    } catch (_) {
      if (!mounted) return;
      setState(() {
        _galat = 'Gagal menyimpan perubahan status.';
        _menyimpan = false;
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: EdgeInsets.fromLTRB(
        20,
        16,
        20,
        20 + MediaQuery.of(context).viewInsets.bottom,
      ),
      child: Column(
        mainAxisSize: MainAxisSize.min,
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          Center(
            child: Container(
              width: 36,
              height: 4,
              decoration: BoxDecoration(
                color: Colors.grey.shade300,
                borderRadius: BorderRadius.circular(2),
              ),
            ),
          ),
          const SizedBox(height: 14),
          Text(
            widget.kehadiran.nama ?? 'Ubah Status Siswa',
            style: const TextStyle(fontSize: 17, fontWeight: FontWeight.w600),
          ),
          const SizedBox(height: 4),
          Text(
            widget.kehadiran.jam,
            style: const TextStyle(fontSize: 13, color: Colors.black54),
          ),
          const SizedBox(height: 16),
          const Text(
            'Pilih Status',
            style: TextStyle(fontSize: 13, fontWeight: FontWeight.w600),
          ),
          const SizedBox(height: 8),
          Wrap(
            spacing: 8,
            runSpacing: 8,
            children: [
              for (final st in _pilihan)
                ChoiceChip(
                  label: Text(st[0].toUpperCase() + st.substring(1)),
                  selected: _status == st,
                  selectedColor: merah.withValues(alpha: 0.14),
                  backgroundColor: krem,
                  side: BorderSide(
                    color: _status == st ? merah : const Color(0xFFDAD4CB),
                  ),
                  labelStyle: TextStyle(
                    color: _status == st ? merah : Colors.black87,
                    fontWeight:
                        _status == st ? FontWeight.w600 : FontWeight.normal,
                  ),
                  showCheckmark: false,
                  onSelected: _menyimpan
                      ? null
                      : (_) => setState(() => _status = st),
                ),
            ],
          ),
          const SizedBox(height: 14),
          TextField(
            controller: _keterangan,
            enabled: !_menyimpan,
            maxLength: 255,
            decoration: InputDecoration(
              labelText: 'Keterangan (opsional)',
              hintText: 'Contoh: Surat dokter / izin keluarga',
              filled: true,
              fillColor: krem.withValues(alpha: 0.5),
              border: OutlineInputBorder(
                borderRadius: BorderRadius.circular(12),
              ),
              focusedBorder: OutlineInputBorder(
                borderRadius: BorderRadius.circular(12),
                borderSide: const BorderSide(color: merah, width: 1.5),
              ),
            ),
          ),
          if (_galat != null) ...[
            const SizedBox(height: 8),
            Text(
              _galat!,
              style: const TextStyle(color: merah, fontSize: 13),
            ),
          ],
          const SizedBox(height: 12),
          FilledButton(
            style: FilledButton.styleFrom(
              backgroundColor: merah,
              padding: const EdgeInsets.symmetric(vertical: 14),
              shape: RoundedRectangleBorder(
                borderRadius: BorderRadius.circular(12),
              ),
            ),
            onPressed: _menyimpan ? null : _simpan,
            child: Text(_menyimpan ? 'Menyimpan...' : 'Simpan Status'),
          ),
        ],
      ),
    );
  }
}
