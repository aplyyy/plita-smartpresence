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

  String get _kunci => '${_bulan.year}-${_bulan.month.toString().padLeft(2, '0')}';

  Future<List<Kehadiran>> _muat() async => [
        for (final j in await Api.ambil('/siswa/riwayat?bulan=$_kunci') as List)
          Kehadiran.dariJson(j as Map<String, dynamic>),
      ];

  void _geser(int langkah) => setState(() {
        _bulan = DateTime(_bulan.year, _bulan.month + langkah);
        _data = _muat();
      });

  Widget _persentase(List<Kehadiran> semua) {
    final hadir = semua.where((k) => k.status == 'hadir').length;
    final bagian = hadir / semua.length;
    return KepalaMerah(
      child: Row(
        children: [
          SizedBox(
            width: 92,
            height: 92,
            child: TweenAnimationBuilder<double>(
              tween: Tween(begin: 0, end: bagian),
              duration: const Duration(milliseconds: 1000),
              curve: Curves.easeOutCubic,
              builder: (_, v, _) => Stack(
                fit: StackFit.expand,
                children: [
                  CircularProgressIndicator(
                    value: v,
                    strokeWidth: 10,
                    strokeCap: StrokeCap.round,
                    color: Colors.white,
                    backgroundColor: Colors.white24,
                  ),
                  Center(
                    child: Text('${(v * 100).round()}%',
                        style: const TextStyle(color: Colors.white, fontSize: 20, fontWeight: FontWeight.w800)),
                  ),
                ],
              ),
            ),
          ),
          const SizedBox(width: 18),
          Expanded(
            child: Text('Hadir $hadir dari ${semua.length} hari tercatat',
                style: const TextStyle(color: Colors.white, fontSize: 17, fontWeight: FontWeight.w700)),
          ),
        ],
      ),
    );
  }

  Widget _baris(Kehadiran k) {
    final t = DateTime.tryParse(k.tanggal ?? '')?.toLocal();
    return Kartu(
      child: Row(
        children: [
          Container(
            width: 48,
            height: 48,
            alignment: Alignment.center,
            decoration: BoxDecoration(
              color: warnaStatus(k.status).withValues(alpha: 0.12),
              borderRadius: BorderRadius.circular(16),
            ),
            child: Text('${t?.day ?? '-'}',
                style: TextStyle(fontSize: 20, fontWeight: FontWeight.w800, color: warnaStatus(k.status))),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(t == null ? '${k.tanggal}' : namaHari[t.weekday - 1],
                    style: const TextStyle(fontWeight: FontWeight.w700, color: tinta)),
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
          child: Kartu(
            padding: const EdgeInsets.symmetric(vertical: 2),
            child: Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                IconButton(onPressed: () => _geser(-1), icon: const Icon(Icons.chevron_left, color: merah)),
                AnimatedSwitcher(
                  duration: const Duration(milliseconds: 250),
                  child: Text('${namaBulan[_bulan.month - 1]} ${_bulan.year}',
                      key: ValueKey(_kunci),
                      style: const TextStyle(fontWeight: FontWeight.w700, color: tinta)),
                ),
                IconButton(onPressed: () => _geser(1), icon: const Icon(Icons.chevron_right, color: merah)),
              ],
            ),
          ),
        ),
        Expanded(
          child: FutureBuilder(
            future: _data,
            builder: (context, s) {
              if (s.hasError) return Kosong('${s.error}', ikon: Icons.wifi_off);
              if (s.connectionState != ConnectionState.done) {
                return const Center(child: CircularProgressIndicator());
              }
              final semua = s.data!;
              if (semua.isEmpty) {
                return const Kosong('Belum ada data kehadiran.', ikon: Icons.event_busy);
              }
              return ListView(
                key: ValueKey(_kunci),
                padding: const EdgeInsets.all(12),
                children: [
                  Muncul(child: _persentase(semua)),
                  const SizedBox(height: 10),
                  RingkasanStatus(semua.map((k) => k.status)),
                  const SizedBox(height: 14),
                  for (final (i, k) in semua.indexed) Muncul(urutan: i + 2, child: _baris(k)),
                ],
              );
            },
          ),
        ),
      ],
    );
  }
}
