import 'package:flutter/material.dart';
import 'package:lucide_icons_flutter/lucide_icons.dart';

class AppColors {
  AppColors._();

  static const Color primary = Color(0xFF1D4ED8);
  static const Color primaryDeep = Color(0xFF0F296B);
  static const Color primarySoft = Color(0xFFEFF6FF);

  static const Color secondary = Color(0xFFF97316);
  static const Color secondaryDeep = Color(0xFFEA580C);
  static const Color secondarySoft = Color(0xFFFFF7ED);

  static const Color mint = Color(0xFF059669);
  static const Color mintSoft = Color(0xFFECFDF5);

  static const Color canvas = Color(0xFFF4F6FA);
  static const Color surface = Color(0xFFFFFFFF);
  static const Color surfaceMuted = Color(0xFFF1F5F9);

  static const Color inkPrimary = Color(0xFF0F172A);
  static const Color inkSecondary = Color(0xFF475569);
  static const Color inkMuted = Color(0xFF64748B);

  static const Color danger = Color(0xFFDC2626);
  static const Color dangerSoft = Color(0xFFFEF2F2);
  static const Color warning = Color(0xFFD97706);
  static const Color warningSoft = Color(0xFFFFFBEB);

  static const LinearGradient cobaltGradient = LinearGradient(
    begin: Alignment.topLeft,
    end: Alignment.bottomRight,
    colors: [primaryDeep, primary, Color(0xFF2563EB)],
  );

  static const LinearGradient promoGradient = LinearGradient(
    begin: Alignment.topLeft,
    end: Alignment.bottomRight,
    colors: [primary, Color(0xFF3B82F6), secondary],
  );

  static const LinearGradient orangeGradient = LinearGradient(
    begin: Alignment.topLeft,
    end: Alignment.bottomRight,
    colors: [secondaryDeep, secondary],
  );

  static const LinearGradient backdropGradient = LinearGradient(
    begin: Alignment.topLeft,
    end: Alignment.bottomRight,
    colors: [Color(0xFF091945), primaryDeep, Color(0xFF1E293B)],
  );

  static const List<BoxShadow> cardShadow = [
    BoxShadow(
      color: Color(0x120F172A),
      blurRadius: 24,
      offset: Offset(0, 8),
    ),
    BoxShadow(
      color: Color(0x080F172A),
      blurRadius: 6,
      offset: Offset(0, 2),
    ),
  ];

  static const List<BoxShadow> floatingShadow = [
    BoxShadow(
      color: Color(0x280F296B),
      blurRadius: 32,
      offset: Offset(0, 14),
    ),
  ];

  static const List<BoxShadow> ctaShadow = [
    BoxShadow(
      color: Color(0x4D1D4ED8),
      blurRadius: 20,
      offset: Offset(0, 8),
    ),
  ];
}

class ServiceVisualMeta {
  const ServiceVisualMeta({
    required this.code,
    required this.label,
    required this.subtitle,
    required this.assetPath,
    required this.accentColor,
    required this.softBgColor,
    required this.usesTalangan,
    required this.icon,
  });

  final String code;
  final String label;
  final String subtitle;
  final String assetPath;
  final Color accentColor;
  final Color softBgColor;
  final bool usesTalangan;
  final IconData icon;
}

class AppServiceMeta {
  AppServiceMeta._();

