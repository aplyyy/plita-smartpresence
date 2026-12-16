import 'package:flutter/material.dart';

import '../../core/config.dart';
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

  static const _judul = ['QR Saya', 'Riwayat Kehadiran', 'Profil'];

  @override
  Widget build(BuildContext context) {
    const layar = [QrScreen(), RiwayatScreen(), ProfilScreen()];
    return Scaffold(
      backgroundColor: krem,
      appBar: AppBar(
        backgroundColor: merah,
        foregroundColor: Colors.white,
        elevation: 0,
        scrolledUnderElevation: 0,
        titleSpacing: 16,
        title: Row(
          children: [
            Container(
              width: 30,
              height: 30,
              decoration: BoxDecoration(
                color: Colors.white.withValues(alpha: 0.18),
                borderRadius: BorderRadius.circular(8),
              ),
              child: const Icon(Icons.school_rounded, size: 18, color: Colors.white),
            ),
            const SizedBox(width: 10),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                mainAxisSize: MainAxisSize.min,
                children: [
                  Text(
                    _judul[_menu],
                    style: const TextStyle(
                      fontSize: 16,
                      fontWeight: FontWeight.w700,
                      height: 1.15,
                    ),
                  ),
                  const Text(
                    'PLITA · SDN 3 Ciherang',
                    style: TextStyle(
                      fontSize: 11,
                      color: Colors.white70,
                      fontWeight: FontWeight.w400,
                      height: 1.2,
                    ),
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
      body: layar[_menu],
      bottomNavigationBar: Container(
        decoration: BoxDecoration(
          color: Colors.white,
          border: const Border(top: BorderSide(color: Color(0xFFE0DBD3))),
          boxShadow: [
            BoxShadow(
              color: Colors.black.withValues(alpha: 0.05),
              blurRadius: 12,
              offset: const Offset(0, -2),
            ),
          ],
        ),
        child: NavigationBar(
          selectedIndex: _menu,
          height: 68,
          backgroundColor: Colors.white,
          surfaceTintColor: Colors.white,
          indicatorColor: merah.withValues(alpha: 0.12),
          onDestinationSelected: (i) => setState(() => _menu = i),
          destinations: const [
            NavigationDestination(
              icon: Icon(Icons.qr_code_2_outlined),
              selectedIcon: Icon(Icons.qr_code_2, color: merah),
              label: 'QR Saya',
            ),
            NavigationDestination(
              icon: Icon(Icons.history_outlined),
              selectedIcon: Icon(Icons.history, color: merah),
              label: 'Riwayat',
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
