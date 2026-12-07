import 'package:flutter/material.dart';

import '../../models/kehadiran.dart';
import '../../services/api.dart';

class HariIniScreen extends StatefulWidget {
  const HariIniScreen({super.key});

  @override
  State<HariIniScreen> createState() => _HariIniScreenState();
}

class _HariIniScreenState extends State<HariIniScreen> {
  late Future<List<Kehadiran>> _data = _muat();

  Future<List<Kehadiran>> _muat() async => [
        for (final j in await Api.ambil('/kehadiran/hari-ini') as List)
          Kehadiran.dariJson(j as Map<String, dynamic>),
      ];

  Future<void> _ubah(Kehadiran k, String status) async {
    try {
      await Api.ubahStatus(k.idSiswa!, status);
      if (mounted) setState(() => _data = _muat());
    } on GagalApi catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.pesan)));
    }
  }

  @override
  Widget build(BuildContext context) {
    return FutureBuilder(
      future: _data,
      builder: (context, s) {
        if (s.hasError) return Center(child: Text('${s.error}'));
        if (!s.hasData) return const Center(child: CircularProgressIndicator());
        if (s.data!.isEmpty) return const Center(child: Text('Belum ada siswa di kelas Anda.'));
        return ListView(
          children: [
            for (final k in s.data!)
              ListTile(
                title: Text(k.nama ?? '-'),
                subtitle: Text('${k.status ?? 'belum absen'}  ·  ${k.jam}'),
                trailing: PopupMenuButton<String>(
                  onSelected: (status) => _ubah(k, status),
                  itemBuilder: (_) => [
                    for (final st in ['hadir', 'sakit', 'izin', 'alpa'])
                      PopupMenuItem(value: st, child: Text(st)),
                  ],
                ),
              ),
          ],
        );
      },
    );
  }
}
