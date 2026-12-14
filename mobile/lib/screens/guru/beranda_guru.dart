import 'package:flutter/material.dart';

import '../../core/ui.dart';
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

  @override
  Widget build(BuildContext context) {
    // hanya layar aktif yang dibuat, jadi kamera mati saat pindah menu
    const layar = [ScanScreen(), HariIniScreen(), ProfilScreen()];
    return Scaffold(
      appBar: AppBar(title: const Text('PLITA - Guru')),
      body: Muncul(key: ValueKey(_menu), child: layar[_menu]),
      bottomNavigationBar: NavigationBar(
        selectedIndex: _menu,
        onDestinationSelected: (i) => setState(() => _menu = i),
        destinations: const [
          NavigationDestination(icon: Icon(Icons.qr_code_scanner), label: 'Scan'),
          NavigationDestination(icon: Icon(Icons.checklist), label: 'Hari ini'),
          NavigationDestination(icon: Icon(Icons.person), label: 'Profil'),
        ],
      ),
    );
  }
}
