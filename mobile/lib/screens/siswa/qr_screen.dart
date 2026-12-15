import 'package:flutter/material.dart';
import 'package:qr_flutter/qr_flutter.dart';

import '../../core/config.dart';
import '../../services/api.dart';

class QrScreen extends StatefulWidget {
  const QrScreen({super.key});

  @override
  State<QrScreen> createState() => _QrScreenState();
}

class _QrScreenState extends State<QrScreen> {
  Map<String, dynamic>? _data;
  bool _memuat = true;
  bool _menyegarkan = false;
  String? _galat;

  @override
  void initState() {
    super.initState();
    _muat();
  }

  Future<void> _muat({bool tampilkanLoading = true}) async {
    if (mounted) {
      setState(() {
        if (tampilkanLoading) _memuat = true;
        _menyegarkan = !tampilkanLoading;
        _galat = null;
      });
    }
    try {
      final hasil = await Api.ambil('/siswa/qr') as Map<String, dynamic>;
      if (!mounted) return;
      setState(() {
        _data = hasil;
        _galat = null;
        _memuat = false;
        _menyegarkan = false;
      });
    } on GagalApi catch (e) {
      if (!mounted) return;
      setState(() {
        _galat = e.pesan;
        _memuat = false;
        _menyegarkan = false;
      });
    } catch (_) {
      if (!mounted) return;
      setState(() {
        _galat = 'Gagal memuat kode QR.';
        _memuat = false;
        _menyegarkan = false;
      });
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
            const SizedBox(height: 72),
            Icon(Icons.cloud_off_outlined, size: 52, color: Colors.grey.shade500),
            const SizedBox(height: 12),
            Text(
              _galat!,
              textAlign: TextAlign.center,
              style: const TextStyle(fontSize: 15),
            ),
            const SizedBox(height: 18),
            Center(
              child: FilledButton.icon(
                style: FilledButton.styleFrom(
                  backgroundColor: merah,
                  padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 12),
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                ),
                onPressed: _muat,
                icon: const Icon(Icons.refresh),
                label: const Text('Coba Lagi'),
              ),
            ),
          ],
        ),
      );
    }

    final d = _data!;
    final kode = '${d['kode'] ?? ''}';
    final nama = '${d['nama'] ?? '-'}';
    final kelas = '${d['kelas'] ?? '-'}';

    return RefreshIndicator(
      color: merah,
      onRefresh: () => _muat(tampilkanLoading: false),
      child: ListView(
        physics: const AlwaysScrollableScrollPhysics(),
        padding: const EdgeInsets.fromLTRB(18, 20, 18, 28),
        children: [
          Container(
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(24),
              border: Border.all(color: const Color(0xFFE0DBD3)),
              boxShadow: [
                BoxShadow(
                  color: Colors.black.withValues(alpha: 0.06),
                  blurRadius: 20,
                  offset: const Offset(0, 8),
                ),
              ],
            ),
            clipBehavior: Clip.antiAlias,
            child: Column(
              children: [
                // Header kartu merah bergradasi
                Stack(
                  children: [
                    Container(
                      width: double.infinity,
                      padding: const EdgeInsets.fromLTRB(20, 18, 20, 20),
                      decoration: const BoxDecoration(
                        gradient: LinearGradient(
                          colors: [merah, Color(0xFF8B0608)],
                          begin: Alignment.topLeft,
                          end: Alignment.bottomRight,
                        ),
                      ),
                      child: Row(
                        children: [
                          Container(
                            width: 42,
                            height: 42,
                            decoration: BoxDecoration(
                              color: Colors.white.withValues(alpha: 0.18),
                              borderRadius: BorderRadius.circular(12),
                            ),
                            child: const Icon(
                              Icons.qr_code_2_rounded,
                              color: Colors.white,
                              size: 24,
                            ),
                          ),
                          const SizedBox(width: 12),
                          const Expanded(
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Text(
                                  'KARTU ABSENSI SISWA',
                                  style: TextStyle(
                                    color: Colors.white,
                                    fontSize: 13,
                                    fontWeight: FontWeight.w800,
                                    letterSpacing: 0.9,
                                  ),
                                ),
                                SizedBox(height: 2),
                                Text(
                                  'SDN 3 Ciherang · PLITA',
                                  style: TextStyle(
                                    color: Colors.white70,
                                    fontSize: 12,
                                  ),
                                ),
                              ],
                            ),
                          ),
                          Container(
                            padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                            decoration: BoxDecoration(
                              color: Colors.white.withValues(alpha: 0.2),
                              borderRadius: BorderRadius.circular(999),
                            ),
                            child: const Row(
                              mainAxisSize: MainAxisSize.min,
                              children: [
                                Icon(Icons.verified_rounded, size: 13, color: Colors.white),
                                SizedBox(width: 4),
                                Text(
                                  'AKTIF',
                                  style: TextStyle(
                                    color: Colors.white,
                                    fontSize: 10.5,
                                    fontWeight: FontWeight.w700,
                                    letterSpacing: 0.6,
                                  ),
                                ),
                              ],
                            ),
                          ),
                        ],
                      ),
                    ),
                    Positioned(
                      right: -24,
                      top: -24,
                      child: Container(
                        width: 96,
                        height: 96,
                        decoration: BoxDecoration(
                          shape: BoxShape.circle,
                          color: Colors.white.withValues(alpha: 0.08),
                        ),
                      ),
                    ),
                  ],
                ),
                // Area QR dengan bingkai sudut
                Padding(
                  padding: const EdgeInsets.fromLTRB(24, 26, 24, 22),
                  child: Column(
                    children: [
                      if (kode.isEmpty)
                        const Padding(
                          padding: EdgeInsets.symmetric(vertical: 64),
                          child: Text(
                            'Kode QR belum tersedia.',
                            style: TextStyle(color: Colors.black54),
                          ),
                        )
                      else
                        _BingkaiQr(kode: kode),
                      const SizedBox(height: 22),
                      const _GarisTiket(),
                      const SizedBox(height: 18),
                      Text(
                        nama,
                        textAlign: TextAlign.center,
                        style: const TextStyle(
                          fontSize: 21,
                          fontWeight: FontWeight.w800,
                          color: Color(0xFF1F1B18),
                          letterSpacing: -0.2,
                        ),
                      ),
                      const SizedBox(height: 8),
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 6),
                        decoration: BoxDecoration(
                          color: merah.withValues(alpha: 0.10),
                          borderRadius: BorderRadius.circular(999),
                          border: Border.all(color: merah.withValues(alpha: 0.2)),
                        ),
                        child: Row(
                          mainAxisSize: MainAxisSize.min,
                          children: [
                            const Icon(Icons.class_outlined, size: 15, color: merah),
                            const SizedBox(width: 6),
                            Text(
                              kelas,
                              style: const TextStyle(
                                color: merah,
                                fontSize: 13,
                                fontWeight: FontWeight.w700,
                              ),
                            ),
                          ],
                        ),
                      ),
                    ],
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(height: 16),
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 12),
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(14),
              border: Border.all(color: const Color(0xFFE0DBD3)),
            ),
            child: Row(
              children: [
                Container(
                  width: 34,
                  height: 34,
                  decoration: BoxDecoration(
                    color: merah.withValues(alpha: 0.10),
                    borderRadius: BorderRadius.circular(10),
                  ),
                  child: const Icon(Icons.qr_code_scanner_rounded, size: 18, color: merah),
                ),
                const SizedBox(width: 12),
                const Expanded(
                  child: Text(
                    'Arahkan QR ini ke kamera guru saat datang dan pulang sekolah.',
                    style: TextStyle(fontSize: 13, color: Colors.black87, height: 1.35),
                  ),
                ),
                const SizedBox(width: 8),
                IconButton(
                  onPressed: _menyegarkan ? null : () => _muat(tampilkanLoading: false),
                  tooltip: 'Muat ulang QR',
                  icon: _menyegarkan
                      ? const SizedBox(
                          width: 18,
                          height: 18,
                          child: CircularProgressIndicator(strokeWidth: 2, color: merah),
                        )
                      : const Icon(Icons.refresh_rounded, color: merah),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}

class _BingkaiQr extends StatelessWidget {
  const _BingkaiQr({required this.kode});

  final String kode;

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        color: krem.withValues(alpha: 0.55),
        borderRadius: BorderRadius.circular(20),
        border: Border.all(color: const Color(0xFFE0DBD3)),
      ),
      child: Stack(
        children: [
          Container(
            padding: const EdgeInsets.all(12),
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(14),
            ),
            child: QrImageView(
              data: kode,
              version: QrVersions.auto,
              size: 215,
              backgroundColor: Colors.white,
            ),
          ),
          const Positioned(top: 0, left: 0, child: _SudutQr(kiri: true, atas: true)),
          const Positioned(top: 0, right: 0, child: _SudutQr(kiri: false, atas: true)),
          const Positioned(bottom: 0, left: 0, child: _SudutQr(kiri: true, atas: false)),
          const Positioned(bottom: 0, right: 0, child: _SudutQr(kiri: false, atas: false)),
        ],
      ),
    );
  }
}

