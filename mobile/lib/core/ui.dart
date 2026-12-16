import 'package:flutter/material.dart';

import 'config.dart';

const merahTua = Color(0xFF7F0608);
const tinta = Color(0xFF1F1A1A);
const redup = Color(0xFF6B5F5D);
const gradasiMerah = LinearGradient(
  begin: Alignment.topLeft,
  end: Alignment.bottomRight,
  colors: [Color(0xFFE4262C), merahTua],
);

const daftarStatus = ['hadir', 'sakit', 'izin', 'alpa'];

Color warnaStatus(String? status) => switch (status) {
  'hadir' => const Color(0xFF15803D),
  'sakit' => const Color(0xFFB45309),
  'izin' => const Color(0xFF1D4ED8),
  'alpa' => merah,
  _ => redup,
};

IconData ikonStatus(String? status) => switch (status) {
  'hadir' => Icons.check_circle,
  'sakit' => Icons.medical_services,
  'izin' => Icons.mail,
  'alpa' => Icons.cancel,
  _ => Icons.schedule,
};

String judulStatus(String? status) => status == null
    ? 'Belum absen'
    : status[0].toUpperCase() + status.substring(1);

const namaBulan = [
  'Januari',
  'Februari',
  'Maret',
  'April',
  'Mei',
  'Juni',
  'Juli',
  'Agustus',
  'September',
  'Oktober',
  'November',
  'Desember',
];
const namaHari = [
  'Senin',
  'Selasa',
  'Rabu',
  'Kamis',
  'Jumat',
  'Sabtu',
  'Minggu',
];

String tanggalPanjang(DateTime t) =>
    '${namaHari[t.weekday - 1]}, ${t.day} ${namaBulan[t.month - 1]} ${t.year}';

/// Isi muncul pelan dari bawah. [urutan] membuat daftar muncul bergantian.
class Muncul extends StatelessWidget {
  const Muncul({super.key, required this.child, this.urutan = 0});

  final Widget child;
  final int urutan;

  @override
  Widget build(BuildContext context) {
    // ikut pengaturan HP bila pengguna mematikan animasi
    if (MediaQuery.of(context).disableAnimations) return child;
    // satu kali dan serentak; urutan sengaja diabaikan agar kartu tidak muncul bergiliran
    return TweenAnimationBuilder<double>(
      tween: Tween(begin: 0, end: 1),
      duration: const Duration(milliseconds: 220),
      curve: Curves.easeOut,
      child: child,
      builder: (_, t, anak) => Opacity(opacity: t, child: anak),
    );
  }
}

/// Angka yang berhitung naik.
class AngkaNaik extends StatelessWidget {
  const AngkaNaik(
    this.angka, {
    super.key,
    required this.style,
    this.akhiran = '',
  });

  final int angka;
  final TextStyle style;
  final String akhiran;

  @override
  Widget build(BuildContext context) => Text('$angka$akhiran', style: style);
}

/// Bilah atas merah dengan sudut bawah membulat, sesuai desain Figma.
/// Logo dari assets/logo.png; selama berkasnya belum ada, yang tampil [cadangan].
class LogoPlita extends StatelessWidget {
  const LogoPlita({
    super.key,
    required this.ukuran,
    this.cadangan = const SizedBox.shrink(),
    this.jarakKanan = 0,
    this.alasPutih = false,
  });

  final double ukuran;
  final Widget cadangan;
  final double jarakKanan;
  final bool alasPutih;

  @override
  Widget build(BuildContext context) => Image.asset(
    'assets/logo.png',
    width: ukuran,
    height: ukuran,
    fit: BoxFit.contain,
    // jarak hanya dipasang bila logo benar-benar ada
    frameBuilder: (_, gambar, _, _) => Padding(
      padding: EdgeInsets.only(right: jarakKanan),
      // alas putih supaya logo merah tetap terlihat di atas latar merah
      child: alasPutih
          ? Container(
              padding: const EdgeInsets.all(3),
              decoration: BoxDecoration(color: Colors.white, borderRadius: BorderRadius.circular(12)),
              child: gambar,
            )
          : gambar,
    ),
    errorBuilder: (_, _, _) => cadangan,
  );
}

