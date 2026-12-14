import 'package:flutter/material.dart';
import 'package:qr_flutter/qr_flutter.dart';

import '../../core/config.dart';
import '../../core/ui.dart';
import '../../models/kehadiran.dart';
import '../../services/api.dart';

class QrScreen extends StatefulWidget {
  const QrScreen({super.key});

  @override
  State<QrScreen> createState() => _QrScreenState();
}

class _QrScreenState extends State<QrScreen> with SingleTickerProviderStateMixin {
  late final Future<dynamic> _data = Api.ambil('/siswa/qr');
  late final Future<Kehadiran?> _hariIni = _muatHariIni();
  late final _denyut = AnimationController(vsync: this, duration: const Duration(milliseconds: 1600))
    ..repeat(reverse: true);

  Future<Kehadiran?> _muatHariIni() async {
    final kini = DateTime.now();
    final bulan = '${kini.year}-${kini.month.toString().padLeft(2, '0')}';
    final tanggal = '$bulan-${kini.day.toString().padLeft(2, '0')}';
    return [
      for (final j in await Api.ambil('/siswa/riwayat?bulan=$bulan') as List)
        Kehadiran.dariJson(j as Map<String, dynamic>),
    ].where((k) => k.tanggal?.startsWith(tanggal) ?? false).firstOrNull;
  }

  @override
  void dispose() {
    _denyut.dispose();
    super.dispose();
  }

  Widget _statusHariIni() => FutureBuilder(
        future: _hariIni,
        builder: (context, s) {
          // kalau gagal dimuat, kartu QR tetap bisa dipakai
          if (s.connectionState != ConnectionState.done || s.hasError) return const SizedBox.shrink();
          final k = s.data;
          return Muncul(
            child: Kartu(
              child: Row(
                children: [
                  Icon(ikonStatus(k?.status), size: 36, color: warnaStatus(k?.status)),
                  const SizedBox(width: 12),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text('Hari ini: ${judulStatus(k?.status)}',
                            style: const TextStyle(fontWeight: FontWeight.w700, color: tinta)),
                        Text(k?.jam ?? 'Tunjukkan kartu ke guru.',
                            style: const TextStyle(fontSize: 12, color: redup)),
                      ],
                    ),
                  ),
                ],
              ),
            ),
          );
        },
      );

  @override
  Widget build(BuildContext context) {
    return FutureBuilder(
      future: _data,
      builder: (context, s) {
        if (s.hasError) return Kosong('${s.error}', ikon: Icons.wifi_off);
        if (!s.hasData) return const Center(child: CircularProgressIndicator());
        final d = s.data as Map<String, dynamic>;
        final diam = MediaQuery.of(context).disableAnimations;
        return ListView(
          padding: const EdgeInsets.all(12),
          children: [
            Muncul(
              child: KepalaMerah(
                padding: const EdgeInsets.fromLTRB(20, 20, 20, 24),
                child: Column(
                  children: [
                    Text('Selamat datang, ${'${d['nama']}'.split(' ').first}!',
                        style: const TextStyle(color: Colors.white, fontSize: 24, fontWeight: FontWeight.w800)),
                    const Text('Kartu QR pribadi Anda', style: TextStyle(color: Colors.white70)),
                    const SizedBox(height: 18),
                    AnimatedBuilder(
                      animation: _denyut,
                      builder: (_, anak) {
                        final t = diam ? 0.0 : Curves.easeInOut.transform(_denyut.value);
                        return Container(
                          padding: const EdgeInsets.all(14),
                          decoration: BoxDecoration(
                            color: Colors.white,
                            borderRadius: BorderRadius.circular(28),
                            boxShadow: [
                              BoxShadow(
                                color: Colors.white.withValues(alpha: 0.15 + 0.35 * t),
                                blurRadius: 10 + 24 * t,
                                spreadRadius: 6 * t,
                              ),
                            ],
                          ),
                          child: anak,
                        );
                      },
                      child: QrImageView(data: d['kode'] as String, size: 240, backgroundColor: Colors.white),
                    ),
                    const SizedBox(height: 18),
                    Text('${d['nama']}',
                        style: const TextStyle(color: Colors.white, fontSize: 20, fontWeight: FontWeight.bold)),
                    Text('${d['kelas']}', style: const TextStyle(color: Colors.white70)),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 10),
            _statusHariIni(),
            Muncul(
              urutan: 3,
              child: Kartu(
                child: Column(
                  children: [
                    for (final (ikon, teks) in [
                      (Icons.badge_outlined, 'Pakai kartu di lanyard setiap ke sekolah.'),
                      (Icons.qr_code_scanner, 'Guru memindai saat datang dan pulang.'),
                      (Icons.chat_outlined, 'Orang tua mendapat pesan WhatsApp.'),
                    ])
                      Padding(
                        padding: const EdgeInsets.symmetric(vertical: 6),
                        child: Row(
                          children: [
                            Icon(ikon, color: merah),
                            const SizedBox(width: 12),
                            Expanded(child: Text(teks, style: const TextStyle(color: tinta))),
                          ],
                        ),
                      ),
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
