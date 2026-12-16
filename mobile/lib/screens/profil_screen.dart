import 'package:flutter/material.dart';

import '../core/config.dart';
import '../services/api.dart';

class ProfilScreen extends StatefulWidget {
  const ProfilScreen({super.key});

  @override
  State<ProfilScreen> createState() => _ProfilScreenState();
}

class _ProfilScreenState extends State<ProfilScreen> {
  Map<String, dynamic>? _data;
  bool _memuat = true;
  bool _sedangKeluar = false;
  String? _galat;

  @override
  void initState() {
    super.initState();
    _muat();
  }

  Future<void> _muat({bool tampilkanLoading = true}) async {
    if (tampilkanLoading && mounted) {
      setState(() {
        _memuat = true;
        _galat = null;
      });
    }
    try {
      final hasil = await Api.ambil('/profil') as Map<String, dynamic>;
      if (!mounted) return;
      setState(() {
        _data = hasil;
        _galat = null;
        _memuat = false;
      });
    } on GagalApi catch (e) {
      if (!mounted) return;
      setState(() {
        _galat = e.pesan;
        _memuat = false;
      });
    } catch (_) {
      if (!mounted) return;
      setState(() {
        _galat = 'Gagal memuat profil.';
        _memuat = false;
      });
    }
  }

