import 'package:flutter/material.dart';
import 'package:lucide_icons_flutter/lucide_icons.dart';
import '../../../core/app_theme.dart';
import '../../../domain/models/order_models.dart';
import '../../../domain/models/user_models.dart';
import '../../widgets/antarkota_widgets.dart';

class CourierHeaderCard extends StatelessWidget {
  const CourierHeaderCard({
    super.key,
    required this.session,
    required this.isOnline,
    required this.deposit,
    required this.lowDeposit,
    required this.togglingOnline,
    required this.onToggleOnline,
    required this.onGoWallet,
  });

  final AuthSession session;
  final bool isOnline;
  final int deposit;
  final bool lowDeposit;
  final bool togglingOnline;
  final ValueChanged<bool> onToggleOnline;
  final VoidCallback onGoWallet;

  @override
  Widget build(BuildContext context) {
    final profile = session.courierProfile;
    return Container(
      decoration: const BoxDecoration(
        gradient: AppColors.cobaltGradient,
        borderRadius: BorderRadius.vertical(bottom: Radius.circular(30)),
      ),
      padding: const EdgeInsets.fromLTRB(20, 14, 20, 20),
      child: Column(
        children: [
          Row(
            children: [
              ClipOval(
                child: Image.asset(
                  'assets/images/avatar-courier-default.png',
                  width: 48,
                  height: 48,
                  fit: BoxFit.cover,
                ),
              ),
              const SizedBox(width: 12),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      session.user.name,
                      maxLines: 1,
                      overflow: TextOverflow.ellipsis,
                      style: const TextStyle(
                        fontSize: 17,
                        fontWeight: FontWeight.w800,
                        color: Colors.white,
                      ),
                    ),
                    Text(
                      '${(profile?.homeZoneName ?? 'Kota Malang').replaceFirst('Kecamatan ', '')} • ${profile?.vehiclePlate ?? ''}',
                      maxLines: 1,
                      overflow: TextOverflow.ellipsis,
                      style: const TextStyle(
                        fontSize: 12,
                        fontWeight: FontWeight.w500,
                        color: Color(0xFFDBEAFE),
                      ),
                    ),
                  ],
                ),
              ),
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                decoration: BoxDecoration(
                  color: Colors.white,
                  borderRadius: BorderRadius.circular(999),
                ),
                child: Row(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    Container(
                      width: 8,
                      height: 8,
                      decoration: BoxDecoration(
                        color: isOnline ? AppColors.mint : AppColors.inkMuted,
                        shape: BoxShape.circle,
                      ),
                    ),
                    const SizedBox(width: 6),
                    Text(
                      isOnline ? 'Online' : 'Offline',
                      style: TextStyle(
                        fontSize: 12,
                        fontWeight: FontWeight.w800,
                        color: isOnline ? AppColors.mint : AppColors.inkSecondary,
                      ),
                    ),
                    Transform.scale(
                      scale: 0.84,
                      child: Switch(
                        value: isOnline,
                        onChanged: togglingOnline ? null : onToggleOnline,
                        materialTapTargetSize: MaterialTapTargetSize.shrinkWrap,
                        activeThumbColor: AppColors.mint,
                      ),
                    ),
                  ],
                ),
              ),
            ],
          ),
          const SizedBox(height: 14),
          Row(
            children: [
              Expanded(
                child: _metricPill(
                  'Saldo Deposit',
                  AppFormat.rupiah(deposit),
                  lowDeposit
                      ? AppColors.warningSoft
                      : Colors.white.withValues(alpha: 0.16),
                  lowDeposit ? const Color(0xFF92400E) : Colors.white,
                ),
              ),
              const SizedBox(width: 10),
              Expanded(
                child: _metricPill(
                  'Setoran COD',
                  AppFormat.rupiah(session.stats.pendingCodIdr),
                  Colors.white.withValues(alpha: 0.16),
                  Colors.white,
                ),
              ),
            ],
          ),
        ],
      ),
    );
  }

  Widget _metricPill(String label, String val, Color bg, Color fg) {
    return GestureDetector(
      onTap: onGoWallet,
      child: Container(
        padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 10),
        decoration: BoxDecoration(
          color: bg,
          borderRadius: BorderRadius.circular(16),
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              label,
              style: TextStyle(
                fontSize: 11,
                fontWeight: FontWeight.w600,
                color: fg.withValues(alpha: 0.85),
              ),
            ),
            const SizedBox(height: 2),
            Text(
              val,
              style: TextStyle(
                fontSize: 15,
                fontWeight: FontWeight.w800,
                color: fg,
              ).merge(AppFormat.tabular),
            ),
          ],
        ),
      ),
    );
  }
}

