import 'package:flutter/material.dart';

import '../../core/config.dart';
import '../../core/ui.dart';
import '../../models/kehadiran.dart';
import '../../services/api.dart';

class RiwayatScreen extends StatefulWidget {
  const RiwayatScreen({super.key});

  @override
  State<RiwayatScreen> createState() => _RiwayatScreenState();
}

class _RiwayatScreenState extends State<RiwayatScreen> {
  DateTime _bulan = DateTime(DateTime.now().year, DateTime.now().month);
  late Future<List<Kehadiran>> _data = _muat();

  String get _kunci =>
      '${_bulan.year}-${_bulan.month.toString().padLeft(2, '0')}';

  Future<List<Kehadiran>> _muat() async => [
    for (final j in await Api.ambil('/siswa/riwayat?bulan=$_kunci') as List)
      Kehadiran.dariJson(j as Map<String, dynamic>),
  ];

  void _geser(int langkah) => setState(() {
    _bulan = DateTime(_bulan.year, _bulan.month + langkah);
    _data = _muat();
  });

  Future<void> _ulang() async {
    final baru = _muat();
    setState(() => _data = baru);
    await baru.catchError((_) => <Kehadiran>[]);
  }

  Widget _baris(Kehadiran k) {
    final t = DateTime.tryParse(k.tanggal ?? '')?.toLocal();
    return Kartu(
      child: Row(
        children: [
          Container(
            width: 46,
            height: 46,
            alignment: Alignment.center,
            decoration: BoxDecoration(
              color: merah.withValues(alpha: 0.1),
              borderRadius: BorderRadius.circular(14),
            ),
            child: Text(
              '${t?.day ?? '-'}',
              style: const TextStyle(
                fontSize: 18,
                fontWeight: FontWeight.w800,
                color: merah,
              ),
            ),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  t == null
                      ? '${k.tanggal}'
                      : '${namaHari[t.weekday - 1]}, ${t.day} ${namaBulan[t.month - 1].substring(0, 3)}',
                  style: const TextStyle(
                    fontWeight: FontWeight.w700,
                    color: tinta,
                  ),
                ),
                Text(k.jam, style: const TextStyle(fontSize: 12, color: redup)),
              ],
            ),
          ),
          LencanaStatus(k.status),
        ],
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Column(
      children: [
        Padding(
          padding: const EdgeInsets.fromLTRB(12, 12, 12, 0),
          child: Padding(
            padding: const EdgeInsets.only(bottom: 4),
            child: Row(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                IconButton(
                  onPressed: () => _geser(-1),
                  icon: const Icon(Icons.chevron_left, color: merah),
                ),
                AnimatedSwitcher(
                  duration: const Duration(milliseconds: 250),
                  child: Text(
                    '${namaBulan[_bulan.month - 1]} ${_bulan.year}',
                    key: ValueKey(_kunci),
                    style: const TextStyle(
                      fontWeight: FontWeight.w700,
                      color: tinta,
                    ),
                  ),
                ),
                IconButton(
                  onPressed: () => _geser(1),
                  icon: const Icon(Icons.chevron_right, color: merah),
                ),
              ],
            ),
          ),
        ),
        Expanded(
          child: FutureBuilder(
            future: _data,
            builder: (context, s) {
              if (s.connectionState != ConnectionState.done) {
                return const Center(child: CircularProgressIndicator());
              }
              if (s.hasError) {
                return Kosong(
                  '${s.error}',
                  ikon: Icons.wifi_off,
                  saatUlang: _ulang,
                );
              }
              final semua = s.data!;
              return RefreshIndicator(
                onRefresh: _ulang,
                child: semua.isEmpty
                    ? ListView(
                        physics: const AlwaysScrollableScrollPhysics(),
                        children: const [
                          SizedBox(height: 80),
                          Kosong(
                            'Belum ada data kehadiran.',
                            ikon: Icons.event_busy,
                          ),
                        ],
                      )
                    : ListView(
                        key: ValueKey(_kunci),
                        physics: const AlwaysScrollableScrollPhysics(),
                        padding: const EdgeInsets.all(12),
                        children: [
                          RingkasanStatus(semua.map((k) => k.status)),
                          const SizedBox(height: 14),
                          for (final (i, k) in semua.indexed)
                            Muncul(urutan: i + 2, child: _baris(k)),
                        ],
                      ),
              );
            },
          ),
        ),
      ],
    );
  }
}