class BilahPlita extends StatelessWidget implements PreferredSizeWidget {
  const BilahPlita(this.judul, {super.key});

  final String judul;

  @override
  Size get preferredSize => const Size.fromHeight(64);

  @override
  Widget build(BuildContext context) => AppBar(
    automaticallyImplyLeading: false,
    toolbarHeight: 64,
    backgroundColor: Colors.transparent,
    foregroundColor: Colors.white,
    title: Row(
      children: [
        const LogoPlita(ukuran: 28, jarakKanan: 10, alasPutih: true),
        Text(
          judul,
          style: const TextStyle(fontWeight: FontWeight.w700, fontSize: 20),
        ),
      ],
    ),
    flexibleSpace: ClipRRect(
      borderRadius: const BorderRadius.vertical(bottom: Radius.circular(20)),
      child: DecoratedBox(
        decoration: const BoxDecoration(gradient: gradasiMerah),
        child: Stack(
          children: [
            Positioned(
              right: -34,
              top: -52,
              child: Container(
                width: 150,
                height: 150,
                decoration: const BoxDecoration(
                  shape: BoxShape.circle,
                  color: Color(0x14FFFFFF),
                ),
              ),
            ),
          ],
        ),
      ),
    ),
  );
}

/// Menu bawah putih melayang dengan penanda merah muda.
class NavPlita extends StatelessWidget {
  const NavPlita({
    super.key,
    required this.pilih,
    required this.saatPilih,
    required this.menu,
  });

  final int pilih;
  final ValueChanged<int> saatPilih;
  final List<(IconData, String)> menu;

  @override
  Widget build(BuildContext context) => SafeArea(
    child: Container(
      margin: const EdgeInsets.fromLTRB(10, 0, 10, 8),
      clipBehavior: Clip.antiAlias,
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(20),
        boxShadow: const [
          BoxShadow(
            color: Color(0x1F590F0F),
            blurRadius: 20,
            offset: Offset(0, 6),
          ),
        ],
      ),
      child: NavigationBarTheme(
        data: NavigationBarThemeData(
          labelTextStyle: WidgetStateProperty.resolveWith(
            (s) => TextStyle(
              fontSize: 12,
              color: s.contains(WidgetState.selected) ? merah : redup,
              fontWeight: s.contains(WidgetState.selected)
                  ? FontWeight.w700
                  : FontWeight.w500,
            ),
          ),
          iconTheme: WidgetStateProperty.resolveWith(
            (s) => IconThemeData(
              color: s.contains(WidgetState.selected) ? merah : redup,
            ),
          ),
        ),
        child: NavigationBar(
          height: 64,
          elevation: 0,
          backgroundColor: Colors.white,
          indicatorColor: merah.withValues(alpha: 0.12),
          selectedIndex: pilih,
          onDestinationSelected: saatPilih,
          destinations: [
            for (final (ikon, label) in menu)
              NavigationDestination(icon: Icon(ikon), label: label),
          ],
        ),
      ),
    ),
  );
}

class Kartu extends StatelessWidget {
  const Kartu({
    super.key,
    required this.child,
    this.padding = const EdgeInsets.all(14),
  });

  final Widget child;
  final EdgeInsets padding;

  @override
  Widget build(BuildContext context) => Container(
    margin: const EdgeInsets.only(bottom: 10),
    padding: padding,
    decoration: BoxDecoration(
      color: Colors.white,
      borderRadius: BorderRadius.circular(20),
      boxShadow: const [
        BoxShadow(
          color: Color(0x14590F0F),
          blurRadius: 18,
          offset: Offset(0, 6),
        ),
      ],
    ),
    child: child,
  );
}

/// Kotak merah bergradasi dengan lingkaran hias.
class KepalaMerah extends StatelessWidget {
  const KepalaMerah({
    super.key,
    required this.child,
    this.padding = const EdgeInsets.all(20),
  });

  final Widget child;
  final EdgeInsets padding;

