import 'package:flutter/material.dart';
import 'package:lucide_icons_flutter/lucide_icons.dart';
import '../../../core/app_theme.dart';
import '../../../domain/models/zone_models.dart';
import '../../widgets/antarkota_widgets.dart';

class AuthFormField extends StatelessWidget {
  const AuthFormField({
    super.key,
    required this.controller,
    required this.label,
    required this.hint,
    required this.icon,
    this.errorText,
    this.obscureText = false,
    this.keyboardType,
    this.suffix,
    this.validator,
  });

  final TextEditingController controller;
  final String label;
  final String hint;
  final IconData icon;
  final String? errorText;
  final bool obscureText;
  final TextInputType? keyboardType;
  final Widget? suffix;
  final String? Function(String?)? validator;

  @override
  Widget build(BuildContext context) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          label,
          style: const TextStyle(
            fontSize: 12.5,
            fontWeight: FontWeight.w700,
            color: AppColors.inkPrimary,
          ),
        ),
        const SizedBox(height: 6),
        TextFormField(
          controller: controller,
          obscureText: obscureText,
          keyboardType: keyboardType,
          validator: validator,
          decoration: InputDecoration(
            hintText: hint,
            prefixIcon: Icon(icon, size: 18, color: AppColors.inkMuted),
            suffixIcon: suffix,
            errorText: errorText,
          ),
        ),
      ],
    );
  }
}

class AuthZoneDropdown extends StatelessWidget {
  const AuthZoneDropdown({
    super.key,
    required this.loadingZones,
    required this.zones,
    required this.selectedZoneId,
    required this.onChanged,
  });

  final bool loadingZones;
  final List<ZoneModel> zones;
  final int? selectedZoneId;
  final ValueChanged<int?> onChanged;

  @override
  Widget build(BuildContext context) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        const Text(
          'Zona Kecamatan Utama',
          style: TextStyle(
            fontSize: 12.5,
            fontWeight: FontWeight.w700,
            color: AppColors.inkPrimary,
          ),
        ),
        const SizedBox(height: 6),
        if (loadingZones)
          const LinearProgressIndicator()
        else
          DropdownButtonFormField<int>(
            initialValue: selectedZoneId,
            isExpanded: true,
            decoration: const InputDecoration(
              prefixIcon: Icon(
                LucideIcons.mapPin,
                size: 18,
                color: AppColors.inkMuted,
              ),
            ),
            items: zones
                .map(
                  (z) => DropdownMenuItem<int>(
                    value: z.id,
                    child: Text(
                      z.name,
                      overflow: TextOverflow.ellipsis,
                      style: const TextStyle(
                        fontSize: 13.5,
                        fontWeight: FontWeight.w600,
                      ),
                    ),
                  ),
                )
                .toList(),
            onChanged: onChanged,
          ),
      ],
    );
  }
}

class AuthFooterCard extends StatelessWidget {
  const AuthFooterCard({
    super.key,
    required this.isLogin,
    required this.onRegisterCustomer,
    required this.onRegisterCourier,
    required this.onBackToLogin,
  });

  final bool isLogin;
  final VoidCallback onRegisterCustomer;
  final VoidCallback onRegisterCourier;
  final VoidCallback onBackToLogin;

  @override
  Widget build(BuildContext context) {
    return LayeredCard(
      padding: const EdgeInsets.fromLTRB(14, 12, 14, 14),
      child: isLogin
          ? Column(
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                const Text(
                  'Belum punya akun AntarKota?',
                  textAlign: TextAlign.center,
                  style: TextStyle(
                    fontSize: 12,
                    fontWeight: FontWeight.w700,
                    color: AppColors.inkSecondary,
                  ),
                ),
                const SizedBox(height: 10),
                Row(
                  children: [
                    Expanded(
                      child: OutlinedButton.icon(
                        onPressed: onRegisterCustomer,
                        style: OutlinedButton.styleFrom(
                          padding: const EdgeInsets.symmetric(horizontal: 8),
                        ),
                        icon: const Icon(LucideIcons.userPlus, size: 15),
                        label: const Text(
                          'Daftar Pelanggan',
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                          style: TextStyle(fontSize: 12.5),
                        ),
                      ),
                    ),
                    const SizedBox(width: 10),
                    Expanded(
                      child: OutlinedButton.icon(
                        onPressed: onRegisterCourier,
                        style: OutlinedButton.styleFrom(
                          padding: const EdgeInsets.symmetric(horizontal: 8),
                          foregroundColor: AppColors.secondaryDeep,
                          side: const BorderSide(
                            color: Color(0xFFFED7AA),
                            width: 1.5,
                          ),
                        ),
                        icon: const Icon(LucideIcons.bike, size: 15),
                        label: const Text(
                          'Daftar Kurir',
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                          style: TextStyle(fontSize: 12.5),
                        ),
                      ),
                    ),
                  ],
                ),
              ],
            )
          : SizedBox(
              width: double.infinity,
              height: 46,
              child: TextButton.icon(
                onPressed: onBackToLogin,
                icon: const Icon(LucideIcons.arrowLeft, size: 17),
                label: const Text(
                  'Sudah punya akun? Kembali ke Masuk',
                  style: TextStyle(fontWeight: FontWeight.w700),
                ),
              ),
            ),
    );
  }
}

class AuthCardModeHeader extends StatelessWidget {
  const AuthCardModeHeader({
    super.key,
    required this.isCourierRegister,
  });

  final bool isCourierRegister;

