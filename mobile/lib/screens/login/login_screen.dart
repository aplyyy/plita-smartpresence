import 'package:flutter/material.dart';

import '../../main.dart';
import '../../services/api.dart';

class LoginScreen extends StatefulWidget {
  const LoginScreen({super.key});

  @override
  State<LoginScreen> createState() => _LoginScreenState();
}

class _LoginScreenState extends State<LoginScreen> {
  final _username = TextEditingController();
  final _password = TextEditingController();
  bool _sibuk = false;
  String? _galat;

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
    _username.dispose();
    _password.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('PLITA')),
      body: ListView(
        padding: const EdgeInsets.all(24),
        children: [
          TextField(controller: _username, decoration: const InputDecoration(labelText: 'Username')),
          TextField(
            controller: _password,
            obscureText: true,
            onSubmitted: (_) => _sibuk ? null : _masuk(),
            decoration: const InputDecoration(labelText: 'Password'),
          ),
          const SizedBox(height: 16),
          if (_galat != null) Text(_galat!, style: const TextStyle(color: Colors.red)),
          FilledButton(onPressed: _sibuk ? null : _masuk, child: Text(_sibuk ? 'Memeriksa...' : 'Masuk')),
        ],
      ),
    );
  }
}
