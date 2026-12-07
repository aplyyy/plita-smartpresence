import 'package:flutter/material.dart';
import 'package:qr_flutter/qr_flutter.dart';

import '../../services/api.dart';

class QrScreen extends StatefulWidget {
  const QrScreen({super.key});

  @override
  State<QrScreen> createState() => _QrScreenState();
}

class _QrScreenState extends State<QrScreen> {
  late final Future<dynamic> _data = Api.ambil('/siswa/qr');

  @override
  Widget build(BuildContext context) {
    return FutureBuilder(
      future: _data,
      builder: (context, s) {
        if (s.hasError) return Center(child: Text('${s.error}'));
        if (!s.hasData) return const Center(child: CircularProgressIndicator());
        final d = s.data as Map<String, dynamic>;
        return Center(
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              QrImageView(data: d['kode'] as String, size: 260, backgroundColor: Colors.white),
              const SizedBox(height: 16),
              Text('${d['nama']}', style: const TextStyle(fontSize: 20, fontWeight: FontWeight.bold)),
              Text('${d['kelas']}'),
            ],
          ),
        );
      },
    );
  }
}