  @override
  Widget build(BuildContext context) {
    return Row(
      children: [
        Container(
          width: 32,
          height: 32,
          decoration: BoxDecoration(
            color: isCourierRegister
                ? AppColors.secondarySoft
                : AppColors.primarySoft,
            borderRadius: BorderRadius.circular(10),
          ),
          child: Icon(
            isCourierRegister ? LucideIcons.bike : LucideIcons.userPlus,
            size: 16,
            color:
                isCourierRegister ? AppColors.secondaryDeep : AppColors.primary,
          ),
        ),
        const SizedBox(width: 10),
        Expanded(
          child: Text(
            isCourierRegister
                ? 'Data Akun & Kendaraan Kurir'
                : 'Lengkapi Data Akun Baru',
            style: const TextStyle(
              fontSize: 15,
              fontWeight: FontWeight.w800,
              color: AppColors.inkPrimary,
            ),
          ),
        ),
      ],
    );
  }
}

class AuthIdentityRegisterFields extends StatelessWidget {
  const AuthIdentityRegisterFields({
    super.key,
    required this.nameController,
    required this.phoneController,
    required this.emailController,
    required this.fieldErrors,
  });

  final TextEditingController nameController;
  final TextEditingController phoneController;
  final TextEditingController emailController;
  final Map<String, List<String>> fieldErrors;

  @override
  Widget build(BuildContext context) {
    return Column(
      children: [
        AuthFormField(
          controller: nameController,
          label: 'Nama Lengkap',
          hint: 'Nama sesuai KTP',
          icon: LucideIcons.user,
          errorText: fieldErrors['name']?.firstOrNull,
          validator: (v) => (v == null || v.trim().length < 2)
              ? 'Nama minimal 2 karakter'
              : null,
        ),
        const SizedBox(height: 12),
        AuthFormField(
          controller: phoneController,
          label: 'Nomor HP / WhatsApp',
          hint: '081234567890',
          icon: LucideIcons.phone,
          keyboardType: TextInputType.phone,
          errorText: fieldErrors['phone']?.firstOrNull,
          validator: (v) => (v == null || v.trim().length < 9)
              ? 'Nomor HP minimal 9 digit'
              : null,
        ),
        const SizedBox(height: 12),
        AuthFormField(
          controller: emailController,
          label: 'Email Aktif',
          hint: 'nama@email.com',
          icon: LucideIcons.mail,
          keyboardType: TextInputType.emailAddress,
          errorText: fieldErrors['email']?.firstOrNull,
          validator: (v) => (v == null || !v.contains('@'))
              ? 'Masukkan alamat email yang valid'
              : null,
        ),
      ],
    );
  }
}

class AuthCourierVehicleFields extends StatelessWidget {
  const AuthCourierVehicleFields({
    super.key,
    required this.vehicleTypeController,
    required this.vehiclePlateController,
    required this.fieldErrors,
    required this.loadingZones,
    required this.zones,
    required this.selectedZoneId,
    required this.onZoneChanged,
  });

  final TextEditingController vehicleTypeController;
  final TextEditingController vehiclePlateController;
  final Map<String, List<String>> fieldErrors;
  final bool loadingZones;
  final List<ZoneModel> zones;
  final int? selectedZoneId;
  final ValueChanged<int?> onZoneChanged;

  @override
  Widget build(BuildContext context) {
    return Column(
      children: [
        AuthFormField(
          controller: vehicleTypeController,
          label: 'Jenis / Merek Motor',
          hint: 'Contoh: Honda Vario 160',
          icon: LucideIcons.bike,
          errorText: fieldErrors['vehicle_type']?.firstOrNull,
          validator: (v) => (v == null || v.trim().length < 3)
              ? 'Jenis motor wajib diisi'
              : null,
        ),
        const SizedBox(height: 12),
        AuthFormField(
          controller: vehiclePlateController,
          label: 'Plat Nomor Motor',
          hint: 'Contoh: N 4128 AB',
          icon: LucideIcons.hash,
          errorText: fieldErrors['vehicle_plate']?.firstOrNull,
          validator: (v) => (v == null || v.trim().length < 4)
              ? 'Plat motor wajib diisi'
              : null,
        ),
        const SizedBox(height: 12),
        AuthZoneDropdown(
          loadingZones: loadingZones,
          zones: zones,
          selectedZoneId: selectedZoneId,
          onChanged: onZoneChanged,
        ),
      ],
    );
  }
}

class AuthPrimaryButton extends StatelessWidget {
  const AuthPrimaryButton({
    super.key,
    required this.label,
    required this.submitting,
    required this.useOrangeAccent,
    required this.onPressed,
  });

  final String label;
  final bool submitting;
  final bool useOrangeAccent;
  final VoidCallback onPressed;

  @override
  Widget build(BuildContext context) {
    return DecoratedBox(
      decoration: BoxDecoration(
        borderRadius: BorderRadius.circular(999),
        boxShadow: useOrangeAccent
            ? const [
                BoxShadow(
                  color: Color(0x40EA580C),
                  blurRadius: 16,
                  offset: Offset(0, 6),
                ),
              ]
            : AppColors.ctaShadow,
      ),
      child: SizedBox(
        width: double.infinity,
        height: 52,
        child: ElevatedButton(
          onPressed: submitting ? null : onPressed,
          style: ElevatedButton.styleFrom(
            backgroundColor:
                useOrangeAccent ? AppColors.secondaryDeep : AppColors.primary,
          ),
          child: submitting
              ? const SizedBox(
                  width: 22,
                  height: 22,
                  child: CircularProgressIndicator(
                    strokeWidth: 2.5,
                    color: Colors.white,
                  ),
                )
              : Text(label),
        ),
      ),
    );
  }
}
