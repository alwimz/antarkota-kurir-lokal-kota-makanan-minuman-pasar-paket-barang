import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:lucide_icons_flutter/lucide_icons.dart';
import '../../../core/app_theme.dart';
import '../../../core/image_picker_service.dart';
import '../../../domain/models/order_models.dart';
import '../../widgets/antarkota_widgets.dart';
import '../../widgets/proof_photo_dialog.dart';

class CourierActiveOrderBody extends StatelessWidget {
  const CourierActiveOrderBody({
    super.key,
    required this.orders,
    required this.selectedIdx,
    required this.onSelectOrder,
    required this.pickedPhoto,
    required this.submitting,
    required this.pinCtrl,
    required this.onChat,
    required this.onPickProof,
    required this.onAdvancePickup,
    required this.onAdvanceTransit,
    required this.onCompleteWithPin,
  });

  final List<OrderModel> orders;
  final int selectedIdx;
  final ValueChanged<int> onSelectOrder;
  final PickedImageFile? pickedPhoto;
  final bool submitting;
  final TextEditingController pinCtrl;
  final VoidCallback onChat;
  final VoidCallback onPickProof;
  final VoidCallback onAdvancePickup;
  final VoidCallback onAdvanceTransit;
  final VoidCallback onCompleteWithPin;

