import 'package:flutter/material.dart';
import 'package:lucide_icons_flutter/lucide_icons.dart';
import '../../../core/app_dependencies.dart';
import '../../../core/app_theme.dart';
import '../../../domain/models/order_models.dart';
import '../../../domain/models/user_models.dart';
import '../../widgets/antarkota_widgets.dart';

class CourierProfileTab extends StatefulWidget {
  const CourierProfileTab({
    super.key,
    required this.deps,
    required this.session,
    required this.onLogout,
  });

  final AppDependencies deps;
  final AuthSession session;
  final VoidCallback onLogout;

  @override
  State<CourierProfileTab> createState() => _CourierProfileTabState();
}

class _CourierProfileTabState extends State<CourierProfileTab> {
  late AuthSession _session;
  List<OrderModel> _history = [];
  bool _loadingHistory = false;

  @override
  void initState() {
    super.initState();
    _session = widget.session;
    _loadData();
  }

  Future<void> _loadData() async {
    setState(() => _loadingHistory = true);
    try {
      final results = await Future.wait([
        widget.deps.auth.fetchMe(),
        widget.deps.courier.fetchOrders(statusGroup: 'history'),
      ]);
      if (!mounted) return;
      setState(() {
        _session = results[0] as AuthSession;
        _history = results[1] as List<OrderModel>;
        _loadingHistory = false;
      });
    } catch (_) {
      if (!mounted) return;
      setState(() => _loadingHistory = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    final profile = _session.courierProfile;
    return Scaffold(
      backgroundColor: AppColors.canvas,
      body: SafeArea(
        child: RefreshIndicator(
          onRefresh: _loadData,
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
                          'assets/images/avatar-courier-default.png',
                          width: 78,
                          height: 78,
                          fit: BoxFit.cover,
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
                        '${profile?.vehicleType ?? ''} • ${profile?.vehiclePlate ?? ''} • ★ ${(profile?.ratingAvg ?? 5.0).toStringAsFixed(2)}',
                        style: const TextStyle(
                          fontSize: 12.5,
                          fontWeight: FontWeight.w600,
                          color: Color(0xFFDBEAFE),
                        ),
                      ),
                      const SizedBox(height: 8),
                      Container(
                        padding: const EdgeInsets.symmetric(
                          horizontal: 12,
                          vertical: 5,
                        ),
                        decoration: BoxDecoration(
                          color: AppColors.mint,
                          borderRadius: BorderRadius.circular(999),
                        ),
                        child: const Text(
                          'Mitra Kurir Terverifikasi Aktif',
                          style: TextStyle(
                            fontSize: 11.5,
                            fontWeight: FontWeight.w800,
                            color: Colors.white,
                          ),
                        ),
                      ),
                      const SizedBox(height: 16),
                      Row(
                        children: [
                          Expanded(
                            child: _kpi(
                              'Total Selesai',
                              '${profile?.completedOrdersCount ?? 0}',
                            ),
                          ),
                          const SizedBox(width: 10),
                          Expanded(
                            child: _kpi(
                              'Hari Ini',
                              '${_session.stats.todayCompleted}',
                            ),
                          ),
                          const SizedBox(width: 10),
                          Expanded(
                            child: _kpi(
                              'Deposit',
                              AppFormat.rupiah(profile?.depositBalanceIdr ?? 0),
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
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text(
                        'Riwayat Pengantaran Selesai',
                        style: TextStyle(
                          fontSize: 16,
                          fontWeight: FontWeight.w800,
                          color: AppColors.inkPrimary,
                        ),
                      ),
                      const SizedBox(height: 10),
                      if (_loadingHistory)
                        const ShimmerLoadingList(itemCount: 2)
                      else if (_history.isEmpty)
                        const EmptyStateCard(
                          title: 'Belum Ada Riwayat Pengantaran',
                          subtitle:
                              'Order yang telah selesai Anda verifikasi dengan PIN 4-digit akan tampil di sini.',
                        )
                      else
                        ..._history.take(5).map(
                              (o) => Padding(
                                padding: const EdgeInsets.only(bottom: 10),
                                child: LayeredCard(
                                  padding: const EdgeInsets.all(14),
                                  child: Row(
                                    children: [
                                      ServiceBadgePill(serviceType: o.serviceType),
                                      const SizedBox(width: 10),
                                      Expanded(
                                        child: Column(
                                          crossAxisAlignment:
                                              CrossAxisAlignment.start,
                                          children: [
                                            Text(
                                              '#${o.resiNumber}',
                                              style: const TextStyle(
                                                fontSize: 13,
                                                fontWeight: FontWeight.w800,
                                              ).merge(AppFormat.tabular),
                                            ),
                                            Text(
                                              o.routeTitle,
                                              style: const TextStyle(
                                                fontSize: 12,
                                                color: AppColors.inkSecondary,
                                              ),
                                            ),
                                          ],
                                        ),
                                      ),
                                      Text(
                                        AppFormat.rupiah(o.courierNetEarningIdr),
                                        style: const TextStyle(
                                          fontSize: 13.5,
                                          fontWeight: FontWeight.w800,
                                          color: AppColors.mint,
                                        ).merge(AppFormat.tabular),
                                      ),
                                    ],
                                  ),
                                ),
                              ),
                            ),
                      const SizedBox(height: 16),
                      LayeredCard(
                        padding: const EdgeInsets.all(16),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            const Text(
                              'Informasi Operasional Mitra',
                              style: TextStyle(
                                fontSize: 14.5,
                                fontWeight: FontWeight.w800,
                                color: AppColors.inkPrimary,
                              ),
                            ),
                            const SizedBox(height: 10),
                            _infoLine(
                              LucideIcons.mapPin,
                              'Zona Utama',
                              profile?.homeZoneName ?? 'Kota Malang',
                            ),
                            const SizedBox(height: 8),
                            _infoLine(
                              LucideIcons.bike,
                              'Armada',
                              '${profile?.vehicleType ?? '-'} (${profile?.vehiclePlate ?? '-'})',
                            ),
                            const SizedBox(height: 8),
                            _infoLine(
                              LucideIcons.phone,
                              'Kontak Akun',
                              _session.user.phone,
                            ),
                          ],
                        ),
                      ),
                      const SizedBox(height: 16),
                      LayeredCard(
                        color: AppColors.primarySoft,
                        padding: const EdgeInsets.all(14),
                        child: Row(
                          children: [
                            Container(
                              width: 40,
                              height: 40,
                              decoration: BoxDecoration(
                                color: Colors.white,
                                borderRadius: BorderRadius.circular(12),
                              ),
                              child: const Icon(
                                LucideIcons.shieldCheck,
                                color: AppColors.primary,
                                size: 20,
                              ),
                            ),
                            const SizedBox(width: 12),
                            const Expanded(
                              child: Column(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  Text(
                                    'Standar Serah Terima PIN 4-Digit',
                                    style: TextStyle(
                                      fontSize: 13,
                                      fontWeight: FontWeight.w800,
                                      color: AppColors.primaryDeep,
                                    ),
                                  ),
                                  SizedBox(height: 2),
                                  Text(
                                    'Foto bukti paket/nota dan verifikasi PIN penerima wajib untuk mencatat komisi otomatis.',
                                    style: TextStyle(
                                      fontSize: 12,
                                      color: AppColors.inkSecondary,
                                      height: 1.35,
                                    ),
                                  ),
                                ],
                              ),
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
                          label: const Text('Keluar Akun Mitra Kurir'),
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

  Widget _infoLine(IconData icon, String label, String value) {
    return Row(
      children: [
        Icon(icon, size: 16, color: AppColors.primary),
        const SizedBox(width: 8),
        Text(
          '$label:',
          style: const TextStyle(
            fontSize: 12.5,
            fontWeight: FontWeight.w600,
            color: AppColors.inkMuted,
          ),
        ),
        const SizedBox(width: 6),
        Expanded(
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

  Widget _kpi(String label, String val) {
    return Container(
      padding: const EdgeInsets.symmetric(vertical: 10, horizontal: 8),
      decoration: BoxDecoration(
        color: Colors.white.withValues(alpha: 0.14),
        borderRadius: BorderRadius.circular(16),
      ),
      child: Column(
        children: [
          Text(
            val,
            maxLines: 1,
            overflow: TextOverflow.ellipsis,
            style: const TextStyle(
              fontSize: 15,
              fontWeight: FontWeight.w800,
              color: Colors.white,
            ).merge(AppFormat.tabular),
          ),
          const SizedBox(height: 2),
          Text(
            label,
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
}
