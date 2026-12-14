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
        fillColor: krem.withValues(alpha: 0.6),
        border: OutlineInputBorder(borderRadius: BorderRadius.circular(16), borderSide: BorderSide.none),
      );

  @override
  Widget build(BuildContext context) {
    final diam = MediaQuery.of(context).disableAnimations;
    return Scaffold(
      body: LayoutBuilder(
        builder: (context, ukuran) => SingleChildScrollView(
          child: ConstrainedBox(
            constraints: BoxConstraints(minHeight: ukuran.maxHeight),
            child: IntrinsicHeight(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.stretch,
                children: [
                  Expanded(
                    child: Container(
                      decoration: const BoxDecoration(
                        gradient: gradasiMerah,
                        borderRadius: BorderRadius.vertical(bottom: Radius.circular(40)),
                      ),
                      padding: const EdgeInsets.fromLTRB(24, 56, 24, 28),
                      child: Column(
                        mainAxisAlignment: MainAxisAlignment.center,
                        children: [
                          AnimatedBuilder(
                            animation: _melayang,
                            builder: (_, anak) => Transform.translate(
                              offset: Offset(0, diam ? 0 : -10 * Curves.easeInOut.transform(_melayang.value)),
                              child: anak,
                            ),
                            child: Container(
                              padding: const EdgeInsets.all(22),
                              decoration: BoxDecoration(
                                color: Colors.white,
                                borderRadius: BorderRadius.circular(32),
                                boxShadow: const [
                                  BoxShadow(color: Color(0x55000000), blurRadius: 28, offset: Offset(0, 14)),
                                ],
                              ),
                              child: const Icon(Icons.qr_code_2, size: 84, color: merah),
                            ),
                          ),
                          const SizedBox(height: 22),
                          const Muncul(
                            child: Text('PLITA',
                                style: TextStyle(color: Colors.white, fontSize: 40, fontWeight: FontWeight.w900)),
                          ),
                          const Muncul(
                            urutan: 1,
                            child: Text('Pemantauan Siswa Terpadu\nSDN 3 Ciherang',
                                textAlign: TextAlign.center, style: TextStyle(color: Colors.white70)),
                          ),
                        ],
                      ),
                    ),
                  ),
                  Padding(
                    padding: const EdgeInsets.all(20),
                    child: Muncul(
                      urutan: 3,
                      child: Kartu(
                        padding: const EdgeInsets.all(20),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.stretch,
                          children: [
                            const Text('Masuk',
                                style: TextStyle(fontSize: 22, fontWeight: FontWeight.w800, color: tinta)),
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
                    ),
                  ),
                ],
              ),
            ),
          ),
        ),
      ),
    );
  }
}