  @override
  Widget build(BuildContext context) {
    final order = orders[selectedIdx];
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        if (orders.length > 1) ...[
          SizedBox(
            height: 40,
            child: ListView.separated(
              scrollDirection: Axis.horizontal,
              itemCount: orders.length,
              separatorBuilder: (_, _) => const SizedBox(width: 8),
              itemBuilder: (_, idx) {
                final o = orders[idx];
                return ChoiceChip(
                  label: Text('#${o.resiNumber}'),
                  selected: idx == selectedIdx,
                  onSelected: (_) => onSelectOrder(idx),
                );
              },
            ),
          ),
          const SizedBox(height: 12),
        ],
        LayeredCard(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                children: [
                  ServiceBadgePill(serviceType: order.serviceType),
                  const SizedBox(width: 8),
                  Expanded(
                    child: FittedBox(
                      fit: BoxFit.scaleDown,
                      alignment: Alignment.centerLeft,
                      child: Text(
                        '#${order.resiNumber}',
                        maxLines: 1,
                        style: const TextStyle(
                          fontSize: 12.5,
                          fontWeight: FontWeight.w800,
                        ).merge(AppFormat.tabular),
                      ),
                    ),
                  ),
                  StatusPill(status: order.status),
                ],
              ),
              const SizedBox(height: 12),
              _addressBox(
                'Titik Jemput • ${order.pickupContactName}',
                order.pickupAddress,
                LucideIcons.store,
                AppColors.primary,
              ),
              const SizedBox(height: 10),
              _addressBox(
                'Titik Tujuan • ${order.recipientName} (${order.recipientPhone})',
                order.dropoffAddress,
                LucideIcons.mapPin,
                AppColors.secondaryDeep,
              ),
              const SizedBox(height: 12),
              Row(
                children: [
                  Expanded(
                    child: OutlinedButton.icon(
                      onPressed: () {
                        Clipboard.setData(
                          ClipboardData(
                            text: '${order.pickupAddress} -> ${order.dropoffAddress}',
                          ),
                        );
                        showAppSnackBar(
                          context,
                          'Alamat disalin ke papan klip.',
                        );
                      },
                      icon: const Icon(LucideIcons.copy, size: 16),
                      label: const Text('Salin Alamat'),
                    ),
                  ),
                  const SizedBox(width: 10),
                  Expanded(
                    child: ElevatedButton.icon(
                      onPressed: onChat,
                      style: ElevatedButton.styleFrom(
                        minimumSize: const Size(0, 48),
                      ),
                      icon: const Icon(LucideIcons.messageCircle, size: 16),
                      label: const Text('Chat'),
                    ),
                  ),
                ],
              ),
            ],
          ),
        ),
        const SizedBox(height: 14),
        LayeredCard(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const Text(
                'Checklist Muatan & Catatan',
                style: TextStyle(fontSize: 14.5, fontWeight: FontWeight.w800),
              ),
              const SizedBox(height: 8),
              if (order.items.isNotEmpty)
                ...order.items.map(
                  (item) => Padding(
                    padding: const EdgeInsets.only(bottom: 6),
                    child: Row(
                      children: [
                        const Icon(
                          LucideIcons.squareCheck,
                          size: 16,
                          color: AppColors.primary,
                        ),
                        const SizedBox(width: 8),
                        Expanded(
                          child: Text(
                            '${item.qty}x ${item.itemName}${item.notes != null && item.notes!.isNotEmpty ? ' — ${item.notes}' : ''}',
                            style: const TextStyle(
                              fontSize: 13,
                              fontWeight: FontWeight.w600,
                            ),
                          ),
                        ),
                      ],
                    ),
                  ),
                )
              else
                Text(
                  '${order.packageDescription ?? 'Paket'} • Berat ${order.estimatedWeightKg.toStringAsFixed(1)} kg${order.isFragile ? ' • MUDAH PECAH (FRAGILE)' : ''}',
                  style: const TextStyle(
                    fontSize: 13,
                    fontWeight: FontWeight.w600,
                    color: AppColors.inkPrimary,
                  ),
                ),
              if (order.customerNotes != null &&
                  order.customerNotes!.isNotEmpty) ...[
                const SizedBox(height: 8),
                Container(
                  width: double.infinity,
                  padding: const EdgeInsets.all(10),
                  decoration: BoxDecoration(
                    color: AppColors.warningSoft,
                    borderRadius: BorderRadius.circular(12),
                  ),
                  child: Text(
                    'Catatan: ${order.customerNotes}',
                    style: const TextStyle(
                      fontSize: 12.5,
                      fontWeight: FontWeight.w600,
                      color: Color(0xFF92400E),
                    ),
                  ),
                ),
              ],
            ],
          ),
        ),
        const SizedBox(height: 14),
        LayeredCard(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const Text(
                'Foto Bukti & Progres Pengantaran',
                style: TextStyle(fontSize: 14.5, fontWeight: FontWeight.w800),
              ),
              const SizedBox(height: 10),
              if (pickedPhoto != null)
                Padding(
                  padding: const EdgeInsets.only(bottom: 10),
                  child: ClipRRect(
                    borderRadius: BorderRadius.circular(14),
                    child: Image.memory(
                      pickedPhoto!.bytes,
                      height: 130,
                      width: double.infinity,
                      fit: BoxFit.cover,
                    ),
                  ),
                )
              else if (order.pickupProofPhotoUrl != null)
                Padding(
                  padding: const EdgeInsets.only(bottom: 10),
                  child: OutlinedButton.icon(
                    onPressed: () => showProofPhotoDialog(
                      context,
                      title: 'Foto Nota / Ambil Terunggah',
                      imageUrl: order.pickupProofPhotoUrl!,
                    ),
                    icon: const Icon(LucideIcons.image, size: 16),
                    label: const Text('Lihat Foto Bukti Ambil'),
                  ),
                ),
              if (order.status == 'menuju_jemput' ||
                  order.status == 'dalam_pengantaran') ...[
                SizedBox(
                  width: double.infinity,
                  height: 48,
                  child: OutlinedButton.icon(
                    onPressed: submitting ? null : onPickProof,
                    icon: const Icon(LucideIcons.camera, size: 17),
                    label: Text(
                      pickedPhoto != null
                          ? 'Ganti Foto Bukti'
                          : 'Pilih Foto Nota / Paket',
                    ),
                  ),
                ),
                const SizedBox(height: 12),
              ],
              if (order.status == 'menuju_jemput')
                SizedBox(
                  width: double.infinity,
                  height: 54,
                  child: ElevatedButton(
                    onPressed: submitting ? null : onAdvancePickup,
                    style: ElevatedButton.styleFrom(
                      backgroundColor: AppColors.secondaryDeep,
                    ),
                    child: submitting
                        ? const CircularProgressIndicator(color: Colors.white)
                        : const Text('Sudah Ambil / Selesai Belanja'),
                  ),
                )
              else if (order.status == 'belanja_diambil')
                SizedBox(
                  width: double.infinity,
                  height: 54,
                  child: ElevatedButton(
                    onPressed: submitting ? null : onAdvanceTransit,
                    child: submitting
                        ? const CircularProgressIndicator(color: Colors.white)
                        : const Text('Mulai Pengantaran ke Tujuan'),
                  ),
                )
              else if (order.status == 'dalam_pengantaran') ...[
                if (order.paymentMethod == 'cod_penerima' ||
                    order.paymentMethod == 'tunai_penjemput')
                  Container(
                    width: double.infinity,
                    margin: const EdgeInsets.only(bottom: 12),
                    padding: const EdgeInsets.all(12),
                    decoration: BoxDecoration(
                      color: AppColors.secondarySoft,
                      borderRadius: BorderRadius.circular(14),
                    ),
                    child: Text(
                      'Tagihan Tunai (${order.paymentLabel}): ${AppFormat.rupiah(order.grandTotalIdr)}',
                      style: const TextStyle(
                        fontSize: 13.5,
                        fontWeight: FontWeight.w800,
                        color: AppColors.secondaryDeep,
                      ).merge(AppFormat.tabular),
                    ),
                  ),
                TextField(
                  controller: pinCtrl,
                  keyboardType: TextInputType.number,
                  maxLength: 4,
                  textAlign: TextAlign.center,
                  style: const TextStyle(
                    fontSize: 22,
                    fontWeight: FontWeight.w800,
                    letterSpacing: 12,
                  ).merge(AppFormat.tabular),
                  decoration: const InputDecoration(
                    hintText: '••••',
                    labelText: 'Masukkan PIN 4-Digit dari Penerima',
                    counterText: '',
                  ),
                ),
                const SizedBox(height: 12),
                SizedBox(
                  width: double.infinity,
                  height: 54,
                  child: ElevatedButton(
                    onPressed: submitting ? null : onCompleteWithPin,
                    style: ElevatedButton.styleFrom(
                      backgroundColor: AppColors.mint,
                    ),
                    child: submitting
                        ? const CircularProgressIndicator(color: Colors.white)
                        : const Text('Verifikasi PIN & Selesaikan Order'),
                  ),
                ),
              ],
            ],
          ),
        ),
        const SizedBox(height: 14),
        LayeredCard(
          color: AppColors.primarySoft,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const Text(
                'Ringkasan Keuangan Order Ini',
                style: TextStyle(
                  fontSize: 13.5,
                  fontWeight: FontWeight.w800,
                  color: AppColors.primaryDeep,
                ),
              ),
              const SizedBox(height: 8),
              _finRow('Ongkir Kota', AppFormat.rupiah(order.deliveryFeeTotalIdr)),
              _finRow(
                'Komisi Platform',
                '- ${AppFormat.rupiah(order.platformCommissionIdr)}',
              ),
              if (order.estimatedItemCostIdr > 0)
                _finRow(
                  'Modal Talangan',
                  AppFormat.rupiah(order.estimatedItemCostIdr),
                ),
              const Divider(height: 16),
              _finRow(
                'Pendapatan Bersih Kurir',
                AppFormat.rupiah(order.courierNetEarningIdr),
                bold: true,
              ),
            ],
          ),
        ),
      ],
    );
  }

  Widget _addressBox(String title, String addr, IconData icon, Color color) {
    return Container(
      padding: const EdgeInsets.all(12),
      decoration: BoxDecoration(
        color: AppColors.surfaceMuted,
        borderRadius: BorderRadius.circular(14),
      ),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Icon(icon, size: 17, color: color),
          const SizedBox(width: 10),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  title,
                  style: const TextStyle(
                    fontSize: 12,
                    fontWeight: FontWeight.w800,
                    color: AppColors.inkPrimary,
                  ),
                ),
                const SizedBox(height: 2),
                Text(
                  addr,
                  style: const TextStyle(
                    fontSize: 12.5,
                    color: AppColors.inkSecondary,
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _finRow(String label, String val, {bool bold = false}) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 4),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(
            label,
            style: TextStyle(
              fontSize: 12.5,
              fontWeight: bold ? FontWeight.w800 : FontWeight.w600,
              color: AppColors.inkSecondary,
            ),
          ),
          Text(
            val,
            style: TextStyle(
              fontSize: bold ? 14.5 : 13,
              fontWeight: FontWeight.w800,
              color: bold ? AppColors.mint : AppColors.inkPrimary,
            ).merge(AppFormat.tabular),
          ),
        ],
      ),
    );
  }
}