  static const List<ServiceVisualMeta> all = [
    ServiceVisualMeta(
      code: 'makanan',
      label: 'Makanan',
      subtitle: 'Warung, resto & kafe',
      assetPath: 'assets/images/service-makanan.png',
      accentColor: Color(0xFFC2410C),
      softBgColor: Color(0xFFFFF7ED),
      usesTalangan: true,
      icon: LucideIcons.utensils,
    ),
    ServiceVisualMeta(
      code: 'minuman',
      label: 'Minuman',
      subtitle: 'Kopi, boba & jus segar',
      assetPath: 'assets/images/service-minuman.png',
      accentColor: Color(0xFF0369A1),
      softBgColor: Color(0xFFF0F9FF),
      usesTalangan: true,
      icon: LucideIcons.cupSoda,
    ),
    ServiceVisualMeta(
      code: 'pasar',
      label: 'Pasar',
      subtitle: 'Sayur, lauk & swalayan',
      assetPath: 'assets/images/service-pasar.png',
      accentColor: Color(0xFF047857),
      softBgColor: Color(0xFFECFDF5),
      usesTalangan: true,
      icon: LucideIcons.shoppingBasket,
    ),
    ServiceVisualMeta(
      code: 'paket',
      label: 'Paket',
      subtitle: 'Olshop, kado & dokumen',
      assetPath: 'assets/images/service-paket.png',
      accentColor: Color(0xFF1D4ED8),
      softBgColor: Color(0xFFEFF6FF),
      usesTalangan: false,
      icon: LucideIcons.package2,
    ),
    ServiceVisualMeta(
      code: 'barang',
      label: 'Barang',
      subtitle: 'Stok toko & perabot',
      assetPath: 'assets/images/service-barang.png',
      accentColor: Color(0xFF6D28D9),
      softBgColor: Color(0xFFF5F3FF),
      usesTalangan: false,
      icon: LucideIcons.box,
    ),
  ];

  static ServiceVisualMeta byCode(String code) {
    return all.firstWhere(
      (s) => s.code == code.toLowerCase(),
      orElse: () => all.first,
    );
  }
}

class StatusVisualMeta {
  const StatusVisualMeta({
    required this.label,
    required this.textColor,
    required this.pillColor,
    required this.stepIndex,
  });

  final String label;
  final Color textColor;
  final Color pillColor;
  final int stepIndex;
}

class AppStatusMeta {
  AppStatusMeta._();

  static StatusVisualMeta byStatus(String status) {
    switch (status) {
      case 'menunggu_kurir':
        return const StatusVisualMeta(
          label: 'Menunggu Kurir',
          textColor: Color(0xFFB45309),
          pillColor: Color(0xFFFEF3C7),
          stepIndex: 0,
        );
      case 'menuju_jemput':
        return const StatusVisualMeta(
          label: 'Menuju Jemput',
          textColor: Color(0xFF1D4ED8),
          pillColor: Color(0xFFDBEAFE),
          stepIndex: 1,
        );
      case 'belanja_diambil':
        return const StatusVisualMeta(
          label: 'Belanja / Diambil',
          textColor: Color(0xFFC2410C),
          pillColor: Color(0xFFFFEDD5),
          stepIndex: 2,
        );
      case 'dalam_pengantaran':
        return const StatusVisualMeta(
          label: 'Dalam Pengantaran',
          textColor: Color(0xFF0369A1),
          pillColor: Color(0xFFE0F2FE),
          stepIndex: 3,
        );
      case 'selesai':
        return const StatusVisualMeta(
          label: 'Selesai',
          textColor: Color(0xFF047857),
          pillColor: Color(0xFFD1FAE5),
          stepIndex: 4,
        );
      case 'dibatalkan':
        return const StatusVisualMeta(
          label: 'Dibatalkan',
          textColor: Color(0xFFB91C1C),
          pillColor: Color(0xFFFEE2E2),
          stepIndex: -1,
        );
      default:
        return StatusVisualMeta(
          label: status,
          textColor: AppColors.inkSecondary,
          pillColor: AppColors.surfaceMuted,
          stepIndex: 0,
        );
    }
  }
}

class AppFormat {
  AppFormat._();

  static String rupiah(num amount) {
    final negative = amount < 0;
    final digits = amount.abs().round().toString();
    final buf = StringBuffer();
    for (var i = 0; i < digits.length; i++) {
      final revIndex = digits.length - i;
      if (i > 0 && revIndex % 3 == 0) {
        buf.write('.');
      }
      buf.write(digits[i]);
    }
    return '${negative ? '-' : ''}Rp ${buf.toString()}';
  }

  static const TextStyle tabular = TextStyle(
    fontFeatures: [FontFeature.tabularFigures()],
  );
}

