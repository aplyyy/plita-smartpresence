import 'package:flutter/material.dart';

import '../core/config.dart';
import '../core/ui.dart';
import '../services/api.dart';

class ProfilScreen extends StatefulWidget {
  const ProfilScreen({super.key});

  @override
  State<ProfilScreen> createState() => _ProfilScreenState();
}

class _ProfilScreenState extends State<ProfilScreen> {
  late final Future<dynamic> _data = Api.ambil('/profil');

  String _inisial(String nama) => nama
      .split(',')
      .first
      .split(' ')
      .where((k) => k.isNotEmpty)
      .take(2)
      .map((k) => k[0].toUpperCase())
      .join();

  @override
  Widget build(BuildContext context) {
    return FutureBuilder(
      future: _data,
      builder: (context, s) {
        if (s.hasError) return Kosong('${s.error}', ikon: Icons.wifi_off);
        if (!s.hasData) return const Center(child: CircularProgressIndicator());
        final d = s.data as Map<String, dynamic>;
        return ListView(
          padding: const EdgeInsets.all(12),
          children: [
            const SizedBox(height: 8),
            Muncul(
              child: Center(
                child: Container(
                  width: 92,
                  height: 92,
                  alignment: Alignment.center,
                  decoration: const BoxDecoration(shape: BoxShape.circle, gradient: gradasiMerah),
                  child: Text(_inisial('${d['nama']}'),
                      style: const TextStyle(color: Colors.white, fontSize: 30, fontWeight: FontWeight.w800)),
                ),
              ),
            ),
            const SizedBox(height: 16),
            Muncul(
              urutan: 1,
              child: Kartu(
                padding: const EdgeInsets.all(20),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.stretch,
                  children: [
                    for (final (judul, isi) in [
                      ('Nama', d['nama']),
                      (d['peran'] == 'guru' ? 'NIP' : 'NIS', d['nomor']),
                      ('Peran', judulStatus('${d['peran']}')),
                      ('Kelas', d['kelas']),
                    ]) ...[
                      Text(judul, style: const TextStyle(fontSize: 12, color: redup)),
                      Text('${isi ?? '-'}', style: const TextStyle(fontWeight: FontWeight.w700, color: tinta)),
                      const SizedBox(height: 10),
                    ],
                  ],
                ),
              ),
            ),
            OutlinedButton(
              onPressed: Api.logout,
              style: OutlinedButton.styleFrom(
                padding: const EdgeInsets.symmetric(vertical: 14),
                side: const BorderSide(color: merah),
                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
              ),
              child: const Text('Keluar'),
            ),
            const SizedBox(height: 12),
            const Muncul(
              urutan: 2,
              child: KepalaMerah(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text('SDN 3 Ciherang',
                        style: TextStyle(color: Colors.white, fontSize: 20, fontWeight: FontWeight.w800)),
                    Text('Pemantauan Siswa Terpadu', style: TextStyle(color: Colors.white70)),
                  ],
                ),
              ),
            ),
          ],
        );
      },
    );
  }
}
