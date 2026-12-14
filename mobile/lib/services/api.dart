import 'dart:convert';

import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:http/http.dart' as http;

import '../core/config.dart';

class GagalApi implements Exception {
  GagalApi(this.pesan);
  final String pesan;
  @override
  String toString() => pesan;
}

class Api {
  // di macOS pakai keychain biasa supaya tidak perlu akun developer Apple
  static const _simpanan = FlutterSecureStorage(
    mOptions: MacOsOptions(usesDataProtectionKeychain: false),
  );
  static void Function()? saatSesiHabis;

  static Future<String?> peran() => _simpanan.read(key: 'peran');

  static Future<dynamic> _minta(String metode, String alamat, [Map<String, dynamic>? isi]) async {
    final token = await _simpanan.read(key: 'token');
    final permintaan = http.Request(metode, Uri.parse('$apiUrl$alamat'))
      ..headers.addAll({
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        if (token != null) 'Authorization': 'Bearer $token',
      });
    if (isi != null) permintaan.body = jsonEncode(isi);

    final http.Response jawab;
    try {
      jawab = await http.Response.fromStream(
        await permintaan.send().timeout(const Duration(seconds: 15)),
      );
    } catch (_) {
      throw GagalApi('Tidak bisa terhubung ke server. Periksa internet.');
    }

    if (jawab.statusCode == 401) {
      await _hapus();
      saatSesiHabis?.call();
      throw GagalApi('Sesi habis, silakan login lagi.');
    }

    dynamic data;
    try {
      data = jawab.body.isEmpty ? null : jsonDecode(jawab.body);
    } catch (_) {
      throw GagalApi('Server bermasalah (${jawab.statusCode}).');
    }
    if (jawab.statusCode >= 400) {
      throw GagalApi('${data?['pesan'] ?? data?['message'] ?? 'Gagal (${jawab.statusCode})'}');
    }
    return data;
  }

  static Future<String> login(String username, String password) async {
    final data = await _minta('POST', '/login', {'username': username, 'password': password});
    await _simpanan.write(key: 'token', value: data['token'] as String);
    await _simpanan.write(key: 'peran', value: data['peran'] as String);
    return data['peran'] as String;
  }

  static Future<void> logout() async {
    try {
      await _minta('POST', '/logout');
    } on GagalApi {
      // tanpa internet pun tetap keluar dari HP ini
    }
    await _hapus();
    saatSesiHabis?.call();
  }

  static Future<void> _hapus() async {
    await _simpanan.delete(key: 'token');
    await _simpanan.delete(key: 'peran');
  }

  static Future<dynamic> ambil(String alamat) => _minta('GET', alamat);

  static Future<String> scan(String kode, String jenis) async =>
      (await _minta('POST', '/scan', {'kode': kode, 'jenis': jenis}))['pesan'] as String;

  static Future<void> ubahStatus(int idSiswa, String status, [String? keterangan]) async =>
      _minta('PUT', '/kehadiran/$idSiswa', {'status': status, 'keterangan': keterangan ?? ''});
}