class AppTheme {
  AppTheme._();

  static ThemeData get lightTheme {
    final base = ThemeData(
      useMaterial3: true,
      fontFamily: 'PlusJakartaSans',
      scaffoldBackgroundColor: AppColors.canvas,
      colorScheme: const ColorScheme.light(
        primary: AppColors.primary,
        onPrimary: Colors.white,
        secondary: AppColors.secondary,
        onSecondary: Colors.white,
        surface: AppColors.surface,
        onSurface: AppColors.inkPrimary,
        error: AppColors.danger,
        onError: Colors.white,
      ),
    );

    return base.copyWith(
      appBarTheme: const AppBarTheme(
        backgroundColor: Colors.transparent,
        foregroundColor: AppColors.inkPrimary,
        elevation: 0,
        scrolledUnderElevation: 0,
        centerTitle: false,
        titleTextStyle: TextStyle(
          fontFamily: 'PlusJakartaSans',
          fontSize: 18,
          fontWeight: FontWeight.w700,
          color: AppColors.inkPrimary,
        ),
      ),
      elevatedButtonTheme: ElevatedButtonThemeData(
        style: ElevatedButton.styleFrom(
          backgroundColor: AppColors.primary,
          foregroundColor: Colors.white,
          minimumSize: const Size(double.infinity, 52),
          elevation: 0,
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(999),
          ),
          textStyle: const TextStyle(
            fontFamily: 'PlusJakartaSans',
            fontSize: 15,
            fontWeight: FontWeight.w700,
          ),
        ),
      ),
      outlinedButtonTheme: OutlinedButtonThemeData(
        style: OutlinedButton.styleFrom(
          foregroundColor: AppColors.primary,
          minimumSize: const Size(0, 48),
          side: const BorderSide(color: Color(0xFFDBEAFE), width: 1.5),
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(999),
          ),
          textStyle: const TextStyle(
            fontFamily: 'PlusJakartaSans',
            fontSize: 14,
            fontWeight: FontWeight.w700,
          ),
        ),
      ),
      inputDecorationTheme: InputDecorationTheme(
        filled: true,
        fillColor: AppColors.surfaceMuted,
        contentPadding: const EdgeInsets.symmetric(horizontal: 18, vertical: 16),
        border: OutlineInputBorder(
          borderRadius: BorderRadius.circular(16),
          borderSide: BorderSide.none,
        ),
        enabledBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(16),
          borderSide: BorderSide.none,
        ),
        focusedBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(16),
          borderSide: const BorderSide(color: AppColors.primary, width: 1.8),
        ),
        errorBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(16),
          borderSide: const BorderSide(color: AppColors.danger, width: 1.4),
        ),
        focusedErrorBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(16),
          borderSide: const BorderSide(color: AppColors.danger, width: 1.8),
        ),
        hintStyle: const TextStyle(
          color: AppColors.inkMuted,
          fontSize: 14,
          fontWeight: FontWeight.w500,
        ),
      ),
      snackBarTheme: SnackBarThemeData(
        behavior: SnackBarBehavior.floating,
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
        backgroundColor: AppColors.inkPrimary,
      ),
      chipTheme: const ChipThemeData(
        side: BorderSide.none,
        shape: StadiumBorder(),
        backgroundColor: Colors.white,
        selectedColor: AppColors.primary,
        secondarySelectedColor: AppColors.primary,
        checkmarkColor: Colors.white,
        elevation: 0,
        pressElevation: 0,
        padding: EdgeInsets.symmetric(horizontal: 10, vertical: 6),
        labelStyle: TextStyle(
          fontFamily: 'PlusJakartaSans',
          fontSize: 12.5,
          fontWeight: FontWeight.w700,
          color: AppColors.inkPrimary,
        ),
        secondaryLabelStyle: TextStyle(
          fontFamily: 'PlusJakartaSans',
          fontSize: 12.5,
          fontWeight: FontWeight.w700,
          color: Colors.white,
        ),
      ),
    );
  }
}
