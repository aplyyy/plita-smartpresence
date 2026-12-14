import 'package:flutter/material.dart';

import '../../core/ui.dart';
import '../profil_screen.dart';
import 'qr_screen.dart';
import 'riwayat_screen.dart';

class BerandaSiswa extends StatefulWidget {
  const BerandaSiswa({super.key});

  @override
  State<BerandaSiswa> createState() => _BerandaSiswaState();
}

class _BerandaSiswaState extends State<BerandaSiswa> {
  int _menu = 0;

  @override
  Widget build(BuildContext context) {
    const layar = [QrScreen(), RiwayatScreen(), ProfilScreen()];
    return Scaffold(
      appBar: AppBar(title: const Text('PLITA - Siswa')),
      body: Muncul(key: ValueKey(_menu), child: layar[_menu]),
      bottomNavigationBar: NavigationBar(
        selectedIndex: _menu,
        onDestinationSelected: (i) => setState(() => _menu = i),
        destinations: const [
          NavigationDestination(icon: Icon(Icons.qr_code), label: 'QR Saya'),
          NavigationDestination(icon: Icon(Icons.history), label: 'Riwayat'),
          NavigationDestination(icon: Icon(Icons.person), label: 'Profil'),
        ],
      ),
    );
  }
}