class _SudutQr extends StatelessWidget {
  const _SudutQr({required this.kiri, required this.atas});

  final bool kiri;
  final bool atas;

  @override
  Widget build(BuildContext context) {
    const sisi = BorderSide(color: merah, width: 3);
    return Container(
      width: 22,
      height: 22,
      decoration: BoxDecoration(
        border: Border(
          top: atas ? sisi : BorderSide.none,
          bottom: atas ? BorderSide.none : sisi,
          left: kiri ? sisi : BorderSide.none,
          right: kiri ? BorderSide.none : sisi,
        ),
        borderRadius: BorderRadius.only(
          topLeft: (atas && kiri) ? const Radius.circular(8) : Radius.zero,
          topRight: (atas && !kiri) ? const Radius.circular(8) : Radius.zero,
          bottomLeft: (!atas && kiri) ? const Radius.circular(8) : Radius.zero,
          bottomRight: (!atas && !kiri) ? const Radius.circular(8) : Radius.zero,
        ),
      ),
    );
  }
}

class _GarisTiket extends StatelessWidget {
  const _GarisTiket();

  @override
  Widget build(BuildContext context) {
    return LayoutBuilder(
      builder: (context, constraints) {
        final jumlah = (constraints.maxWidth / 12).floor().clamp(8, 36);
        return Row(
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: List.generate(
            jumlah,
            (_) => Container(
              width: 6,
              height: 1.5,
              color: const Color(0xFFE0DBD3),
            ),
          ),
        );
      },
    );
  }
}
