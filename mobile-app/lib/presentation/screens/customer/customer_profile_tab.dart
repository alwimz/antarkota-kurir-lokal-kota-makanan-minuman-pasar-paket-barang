import 'package:flutter/material.dart';
import 'package:lucide_icons_flutter/lucide_icons.dart';
import '../../../core/app_dependencies.dart';
import '../../../core/app_theme.dart';
import '../../../domain/models/user_models.dart';
import '../../widgets/antarkota_widgets.dart';
import 'saved_addresses_sheet.dart';

class CustomerProfileTab extends StatefulWidget {
  const CustomerProfileTab({
    super.key,
    required this.deps,
    required this.session,
    required this.onGoOrders,
    required this.onLogout,
  });

  final AppDependencies deps;
  final AuthSession session;
  final VoidCallback onGoOrders;
  final VoidCallback onLogout;

  @override
  State<CustomerProfileTab> createState() => _CustomerProfileTabState();
}

class _CustomerProfileTabState extends State<CustomerProfileTab> {
  bool _notificationsEnabled = true;
  late AuthSession _session;
  String _supportWa = '081234567890';

  @override
  void initState() {
    super.initState();
    _session = widget.session;
    _refreshMe();
  }

  Future<void> _refreshMe() async {
    try {
      final results = await Future.wait([
        widget.deps.auth.fetchMe(),
        widget.deps.publicRepo.fetchPublicSettings(),
      ]);
      if (!mounted) return;
      setState(() {
        _session = results[0] as AuthSession;
        _supportWa = (results[1] as dynamic).supportWhatsapp as String;
      });
    } catch (_) {
      // Keep current cached session info if offline
    }
  }

