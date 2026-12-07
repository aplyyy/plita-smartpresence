import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';

// Alamat server bisa diganti saat build: --dart-define=API_URL=https://.../api
const _apiDariBuild = String.fromEnvironment('API_URL');

// Emulator Android memanggil laptop lewat 10.0.2.2; web dan desktop lewat 127.0.0.1.
final apiUrl = _apiDariBuild.isNotEmpty
    ? _apiDariBuild
    : !kIsWeb && defaultTargetPlatform == TargetPlatform.android
        ? 'http://10.0.2.2:8000/api'
        : 'http://127.0.0.1:8000/api';

// Paket mobile_scanner belum mendukung kamera di Windows dan Linux.
final bisaPindaiKamera = kIsWeb ||
    defaultTargetPlatform == TargetPlatform.android ||
    defaultTargetPlatform == TargetPlatform.iOS ||
    defaultTargetPlatform == TargetPlatform.macOS;
const merah = Color(0xFFBB080B);
const krem = Color(0xFFF0EDE8);
