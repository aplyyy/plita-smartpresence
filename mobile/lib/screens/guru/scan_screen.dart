import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:mobile_scanner/mobile_scanner.dart';

import '../../core/config.dart';
import '../../core/ui.dart';
import '../../services/api.dart';

class ScanScreen extends StatefulWidget {
  const ScanScreen({super.key});

  @override
  State<ScanScreen> createState() => _ScanScreenState();
}

class _ScanScreenState extends State<ScanScreen> with SingleTickerProviderStateMixin {
  late final _kamera = MobileScannerController(formats: const [BarcodeFormat.qrCode]);
  late final _garis = AnimationController(vsync: this, duration: const Duration(milliseconds: 1800))
    ..repeat(reverse: true);
  final _terakhir = <String, DateTime>{};
  String _jenis = 'datang';
  String _hasil = 'Arahkan kamera ke kartu siswa';
  bool? _berhasil;
  int _nomor = 0;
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
      _berhasil = berhasil;
      _nomor++;
    });
  }

  @override
  void dispose() {
    _garis.dispose();
    if (bisaPindaiKamera) _kamera.dispose();
    super.dispose();
  }

  /// Bingkai bidik dan garis merah yang bergerak di atas kamera.
  Widget _bidik() => IgnorePointer(
        child: Center(
          child: FractionallySizedBox(
            widthFactor: 0.7,
            child: AspectRatio(
              aspectRatio: 1,
              child: DecoratedBox(
                decoration: BoxDecoration(
                  border: Border.all(color: Colors.white, width: 3),
                  borderRadius: BorderRadius.circular(20),
                ),
                child: AnimatedBuilder(
                  animation: _garis,
                  builder: (_, anak) => Align(
                    alignment: Alignment(0, Curves.easeInOut.transform(_garis.value) * 1.7 - 0.85),
                    child: anak,
                  ),
                  child: Container(
                    height: 4,
                    margin: const EdgeInsets.symmetric(horizontal: 14),
                    decoration: BoxDecoration(
                      color: const Color(0xFFFF4B50),
                      borderRadius: BorderRadius.circular(2),
                      boxShadow: const [BoxShadow(color: Color(0xFFFF4B50), blurRadius: 16, spreadRadius: 2)],
                    ),
                  ),
                ),
              ),
            ),
          ),
        ),
      );

  Widget _kartuHasil() {
    final warna = switch (_berhasil) { true => warnaStatus('hadir'), false => merah, null => redup };
    return AnimatedSwitcher(
      duration: const Duration(milliseconds: 450),
      switchInCurve: Curves.easeOutBack,
      transitionBuilder: (anak, a) => ScaleTransition(scale: a, child: anak),
      child: Container(
        key: ValueKey(_nomor),
        width: double.infinity,
        padding: const EdgeInsets.all(16),
        decoration: BoxDecoration(
          color: Color.alphaBlend(warna.withValues(alpha: 0.12), Colors.white),
          borderRadius: BorderRadius.circular(20),
        ),
        child: Row(
          children: [
            Icon(
              switch (_berhasil) { true => Icons.check_circle, false => Icons.error, null => Icons.badge_outlined },
              size: 40,
              color: warna,
            ),
            const SizedBox(width: 12),
            Expanded(child: Text(_hasil, style: const TextStyle(fontSize: 16, color: tinta))),
          ],
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    if (!bisaPindaiKamera) {
      return const Kosong(
        'Scan kartu dilakukan di HP, web, atau Mac. Di komputer ini gunakan menu Hari ini.',
        ikon: Icons.no_photography_outlined,
      );
    }
    return Padding(
      padding: const EdgeInsets.all(12),
      child: Column(
        children: [
          Container(
            padding: const EdgeInsets.all(4),
            decoration: BoxDecoration(color: Colors.white, borderRadius: BorderRadius.circular(99)),
            child: Row(
              children: [
                for (final (nilai, label) in const [('datang', 'Datang'), ('pulang', 'Pulang')])
                  Expanded(
                    child: GestureDetector(
                      onTap: () => setState(() => _jenis = nilai),
                      child: AnimatedContainer(
                        duration: const Duration(milliseconds: 220),
                        padding: const EdgeInsets.symmetric(vertical: 10),
                        alignment: Alignment.center,
                        decoration: BoxDecoration(
                          color: _jenis == nilai ? merah : Colors.transparent,
                          borderRadius: BorderRadius.circular(99),
                        ),
                        child: Text(label,
                            style: TextStyle(
                                color: _jenis == nilai ? Colors.white : tinta, fontWeight: FontWeight.w700)),
                      ),
                    ),
                  ),
              ],
            ),
          ),
          const SizedBox(height: 12),
          Expanded(
            child: ClipRRect(
              borderRadius: BorderRadius.circular(20),
              child: ColoredBox(
                color: const Color(0xFF1B1212),
                child: Stack(
                  fit: StackFit.expand,
                  children: [MobileScanner(controller: _kamera, onDetect: _terbaca), _bidik()],
                ),
              ),
            ),
          ),
          const SizedBox(height: 12),
          _kartuHasil(),
        ],
      ),
    );
  }
}
