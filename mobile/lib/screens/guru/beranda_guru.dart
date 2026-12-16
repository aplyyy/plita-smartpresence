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
      appBar: const BilahPlita('PLITA - Guru'),
      body: layar[_menu],
      bottomNavigationBar: NavPlita(
        pilih: _menu,
        saatPilih: (i) => setState(() => _menu = i),
        menu: const [(Icons.qr_code_scanner, 'Scan'), (Icons.format_list_bulleted, 'Hari ini'), (Icons.person_outline, 'Profil')],
      ),
    );
  }
}