  @override
  Widget build(BuildContext context) {
    Widget lingkaran(double d) => Container(
      width: d,
      height: d,
      decoration: const BoxDecoration(
        shape: BoxShape.circle,
        color: Color(0x14FFFFFF),
      ),
    );
    return ClipRRect(
      borderRadius: BorderRadius.circular(20),
      child: DecoratedBox(
        decoration: const BoxDecoration(gradient: gradasiMerah),
        child: Stack(
          children: [
            Positioned(right: -40, top: -50, child: lingkaran(150)),
            Positioned(left: -30, bottom: -60, child: lingkaran(120)),
            Padding(
              padding: padding,
              child: SizedBox(width: double.infinity, child: child),
            ),
          ],
        ),
      ),
    );
  }
}

class Inisial extends StatelessWidget {
  const Inisial(this.nama, {super.key, this.ukuran = 44, this.warna = merah});

  final String nama;
  final double ukuran;
  final Color warna;

  @override
  Widget build(BuildContext context) {
    final huruf = nama
        .split(',')
        .first
        .trim()
        .split(' ')
        .where((k) => k.isNotEmpty)
        .take(2)
        .map((k) => k[0].toUpperCase())
        .join();
    return CircleAvatar(
      radius: ukuran / 2,
      backgroundColor: warna.withValues(alpha: 0.12),
      child: Text(
        huruf,
        style: TextStyle(
          color: warna,
          fontWeight: FontWeight.bold,
          fontSize: ukuran * 0.36,
        ),
      ),
    );
  }
}

class LencanaStatus extends StatelessWidget {
  const LencanaStatus(this.status, {super.key});

  final String? status;

  @override
  Widget build(BuildContext context) {
    final warna = warnaStatus(status);
    return AnimatedContainer(
      duration: const Duration(milliseconds: 300),
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
      decoration: BoxDecoration(
        color: warna.withValues(alpha: 0.12),
        borderRadius: BorderRadius.circular(99),
      ),
      child: Text(
        judulStatus(status),
        style: TextStyle(
          color: warna,
          fontSize: 12,
          fontWeight: FontWeight.w700,
        ),
      ),
    );
  }
}

/// Empat kotak jumlah Hadir, Sakit, Izin, Alpa.
class RingkasanStatus extends StatelessWidget {
  const RingkasanStatus(this.status, {super.key});

  final Iterable<String?> status;

  @override
  Widget build(BuildContext context) {
    return Row(
      children: [
        for (final (i, s) in daftarStatus.indexed) ...[
          if (i > 0) const SizedBox(width: 8),
          Expanded(
            child: Muncul(
              urutan: i,
              child: Container(
                padding: const EdgeInsets.symmetric(vertical: 12),
                decoration: BoxDecoration(
                  color: Color.alphaBlend(
                    warnaStatus(s).withValues(alpha: 0.12),
                    Colors.white,
                  ),
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Column(
                  children: [
                    AngkaNaik(
                      status.where((x) => x == s).length,
                      style: TextStyle(
                        fontSize: 22,
                        fontWeight: FontWeight.w800,
                        color: warnaStatus(s),
                      ),
                    ),
                    Text(
                      judulStatus(s),
                      style: TextStyle(fontSize: 11, color: warnaStatus(s)),
                    ),
                  ],
                ),
              ),
            ),
          ),
        ],
      ],
    );
  }
}

/// Pesan untuk daftar kosong atau gagal memuat.
class Kosong extends StatelessWidget {
  const Kosong(
    this.pesan, {
    super.key,
    this.ikon = Icons.inbox_outlined,
    this.saatUlang,
  });

  final String pesan;
  final IconData ikon;
  final VoidCallback? saatUlang;

  @override
  Widget build(BuildContext context) => Center(
    child: Muncul(
      child: Padding(
        padding: const EdgeInsets.all(24),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            CircleAvatar(
              radius: 44,
              backgroundColor: merah.withValues(alpha: 0.1),
              child: Icon(ikon, size: 42, color: merah),
            ),
            const SizedBox(height: 14),
            Text(
              pesan,
              textAlign: TextAlign.center,
              style: const TextStyle(color: redup),
            ),
            if (saatUlang != null) ...[
              const SizedBox(height: 12),
              OutlinedButton.icon(
                onPressed: saatUlang,
                icon: const Icon(Icons.refresh),
                label: const Text('Coba lagi'),
              ),
            ],
          ],
        ),
      ),
    ),
  );
}
