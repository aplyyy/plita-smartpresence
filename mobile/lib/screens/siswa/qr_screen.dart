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

class _QrScreenState extends State<QrScreen>
    with SingleTickerProviderStateMixin {
  late Future<dynamic> _data = Api.ambil('/siswa/qr');
  late Future<Kehadiran?> _hariIni = _muatHariIni();

  Future<void> _ulang() async {
    final baru = Api.ambil('/siswa/qr');
    setState(() {
      _data = baru;
      _hariIni = _muatHariIni();
    });
    await baru.catchError((_) => null);
  }

  late final _denyut = AnimationController(
    vsync: this,
    duration: const Duration(milliseconds: 1600),
  )..repeat(reverse: true);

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
      if (s.connectionState != ConnectionState.done || s.hasError) {
        return const SizedBox.shrink();
      }
      final k = s.data;
      return Muncul(
        child: Kartu(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              Text(
                'Hari ini: ${judulStatus(k?.status)}',
                style: TextStyle(
                  fontWeight: FontWeight.w700,
                  color: warnaStatus(k?.status),
                ),
              ),
              Text(
                k?.jam ?? 'Tunjukkan kartu ke guru.',
                style: const TextStyle(fontSize: 12, color: redup),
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
        if (s.connectionState != ConnectionState.done) {
          return const Center(child: CircularProgressIndicator());
        }
        if (s.hasError) {
          return Kosong('${s.error}', ikon: Icons.wifi_off, saatUlang: _ulang);
        }
        final d = s.data as Map<String, dynamic>;
        final diam = MediaQuery.of(context).disableAnimations;
        return RefreshIndicator(
          onRefresh: _ulang,
          child: ListView(
            physics: const AlwaysScrollableScrollPhysics(),
            padding: const EdgeInsets.all(12),
            children: [
              Muncul(
                child: Column(
                  children: [
                    const SizedBox(height: 14),
                    Text(
                      'Selamat datang, ${'${d['nama']}'.split(' ').first}!',
                      textAlign: TextAlign.center,
                      style: const TextStyle(
                        color: tinta,
                        fontSize: 24,
                        fontWeight: FontWeight.w800,
                      ),
                    ),
                    const Text(
                      'Kartu QR pribadi Anda',
                      style: TextStyle(color: redup),
                    ),
                    const SizedBox(height: 16),
                    AnimatedBuilder(
                      animation: _denyut,
                      builder: (_, anak) {
                        final t = diam
                            ? 0.0
                            : Curves.easeInOut.transform(_denyut.value);
                        return Container(
                          padding: const EdgeInsets.all(16),
                          decoration: BoxDecoration(
                            color: Colors.white,
                            borderRadius: BorderRadius.circular(28),
                            border: Border.all(
                              color: const Color(0xFFF3CDCD),
                              width: 3,
                            ),
                            boxShadow: [
                              BoxShadow(
                                color: merah.withValues(alpha: 0.08 + 0.14 * t),
                                blurRadius: 16 + 16 * t,
                                offset: const Offset(0, 8),
                              ),
                            ],
                          ),
                          child: anak,
                        );
                      },
                      child: QrImageView(
                        data: d['kode'] as String,
                        size: 240,
                        backgroundColor: Colors.white,
                      ),
                    ),
                    const SizedBox(height: 16),
                    Text(
                      '${d['nama']}',
                      textAlign: TextAlign.center,
                      style: const TextStyle(
                        color: tinta,
                        fontSize: 20,
                        fontWeight: FontWeight.w800,
                      ),
                    ),
                    Text('${d['kelas']}', style: const TextStyle(color: redup)),
                    const SizedBox(height: 6),
                    const Text(
                      'Tunjukkan ke guru bila kartu tertinggal',
                      style: TextStyle(color: redup, fontSize: 12),
                    ),
                  ],
                ),
              ),
              const SizedBox(height: 10),
              _statusHariIni(),
              Muncul(
                urutan: 3,
                child: const Kartu(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.stretch,
                    children: [
                      Text(
                        'Cara memakai kartu',
                        style: TextStyle(
                          fontWeight: FontWeight.w700,
                          color: tinta,
                        ),
                      ),
                      Text(
                        'Bawa kartu setiap hari ke sekolah.',
                        style: TextStyle(fontSize: 12, color: redup),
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
