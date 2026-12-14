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
            Muncul(
              child: KepalaMerah(
                padding: const EdgeInsets.symmetric(vertical: 30, horizontal: 20),
                child: Column(
                  children: [
                    CircleAvatar(
                      radius: 52,
                      backgroundColor: Colors.white,
                      child: Inisial('${d['nama']}', ukuran: 92),
                    ),
                    const SizedBox(height: 14),
                    Text('${d['nama']}',
                        textAlign: TextAlign.center,
                        style: const TextStyle(color: Colors.white, fontSize: 22, fontWeight: FontWeight.w800)),
                    Text('${d['peran']} · SDN 3 Ciherang', style: const TextStyle(color: Colors.white70)),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 10),
            for (final (i, (ikon, judul, isi)) in [
              (Icons.person_outline, 'Nama', d['nama']),
              (Icons.tag, 'NIP atau NIS', d['nomor']),
              (Icons.verified_user_outlined, 'Peran', d['peran']),
              (Icons.meeting_room_outlined, 'Kelas', d['kelas']),
            ].indexed)
              Muncul(
                urutan: i + 1,
                child: Kartu(
                  child: Row(
                    children: [
                      CircleAvatar(
                        backgroundColor: merah.withValues(alpha: 0.1),
                        child: Icon(ikon, color: merah),
                      ),
                      const SizedBox(width: 14),
                      Expanded(
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text(judul, style: const TextStyle(fontSize: 12, color: redup)),
                            Text('$isi', style: const TextStyle(fontWeight: FontWeight.w700, color: tinta)),
                          ],
                        ),
                      ),
                    ],
                  ),
                ),
              ),
            const SizedBox(height: 6),
            OutlinedButton.icon(
              onPressed: Api.logout,
              icon: const Icon(Icons.logout),
              label: const Text('Keluar'),
              style: OutlinedButton.styleFrom(padding: const EdgeInsets.symmetric(vertical: 14)),
            ),
          ],
        );
      },
    );
  }
}
