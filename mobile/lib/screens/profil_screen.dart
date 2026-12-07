import 'package:flutter/material.dart';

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
        if (s.hasError) return Center(child: Text('${s.error}'));
        if (!s.hasData) return const Center(child: CircularProgressIndicator());
        final d = s.data as Map<String, dynamic>;
        return ListView(
          padding: const EdgeInsets.all(16),
          children: [
            for (final (judul, isi) in [
              ('Nama', d['nama']),
              ('NIP atau NIS', d['nomor']),
              ('Peran', d['peran']),
              ('Kelas', d['kelas']),
            ])
              ListTile(title: Text(judul), subtitle: Text('$isi')),
            const SizedBox(height: 16),
            OutlinedButton(onPressed: Api.logout, child: const Text('Keluar')),
          ],
        );
      },
    );
  }
}
