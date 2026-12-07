import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:mobile_scanner/mobile_scanner.dart';

import '../../core/config.dart';
import '../../services/api.dart';

class ScanScreen extends StatefulWidget {
  const ScanScreen({super.key});

  @override
  State<ScanScreen> createState() => _ScanScreenState();
}

class _ScanScreenState extends State<ScanScreen> {
  late final _kamera = MobileScannerController(formats: const [BarcodeFormat.qrCode]);
  final _terakhir = <String, DateTime>{};
  String _jenis = 'datang';
  String _hasil = 'Arahkan kamera ke kartu siswa';
  Color _warna = Colors.white;
  bool _sibuk = false;

  Future<void> _terbaca(BarcodeCapture tangkapan) async {
    final kode = tangkapan.barcodes.firstOrNull?.rawValue;
    if (kode == null || _sibuk) return;

    final kunci = '$_jenis|$kode';
    final dulu = _terakhir[kunci];
    if (dulu != null && DateTime.now().difference(dulu).inSeconds < 8) return;
    _terakhir[kunci] = DateTime.now();

    _sibuk = true;
    try {
      _tampil(await Api.scan(kode, _jenis), true);
    } on GagalApi catch (e) {
      if (e.pesan.startsWith('Tidak bisa terhubung')) _terakhir.remove(kunci);
      _tampil(e.pesan, false);
    } finally {
      _sibuk = false;
    }
  }

  void _tampil(String pesan, bool berhasil) {
    if (!mounted) return;
    berhasil ? HapticFeedback.mediumImpact() : HapticFeedback.vibrate();
    setState(() {
      _hasil = pesan;
      _warna = berhasil ? Colors.green.shade100 : Colors.red.shade100;
    });
  }

  @override
  void dispose() {
    if (bisaPindaiKamera) _kamera.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    if (!bisaPindaiKamera) {
      return const Center(
        child: Padding(
          padding: EdgeInsets.all(24),
          child: Text(
            'Scan kartu dilakukan di HP, web, atau Mac. '
            'Di komputer ini gunakan menu Hari ini.',
            textAlign: TextAlign.center,
          ),
        ),
      );
    }
    return Column(
      children: [
        Padding(
          padding: const EdgeInsets.all(12),
          child: SegmentedButton<String>(
            segments: const [
              ButtonSegment(value: 'datang', label: Text('Datang')),
              ButtonSegment(value: 'pulang', label: Text('Pulang')),
            ],
            selected: {_jenis},
            onSelectionChanged: (pilih) => setState(() => _jenis = pilih.first),
          ),
        ),
        Expanded(child: MobileScanner(controller: _kamera, onDetect: _terbaca)),
        Container(
          width: double.infinity,
          color: _warna,
          padding: const EdgeInsets.all(20),
          child: Text(_hasil, textAlign: TextAlign.center, style: const TextStyle(fontSize: 18)),
        ),
      ],
    );
  }
}
