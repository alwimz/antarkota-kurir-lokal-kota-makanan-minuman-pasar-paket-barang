import 'package:flutter/material.dart';
import 'package:lucide_icons_flutter/lucide_icons.dart';
import '../../../core/app_theme.dart';
import '../../../domain/models/order_models.dart';
import '../../widgets/proof_photo_dialog.dart';

class TrackingStepperAndCards extends StatelessWidget {
  const TrackingStepperAndCards({
    super.key,
    required this.order,
    required this.onChatCourier,
  });

  final OrderModel order;
  final VoidCallback onChatCourier;

  @override
  Widget build(BuildContext context) {
    final step = AppStatusMeta.byStatus(order.status).stepIndex;

    String? timeFor(String statusKey) {
      for (final log in order.logs) {
        if (log.toStatus == statusKey) return log.timeLabel;
      }
      return null;
    }

    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        _buildStepper(step, [
          ('Dibuat', timeFor('menunggu_kurir')),
          (
            'Jemput',
            timeFor('menuju_jemput') ?? timeFor('belanja_diambil'),
          ),
          ('Diantar', timeFor('dalam_pengantaran')),
          ('Selesai', timeFor('selesai')),
        ]),
        const SizedBox(height: 18),
        if (order.handoverPin != null && order.status != 'dibatalkan') ...[
          _buildPinCard(order.handoverPin!),
          const SizedBox(height: 16),
        ],
        if (order.courier != null) ...[
          _buildCourierCard(order.courier!),
          const SizedBox(height: 16),
        ],
        if (order.pickupProofPhotoUrl != null ||
            order.deliveryProofPhotoUrl != null) ...[
          _buildProofRow(context),
          const SizedBox(height: 16),
        ],
        _buildRouteAndBillingSummary(),
      ],
    );
  }

  Widget _buildStepper(int currentStep, List<(String, String?)> steps) {
    return Row(
      children: List.generate(steps.length, (i) {
        final done = currentStep >= i + 1 || (currentStep == 4 && i == 3);
        final active = currentStep == i;
        return Expanded(
          child: Column(
            children: [
              Row(
                children: [
                  Expanded(
                    child: Container(
                      height: 3,
                      color: i == 0
                          ? Colors.transparent
                          : (done || active
                              ? AppColors.primary
                              : const Color(0xFFE2E8F0)),
                    ),
                  ),
                  Container(
                    width: 28,
                    height: 28,
                    decoration: BoxDecoration(
                      color: done
                          ? AppColors.mint
                          : active
                              ? AppColors.primary
                              : AppColors.surfaceMuted,
                      shape: BoxShape.circle,
                    ),
                    child: Icon(
                      done
                          ? LucideIcons.check
                          : (active ? LucideIcons.bike : LucideIcons.circle),
                      size: 14,
                      color:
                          (done || active) ? Colors.white : AppColors.inkMuted,
                    ),
                  ),
                  Expanded(
                    child: Container(
                      height: 3,
                      color: i == steps.length - 1
                          ? Colors.transparent
                          : (done
                              ? AppColors.primary
                              : const Color(0xFFE2E8F0)),
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 6),
              Text(
                steps[i].$1,
                style: TextStyle(
                  fontSize: 11,
                  fontWeight: FontWeight.w800,
                  color: (done || active)
                      ? AppColors.inkPrimary
                      : AppColors.inkMuted,
                ),
              ),
              Text(
                steps[i].$2 ?? '--:--',
                style: const TextStyle(
                  fontSize: 10.5,
                  fontWeight: FontWeight.w600,
                  color: AppColors.inkMuted,
                ).merge(AppFormat.tabular),
              ),
            ],
          ),
        );
      }),
    );
  }

  Widget _buildPinCard(String pin) {
    final digits = pin.padRight(4, '0').split('').take(4).toList();
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: AppColors.primarySoft,
        borderRadius: BorderRadius.circular(20),
      ),
      child: Column(
        children: [
          const Text(
            'PIN 4-DIGIT SERAH TERIMA',
            style: TextStyle(
              fontSize: 11.5,
              fontWeight: FontWeight.w800,
              letterSpacing: 0.8,
              color: AppColors.primary,
            ),
          ),
          const SizedBox(height: 10),
          Row(
            mainAxisAlignment: MainAxisAlignment.center,
            children: digits
                .map(
                  (d) => Container(
                    width: 48,
                    height: 52,
                    margin: const EdgeInsets.symmetric(horizontal: 5),
                    alignment: Alignment.center,
                    decoration: BoxDecoration(
                      color: Colors.white,
                      borderRadius: BorderRadius.circular(14),
                      boxShadow: AppColors.cardShadow,
                    ),
                    child: Text(
                      d,
                      style: const TextStyle(
                        fontSize: 22,
                        fontWeight: FontWeight.w800,
                        color: AppColors.primaryDeep,
                      ).merge(AppFormat.tabular),
                    ),
                  ),
                )
                .toList(),
          ),
          const SizedBox(height: 8),
          const Text(
            'Berikan PIN ini kepada kurir hanya saat pesanan sudah Anda terima.',
            textAlign: TextAlign.center,
            style: TextStyle(
              fontSize: 11.5,
              fontWeight: FontWeight.w600,
              color: AppColors.inkSecondary,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildCourierCard(OrderCourierSummary c) {
    return Container(
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        color: AppColors.surfaceMuted,
        borderRadius: BorderRadius.circular(18),
      ),
      child: Row(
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
                  c.name,
                  style: const TextStyle(
                    fontSize: 14.5,
                    fontWeight: FontWeight.w800,
                    color: AppColors.inkPrimary,
                  ),
                ),
                const SizedBox(height: 2),
                Text(
                  '${c.vehicleType ?? 'Motor'} • ${c.vehiclePlate ?? ''} • ★ ${c.ratingAvg.toStringAsFixed(1)}',
                  style: const TextStyle(
                    fontSize: 12,
                    fontWeight: FontWeight.w600,
                    color: AppColors.inkSecondary,
                  ),
                ),
              ],
            ),
          ),
          if (order.id > 0)
            IconButton(
              onPressed: onChatCourier,
              style: IconButton.styleFrom(
                backgroundColor: AppColors.primary,
                foregroundColor: Colors.white,
                minimumSize: const Size(44, 44),
              ),
              icon: const Icon(LucideIcons.messageCircle, size: 19),
              tooltip: 'Chat Kurir',
            ),
        ],
      ),
    );
  }

  Widget _buildProofRow(BuildContext context) {
    return Row(
      children: [
        if (order.pickupProofPhotoUrl != null)
          Expanded(
            child: OutlinedButton.icon(
              onPressed: () => showProofPhotoDialog(
                context,
                title: 'Foto Bukti Nota / Ambil',
                imageUrl: order.pickupProofPhotoUrl!,
              ),
              icon: const Icon(LucideIcons.receipt, size: 16),
              label: const Text('Foto Nota/Ambil'),
            ),
          ),
        if (order.pickupProofPhotoUrl != null &&
            order.deliveryProofPhotoUrl != null)
          const SizedBox(width: 10),
        if (order.deliveryProofPhotoUrl != null)
          Expanded(
            child: OutlinedButton.icon(
              onPressed: () => showProofPhotoDialog(
                context,
                title: 'Foto Serah Terima',
                imageUrl: order.deliveryProofPhotoUrl!,
              ),
              icon: const Icon(LucideIcons.camera, size: 16),
              label: const Text('Foto Diterima'),
            ),
          ),
      ],
    );
  }

  Widget _buildRouteAndBillingSummary() {
    return Container(
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        color: AppColors.canvas,
        borderRadius: BorderRadius.circular(18),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            'Jemput: ${order.pickupAddress.isNotEmpty ? order.pickupAddress : (order.originZone?.name ?? '-')}',
            style: const TextStyle(
              fontSize: 12.5,
              fontWeight: FontWeight.w600,
              color: AppColors.inkPrimary,
            ),
          ),
          const SizedBox(height: 5),
          Text(
            'Tujuan: ${order.dropoffAddress.isNotEmpty ? order.dropoffAddress : (order.destinationZone?.name ?? '-')}',
            style: const TextStyle(
              fontSize: 12.5,
              fontWeight: FontWeight.w600,
              color: AppColors.inkSecondary,
            ),
          ),
          if (order.items.isNotEmpty) ...[
            const Divider(height: 18),
            const Text(
              'Daftar Belanjaan:',
              style: TextStyle(fontSize: 12, fontWeight: FontWeight.w800),
            ),
            const SizedBox(height: 6),
            ...order.items.map(
              (item) => Padding(
                padding: const EdgeInsets.only(bottom: 4),
                child: Text(
                  '• ${item.qty}x ${item.itemName}${item.notes != null && item.notes!.isNotEmpty ? ' (${item.notes})' : ''}',
                  style: const TextStyle(
                    fontSize: 12.5,
                    color: AppColors.inkPrimary,
                  ),
                ),
              ),
            ),
          ],
          if (order.grandTotalIdr > 0) ...[
            const Divider(height: 18),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Text(
                  order.paymentLabel,
                  style: const TextStyle(
                    fontSize: 12.5,
                    fontWeight: FontWeight.w700,
                    color: AppColors.inkSecondary,
                  ),
                ),
                Text(
                  AppFormat.rupiah(order.grandTotalIdr),
                  style: const TextStyle(
                    fontSize: 15.5,
                    fontWeight: FontWeight.w800,
                    color: AppColors.primaryDeep,
                  ).merge(AppFormat.tabular),
                ),
              ],
            ),
          ],
        ],
      ),
    );
  }
}
