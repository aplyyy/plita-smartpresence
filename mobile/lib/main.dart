import 'package:flutter/material.dart';

import 'core/config.dart';
import 'screens/guru/beranda_guru.dart';
import 'screens/login/login_screen.dart';
import 'screens/siswa/beranda_siswa.dart';
import 'services/api.dart';

final navigator = GlobalKey<NavigatorState>();

Widget beranda(String? peran) => switch (peran) {
      'guru' => const BerandaGuru(),
      'siswa' => const BerandaSiswa(),
      _ => const LoginScreen(),
    };

Future<void> main() async {
  WidgetsFlutterBinding.ensureInitialized();
  Api.saatSesiHabis = () => navigator.currentState?.pushAndRemoveUntil(
        MaterialPageRoute(builder: (_) => const LoginScreen()),
        (_) => false,
      );
  final peran = await Api.peran();

  runApp(MaterialApp(
    title: 'PLITA',
    navigatorKey: navigator,
    debugShowCheckedModeBanner: false,
    theme: ThemeData(
      colorScheme: ColorScheme.fromSeed(seedColor: merah, primary: merah),
      scaffoldBackgroundColor: krem,
      appBarTheme: const AppBarTheme(backgroundColor: merah, foregroundColor: Colors.white),
    ),
    // di layar lebar (web dan desktop) isi tetap selebar layar HP/tablet
    builder: (context, child) => ColoredBox(
      color: krem,
      child: Center(
        child: ConstrainedBox(constraints: const BoxConstraints(maxWidth: 600), child: child),
      ),
    ),
    home: beranda(peran),
  ));
}
