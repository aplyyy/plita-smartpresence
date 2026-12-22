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
  late Future<dynamic> _data = Api.ambil('/profil');
  bool _sedangKeluar = false;

  Future<void> _ulang() async {
    final baru = Api.ambil('/profil');
    setState(() => _data = baru);
    await baru.catchError((_) => null);
  }

  Future<void> _keluar() async {
    final setuju = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Keluar dari akun?'),
        content: const Text('Anda perlu masuk lagi untuk memakai aplikasi.'),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(ctx, false),
            child: const Text('Batal'),
          ),
          FilledButton(
            onPressed: () => Navigator.pop(ctx, true),
            child: const Text('Keluar'),
          ),
        ],
      ),
    );
    if (setuju != true || !mounted) return;
    setState(() => _sedangKeluar = true);
    await Api.logout();
    if (mounted) setState(() => _sedangKeluar = false);
  }

  String _inisial(String nama) => nama
      .split(',')
      .first
      .split(' ')
      .where((k) => k.isNotEmpty)
      .take(2)
      .map((k) => k[0].toUpperCase())
      .join();

  Widget _tombolKeluar() => OutlinedButton(
    onPressed: _sedangKeluar ? null : _keluar,
    style: OutlinedButton.styleFrom(
      padding: const EdgeInsets.symmetric(vertical: 14),
      side: const BorderSide(color: merah),
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(12),
      ),
    ),
    child: Text(_sedangKeluar ? 'Keluar...' : 'Keluar'),
  );

  @override
  Widget build(BuildContext context) {
    return FutureBuilder(
      future: _data,
      builder: (context, s) {
        if (s.connectionState != ConnectionState.done) {
          return const Center(child: CircularProgressIndicator());
        }
        if (s.hasError) {
          return ListView(
            padding: const EdgeInsets.all(16),
            children: [
              const SizedBox(height: 48),
              Kosong('${s.error}', ikon: Icons.wifi_off, saatUlang: _ulang),
              const SizedBox(height: 24),
              _tombolKeluar(),
            ],
          );
        }
        final d = s.data as Map<String, dynamic>;
        final adalahGuru = '${d['peran']}'.toLowerCase() == 'guru';
        return RefreshIndicator(
          onRefresh: _ulang,
          child: ListView(
            physics: const AlwaysScrollableScrollPhysics(),
            padding: const EdgeInsets.all(12),
            children: [
              const SizedBox(height: 8),
              Muncul(
                child: Center(
                  child: Container(
                    width: 92,
                    height: 92,
                    alignment: Alignment.center,
                    decoration: const BoxDecoration(
                      shape: BoxShape.circle,
                      gradient: gradasiMerah,
                    ),
                    child: Text(
                      _inisial('${d['nama']}'),
                      style: const TextStyle(
                        color: Colors.white,
                        fontSize: 30,
                        fontWeight: FontWeight.w800,
                      ),
                    ),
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
                        (adalahGuru ? 'NIP' : 'NIS', d['nomor']),
                        ('Peran', judulStatus('${d['peran']}')),
                        (adalahGuru ? 'Kelas Wali' : 'Kelas', d['kelas']),
                      ]) ...[
                        Text(
                          judul,
                          style: const TextStyle(fontSize: 12, color: redup),
                        ),
                        Text(
                          '${isi ?? '-'}',
                          style: const TextStyle(
                            fontWeight: FontWeight.w700,
                            color: tinta,
                          ),
                        ),
                        const SizedBox(height: 10),
                      ],
                    ],
                  ),
                ),
              ),
              _tombolKeluar(),
              const SizedBox(height: 12),
              const Muncul(
                urutan: 2,
                child: KepalaMerah(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        'SDN 3 Ciherang',
                        style: TextStyle(
                          color: Colors.white,
                          fontSize: 20,
                          fontWeight: FontWeight.w800,
                        ),
                      ),
                      Text(
                        'Pemantauan Siswa Terpadu',
                        style: TextStyle(color: Colors.white70),
                      ),
                    ],
                  ),
                ),
              ),
            ],
          ),
        );
      },
    );
  }
}
