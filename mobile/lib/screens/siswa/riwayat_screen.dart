import 'package:flutter/material.dart';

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

  @override
  Widget build(BuildContext context) {
    return Column(
      children: [
        Row(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            IconButton(onPressed: () => _geser(-1), icon: const Icon(Icons.chevron_left)),
            Text(_kunci),
            IconButton(onPressed: () => _geser(1), icon: const Icon(Icons.chevron_right)),
          ],
        ),
        Expanded(
          child: FutureBuilder(
            future: _data,
            builder: (context, s) {
              if (s.hasError) return Center(child: Text('${s.error}'));
              if (s.connectionState != ConnectionState.done) {
                return const Center(child: CircularProgressIndicator());
              }
              if (s.data!.isEmpty) return const Center(child: Text('Belum ada data kehadiran.'));
              return ListView(
                children: [
                  for (final k in s.data!)
                    ListTile(title: Text('${k.tanggal}  ·  ${k.status}'), subtitle: Text(k.jam)),
                ],
              );
            },
          ),
        ),
      ],
    );
  }
}