  void _showHelpSheet() {
    showModalBottomSheet<void>(
      context: context,
      backgroundColor: Colors.white,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(28)),
      ),
      builder: (ctx) => SafeArea(
        child: Padding(
          padding: const EdgeInsets.all(22),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const Text(
                'Pusat Bantuan AntarKota',
                style: TextStyle(
                  fontSize: 18,
                  fontWeight: FontWeight.w800,
                  color: AppColors.inkPrimary,
                ),
              ),
              const SizedBox(height: 10),
              Text(
                'Operasional Kota Malang aktif setiap hari 06.00 – 22.00 WIB. Untuk kendala pesanan atau pelacakan, hubungi Admin Kota melalui WhatsApp:',
                style: const TextStyle(
                  fontSize: 13.5,
                  color: AppColors.inkSecondary,
                  height: 1.5,
                ),
              ),
              const SizedBox(height: 14),
              LayeredCard(
                color: AppColors.mintSoft,
                child: Row(
                  children: [
                    const Icon(LucideIcons.phoneCall, color: AppColors.mint),
                    const SizedBox(width: 12),
                    Text(
                      'WhatsApp Admin: $_supportWa',
                      style: const TextStyle(
                        fontSize: 14.5,
                        fontWeight: FontWeight.w800,
                        color: AppColors.mint,
                      ).merge(AppFormat.tabular),
                    ),
                  ],
                ),
              ),
              const SizedBox(height: 14),
              SizedBox(
                width: double.infinity,
                height: 48,
                child: ElevatedButton(
                  onPressed: () => Navigator.of(ctx).pop(),
                  child: const Text('Tutup'),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.canvas,
      body: SafeArea(
        child: RefreshIndicator(
          onRefresh: _refreshMe,
          child: SingleChildScrollView(
            physics: const AlwaysScrollableScrollPhysics(),
            child: Column(
              children: [
                Container(
                  width: double.infinity,
                  decoration: const BoxDecoration(
                    gradient: AppColors.cobaltGradient,
                    borderRadius: BorderRadius.vertical(
                      bottom: Radius.circular(30),
                    ),
                  ),
                  padding: const EdgeInsets.fromLTRB(20, 20, 20, 24),
                  child: Column(
                    children: [
                      ClipOval(
                        child: Image.asset(
                          'assets/images/avatar-customer-default.png',
                          width: 78,
                          height: 78,
                          fit: BoxFit.cover,
                          cacheWidth: 200,
                          gaplessPlayback: true,
                        ),
                      ),
                      const SizedBox(height: 12),
                      Text(
                        _session.user.name,
                        style: const TextStyle(
                          fontSize: 19,
                          fontWeight: FontWeight.w800,
                          color: Colors.white,
                        ),
                      ),
                      const SizedBox(height: 4),
                      Text(
                        '${_session.user.email} • ${_session.user.phone}',
                        style: const TextStyle(
                          fontSize: 12.5,
                          fontWeight: FontWeight.w500,
                          color: Color(0xFFDBEAFE),
                        ),
                      ),
                      const SizedBox(height: 18),
                      Row(
                        children: [
                          Expanded(
                            child: _kpiBox(
                              'Selesai',
                              '${_session.stats.completedOrders}',
                            ),
                          ),
                          const SizedBox(width: 10),
                          Expanded(
                            child: _kpiBox(
                              'Berjalan',
                              '${_session.stats.ongoingOrders}',
                            ),
                          ),
                          const SizedBox(width: 10),
                          Expanded(
                            child: _kpiBox(
                              'Alamat',
                              '${_session.stats.savedAddresses}',
                            ),
                          ),
                        ],
                      ),
                    ],
                  ),
                ),
                Padding(
                  padding: const EdgeInsets.fromLTRB(18, 18, 18, 28),
                  child: Column(
                    children: [
                      LayeredCard(
                        padding: const EdgeInsets.symmetric(vertical: 6),
                        child: Column(
                          children: [
                            _menuTile(
                              icon: LucideIcons.mapPin,
                              color: AppColors.primary,
                              title: 'Alamat Favorit',
                              subtitle: 'Kelola alamat Rumah, Kantor, atau Toko',
                              onTap: () async {
                                await Navigator.of(context).push(
                                  MaterialPageRoute<void>(
                                    builder: (_) => SavedAddressesScreen(
                                      deps: widget.deps,
                                    ),
                                  ),
                                );
                                _refreshMe();
                              },
                            ),
                            _menuTile(
                              icon: LucideIcons.clipboardList,
                              color: AppColors.secondaryDeep,
                              title: 'Riwayat & Pesanan Saya',
                              subtitle: 'Pantau status order dan rating kurir',
                              onTap: widget.onGoOrders,
                            ),
                            SwitchListTile(
                              secondary: Container(
                                width: 40,
                                height: 40,
                                decoration: BoxDecoration(
                                  color: AppColors.mintSoft,
                                  borderRadius: BorderRadius.circular(12),
                                ),
                                child: const Icon(
                                  LucideIcons.bell,
                                  color: AppColors.mint,
                                  size: 19,
                                ),
                              ),
                              title: const Text(
                                'Notifikasi Status Order',
                                style: TextStyle(
                                  fontSize: 14,
                                  fontWeight: FontWeight.w700,
                                ),
                              ),
                              subtitle: const Text(
                                'Pemberitahuan progres kurir & PIN',
                                style: TextStyle(fontSize: 12),
                              ),
                              value: _notificationsEnabled,
                              onChanged: (v) =>
                                  setState(() => _notificationsEnabled = v),
                            ),
                            _menuTile(
                              icon: LucideIcons.headset,
                              color: const Color(0xFF6D28D9),
                              title: 'Pusat Bantuan & Layanan',
                              subtitle: 'Hubungi Admin Kota Malang',
                              onTap: _showHelpSheet,
                            ),
                          ],
                        ),
                      ),
                      const SizedBox(height: 16),
                      SizedBox(
                        width: double.infinity,
                        height: 52,
                        child: OutlinedButton.icon(
                          onPressed: widget.onLogout,
                          style: OutlinedButton.styleFrom(
                            foregroundColor: AppColors.danger,
                            backgroundColor: Colors.white,
                            side: const BorderSide(color: Color(0xFFFECACA)),
                          ),
                          icon: const Icon(LucideIcons.logOut, size: 18),
                          label: const Text('Keluar dari Akun'),
                        ),
                      ),
                      const SizedBox(height: 16),
                      const Text(
                        'AntarKota v1.0 • Kurir Lokal Kota Malang',
                        style: TextStyle(
                          fontSize: 11.5,
                          fontWeight: FontWeight.w600,
                          color: AppColors.inkMuted,
                        ),
                      ),
                    ],
                  ),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }

  Widget _kpiBox(String label, String value) {
    return Container(
      padding: const EdgeInsets.symmetric(vertical: 10, horizontal: 8),
      decoration: BoxDecoration(
        color: Colors.white.withValues(alpha: 0.14),
        borderRadius: BorderRadius.circular(16),
      ),
      child: Column(
        children: [
          Text(
            value,
            style: const TextStyle(
              fontSize: 18,
              fontWeight: FontWeight.w800,
              color: Colors.white,
            ).merge(AppFormat.tabular),
          ),
          const SizedBox(height: 2),
          Text(
            label,
            textAlign: TextAlign.center,
            maxLines: 1,
            overflow: TextOverflow.ellipsis,
            style: const TextStyle(
              fontSize: 11,
              fontWeight: FontWeight.w600,
              color: Color(0xFFDBEAFE),
            ),
          ),
        ],
      ),
    );
  }

  Widget _menuTile({
    required IconData icon,
    required Color color,
    required String title,
    required String subtitle,
    required VoidCallback onTap,
  }) {
    return ListTile(
      onTap: onTap,
      leading: Container(
        width: 40,
        height: 40,
        decoration: BoxDecoration(
          color: color.withValues(alpha: 0.12),
          borderRadius: BorderRadius.circular(12),
        ),
        child: Icon(icon, color: color, size: 19),
      ),
      title: Text(
        title,
        style: const TextStyle(
          fontSize: 14,
          fontWeight: FontWeight.w700,
          color: AppColors.inkPrimary,
        ),
      ),
      subtitle: Text(
        subtitle,
        style: const TextStyle(fontSize: 12, color: AppColors.inkSecondary),
      ),
      trailing: const Icon(
        LucideIcons.chevronRight,
        size: 18,
        color: AppColors.inkMuted,
      ),
    );
  }
}
