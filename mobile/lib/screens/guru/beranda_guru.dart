import 'package:flutter/material.dart';

import '../../core/config.dart';
import '../profil_screen.dart';
import 'hari_ini_screen.dart';
import 'scan_screen.dart';

class BerandaGuru extends StatefulWidget {
  const BerandaGuru({super.key});

  @override
  State<BerandaGuru> createState() => _BerandaGuruState();
}

class _BerandaGuruState extends State<BerandaGuru> {
  int _menu = 0;

  static const _judul = ['Scan QR', 'Kehadiran Hari Ini', 'Profil'];

  @override
  Widget build(BuildContext context) {
    // hanya layar aktif yang dibuat, jadi kamera mati saat pindah menu
    const layar = [ScanScreen(), HariIniScreen(), ProfilScreen()];
    return Scaffold(
      backgroundColor: krem,
      appBar: AppBar(
        backgroundColor: merah,
        foregroundColor: Colors.white,
        elevation: 0,
        title: Text(
          'PLITA · ${_judul[_menu]}',
          style: const TextStyle(fontWeight: FontWeight.w600),
        ),
      ),
      body: layar[_menu],
      bottomNavigationBar: DecoratedBox(
        decoration: const BoxDecoration(
          border: Border(top: BorderSide(color: Color(0xFFE0DBD3))),
        ),
        child: NavigationBar(
          selectedIndex: _menu,
          backgroundColor: Colors.white,
          surfaceTintColor: Colors.white,
          indicatorColor: merah.withValues(alpha: 0.12),
          onDestinationSelected: (i) => setState(() => _menu = i),
          destinations: const [
            NavigationDestination(
              icon: Icon(Icons.qr_code_scanner_outlined),
              selectedIcon: Icon(Icons.qr_code_scanner, color: merah),
              label: 'Scan',
            ),
            NavigationDestination(
              icon: Icon(Icons.checklist_outlined),
              selectedIcon: Icon(Icons.checklist, color: merah),
              label: 'Hari ini',
            ),
            NavigationDestination(
              icon: Icon(Icons.person_outline),
              selectedIcon: Icon(Icons.person, color: merah),
              label: 'Profil',
            ),
          ],
        ),
      ),
    );
  }
}
