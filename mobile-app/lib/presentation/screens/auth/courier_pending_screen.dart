import 'package:flutter/material.dart';
import 'package:lucide_icons_flutter/lucide_icons.dart';
import '../../../core/api_client.dart';
import '../../../core/app_dependencies.dart';
import '../../../core/app_theme.dart';
import '../../../domain/models/user_models.dart';
import '../../widgets/antarkota_widgets.dart';

class CourierPendingScreen extends StatefulWidget {
  const CourierPendingScreen({
    super.key,
    required this.deps,
    required this.session,
    required this.onSessionUpdated,
    required this.onLogout,
  });

  final AppDependencies deps;
  final AuthSession session;
  final ValueChanged<AuthSession> onSessionUpdated;
  final VoidCallback onLogout;

  @override
  State<CourierPendingScreen> createState() => _CourierPendingScreenState();
}

class _CourierPendingScreenState extends State<CourierPendingScreen> {
  bool _refreshing = false;
  String? _error;

  Future<void> _refresh() async {
    setState(() {
      _refreshing = true;
      _error = null;
    });
    try {
      final fresh = await widget.deps.auth.fetchMe();
      if (!mounted) return;
      setState(() => _refreshing = false);
      widget.onSessionUpdated(fresh);
    } on ApiException catch (e) {
      if (!mounted) return;
      setState(() {
        _refreshing = false;
        _error = e.message;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _refreshing = false;
        _error = 'Gagal memeriksa status verifikasi: $e';
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    final profile = widget.session.courierProfile;
    final isSuspended = profile?.isSuspended ?? false;
    final isRejected = profile?.isRejected ?? false;

    final badgeColor = (isSuspended || isRejected)
        ? AppColors.dangerSoft
        : AppColors.warningSoft;
    final badgeInk =
        (isSuspended || isRejected) ? AppColors.danger : AppColors.warning;
    final statusTitle = isSuspended
        ? 'Akun Mitra Ditangguhkan'
        : isRejected
            ? 'Pendaftaran Ditolak'
            : 'Menunggu Verifikasi Admin';

    return Scaffold(
      backgroundColor: AppColors.canvas,
      body: SafeArea(
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(20),
          child: Column(
            children: [
              const SizedBox(height: 12),
              const AntarKotaLogo(height: 36),
              const SizedBox(height: 24),
              LayeredCard(
                padding: const EdgeInsets.all(22),
                child: Column(
                  children: [
                    Container(
                      width: 72,
                      height: 72,
                      decoration: BoxDecoration(
                        color: badgeColor,
                        shape: BoxShape.circle,
                      ),
                      child: Icon(
                        (isSuspended || isRejected)
                            ? LucideIcons.shieldAlert
                            : LucideIcons.clock,
                        size: 34,
                        color: badgeInk,
                      ),
                    ),
                    const SizedBox(height: 16),
                    Text(
                      statusTitle,
                      textAlign: TextAlign.center,
                      style: const TextStyle(
                        fontSize: 20,
                        fontWeight: FontWeight.w800,
                        color: AppColors.inkPrimary,
                      ),
                    ),
                    const SizedBox(height: 8),
                    Text(
                      isSuspended || isRejected
                          ? (profile?.rejectionReason ??
                              'Silakan hubungi Admin Kota untuk informasi lanjutan.')
                          : 'Data pendaftaran Anda sedang diperiksa oleh Admin Kota Malang. Anda dapat langsung mengambil order setelah status disetujui.',
                      textAlign: TextAlign.center,
                      style: const TextStyle(
                        fontSize: 13.5,
                        fontWeight: FontWeight.w500,
                        color: AppColors.inkSecondary,
                        height: 1.5,
                      ),
                    ),
                    const SizedBox(height: 20),
                    Container(
                      padding: const EdgeInsets.all(14),
                      decoration: BoxDecoration(
                        color: AppColors.surfaceMuted,
                        borderRadius: BorderRadius.circular(16),
                      ),
                      child: Column(
                        children: [
                          _infoRow('Nama Mitra', widget.session.user.name),
                          const SizedBox(height: 8),
                          _infoRow(
                            'Kendaraan',
                            '${profile?.vehicleType ?? '-'} • ${profile?.vehiclePlate ?? '-'}',
                          ),
                          const SizedBox(height: 8),
                          _infoRow(
                            'Zona Utama',
                            profile?.homeZoneName ?? '-',
                          ),
                        ],
                      ),
                    ),
                    if (_error != null) ...[
                      const SizedBox(height: 14),
                      ErrorBanner(message: _error!, onRetry: _refresh),
                    ],
                    const SizedBox(height: 20),
                    SizedBox(
                      width: double.infinity,
                      height: 50,
                      child: ElevatedButton.icon(
                        onPressed: _refreshing ? null : _refresh,
                        icon: _refreshing
                            ? const SizedBox(
                                width: 18,
                                height: 18,
                                child: CircularProgressIndicator(
                                  strokeWidth: 2.2,
                                  color: Colors.white,
                                ),
                              )
                            : const Icon(LucideIcons.refreshCw, size: 17),
                        label: const Text('Periksa Status Verifikasi'),
                      ),
                    ),
                    const SizedBox(height: 10),
                    SizedBox(
                      width: double.infinity,
                      height: 48,
                      child: OutlinedButton.icon(
                        onPressed: widget.onLogout,
                        style: OutlinedButton.styleFrom(
                          foregroundColor: AppColors.danger,
                          side: const BorderSide(color: Color(0xFFFECACA)),
                        ),
                        icon: const Icon(LucideIcons.logOut, size: 17),
                        label: const Text('Keluar Akun'),
                      ),
                    ),
                  ],
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _infoRow(String label, String value) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Text(
          label,
          style: const TextStyle(
            fontSize: 12.5,
            fontWeight: FontWeight.w600,
            color: AppColors.inkMuted,
          ),
        ),
        Flexible(
          child: Text(
            value,
            textAlign: TextAlign.end,
            style: const TextStyle(
              fontSize: 13,
              fontWeight: FontWeight.w700,
              color: AppColors.inkPrimary,
            ),
          ),
        ),
      ],
    );
  }
}