class CourierPoolCard extends StatelessWidget {
  const CourierPoolCard({
    super.key,
    required this.order,
    required this.taking,
    required this.onTake,
  });

  final OrderModel order;
  final bool taking;
  final VoidCallback onTake;

  @override
  Widget build(BuildContext context) {
    return LayeredCard(
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              ServiceBadgePill(serviceType: order.serviceType),
              const SizedBox(width: 8),
              Expanded(
                child: Text(
                  '#${order.resiNumber}',
                  style: const TextStyle(
                    fontSize: 13,
                    fontWeight: FontWeight.w800,
                    color: AppColors.inkPrimary,
                  ).merge(AppFormat.tabular),
                ),
              ),
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 9, vertical: 4),
                decoration: BoxDecoration(
                  color: AppColors.surfaceMuted,
                  borderRadius: BorderRadius.circular(999),
                ),
                child: Text(
                  '${order.distanceKm.toStringAsFixed(1)} km',
                  style: const TextStyle(
                    fontSize: 11.5,
                    fontWeight: FontWeight.w800,
                    color: AppColors.inkPrimary,
                  ).merge(AppFormat.tabular),
                ),
              ),
            ],
          ),
          const SizedBox(height: 10),
          Text(
            order.routeTitle,
            style: const TextStyle(
              fontSize: 15,
              fontWeight: FontWeight.w800,
              color: AppColors.inkPrimary,
            ),
          ),
          const SizedBox(height: 4),
          Text(
            order.summary ?? order.paymentLabel,
            style: const TextStyle(
              fontSize: 13,
              fontWeight: FontWeight.w500,
              color: AppColors.inkSecondary,
            ),
          ),
          const SizedBox(height: 12),
          Container(
            padding: const EdgeInsets.all(12),
            decoration: BoxDecoration(
              color: AppColors.mintSoft,
              borderRadius: BorderRadius.circular(14),
            ),
            child: Row(
              crossAxisAlignment: CrossAxisAlignment.center,
              children: [
                Expanded(
                  flex: 5,
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text(
                        'Estimasi Bersih Kurir',
                        style: TextStyle(
                          fontSize: 11,
                          fontWeight: FontWeight.w700,
                          color: AppColors.mint,
                        ),
                      ),
                      const SizedBox(height: 2),
                      Text(
                        AppFormat.rupiah(order.courierNetEarningIdr),
                        style: const TextStyle(
                          fontSize: 16,
                          fontWeight: FontWeight.w800,
                          color: AppColors.mint,
                        ).merge(AppFormat.tabular),
                      ),
                    ],
                  ),
                ),
                const SizedBox(width: 12),
                Expanded(
                  flex: 6,
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.end,
                    children: [
                      Text(
                        order.paymentLabel,
                        textAlign: TextAlign.end,
                        maxLines: 2,
                        overflow: TextOverflow.ellipsis,
                        style: const TextStyle(
                          fontSize: 11,
                          fontWeight: FontWeight.w700,
                          color: AppColors.inkSecondary,
                        ),
                      ),
                      const SizedBox(height: 2),
                      Text(
                        'Total: ${AppFormat.rupiah(order.grandTotalIdr)}',
                        textAlign: TextAlign.end,
                        style: const TextStyle(
                          fontSize: 12.5,
                          fontWeight: FontWeight.w800,
                          color: AppColors.inkPrimary,
                        ).merge(AppFormat.tabular),
                      ),
                    ],
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(height: 12),
          SizedBox(
            width: double.infinity,
            height: 52,
            child: ElevatedButton.icon(
              onPressed: taking ? null : onTake,
              style: ElevatedButton.styleFrom(
                backgroundColor: AppColors.secondaryDeep,
              ),
              icon: taking
                  ? const SizedBox(
                      width: 18,
                      height: 18,
                      child: CircularProgressIndicator(
                        strokeWidth: 2.2,
                        color: Colors.white,
                      ),
                    )
                  : const Icon(LucideIcons.circleCheck, size: 18),
              label: Text(taking ? 'Mengunci Order...' : 'Ambil Order'),
            ),
          ),
        ],
      ),
    );
  }
}
