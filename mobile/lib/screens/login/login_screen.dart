import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';

import '../../core/config.dart';
import '../../core/ui.dart';
import '../../main.dart';
import '../../services/api.dart';

class LoginScreen extends StatefulWidget {
  const LoginScreen({super.key});

  @override
  State<LoginScreen> createState() => _LoginScreenState();
}

class _LoginScreenState extends State<LoginScreen> with SingleTickerProviderStateMixin {
  final _username = TextEditingController();
  final _password = TextEditingController();
  late final _melayang = AnimationController(vsync: this, duration: const Duration(seconds: 2))
    ..repeat(reverse: true);
  bool _sibuk = false;
  bool _lihat = false;
  String? _galat;

  // Hanya untuk uji di laptop (mode debug). Akun contoh dari DatabaseSeeder.
  Future<void> _masukCepat(String username) async {
    _username.text = username;
    _password.text = 'rahasia-lokal-123';
    await _masuk();
  }

  Future<void> _masuk() async {
    setState(() {
      _sibuk = true;
      _galat = null;
    });
    try {
      final peran = await Api.login(_username.text.trim(), _password.text);
      if (!mounted) return;
      Navigator.pushReplacement(context, MaterialPageRoute(builder: (_) => beranda(peran)));
    } on GagalApi catch (e) {
      if (mounted) setState(() => _galat = e.pesan);
    } finally {
      if (mounted) setState(() => _sibuk = false);
    }
  }

  @override
  void dispose() {
    _melayang.dispose();
    _username.dispose();
    _password.dispose();
    super.dispose();
  }

  InputDecoration _kolom(String label, IconData ikon, {Widget? akhir}) => InputDecoration(
        labelText: label,
        prefixIcon: Icon(ikon),
        suffixIcon: akhir,
        filled: true,
        fillColor: Colors.white,
        border: OutlineInputBorder(borderRadius: BorderRadius.circular(16), borderSide: BorderSide.none),
      );

  @override
  Widget build(BuildContext context) {
    final diam = MediaQuery.of(context).disableAnimations;
    return Scaffold(
      appBar: const BilahPlita('PLITA'),
      body: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          Muncul(
            child: Container(
              height: 220,
              clipBehavior: Clip.antiAlias,
              decoration: BoxDecoration(
                gradient: const LinearGradient(colors: [Color(0xFFFDEDEC), Color(0xFFFBD9D7)]),
                borderRadius: BorderRadius.circular(28),
              ),
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  AnimatedBuilder(
                    animation: _melayang,
                    builder: (_, anak) => Transform.translate(
                      offset: Offset(0, diam ? 0 : -8 * Curves.easeInOut.transform(_melayang.value)),
                      child: anak,
                    ),
                    child: Container(
                      width: 100,
                      height: 100,
                      decoration: const BoxDecoration(shape: BoxShape.circle, gradient: gradasiMerah),
                      child: const Icon(Icons.qr_code_2, size: 56, color: Colors.white),
                    ),
                  ),
                  const SizedBox(height: 18),
                  const Text('Pemantauan Siswa Terpadu',
                      style: TextStyle(color: merahTua, fontWeight: FontWeight.w800)),
                ],
              ),
            ),
          ),
          const SizedBox(height: 16),
          Muncul(
            urutan: 2,
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                            const Text('Masuk',
                                style: TextStyle(fontSize: 26, fontWeight: FontWeight.w800, color: tinta)),
                            const Text('Masuk dengan akun yang diberikan sekolah.', style: TextStyle(color: redup)),
                            const SizedBox(height: 16),
                            TextField(controller: _username, decoration: _kolom('Username', Icons.person_outline)),
                            const SizedBox(height: 12),
                            TextField(
                              controller: _password,
                              obscureText: !_lihat,
                              onSubmitted: (_) => _sibuk ? null : _masuk(),
                              decoration: _kolom(
                                'Password',
                                Icons.lock_outline,
                                akhir: IconButton(
                                  onPressed: () => setState(() => _lihat = !_lihat),
                                  icon: Icon(_lihat ? Icons.visibility_off : Icons.visibility),
                                ),
                              ),
                            ),
                            AnimatedSize(
                              duration: const Duration(milliseconds: 250),
                              child: _galat == null
                                  ? const SizedBox(width: double.infinity, height: 16)
                                  : Padding(
                                      padding: const EdgeInsets.symmetric(vertical: 12),
                                      child: Text(_galat!, style: const TextStyle(color: merah)),
                                    ),
                            ),
                            FilledButton(
                              onPressed: _sibuk ? null : _masuk,
                              style: FilledButton.styleFrom(padding: const EdgeInsets.symmetric(vertical: 16)),
                              child: Text(_sibuk ? 'Memeriksa...' : 'Masuk'),
                            ),
                            if (kDebugMode) ...[
                              const SizedBox(height: 16),
                              const Text('Masuk cepat (mode uji)',
                                  textAlign: TextAlign.center, style: TextStyle(color: redup, fontSize: 12)),
                              const SizedBox(height: 8),
                              Row(
                                children: [
                                  Expanded(
                                    child: OutlinedButton(
                                      onPressed: _sibuk ? null : () => _masukCepat('guru1'),
                                      child: const Text('Guru'),
                                    ),
                                  ),
                                  const SizedBox(width: 8),
                                  Expanded(
                                    child: OutlinedButton(
                                      onPressed: _sibuk ? null : () => _masukCepat('1001'),
                                      child: const Text('Siswa'),
                                    ),
                                  ),
                                ],
                              ),
                            ],
              ],
            ),
          ),
          const SizedBox(height: 16),
          const Muncul(
            urutan: 3,
            child: Kartu(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.stretch,
                children: [
                  Text('Lupa password?', style: TextStyle(fontWeight: FontWeight.w700, color: tinta)),
                  Text('Hubungi operator sekolah.', style: TextStyle(fontSize: 12, color: redup)),
                ],
              ),
            ),
          ),
          const Text('SDN 3 Ciherang · PLITA',
              textAlign: TextAlign.center, style: TextStyle(color: redup, fontSize: 12)),
        ],
      ),
    );
  }
}
