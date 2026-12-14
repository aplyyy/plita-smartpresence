import 'package:flutter/material.dart';

import '../../core/ui.dart';
import '../../models/kehadiran.dart';
import '../../services/api.dart';

class HariIniScreen extends StatefulWidget {
  const HariIniScreen({super.key});

  @override
  State<HariIniScreen> createState() => _HariIniScreenState();
}

class _HariIniScreenState extends State<HariIniScreen> {
  late Future<List<Kehadiran>> _data = _muat();

  Future<List<Kehadiran>> _muat() async => [
        for (final j in await Api.ambil('/kehadiran/hari-ini') as List)
          Kehadiran.dariJson(j as Map<String, dynamic>),
      ];

  Future<void> _segarkan() async {
    final baru = _muat();
    setState(() => _data = baru);
    await baru;
  }

  Future<void> _ubah(Kehadiran k, String status) async {
    try {
      await Api.ubahStatus(k.idSiswa!, status);
      if (mounted) setState(() => _data = _muat());
    } on GagalApi catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.pesan)));
    }
  }

  Widget _kepala(List<Kehadiran> semua) {
    final tercatat = semua.where((k) => k.status != null).length;
    return KepalaMerah(
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(tanggalPanjang(DateTime.now()), style: const TextStyle(color: Colors.white70)),
          const SizedBox(height: 4),
          Text('$tercatat dari ${semua.length} siswa tercatat',
              style: const TextStyle(color: Colors.white, fontSize: 20, fontWeight: FontWeight.w800)),
          const SizedBox(height: 12),
          TweenAnimationBuilder<double>(
            tween: Tween(begin: 0, end: tercatat / semua.length),
            duration: const Duration(milliseconds: 900),
            curve: Curves.easeOutCubic,
            builder: (_, v, _) => LinearProgressIndicator(
              value: v,
              minHeight: 10,
              borderRadius: BorderRadius.circular(5),
              color: Colors.white,
              backgroundColor: Colors.white24,
            ),
          ),
        ],
      ),
    );
  }

  Widget _baris(Kehadiran k) => Kartu(
        child: Row(
          children: [
            Inisial(k.nama ?? '-', warna: warnaStatus(k.status)),
            const SizedBox(width: 12),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(k.nama ?? '-', style: const TextStyle(fontWeight: FontWeight.w700, color: tinta)),
                  Text(k.jam, style: const TextStyle(fontSize: 12, color: redup)),
                  const SizedBox(height: 6),
                  LencanaStatus(k.status),
                ],
              ),
            ),
            PopupMenuButton<String>(
              tooltip: 'Ubah status',
              icon: const Icon(Icons.edit_outlined),
              onSelected: (status) => _ubah(k, status),
              itemBuilder: (_) => [
                for (final st in daftarStatus)
                  PopupMenuItem(
                    value: st,
                    child: Row(
                      children: [
                        Icon(ikonStatus(st), color: warnaStatus(st)),
                        const SizedBox(width: 8),
                        Text(judulStatus(st)),
                      ],
                    ),
                  ),
              ],
            ),
          ],
        ),
      );

  @override
  Widget build(BuildContext context) {
    return FutureBuilder(
      future: _data,
      builder: (context, s) {
        if (s.hasError) return Kosong('${s.error}', ikon: Icons.wifi_off);
        if (!s.hasData) return const Center(child: CircularProgressIndicator());
        final semua = s.data!;
        if (semua.isEmpty) return const Kosong('Belum ada siswa di kelas Anda.');
        return RefreshIndicator(
          onRefresh: _segarkan,
          child: ListView(
            padding: const EdgeInsets.all(12),
            children: [
              Muncul(child: _kepala(semua)),
              const SizedBox(height: 10),
              RingkasanStatus(semua.map((k) => k.status)),
              const SizedBox(height: 14),
              for (final (i, k) in semua.indexed) Muncul(urutan: i + 2, child: _baris(k)),
            ],
          ),
        );
      },
    );
  }
}
