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
      appBar: const BilahPlita('PLITA - Siswa'),
      body: Muncul(key: ValueKey(_menu), child: layar[_menu]),
      bottomNavigationBar: NavPlita(
        pilih: _menu,
        saatPilih: (i) => setState(() => _menu = i),
        menu: const [
          (Icons.qr_code, 'QR Saya'),
          (Icons.calendar_today_outlined, 'Riwayat'),
          (Icons.person_outline, 'Profil'),
        ],
      ),
    );
  }
}