  Future<void> _konfirmasiKeluar() async {
    if (_sedangKeluar) return;
    final setuju = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        backgroundColor: Colors.white,
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(18)),
        title: const Text('Keluar dari PLITA?'),
        content: const Text('Anda perlu masuk kembali dengan username dan password.'),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(ctx, false),
            child: const Text('Batal'),
          ),
          FilledButton(
            style: FilledButton.styleFrom(backgroundColor: merah),
            onPressed: () => Navigator.pop(ctx, true),
            child: const Text('Keluar'),
          ),
        ],
      ),
    );
    if (setuju != true || !mounted) return;

    setState(() => _sedangKeluar = true);
    try {
      await Api.logout();
    } finally {
      if (mounted) setState(() => _sedangKeluar = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_memuat) {
      return const Center(child: CircularProgressIndicator(color: merah));
    }

    if (_galat != null && _data == null) {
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
            const SizedBox(height: 24),
            OutlinedButton.icon(
              style: OutlinedButton.styleFrom(
                foregroundColor: merah,
                backgroundColor: Colors.white,
                side: const BorderSide(color: merah),
                padding: const EdgeInsets.symmetric(vertical: 14),
                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
              ),
              onPressed: _sedangKeluar ? null : _konfirmasiKeluar,
              icon: const Icon(Icons.logout_rounded),
              label: Text(_sedangKeluar ? 'Keluar...' : 'Keluar'),
            ),
          ],
        ),
      );
    }

    final d = _data!;
    final nama = '${d['nama'] ?? '-'}';
    final nomor = '${d['nomor'] ?? '-'}';
    final peran = '${d['peran'] ?? '-'}';
    final kelas = '${d['kelas'] ?? '-'}';
    final peranRendah = peran.toLowerCase();

    final labelNomor = switch (peranRendah) {
      'guru' => 'NIP',
      'siswa' => 'NIS',
      _ => 'NIP / NIS',
    };
    final labelKelas = peranRendah == 'guru' ? 'Kelas Wali' : 'Kelas';
    final ikonPeran = peranRendah == 'guru' ? Icons.work_outline_rounded : Icons.school_rounded;

    return RefreshIndicator(
      color: merah,
      onRefresh: () => _muat(tampilkanLoading: false),
      child: ListView(
        physics: const AlwaysScrollableScrollPhysics(),
        padding: const EdgeInsets.fromLTRB(16, 18, 16, 28),
        children: [
          Container(
            decoration: BoxDecoration(
              gradient: const LinearGradient(
                colors: [merah, Color(0xFF8B0608)],
                begin: Alignment.topLeft,
                end: Alignment.bottomRight,
              ),
              borderRadius: BorderRadius.circular(22),
              boxShadow: [
                BoxShadow(
                  color: merah.withValues(alpha: 0.24),
                  blurRadius: 18,
                  offset: const Offset(0, 8),
                ),
              ],
            ),
            clipBehavior: Clip.antiAlias,
            child: Stack(
              children: [
                Positioned(
                  right: -26,
                  top: -26,
                  child: Container(
                    width: 112,
                    height: 112,
                    decoration: BoxDecoration(
                      shape: BoxShape.circle,
                      color: Colors.white.withValues(alpha: 0.08),
                    ),
                  ),
                ),
                Positioned(
                  left: -20,
                  bottom: -30,
                  child: Container(
                    width: 90,
                    height: 90,
                    decoration: BoxDecoration(
                      shape: BoxShape.circle,
                      color: Colors.white.withValues(alpha: 0.06),
                    ),
                  ),
                ),
                Padding(
                  padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 26),
                  child: SizedBox(
                    width: double.infinity,
                    child: Column(
                      children: [
                        Container(
                          padding: const EdgeInsets.all(3),
                          decoration: BoxDecoration(
                            shape: BoxShape.circle,
                            border: Border.all(
                              color: Colors.white.withValues(alpha: 0.55),
                              width: 2,
                            ),
                          ),
                          child: CircleAvatar(
                            radius: 34,
                            backgroundColor: Colors.white,
                            child: Text(
                              _inisial(nama),
                              style: const TextStyle(
                                fontSize: 22,
                                fontWeight: FontWeight.w800,
                                color: merah,
                              ),
                            ),
                          ),
                        ),
                        const SizedBox(height: 14),
                        Text(
                          nama,
                          textAlign: TextAlign.center,
                          style: const TextStyle(
                            fontSize: 20,
                            fontWeight: FontWeight.w800,
                            color: Colors.white,
                          ),
                        ),
                        const SizedBox(height: 8),
                        Container(
                          padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 5),
                          decoration: BoxDecoration(
                            color: Colors.white.withValues(alpha: 0.18),
                            borderRadius: BorderRadius.circular(999),
                          ),
                          child: Row(
                            mainAxisSize: MainAxisSize.min,
                            children: [
                              Icon(ikonPeran, size: 14, color: Colors.white),
                              const SizedBox(width: 6),
                              Text(
                                '$peran · SDN 3 Ciherang',
                                style: const TextStyle(
                                  color: Colors.white,
                                  fontSize: 12.5,
                                  fontWeight: FontWeight.w600,
                                ),
                              ),
                            ],
                          ),
                        ),
                      ],
                    ),
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(height: 16),
          Container(
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(18),
              border: Border.all(color: const Color(0xFFE0DBD3)),
              boxShadow: [
                BoxShadow(
                  color: Colors.black.withValues(alpha: 0.04),
                  blurRadius: 12,
                  offset: const Offset(0, 4),
                ),
              ],
            ),
            child: Column(
              children: [
                _BarisProfil(
                  ikon: Icons.badge_outlined,
                  judul: labelNomor,
                  isi: nomor,
                ),
                const Divider(height: 1, indent: 64, color: Color(0xFFEEEAE4)),
                _BarisProfil(
                  ikon: Icons.person_outline_rounded,
                  judul: 'Peran',
                  isi: peran,
                ),
                const Divider(height: 1, indent: 64, color: Color(0xFFEEEAE4)),
                _BarisProfil(
                  ikon: Icons.class_outlined,
                  judul: labelKelas,
                  isi: kelas,
                ),
              ],
            ),
          ),
          const SizedBox(height: 20),
          SizedBox(
            width: double.infinity,
            child: OutlinedButton.icon(
              style: OutlinedButton.styleFrom(
                foregroundColor: merah,
                backgroundColor: Colors.white,
                side: BorderSide(color: merah.withValues(alpha: 0.65), width: 1.3),
                padding: const EdgeInsets.symmetric(vertical: 15),
                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
              ),
              onPressed: _sedangKeluar ? null : _konfirmasiKeluar,
              icon: const Icon(Icons.logout_rounded),
              label: Text(
                _sedangKeluar ? 'Keluar...' : 'Keluar dari Akun',
                style: const TextStyle(fontWeight: FontWeight.w700, fontSize: 14.5),
              ),
            ),
          ),
        ],
      ),
    );
  }
}

class _BarisProfil extends StatelessWidget {
  const _BarisProfil({
    required this.ikon,
    required this.judul,
    required this.isi,
  });

  final IconData ikon;
  final String judul;
  final String isi;

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
      child: Row(
        children: [
          Container(
            width: 38,
            height: 38,
            decoration: BoxDecoration(
              color: merah.withValues(alpha: 0.09),
              borderRadius: BorderRadius.circular(10),
            ),
            child: Icon(ikon, size: 20, color: merah),
          ),
          const SizedBox(width: 14),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  judul,
                  style: const TextStyle(fontSize: 12, color: Colors.black54),
                ),
                const SizedBox(height: 2),
                Text(
                  isi,
                  style: const TextStyle(
                    fontSize: 15,
                    fontWeight: FontWeight.w700,
                    color: Color(0xFF1F1B18),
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

String _inisial(String nama) {
  final bagian = nama.trim().split(RegExp(r'\s+')).where((s) => s.isNotEmpty).toList();
  if (bagian.isEmpty) return '?';
  if (bagian.length == 1) return bagian.first[0].toUpperCase();
  return '${bagian.first[0]}${bagian.last[0]}'.toUpperCase();
}
